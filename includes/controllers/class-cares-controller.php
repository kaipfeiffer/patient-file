<?php

namespace KaiPfeiffer\PatientFile;

if (!defined('WPINC')) {
    die;
}


/**
 * controller for executed care work
 *
 * @author  Kai Pfeiffer <kp@loworx.com>
 * @package patient-file
 * @since   0.1.0
 */

class Cares_Controller extends Controller_Abstract
{
    /**
     * AJAX_METHODS 
     * 
     * list of permitted functions, that can be called via Ajax
     * all requests to functions that ar not listed here are blocked
     */
    const AJAX_METHODS  = array('get');
    

    /** 
     * NONCE 
     * 
     * string to create an unique nonce
     */
    const NONCE = 'kppf_cares_controller_nonce';


    /**
     * $model_class
     * 
     * The model class must be declarated in each class
     * 
     * @var string
     */
    static protected $model_class = null;


    /**
     * read
     * 
     * Read-Request
     * 
     * @param   integer  $id
     * @param   integer  $page
     * @return  array    result für json
     * @since    0.1.0
     */
    public static function read($id = null, $page = null, $per_page = null)
    {
        $rows = parent::read($id, $page, $per_page);
        foreach($rows as $index => $row){
            $rows[$index]['created'] = date_i18n(get_option('date_format'), strtotime($row['care_date']));
        }
        return ($rows);
    }
}
