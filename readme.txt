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

Checkbox Icons for JetSmartFilters reads icons from term metadata and displays them before the option label. Configure each Checkboxes list with a Taxonomies data source independently.

== Installation ==

1. Install and activate JetSmartFilters and this add-on.
2. Edit a Checkboxes list that uses the Taxonomies data source in Smart Filters.
3. Under Filter Settings, find Option Icons. Turn on Enable option icons and set the icon source and term meta key.
4. Assign icons to your terms through the existing term metadata field.

== Frequently Asked Questions ==

= What should the term metadata contain? =

* JetEngine Icon Picker: the value saved by a JetEngine Icon Picker field on the term. The add-on uses JetEngine to load the icon library's stylesheet.
* CSS class: one or more space-separated classes defined in your site's CSS.
* Media image: a WordPress image attachment ID. Existing SVG image attachments can also be used.

= How do I set up the term metadata? =

One way to do this is to use JetEngine to add meta fields to your Taxonomies.

= How do I change the size and spacing? =

In Elementor, open the Checkboxes Filter widget and go to Style > Term Icons.

Set the CSS custom properties `--runthings-jsf-checkbox-icon-size` and `--runthings-jsf-checkbox-icon-gap` on the filter or one of its ancestors. The defaults are `1.25em` and `0.5rem`.

= How do I change the order of the checkbox, label and term icon? =

In Style > Term Icons, add, remove or drag the row components into order. Set Label width to Fill remaining space to push later components to the edge of the row. On the Term Icon component, Reserve icon space keeps items aligned when only some terms have icons.

== Changelog ==

= 0.1.0 =

* Initial version.
