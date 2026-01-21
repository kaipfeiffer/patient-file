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
class Cares_Model extends Model_Abstract
{

    /**
     * $columns
     * associative array with column names and their prepare-placeholders
     * 
     * @var array
     */
    protected static $columns = array(
        'id'                => '%d',
        'patient_id'        => '%d',
        'prescription_id'   => '%d',
        'amount'            => '%f',
        'unit'              => '%s',
        'creator_id'        => '%d',
        'updater_id'        => '%d',
        'notice'            => '%s',
    );



    /**
     * $table_name
     * 
     * the name of the table without wp-prefix
     * 
     * @var string
     */
    protected static $table_name = 'cares';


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
            'amount'            => __('Amount', 'patient-file'),
            'unit'              => __('Unit', 'patient-file'),
            'notice'            => __('Notice', 'patient-file'),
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
            'patient_id'        => 'hidden',
            'amount'            => 'decimal',
            'unit'              => 'text',
            'notice'            => 'textarea',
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
            amount decimal(10,2) NULL,
            prescription_id bigint(20) UNSIGNED NULL,
            unit varchar(10) NOT NULL DEFAULT 'g',
            notice varchar(16000) NULL,
            creator_id bigint(20) UNSIGNED NOT NULL,
            updater_id bigint(20) UNSIGNED NULL,
            ctag bigint(20) UNSIGNED NULL,
            created timestamp NOT NULL DEFAULT current_timestamp(),
            updated timestamp NULL ON UPDATE current_timestamp(),
            PRIMARY KEY id (id),
            KEY patient_id (patient_id,created),
            KEY creator_id (creator_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
