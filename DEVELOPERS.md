# Developer documentation

## Register a custom icon source

Add a source via the `runthings_jsf_checkbox_icon_sources` WordPress filter in your plugin. Use a unique source ID made up of lowercase letters, digits, underscores or hyphens. The label appears in the **Icon source** dropdown.

The callback runs for each term and receives three arguments.

- `$term` (`WP_Term`) is the term to resolve an icon for.
- `$field_key` (`string`) is the configured **Icon field key**. It is an empty string when the field is left blank.
- `$filter_id` (`int`) is the JetSmartFilters filter ID.

Return exactly one of the following.

- `array( 'attachment_id' => 123 )` for a WordPress image attachment ID.
- `array( 'url' => 'https://example.com/icon.png' )` for an absolute HTTP or HTTPS image URL.
- `array( 'classes' => 'my-icon my-icon-leaf' )` for space-separated CSS classes. Load the stylesheet that defines the classes on the pages that use them.
- `null` for a term without an icon.

### Example

The example reads a map of term IDs to attachment IDs from a WordPress option. The field key identifies which map to use.

```php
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
```
