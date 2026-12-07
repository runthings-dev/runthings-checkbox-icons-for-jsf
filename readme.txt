=== Checkbox Icons for JetSmartFilters ===
Contributors: runthingsdev
Tags: jetsmartfilters, checkbox, taxonomy, icons
Requires at least: 6.6
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Adds decorative term icons to taxonomy checkbox filters in JetSmartFilters.

== Description ==

Checkbox Icons for JetSmartFilters displays decorative icons alongside taxonomy checkbox options. Configure the icon source and field key for each Checkboxes filter.

== Installation ==

1. Install and activate JetSmartFilters and this add-on.
2. Edit a Checkboxes list that uses the Taxonomies data source in Smart Filters.
3. Under Filter Settings, find Option Icons. Turn on Enable option icons and set the icon source and icon field key. For built-in sources, the field key is the term meta key.
4. Assign icons to your terms through the existing term metadata field.

== Frequently Asked Questions ==

= What should the term metadata contain? =

* JetEngine Icon Picker: the value saved by a JetEngine Icon Picker field on the term. The add-on uses JetEngine to load the icon library's stylesheet.
* CSS class: one or more space-separated classes defined in your site's CSS.
* Media image: a WordPress image attachment ID. Existing SVG image attachments can also be used.

= How do I set up the term metadata for icons? =

Use a plugin that supports custom fields for taxonomy terms. In JetEngine, for example, add the field to your taxonomy, then edit each term to enter its value.

= How do I change the size and spacing? =

In Elementor, open the Checkboxes Filter widget and use the controls under Style > Term Icons.

If you prefer to use CSS, set `--runthings-jsf-checkbox-icon-size` and `--runthings-jsf-checkbox-icon-gap` on the filter or one of its ancestors. The default size is `1.25em` and the default gap is `0.5rem`.

= How do I change the order of the checkbox, label and term icon? =

In Style > Term Icons, add, remove or drag the row components into order. Set Label width to Fill remaining space to push later components to the edge of the row. On the Term Icon component, Reserve icon space keeps items aligned when only some terms have icons.

= How do I register a custom icon source? =

Add a source via the `runthings_jsf_checkbox_icon_sources` WordPress filter in your plugin. Use a unique source ID made up of lowercase letters, digits, underscores or hyphens. The label appears in the Icon source dropdown. The callback runs for each term and receives the `WP_Term`, the configured Icon field key (an empty string if left blank), and the JetSmartFilters filter ID.

The example reads a map of term IDs to attachment IDs from a WordPress option. The field key identifies which map to use.

    add_filter( 'runthings_jsf_checkbox_icon_sources', static function ( array $sources ): array {
        $sources['my_plugin_icon_map'] = array(
            'label'    => 'My icon map',
            'callback' => static function ( WP_Term $term, string $field_key, int $filter_id ): ?array {
                $icons = get_option( 'my_plugin_icons_' . $field_key, array() );
                if ( empty( $icons[ $term->term_id ] ) ) {
                    return null;
                }

                return array( 'attachment_id' => $icons[ $term->term_id ] );
            },
        );

        return $sources;
    } );

Return exactly one of the following.

* `array( 'attachment_id' => 123 )` for a WordPress image attachment ID.
* `array( 'url' => 'https://example.com/icon.png' )` for an absolute HTTP or HTTPS image URL.
* `array( 'classes' => 'my-icon my-icon-leaf' )` for space-separated CSS classes. Load the stylesheet that defines the classes on the pages that use them.
* `null` for a term without an icon.

== Screenshots ==

1. Checkbox filters using standard font icons, custom font icons, and CSS classes.
2. A checkbox filter using media images alongside two custom layouts that move the icon or checkbox to the end of the row.
3. Elementor’s Term Icons controls for arranging row components, reserving icon space, setting label width, and adjusting icon size and spacing.
4. JetSmartFilters’ Option Icons admin settings with Media image selected and a term meta field key entered.

== Changelog ==

= 0.1.0 =

* Initial version.
