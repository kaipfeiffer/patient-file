<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
    die;
}

/**
 * Form_Helper
 * 
 * Helper class to render a data table
 * 
 * @author  Kai Pfeiffer
 * @since   0.1.0
 */
class Data_Table_Helper
{
    const LOG_RETRIEVE_DATA = 1;
    const LOG_FLAGS = 0
        // | 1 // LOG_RETRIEVE_DATA
    ;

    protected static function retrieve_data($controller, mixed $query = null, $sort_callback = null)
    {
        $data   = $controller::read($query);

        self::LOG_FLAGS & self::LOG_RETRIEVE_DATA && Logger::log($controller . ': ' . print_r($query, 1));
        self::LOG_FLAGS & self::LOG_RETRIEVE_DATA && Logger::log($controller . ': ' . print_r($data, 1));

        if ($data && !array_is_list($data)) {
            $data = array($data);
        }

        if (!count($data)) {
            printf('<p class="kppf-patient-form-p">%s</p>', apply_filters('kppf-no-data-available', __('No data available', 'patient-file')));
            return;
        }
        $wp_users = array();

        foreach ($data as $index => $row) {
            if (isset($row['creator_id'])) {
                $wp_users[$row['creator_id']] = null;
            }
        }

        $users          = get_users(array('fields' => array('id', 'display_name'), 'include' => array_keys($wp_users)));
        $users_by_key   = array();
        foreach ($users as $row) {
            $users_by_key[$row->ID]   = $row->display_name;
        }

        $data   = apply_filters('kppf-before-display-data-filter', $data);

        if ($sort_callback && is_callable($sort_callback)) {
            usort($data, $sort_callback);
        }

        foreach ($data as $index => $row) {
            if (isset($row['creator_id'])) {
                $row['creator_id']  = $users_by_key[$row['creator_id']];
            }
            $data[$index]       = $row;
        }

        return $data;
    }


    /**
     * 
     */
    static function display_check_list($controller, mixed $query = null, $sort_callback = null)
    {
        $data = static::retrieve_data($controller, $query, $sort_callback);

        if (!$data) {
            return;
        }

        $headings = null;
        $labels = $controller::get_column_labels();
        $labels['created']      = array('type' => 'date', 'label' => __('Date', 'patient-file'));
        // $labels['creator_id']   = array('type' => 'text', 'label' => __('User', 'patient-file'));

        foreach ($data as $index => $row) {
            // $data[$index] = array_intersect_key($row, $labels);
            if (!$headings) {
                $headings = array();
                foreach (array_keys($data[$index]) as $key) {
                    if (isset($labels[$key])) {
                        $headings[] = $labels[$key]['label'];
                    }
                }
            }
        }

        $input_types = $controller::get_input_types();
        $action = strtolower(str_replace('_Controller', '', str_replace(__NAMESPACE__ . '\\', '', $controller)));

        include(Settings::PLUGIN_DIR_PATH . implode(DIRECTORY_SEPARATOR, array('templates', 'parts', 'data-form-table.php')));
    }


    /**
     * 
     */
    static function display($controller, mixed $query = null, $sort_callback = null)
    {
        $data = static::retrieve_data($controller, $query, $sort_callback);

        if (!$data) {
            return;
        }

        $headings = null;
        $labels = $controller::get_column_labels();
        $labels['created']      = array('type' => 'date', 'label' => __('Date', 'patient-file'));
        $labels['creator_id']   = array('type' => 'text', 'label' => __('User', 'patient-file'));

        foreach ($data as $index => $row) {
            $data[$index] = array_intersect_key($row, $labels);
            if (!$headings) {
                $headings = array();
                foreach (array_keys($data[$index]) as $key) {
                    $headings[] = $labels[$key]['label'];
                }
            }
        }

        $display_data = array($headings);
        foreach ($data as $index => $row) {
            $display_data[]     = array_values($row);
        }

        include(Settings::PLUGIN_DIR_PATH . implode(DIRECTORY_SEPARATOR, array('templates', 'parts', 'data-table.php')));
    }
}
