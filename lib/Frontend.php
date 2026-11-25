<?php

namespace Runthings\CheckboxIconsForJsf;

use Elementor\Icons_Manager;
use Elementor\Plugin as Elementor;
use Jet_Engine_Icons_Manager;
use Jet_Smart_Filters_Filter_Instance;
use WP_Term;

defined( 'ABSPATH' ) || exit;

final class Frontend {
	private ?array $libraries = null;

	public function print_icon_data( array $args, Jet_Smart_Filters_Filter_Instance $filter ): void {
		if ( 'checkboxes' !== $filter->type->get_id() || empty( $args['options'] ) ) {
			return;
		}

		$filter_id = $filter->get_filter_id();
		if ( 'taxonomies' !== get_post_meta( $filter_id, '_data_source', true ) ||
			! filter_var( get_post_meta( $filter_id, Settings::ENABLED, true ), FILTER_VALIDATE_BOOLEAN ) ) {
			return;
		}

		$taxonomy = get_post_meta( $filter_id, '_source_taxonomy', true );
		$meta_key = get_post_meta( $filter_id, Settings::META_KEY, true );
		$source = get_post_meta( $filter_id, Settings::SOURCE, true ) ?: 'css';
		if ( ! is_string( $taxonomy ) || ! taxonomy_exists( $taxonomy ) || ! is_string( $meta_key ) ||
			! in_array( $source, array( 'css', 'elementor', 'jetengine', 'media' ), true ) ) {
			return;
		}

		$meta_key = trim( $meta_key );
		if ( '' === $meta_key ) {
			return;
		}

		$term_ids = array();
		foreach ( $args['options'] as $option ) {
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
			return;
		}

		$terms = get_terms( array(
			'taxonomy'   => $taxonomy,
			'include'    => array_unique( $term_ids ),
			'hide_empty' => false,
		) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return;
		}

		update_termmeta_cache( wp_list_pluck( $terms, 'term_id' ) );
		$icons = array();
		foreach ( $terms as $term ) {
			$value = get_term_meta( $term->term_id, $meta_key, true );
			$icon = $this->prepare_icon( $source, $value );
			if ( $icon ) {
				$icons[ $term->term_id ] = $icon;
			}
		}
		if ( ! $icons ) {
			return;
		}

		$data = wp_json_encode( array(
			'placement' => 'end' === get_post_meta( $filter_id, Settings::PLACEMENT, true ) ? 'end' : 'start',
			'icons'     => $icons,
		) );
		if ( false === $data ) {
			return;
		}

		$assets = plugin_dir_url( PLUGIN_FILE ) . 'assets/';
		wp_enqueue_style( HANDLE, $assets . 'checkbox-icons.css', array(), VERSION );
		wp_enqueue_script( HANDLE, $assets . 'checkbox-icons.js', array(), VERSION, true );

		printf(
			'<template data-runthings-checkbox-icons="%1$s" data-icons="%2$s"></template>',
			esc_attr( $filter_id ),
			esc_attr( $data )
		);
	}

	private function is_positive_id( $value ): bool {
		return ( is_int( $value ) || is_string( $value ) ) && 1 === preg_match( '/^[1-9][0-9]*$/D', (string) $value );
	}

	private function prepare_icon( string $source, $value ): ?array {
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
		if ( ! $classes || ( 'elementor' === $source && ! $this->enqueue_icon_font( $classes ) ) ) {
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
		}

		return array( 'classes' => $classes );
	}

	private function enqueue_icon_font( array $classes ): bool {
		if ( ! class_exists( Icons_Manager::class ) ) {
			return false;
		}

		$this->libraries ??= Icons_Manager::get_icon_manager_tabs_config();
		$handle = '';
		$longest_prefix = 0;
		foreach ( $this->libraries as $library ) {
			if ( empty( $library['custom_icon_post_id'] ) || empty( $library['prefix'] ) || empty( $library['name'] ) ) {
				continue;
			}

			$prefix = $library['prefix'];
			$prefix_length = strlen( $prefix );
			if ( $prefix_length <= $longest_prefix ) {
				continue;
			}

			foreach ( $classes as $class ) {
				if ( str_starts_with( $class, $prefix ) && strlen( $class ) > $prefix_length ) {
					$handle = 'elementor-icons-' . $library['name'];
					$longest_prefix = $prefix_length;
					break;
				}
			}
		}

		if ( '' === $handle ) {
			return false;
		}
		if ( ! wp_style_is( $handle, 'registered' ) && isset( Elementor::$instance->icons_manager ) ) {
			Elementor::$instance->icons_manager->register_styles();
		}

		if ( ! wp_style_is( $handle, 'registered' ) ) {
			return false;
		}

		wp_enqueue_style( $handle );
		return true;
	}
}
