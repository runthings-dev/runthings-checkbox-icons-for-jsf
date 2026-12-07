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

Use the `runthings_jsf_checkbox_icon_sources` WordPress filter. The [developer documentation on GitHub](https://github.com/runthings-dev/runthings-checkbox-icons-for-jsf/blob/master/DEVELOPERS.md#register-a-custom-icon-source) explains the callback arguments and return values and includes a PHP example.

== Screenshots ==

1. Checkbox filters using standard font icons, custom font icons, and CSS classes.
2. A checkbox filter using media images alongside two custom layouts that move the icon or checkbox to the end of the row.
3. Elementor’s Term Icons controls for arranging row components, reserving icon space, setting label width, and adjusting icon size and spacing.
4. JetSmartFilters’ Option Icons admin settings with Media image selected and a term meta field key entered.

== Changelog ==

= 0.1.0 =

* Initial version.
