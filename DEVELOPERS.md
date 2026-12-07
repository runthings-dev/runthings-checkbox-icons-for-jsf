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

### Example with CSS classes

This example gives each checkbox option a circle or square at random when the filter renders. Add the PHP to your plugin or child theme’s `functions.php`.

```php
add_filter( 'runthings_jsf_checkbox_icon_sources', static function ( array $sources ): array {
    $sources['my_random_shapes'] = array(
        'label'    => 'Random shapes',
        'callback' => static function (): array {
            $classes = array( 'jsf-test-circle', 'jsf-test-square' );

            return array( 'classes' => $classes[ array_rand( $classes ) ] );
        },
    );

    return $sources;
} );
```

Add this CSS to your site’s stylesheet to display the shapes.

```css
.jsf-test-circle::before {
    content: "●";
}

.jsf-test-square::before {
    content: "■";
}
```

In your Checkboxes filter, enable option icons and select **Random shapes** as the **Icon source**. Leave **Icon field key** blank.
