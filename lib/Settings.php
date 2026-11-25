<?php

namespace Runthings\CheckboxIconsForJsf;

defined( 'ABSPATH' ) || exit;

final class Settings {
	public const ENABLED = '_runthings_jsf_checkbox_icons_enabled';
	public const SOURCE = '_runthings_jsf_checkbox_icons_source';
	public const META_KEY = '_runthings_jsf_checkbox_icons_meta_key';
	public const PLACEMENT = '_runthings_jsf_checkbox_icons_placement';

	public function add_settings( array $schema ): array {
		if ( ! isset( $schema['settings_block']['settings'] ) ) {
			return $schema;
		}

		$checkbox_conditions = array(
			'_filter_type' => 'checkboxes',
			'_data_source' => 'taxonomies',
		);
		$enabled_conditions = array_merge( $checkbox_conditions, array( self::ENABLED => true ) );

		// JetSmartFilters evaluates visibility conditions within each settings block.
		$schema['settings_block']['settings'] += array(
			'_runthings_jsf_checkbox_icons_heading' => array(
				'type'       => 'html',
				'fullwidth'  => true,
				'html'       => '<h3>' . esc_html__( 'Option Icons', 'runthings-checkbox-icons-for-jsf' ) . '</h3>',
				'conditions' => $checkbox_conditions,
			),
			self::ENABLED => array(
				'type'       => 'switcher',
				'title'      => __( 'Enable option icons', 'runthings-checkbox-icons-for-jsf' ),
				'value'      => false,
				'conditions' => $checkbox_conditions,
			),
			self::SOURCE => array(
				'type'       => 'select',
				'title'      => __( 'Icon source', 'runthings-checkbox-icons-for-jsf' ),
				'value'      => 'css',
				'options'    => array(
					'elementor' => __( 'Elementor custom icon font', 'runthings-checkbox-icons-for-jsf' ),
					'jetengine' => __( 'JetEngine Icon Picker', 'runthings-checkbox-icons-for-jsf' ),
					'css'       => __( 'CSS class', 'runthings-checkbox-icons-for-jsf' ),
					'media'     => __( 'Media image', 'runthings-checkbox-icons-for-jsf' ),
				),
				'conditions' => $enabled_conditions,
			),
			self::META_KEY => array(
				'type'        => 'text',
				'title'       => __( 'Term meta key', 'runthings-checkbox-icons-for-jsf' ),
				'description' => __( 'Enter the field key that stores the icon on each term.', 'runthings-checkbox-icons-for-jsf' ),
				'conditions'  => $enabled_conditions,
			),
			self::PLACEMENT => array(
				'type'       => 'select',
				'title'      => __( 'Icon placement', 'runthings-checkbox-icons-for-jsf' ),
				'value'      => 'start',
				'options'    => array(
					'start' => __( 'Start', 'runthings-checkbox-icons-for-jsf' ),
					'end'   => __( 'End', 'runthings-checkbox-icons-for-jsf' ),
				),
				'conditions' => $enabled_conditions,
			),
		);

		return $schema;
	}
}
