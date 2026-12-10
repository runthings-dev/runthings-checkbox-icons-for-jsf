# FilterGlyph - Checkbox Icons for JetSmartFilters

Adds decorative term icons to taxonomy checkbox filters in JetSmartFilters.

## Description

Checkbox Icons for JetSmartFilters adds decorative icons alongside the labels in taxonomy checkbox filters. Use them to help visitors scan a list of product categories, amenities, or other options at a glance. For example, a holiday rental site could show a paw icon next to “Pet friendly” and a Wi-Fi icon next to “Wi-Fi”.

Enable icons under **Option Icons** when editing a Checkboxes filter that uses the Taxonomies data source. Choose the icon source and field key for that filter, then set the icon on each taxonomy term. In Elementor, open **Style > Term Icons** on the Checkboxes Filter widget to adjust the layout, icon size, and spacing for different screen sizes.

### Features

- Add icons to taxonomy checkbox options using the JetEngine Icon Picker, CSS classes, or WordPress Media Library images.
- Enable icons and choose the source separately for each JetSmartFilters checkbox filter.
- Drag the checkbox, icon, and label into order in Elementor, with the option to align the icon or checkbox at the end of the row.
- Reserve space for missing icons to keep labels aligned.
- Register custom icon sources using the `runthings_jsf_checkbox_icon_sources` WordPress filter hook.

## Installation

1. Install and activate Elementor, JetSmartFilters, and this add-on. JetEngine is optional and is only required if you use the JetEngine Icon Picker source.
2. Edit a Checkboxes list that uses the Taxonomies data source in Smart Filters.
3. Under Filter Settings, find Option Icons. Turn on Enable option icons and set the icon source and icon field key. For built-in sources, the field key is the term meta key.
4. Assign icons to your terms through the existing term metadata field.

## Frequently Asked Questions

### What should the term metadata contain?

- JetEngine Icon Picker: the value saved by a JetEngine Icon Picker field on the term. The add-on uses JetEngine to load the icon library's stylesheet.
- CSS class: one or more space-separated classes defined in your site's CSS.
- Media image: a WordPress image attachment ID. Existing SVG image attachments can also be used.

### How do I set up the term metadata for icons?

Use a plugin that supports custom fields for taxonomy terms. In JetEngine, for example, add the field to your taxonomy, then edit each term to enter its value.

### How do I change the size and spacing?

In Elementor, open the Checkboxes Filter widget and use the controls under Style > Term Icons.

If you prefer to use CSS, set `--runthings-jsf-checkbox-icon-size` and `--runthings-jsf-checkbox-icon-gap` on the filter or one of its ancestors. The default size is `1.25em` and the default gap is `0.5rem`.

### How do I change the order of the checkbox, label and term icon?

In Style > Term Icons, add, remove or drag the row components into order. Set Label width to Fill remaining space to push later components to the edge of the row. On the Term Icon component, Reserve icon space keeps items aligned when only some terms have icons.

### How do I register a custom icon source?

Use the `runthings_jsf_checkbox_icon_sources` WordPress filter. The [developer documentation](DEVELOPERS.md#register-a-custom-icon-source) explains the callback arguments and return values and includes a PHP example.

### I have a feature idea / I've found a bug

You can suggest a feature, report a bug, or contribute to the project through the [GitHub repository](https://github.com/runthings-dev/runthings-checkbox-icons-for-jsf).

## Screenshots

1. Checkbox filters using standard font icons, custom font icons, and CSS classes.

   ![Checkbox filters using standard font icons, custom font icons, and CSS classes.](https://raw.githubusercontent.com/runthings-dev/runthings-checkbox-icons-for-jsf/master/.wordpress-org/screenshot-1.png)

2. A checkbox filter using media images alongside two custom layouts that move the icon or checkbox to the end of the row.

   ![A checkbox filter using media images alongside two custom layouts that move the icon or checkbox to the end of the row.](https://raw.githubusercontent.com/runthings-dev/runthings-checkbox-icons-for-jsf/master/.wordpress-org/screenshot-2.png)

3. Elementor’s Term Icons controls for arranging row components, reserving icon space, setting label width, and adjusting icon size and spacing.

   ![Elementor’s Term Icons controls for arranging row components, reserving icon space, setting label width, and adjusting icon size and spacing.](https://raw.githubusercontent.com/runthings-dev/runthings-checkbox-icons-for-jsf/master/.wordpress-org/screenshot-3.png)

4. JetSmartFilters’ Option Icons admin settings with Media image selected and a term meta field key entered.

   ![JetSmartFilters’ Option Icons admin settings with Media image selected and a term meta field key entered.](https://raw.githubusercontent.com/runthings-dev/runthings-checkbox-icons-for-jsf/master/.wordpress-org/screenshot-4.png)

## Changelog

### v1.0.1 - 10th December 2026

- Renamed the plugin to FilterGlyph - Checkbox Icons for JetSmartFilters.
- Clarified in the installation instructions that Elementor is required.

### v1.0.0 - 8th December 2026

- Initial release.

## Additional Notes

Built by Matthew Harris of runthings.dev, copyright 2026.

Visit [runthings.dev](https://runthings.dev/) for more WordPress plugins and resources.

See the [Checkbox Icons for JetSmartFilters plugin page](https://runthings.dev/wordpress-plugins/checkbox-icons-for-jetsmartfilters/).

## License

This program is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program; if not, see [http://www.gnu.org/licenses/gpl-3.0.html](http://www.gnu.org/licenses/gpl-3.0.html).
