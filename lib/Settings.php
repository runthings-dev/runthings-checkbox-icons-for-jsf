<?php

namespace Runthings\CheckboxIconsForJsf;

defined( 'ABSPATH' ) || exit;

final class Settings {
	public const ENABLED = '_runthings_jsf_checkbox_icons_enabled';
	public const SOURCE = '_runthings_jsf_checkbox_icons_source';
	public const META_KEY = '_runthings_jsf_checkbox_icons_meta_key';

	public function add_settings( array $schema ): array {
		if ( ! isset( $schema['settings_block']['settings'] ) ) {
			return $schema;
		}

		$checkbox_conditions = array(
			'_filter_type' => 'checkboxes',
			'_data_source' => 'taxonomies',
		);
		$enabled_conditions = array_merge( $checkbox_conditions, array( self::ENABLED => true ) );
		$source_options = array();
		foreach ( IconSources::get_sources() as $source_id => $source ) {
			$source_options[ $source_id ] = $source['label'];
		}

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
				'options'    => $source_options,
				'conditions' => $enabled_conditions,
			),
			self::META_KEY => array(
				'type'        => 'text',
				'title'       => __( 'Icon field key', 'runthings-checkbox-icons-for-jsf' ),
				'description' => __( 'For built-in sources, enter the term meta key. For a JetEngine field, copy its Name/ID from JetEngine → Taxonomies or JetEngine → Meta Boxes. Custom sources can define how they use this key.', 'runthings-checkbox-icons-for-jsf' ),
				'conditions'  => $enabled_conditions,
			),
		);

		return $schema;
	}
}
