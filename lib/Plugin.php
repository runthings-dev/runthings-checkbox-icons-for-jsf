<?php

namespace Runthings\CheckboxIconsForJsf;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/IconSources.php';
require_once __DIR__ . '/Frontend.php';
require_once __DIR__ . '/WidgetLayout.php';

final class Plugin {
	public function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), array( $this, 'add_github_action_link' ) );
	}

	public function init(): void {
		if ( $this->maybe_add_dependency_notice() ) {
			return;
		}

		$settings = new Settings();
		$frontend = new Frontend();
		$widget_layout = new WidgetLayout();

		add_filter( 'jet-smart-filters/admin/filter-settings-data', array( $settings, 'add_settings' ) );
		add_action( 'jet-smart-filters/filters/before-render', array( $frontend, 'print_icon_data' ), 10, 2 );
		add_action( 'elementor/element/jet-smart-filters-checkboxes/section_item_style/after_section_end', array( $widget_layout, 'add_controls' ) );
		add_filter( 'elementor/widget/render_content', array( $widget_layout, 'add_layout_data' ), 10, 2 );
		add_action( 'elementor/preview/enqueue_scripts', array( $frontend, 'enqueue_assets' ) );
	}

	private function maybe_add_dependency_notice(): bool {
		$missing = array();
		if ( ! did_action( 'elementor/loaded' ) ) {
			$missing[] = 'Elementor';
		}
		if ( ! class_exists( 'Jet_Smart_Filters' ) ) {
			$missing[] = 'JetSmartFilters';
		}

		if ( ! $missing ) {
			return false;
		}

		add_action( 'admin_notices', static function () use ( $missing ): void {
			$message = sprintf(
				/* translators: 1: Plugin name. 2: Comma-separated list of missing plugin names. */
				__( '%1$s requires these plugins to be installed and activated: %2$s.', 'runthings-checkbox-icons-for-jsf' ),
				PLUGIN_NAME,
				implode( ', ', $missing )
			);

			printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html( $message ) );
		} );

		return true;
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
