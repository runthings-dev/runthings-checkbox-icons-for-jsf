<?php

namespace Runthings\CheckboxIconsForJsf;

use Elementor\Plugin as Elementor_Plugin;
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
		$field_key = get_post_meta( $filter_id, Settings::META_KEY, true );
		$source = get_post_meta( $filter_id, Settings::SOURCE, true ) ?: 'css';
		if ( ! is_string( $taxonomy ) || ! taxonomy_exists( $taxonomy ) || ! is_string( $field_key ) ||
			! is_string( $source ) ) {
			return array();
		}

		$sources = IconSources::get_sources( $editor_styles );
		if ( 'elementor' === $source && ! isset( $sources[ $source ] ) ) {
			$source = 'css';
		}
		if ( ! isset( $sources[ $source ] ) ) {
			return array();
		}

		$callback = $sources[ $source ]['callback'];
		$field_key = trim( $field_key );
		$term_ids = array();
		foreach ( $options as $option ) {
			// In 3.8.7 both ID and slug URL modes use the term ID as the input value.
			// Grouped options carry WP_Term objects instead of flat option arrays.
			$term_id = $option instanceof WP_Term ? $option->term_id : null;
			if ( is_array( $option ) ) {
				$term_id = $option['value'] ?? null;
			}
			if ( ( is_int( $term_id ) || is_string( $term_id ) ) && 1 === preg_match( '/^[1-9][0-9]*$/D', (string) $term_id ) ) {
				$term_ids[] = (int) $term_id;
			}
		}
		if ( ! $term_ids ) {
			return array();
		}

		$terms = get_terms( array(
			'taxonomy'               => $taxonomy,
			'include'                => array_unique( $term_ids ),
			'hide_empty'             => false,
			'update_term_meta_cache' => true,
		) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return array();
		}

		$icons = array();
		foreach ( $terms as $term ) {
			$icon = IconSources::prepare_icon( $callback( $term, $field_key, $filter_id ) );
			if ( $icon ) {
				$icons[ $term->term_id ] = $icon;
			}
		}

		return $icons;
	}
}
