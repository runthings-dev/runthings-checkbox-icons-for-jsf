<?php

namespace Runthings\CheckboxIconsForJsf;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/Frontend.php';

final class Plugin {
	public function __construct() {
		$settings = new Settings();
		$frontend = new Frontend();

		add_filter( 'jet-smart-filters/admin/filter-settings-data', array( $settings, 'add_settings' ) );
		add_action( 'jet-smart-filters/filters/before-render', array( $frontend, 'print_icon_data' ), 10, 2 );
	}
}
