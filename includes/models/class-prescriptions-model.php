<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
    die;
}

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @author  Kai Pfeiffer <kp@loworx.com>
 * 
 * @since   0.1.0
 */
class Prescriptions_Model extends Model_Abstract
{

    /**
     * $columns
     * associative array with column names and their prepare-placeholders
     * 
     * @var array
     */
    protected static $columns = array(
        'id'            => '%d',
        'patient_id'    => '%d',
        'creator_id'    => '%d',
        'updater_id'    => '%d',
        'healthcare_id' => '%d',
        'frequency'     => '%d',
        'daily_repeats' => '%d',
        'notice'        => '%s',
        'start'         => '%s',
        'until'         => '%s',
    );


    /**
     * $table_name
     * 
     * the name of the table without wp-prefix
     * 
     * @var string
     */
    protected static $table_name = 'prescription';


    /**
     * get_labels
     * 
     * returns associative array with column names and their labels
     * 
     * @return array
     * @since 0.1.0
     */
    static function get_labels():array
    {
        return array(
            'healthcare_id' => __('Therapy', 'patient-file'),
            'frequency'     => __('Interval', 'patient-file'),
            'daily_repeats' => __('Daily Repeats', 'patient-file'),
            'notice'        => __('Notice', 'patient-file'),
            'start'         => __('Start', 'patient-file'),
            'until'         => __('Until', 'patient-file'),
        );
    }


    /**
     * get_input_types
     * 
     * returns associative array with column names and their input types
     * 
     * @return array
     * @since 0.1.0
     */
    static function get_input_types():array
    {
        return array(
            'patient_id'    => 'hidden',
            'healthcare_id' => 'wp_select',
            'frequency'     => 'number',
            'daily_repeats' => 'number',
            'start'         => 'date-input',
            'until'         => 'date-input',
            'notice'        => 'textarea',
        );
    }


    /**
     *  db_delta
     * 
     * creates the table
     */
    static function db_delta()
    {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $table_name = static::get_table_name();

        $sql = "CREATE TABLE $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            patient_id bigint(20) UNSIGNED NOT NULL,
            creator_id bigint(20) UNSIGNED NOT NULL,
            updater_id bigint(20) UNSIGNED NULL,
            healthcare_id bigint(20) UNSIGNED NOT NULL,
            frequency tinyint(3) UNSIGNED NULL,
            daily_repeats tinyint(3) UNSIGNED NULL,
            notice varchar(1000) NULL,
            start timestamp NULL,
            until timestamp NULL,
            ctag bigint(20) UNSIGNED NULL,
            created timestamp NOT NULL DEFAULT current_timestamp(),
            updated timestamp NULL ON UPDATE current_timestamp(),
            PRIMARY KEY  (id),
            KEY patient_id (patient_id,created),
            KEY healthcare_id (healthcare_id),
            KEY creator_id (creator_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
