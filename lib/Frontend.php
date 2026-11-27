<?php

namespace Runthings\CheckboxIconsForJsf;

use Elementor\Plugin as Elementor_Plugin;
use Jet_Engine_Icons_Manager;
use Jet_Smart_Filters_Filter_Instance;
use WP_Term;

defined( 'ABSPATH' ) || exit;

final class Frontend {
	public function print_icon_data( array $args, Jet_Smart_Filters_Filter_Instance $filter ): void {
		if ( 'checkboxes' !== $filter->type->get_id() || empty( $args['options'] ) ) {
			return;
		}

		$filter_id = $filter->get_filter_id();
		if ( 'taxonomies' !== get_post_meta( $filter_id, '_data_source', true ) ||
			! filter_var( get_post_meta( $filter_id, Settings::ENABLED, true ), FILTER_VALIDATE_BOOLEAN ) ) {
			return;
		}

		$editor_styles = null;
		if ( class_exists( Elementor_Plugin::class ) && (
			Elementor_Plugin::$instance->editor->is_edit_mode() || Elementor_Plugin::$instance->preview->is_preview_mode()
		) ) {
			$editor_styles = array();
		}

		$icon_data = array( 'icons' => $this->get_icons( $filter_id, $args['options'], $editor_styles ) );
		if ( $editor_styles ) {
			$icon_data['editorStyles'] = array_keys( $editor_styles );
		}

		$data = wp_json_encode( $icon_data );
		if ( false === $data ) {
			return;
		}

		$this->enqueue_assets();

		printf(
			'<template data-runthings-checkbox-icons="%1$s" data-icons="%2$s"></template>',
			esc_attr( $filter_id ),
			esc_attr( $data )
		);
	}

	public function enqueue_assets(): void {
		$assets = plugin_dir_url( PLUGIN_FILE ) . 'assets/';
		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		wp_enqueue_style( HANDLE, $assets . 'checkbox-icons.css', array(), VERSION );
		wp_enqueue_script( HANDLE, $assets . "checkbox-icons{$suffix}.js", array(), VERSION, true );
	}

	private function get_icons( int $filter_id, array $options, ?array &$editor_styles ): array {
		$taxonomy = get_post_meta( $filter_id, '_source_taxonomy', true );
		$meta_key = get_post_meta( $filter_id, Settings::META_KEY, true );
		$source = get_post_meta( $filter_id, Settings::SOURCE, true ) ?: 'css';
		if ( 'elementor' === $source ) {
			$source = 'css';
		}

		if ( ! is_string( $taxonomy ) || ! taxonomy_exists( $taxonomy ) || ! is_string( $meta_key ) ||
			! in_array( $source, array( 'css', 'jetengine', 'media' ), true ) ) {
			return array();
		}

		$meta_key = trim( $meta_key );
		if ( '' === $meta_key ) {
			return array();
		}

		$term_ids = array();
		foreach ( $options as $option ) {
			// In 3.8.7 both ID and slug URL modes use the term ID as the input value.
			// Grouped options carry WP_Term objects instead of flat option arrays.
			$term_id = $option instanceof WP_Term ? $option->term_id : null;
			if ( is_array( $option ) ) {
				$term_id = $option['value'] ?? null;
			}
			if ( $this->is_positive_id( $term_id ) ) {
				$term_ids[] = (int) $term_id;
			}
		}
		if ( ! $term_ids ) {
			return array();
		}

		$terms = get_terms( array(
			'taxonomy'   => $taxonomy,
			'include'    => array_unique( $term_ids ),
			'hide_empty' => false,
		) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return array();
		}

		update_termmeta_cache( wp_list_pluck( $terms, 'term_id' ) );
		$icons = array();
		foreach ( $terms as $term ) {
			$value = get_term_meta( $term->term_id, $meta_key, true );
			$icon = $this->prepare_icon( $source, $value, $editor_styles );
			if ( $icon ) {
				$icons[ $term->term_id ] = $icon;
			}
		}

		return $icons;
	}

	private function is_positive_id( $value ): bool {
		return ( is_int( $value ) || is_string( $value ) ) && 1 === preg_match( '/^[1-9][0-9]*$/D', (string) $value );
	}

	private function prepare_icon( string $source, $value, ?array &$editor_styles ): ?array {
		if ( 'media' === $source ) {
			if ( ! $this->is_positive_id( $value ) ) {
				return null;
			}

			$attachment_id = (int) $value;
			if ( 'attachment' !== get_post_type( $attachment_id ) || ! wp_attachment_is_image( $attachment_id ) ) {
				return null;
			}

			$url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' ) ?: wp_get_attachment_url( $attachment_id );
			$url = $url ? esc_url_raw( $url, array( 'http', 'https' ) ) : '';
			return $url ? array( 'url' => $url ) : null;
		}

		if ( ! is_string( $value ) ) {
			return null;
		}
		$classes = preg_split( '/\s+/', trim( $value ), -1, PREG_SPLIT_NO_EMPTY );
		$classes = array_values( array_filter( $classes, static function ( string $class ): bool {
			return $class === sanitize_html_class( $class );
		} ) );
		if ( ! $classes ) {
			return null;
		}

		if ( 'jetengine' === $source ) {
			if ( ! class_exists( Jet_Engine_Icons_Manager::class ) ) {
				return null;
			}

			$icon_type = Jet_Engine_Icons_Manager::find_icon_type( implode( ' ', $classes ) );
			if ( ! $icon_type ) {
				return null;
			}

			Jet_Engine_Icons_Manager::enqueue_icon_assets( $icon_type );
			if ( null !== $editor_styles ) {
				$this->collect_editor_styles( $icon_type, $editor_styles );
			}
		}

		return array( 'classes' => $classes );
	}

	private function collect_editor_styles( string $icon_type, array &$editor_styles ): void {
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
