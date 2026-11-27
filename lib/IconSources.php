<?php

namespace Runthings\CheckboxIconsForJsf;

use Jet_Engine_Icons_Manager;
use WP_Term;

defined( 'ABSPATH' ) || exit;

final class IconSources {
	public static function get_sources( ?array &$editor_styles = null ): array {
		$defaults = array(
			'jetengine' => array(
				'label'    => __( 'JetEngine Icon Picker', 'runthings-checkbox-icons-for-jsf' ),
				'callback' => static function ( WP_Term $term, string $field_key ) use ( &$editor_styles ): ?array {
					return self::resolve_jetengine( $term, $field_key, $editor_styles );
				},
			),
			'css' => array(
				'label'    => __( 'CSS class', 'runthings-checkbox-icons-for-jsf' ),
				'callback' => static function ( WP_Term $term, string $field_key ): array {
					return array( 'classes' => self::get_term_icon_meta( $term, $field_key ) );
				},
			),
			'media' => array(
				'label'    => __( 'Media image', 'runthings-checkbox-icons-for-jsf' ),
				'callback' => static function ( WP_Term $term, string $field_key ): array {
					return array( 'attachment_id' => self::get_term_icon_meta( $term, $field_key ) );
				},
			),
		);

		/**
		 * Filters the icon sources available in filter settings and during rendering.
		 *
		 * Each entry has a stable source ID, a label, and a callback. The callback
		 * receives the WP_Term, icon field key, and JetSmartFilters filter ID.
		 *
		 * @param array $sources Source definitions keyed by source ID.
		 */
		$sources = apply_filters( 'runthings_jsf_checkbox_icon_sources', $defaults );
		if ( ! is_array( $sources ) ) {
			return $defaults;
		}

		foreach ( $sources as $id => $source ) {
			if ( ! is_string( $id ) || '' === $id || sanitize_key( $id ) !== $id ||
				! is_array( $source ) || ! is_string( $source['label'] ?? null ) ||
				'' === trim( $source['label'] ) || ! is_callable( $source['callback'] ?? null ) ) {
				unset( $sources[ $id ] );
			}
		}

		return $sources;
	}

	public static function prepare_icon( $result ): ?array {
		if ( ! is_array( $result ) || 1 !== count( $result ) ) {
			return null;
		}

		if ( isset( $result['classes'] ) ) {
			$classes = self::get_classes( $result['classes'] );
			return $classes ? array( 'classes' => $classes ) : null;
		}

		if ( isset( $result['attachment_id'] ) ) {
			$url = self::get_attachment_url( $result['attachment_id'] );
			return $url ? array( 'url' => $url ) : null;
		}

		$url = $result['url'] ?? null;
		if ( ! is_string( $url ) ) {
			return null;
		}

		$url = trim( $url );
		$parts = wp_parse_url( $url );
		if ( empty( $parts['host'] ) || ! in_array( strtolower( $parts['scheme'] ?? '' ), array( 'http', 'https' ), true ) ) {
			return null;
		}

		$url = esc_url_raw( $url, array( 'http', 'https' ) );
		return $url ? array( 'url' => $url ) : null;
	}

	private static function get_term_icon_meta( WP_Term $term, string $field_key ) {
		if ( '' === $field_key ) {
			return null;
		}

		return get_term_meta( $term->term_id, $field_key, true );
	}

	private static function get_attachment_url( $value ): string {
		if ( ( ! is_int( $value ) && ! is_string( $value ) ) || 1 !== preg_match( '/^[1-9][0-9]*$/D', (string) $value ) ) {
			return '';
		}

		$attachment_id = (int) $value;
		if ( (string) $attachment_id !== (string) $value ||
			'attachment' !== get_post_type( $attachment_id ) || ! wp_attachment_is_image( $attachment_id ) ) {
			return '';
		}

		$url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) ?: wp_get_attachment_url( $attachment_id );
		return $url ? esc_url_raw( $url, array( 'http', 'https' ) ) : '';
	}

	private static function get_classes( $value ): array {
		if ( ! is_string( $value ) ) {
			return array();
		}

		$classes = preg_split( '/\s+/', trim( $value ), -1, PREG_SPLIT_NO_EMPTY );
		return array_values( array_filter( $classes, static function ( string $class ): bool {
			return $class === sanitize_html_class( $class );
		} ) );
	}

	private static function resolve_jetengine( WP_Term $term, string $field_key, ?array &$editor_styles ): ?array {
		$value = self::get_term_icon_meta( $term, $field_key );
		$classes = self::get_classes( $value );
		if ( ! $classes || ! class_exists( Jet_Engine_Icons_Manager::class ) ) {
			return null;
		}

		$icon_type = Jet_Engine_Icons_Manager::find_icon_type( implode( ' ', $classes ) );
		if ( ! $icon_type ) {
			return null;
		}

		Jet_Engine_Icons_Manager::enqueue_icon_assets( $icon_type );
		if ( null !== $editor_styles ) {
			self::collect_editor_styles( $icon_type, $editor_styles );
		}

		return array( 'classes' => $value );
	}

	private static function collect_editor_styles( string $icon_type, array &$editor_styles ): void {
		$library = Jet_Engine_Icons_Manager::get_icon_type_data( $icon_type );
		if ( empty( $library['icon_css'] ) ) {
			return;
		}

		// Elementor's widget AJAX response carries the HTML but does not print queued styles.
		$urls = (array) ( $library['icon_depends'] ?? array() );
		$urls[] = $library['icon_css'];
		foreach ( $urls as $url ) {
			if ( ! empty( $library['version'] ) ) {
				$url = add_query_arg( 'ver', $library['version'], $url );
			}
			$url = esc_url_raw( $url, array( 'http', 'https' ) );
			if ( $url ) {
				$editor_styles[ $url ] = true;
			}
		}
	}
}
