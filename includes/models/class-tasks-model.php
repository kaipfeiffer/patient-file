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
class Tasks_Model extends Cares_Model
{
    const LOG_READ = 1;

    const LOG_UPDATE = 2;

    const LOG_FLAGS = 0
            // | 1 // LOG_READ
            // | 2 // LOG_UPDATE
    ;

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
    static function get_labels(): array
    {
        return array_merge(
            parent::get_labels(),
            array(
                'task'              =>  __('Task', 'patient-file'),
            )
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
    static function get_input_types(): array
    {
        return array_merge(
            parent::get_input_types(),
            array(
                'prescription_id'   => 'hidden',
                'task'              => 'label',
            )
        );
    }


    /**
     * read
     * 
     * get the row to committed ID
     * 
     * @param integer                   ID of the required row
     * @param bool                      or-operator for where clause
     * @param integer                   page
     * @param integer|null              page_count
     * @return array|object|null|void   the fetched data row
     */
    public static function read($where, $or = false, $page = 0, $page_count = null)
    {
        global $wpdb;

        // Get open prescriptions
        $sql = sprintf(
            'SELECT 
                `patient_id`,
                `prescription_id`,
                `task`,
                `amount`,
                `unit`,
                CONCAT(IF(`scheduled` > 1, CONCAT((`done` + 1), " von ", `scheduled`, " "),""), `notice`) `notice`
            FROM (
                SELECT      
                    "" `patient_id`,
                    `p`.`id` `prescription_id`,
                    `po`.`post_title` `task`,
                    "" `amount`,
                    "" `unit`,
                    `p`.`notice`,
                    DATEDIFF(CURDATE(),CAST(`p`.`start` AS DATE)) `elapsed`
                    , COUNT(`c`.`prescription_id`) `done`
                    , `p`.`daily_repeats` `scheduled`
                FROM 
                    `%1$s` `p`  
                JOIN
                    `%2$s` `po`
                ON
                    `po`.`ID` = `p`.`healthcare_id`
                LEFT JOIN 
                    `%3$s` `c`
                ON
                    `c`.`prescription_id` = `p`.`id`
                AND
                    CAST(`c`.`created` AS DATE) = CURDATE()
                WHERE 
                    CAST(`p`.`start` AS DATE) <= CURDATE()
                AND
                    CAST(`p`.`until` AS DATE) >= CURDATE()
                AND
                    `p`.`patient_id` = %%d
                GROUP BY
                    `p`.`id`
                ) `todos`
            WHERE
                `scheduled` > `done`
            AND 
                0 = MOD(`elapsed`,`scheduled`);',
            $wpdb->prefix . static::$prefix . 'prescription',
            $wpdb->posts,
            static::get_table_name(),
        );

        if (is_int($where)) {
            $where = array($where);
        }

        static::LOG_FLAGS & static::LOG_READ && Logger::log(static::class . $sql);
        static::LOG_FLAGS & static::LOG_READ && Logger::log(static::class . $wpdb->prepare($sql, array_values($where)));

        $result = $wpdb->get_results($wpdb->prepare($sql, array_values($where)), ARRAY_A);

        return $result;
    }
}
