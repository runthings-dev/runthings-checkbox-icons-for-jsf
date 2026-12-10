<?php
/**
 * Plugin Name: FilterGlyph - Checkbox Icons for JetSmartFilters
 * Description: Adds decorative term icons to taxonomy checkbox filters in JetSmartFilters.
 * Plugin URI: https://runthings.dev/wordpress-plugins/checkbox-icons-for-jetsmartfilters/
 * Version: 1.0.1
 * Author: runthingsdev
 * Author URI: https://runthings.dev
 * Requires at least: 6.8
 * Requires PHP: 8.1
 * Text Domain: runthings-checkbox-icons-for-jsf
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

namespace Runthings\CheckboxIconsForJsf;

if (!defined('WPINC')) {
    die;
}

const VERSION = '1.0.1';
const HANDLE = 'runthings-checkbox-icons-for-jsf';
const PLUGIN_NAME = 'FilterGlyph - Checkbox Icons for JetSmartFilters';
const PLUGIN_FILE = __FILE__;

require_once __DIR__ . '/lib/Plugin.php';

new Plugin();
