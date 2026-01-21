<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
    die;
}

/**
 * Form_Helper
 * 
 * Helper class to render forms
 * 
 * @param string $title Title of the form
 * @param array $columns Associative array with column names and their prepare-placeholders
 * @param array $labels Associative array with column names and their labels
 * @param array $types Associative array with column names and their input types
 * @param string $action The action URL for the form submission
 * @param string|null $prefix Optional prefix for form field names
 * @author  Kai Pfeiffer
 * @since   0.1.0
 */
class Form_Helper
{
    static function render_form(string $title, array $columns, array $labels, array $types, string $action, ?string $prefix = 'item')
    {
        include(Settings::PLUGIN_DIR_PATH . implode(DIRECTORY_SEPARATOR, array('templates', 'parts', 'form.php')));
    }
}
