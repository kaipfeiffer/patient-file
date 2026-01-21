<?php

namespace KaiPfeiffer\PatientFile;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * @class Logger_Singleton
 * 
 * @since     0.1.0
 */
class Logger
{




    /**
     * PUBLIC METHODS
     */


    /**
     * log
     * 
     * dummy method
     * 
     * @param string|array
     * @param int
     * 
	 * @since 0.1.0
	 * @static
     */
    public static function log(string|array $message = '', int $error_level = E_USER_NOTICE)
    {
    }


    /**
     * set_logger
     * 
     * dummy method
     * 
     * @param bool
     * @param string|null
     * 
	 * @since 0.1.0
	 * @static
     */
    public static function set_logger(bool $enabled = false, ?string $logfile = null)
    {
    }
}
