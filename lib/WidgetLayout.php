<?php

namespace Runthings\CheckboxIconsForJsf;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

final class WidgetLayout {
	private const COMPONENTS = 'runthings_jsf_row_components';
	private const DEFAULT_COMPONENTS = array( 'checkbox', 'icon', 'label' );

	public function add_controls( Widget_Base $widget ): void {
		$widget->start_controls_section(
			'runthings_jsf_row_layout',
			array(
				'label' => __( 'Term Icons', 'runthings-checkbox-icons-for-jsf' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$components = array(
			'checkbox' => __( 'Checkbox', 'runthings-checkbox-icons-for-jsf' ),
			'icon'     => __( 'Term Icon', 'runthings-checkbox-icons-for-jsf' ),
			'label'    => __( 'Label', 'runthings-checkbox-icons-for-jsf' ),
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'component',
			array(
				'label'   => __( 'Component', 'runthings-checkbox-icons-for-jsf' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $components,
				'default' => 'label',
			)
		);
		$repeater->add_control(
			'label_width',
			array(
				'label'     => __( 'Label width', 'runthings-checkbox-icons-for-jsf' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'inline' => __( 'Inline', 'runthings-checkbox-icons-for-jsf' ),
					'fill'   => __( 'Fill remaining space', 'runthings-checkbox-icons-for-jsf' ),
				),
				'default'   => 'inline',
				'condition' => array( 'component' => 'label' ),
			)
		);
		$repeater->add_control(
			'reserve_icon_space',
			array(
				'label'       => __( 'Reserve icon space', 'runthings-checkbox-icons-for-jsf' ),
				'description' => __( 'Keep an empty slot for terms without an icon.', 'runthings-checkbox-icons-for-jsf' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'condition'   => array( 'component' => 'icon' ),
			)
		);

		$widget->add_control(
			self::COMPONENTS,
			array(
				'label'        => __( 'Row components', 'runthings-checkbox-icons-for-jsf' ),
				'description'  => __( 'Drag to reorder the components for taxonomy filters with option icons enabled. Use each component once. The Show Checkbox setting also controls checkbox visibility.', 'runthings-checkbox-icons-for-jsf' ),
				'type'         => Controls_Manager::REPEATER,
				'fields'       => $repeater->get_controls(),
				'title_field'  => '<# const titles = ' . wp_json_encode( $components ) . '; #>{{ titles[component] }}',
				'default'      => array(
					array( 'component' => 'checkbox' ),
					array( 'component' => 'icon', 'reserve_icon_space' => 'yes' ),
					array( 'component' => 'label', 'label_width' => 'inline' ),
				),
				'min_items'    => 1,
				'max_items'    => count( $components ),
				'item_actions' => array(
					'add'       => true,
					'duplicate' => false,
					'remove'    => true,
					'sort'      => true,
				),
				'render_type'  => 'template',
			)
		);

		$widget->add_responsive_control(
			'runthings_jsf_icon_size',
			array(
				'label'      => __( 'Term icon size', 'runthings-checkbox-icons-for-jsf' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--runthings-jsf-checkbox-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$widget->add_responsive_control(
			'runthings_jsf_icon_gap',
			array(
				'label'      => __( 'Term icon spacing', 'runthings-checkbox-icons-for-jsf' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}}' => '--runthings-jsf-checkbox-icon-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$widget->end_controls_section();
	}

	public function add_layout_data( string $content, Widget_Base $widget ): string {
		if ( 'jet-smart-filters-checkboxes' !== $widget->get_name() ) {
			return $content;
		}

		$components = array();
		$fill_label = false;
		$reserve_icon_space = false;

		foreach ( (array) $widget->get_settings( self::COMPONENTS ) as $item ) {
			$component = $item['component'] ?? '';
			if ( ! in_array( $component, self::DEFAULT_COMPONENTS, true ) || in_array( $component, $components, true ) ) {
				continue;
			}

			$components[] = $component;
			if ( 'label' === $component ) {
				$fill_label = 'fill' === ( $item['label_width'] ?? '' );
			}
			if ( 'icon' === $component ) {
				$reserve_icon_space = 'yes' === ( $item['reserve_icon_space'] ?? 'yes' );
			}
		}

		if ( ! $components ) {
			$components = self::DEFAULT_COMPONENTS;
			$reserve_icon_space = true;
		}

		$layout = wp_json_encode( array(
			'components'       => $components,
			'fillLabel'        => $fill_label,
			'reserveIconSpace' => $reserve_icon_space,
		) );

		return '<template data-runthings-checkbox-layout="' . esc_attr( $layout ) . '"></template>' . $content;
	}
}
