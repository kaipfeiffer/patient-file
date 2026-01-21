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

    /*
    *   Variables
    */



    /**
     * enabled
     * 
     * true if the logger should log
     * 
     * @var bool
     */
    protected static $enabled    = false;


    /**
     * logfile
     * 
     * path to the logfile
     * 
     * @var string
     */
    protected static $logfile    = null;


    /**
     * type
     * 
     * set to "3" to log into file
     * 
     * @var int
     */
    protected static $type    = 0;




    /**
     * PUBLIC METHODS
     */


    /**
     * get_backtrace
     * 
     * gets the backtrace of the call
     * 
     * @return string
     * 
	 * @since 0.1.0
	 * @static
     */
    protected static function get_backtrace():string
    {
        $caller = debug_backtrace()[1];

        $caller = 'Caller File->Line: '.$caller['file'] . '->' . $caller['line'] . ':';

        return $caller;
    }


    /**
     * log
     * 
     * logs the message
     * 
     * @param string|array
     * @param int
     * 
	 * @since 0.1.0
	 * @static
     */
    public static function log(string|array $message = '', int $error_level = E_USER_NOTICE)
    {
        if (is_string($message)) {
            $message   = array($message);
        }

        if (WP_DEBUG ?? null) {
            $prefix = static::get_backtrace();
            foreach ($message as $content) {
                trigger_error(
                    $prefix . $content,
                    $error_level
                );
            }
        } elseif (static::$enabled) {
            $prefix = static::get_backtrace();
            error_log(
                $prefix,
                static::$logfile ? 3 : 0,
                static::$logfile
            );
            foreach ($message as $content) {
                error_log(
                    $content,
                    static::$logfile ? 3 : 0,
                    static::$logfile
                );
            }
        }
    }


    /**
     * set_logger
     * 
     * overrides settings
     * 
     * @param bool
     * @param string|null
     * 
	 * @since 0.1.0
	 * @static
     */
    public static function set_logger(bool $enabled = false, ?string $logfile = null)
    {
        static::$enabled = $enabled;
        static::$logfile = $logfile;
    }
}
