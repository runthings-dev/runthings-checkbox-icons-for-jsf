<?php

namespace Runthings\CheckboxIconsForJsf;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/IconSources.php';
require_once __DIR__ . '/Frontend.php';
require_once __DIR__ . '/WidgetLayout.php';

final class Plugin {
	public function __construct() {
		$settings = new Settings();
		$frontend = new Frontend();
		$widget_layout = new WidgetLayout();

		add_filter( 'jet-smart-filters/admin/filter-settings-data', array( $settings, 'add_settings' ) );
		add_action( 'jet-smart-filters/filters/before-render', array( $frontend, 'print_icon_data' ), 10, 2 );
		add_action( 'elementor/element/jet-smart-filters-checkboxes/section_item_style/after_section_end', array( $widget_layout, 'add_controls' ) );
		add_filter( 'elementor/widget/render_content', array( $widget_layout, 'add_layout_data' ), 10, 2 );
		add_action( 'elementor/preview/enqueue_scripts', array( $frontend, 'enqueue_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), array( $this, 'add_github_action_link' ) );
	}

	public function add_github_action_link( array $links ): array {
		$links[] = sprintf(
			'<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
			esc_url( 'https://github.com/runthings-dev/runthings-checkbox-icons-for-jsf' ),
			esc_html__( 'GitHub', 'runthings-checkbox-icons-for-jsf' )
		);

		return $links;
	}
}
