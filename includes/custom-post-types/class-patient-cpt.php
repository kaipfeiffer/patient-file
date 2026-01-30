<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
	die;
}

class Patient_Cpt extends CPT_Abstract
{
	/** 
	 * NONCE
	 * 
	 * Der String, mit dem das Nonce für die Bearbeitung der 
	 * Ticker-Texte generiert wird
	 * 
	 * @const string
	 */
	const NONCE = Settings::PLUGIN_PREFIX . 'patient_nonce';

	const CLASSNAME	= __CLASS__;

	const LOG_FLAGS = 0
		// | 1 // LOG_POST_TYPE_TEMPLATE
		// | 2 // LOG_WP_INSERT_POST_DATA
		// | 4 // LOG_WP_AFTER_INSERT_NEW_POST
	;

	/**
	 * This is the name of this object type.
	 *
	 * @var string
	 */
	protected static $object_type = Settings::PLUGIN_PREFIX . 'patient';

	/**
	 * Post type.
	 *
	 * @var string
	 */
	protected static $post_type = Settings::PLUGIN_PREFIX . 'patient';


	/**
	 * Stores plugins data.
	 *
	 * @var array
	 */
	protected static $data = array(
		Settings::PLUGIN_PREFIX . 'name'					=> null,
		Settings::PLUGIN_PREFIX . 'age'					=> null,
		Settings::PLUGIN_PREFIX . 'sex'					=> null,
		Settings::PLUGIN_PREFIX . 'finding_date'			=> null,
		Settings::PLUGIN_PREFIX . 'finding_place'		=> null,
		Settings::PLUGIN_PREFIX . 'finder_name'			=> null,
		Settings::PLUGIN_PREFIX . 'finder_address'		=> null,
		Settings::PLUGIN_PREFIX . 'discharge_date'		=> null,
		Settings::PLUGIN_PREFIX . 'discharge_place'		=> null,
		Settings::PLUGIN_PREFIX . 'recipient'			=> null,
		Settings::PLUGIN_PREFIX . 'recipient_address'	=> null,
		Settings::PLUGIN_PREFIX . 'discharge_condition'	=> null,
		Settings::PLUGIN_PREFIX . 'qr_code_url'			=> null,
	);


	/**
	 * create custom post types
	 *
	 * @param string the value to set
	 *
	 * @since    0.1.0
	 */
	public static function create_custom_post_types() {}


	/**
	 * create meta boxes
	 *
	 * @since    0.1.0
	 */
	public static function get_custom_post_type_definition()
	{
		return array(
			'labels'       => array(
				'name'          => __('Patients', 'patient-file'),
				'singular_name' => __('Patient', 'patient-file'),
				'menu_name'     => __('Patients', 'patient-file'),
				'add_new'       => __('Add New Patient', 'patient-file'),
				'add_new_item'  => __('Add New Patient', 'patient-file'),
				'new_item'      => __('New Patient', 'patient-file'),
				'edit_item'     => __('Edit Patient', 'patient-file'),
				'view_item'     => __('View Patient', 'patient-file'),
				'all_items'     => __('All Patients', 'patient-file'),
			),
			'public'       => true,
			'has_archive'  => true,
			'supports'     => array('thumbnail', 'custom-fields', 'author'),
			'show_in_rest' => true,
			'capabilities' => array(),
			'capability_type' => array(Settings::PLUGIN_PREFIX . 'patient', Settings::PLUGIN_PREFIX . 'patients'),
			'map_meta_cap'    => true,
		);
	}


	/**
	 * create meta boxes
	 *
	 * @since    0.1.0
	 */
	public static function add_meta_boxes()
	{
		add_meta_box(
			'_' . Settings::PLUGIN_PREFIX . 'patient_properties',
			__('Patient data', 'patient-file'),
			array(__CLASS__, 'create_view'),
			self::$post_type,
			'normal',
			'high'
		);
		add_meta_box(
			'_' . Settings::PLUGIN_PREFIX . 'finding_properties',
			__('Finding informationen', 'patient-file'),
			array(__CLASS__, 'create_finding_view'),
			self::$post_type,
			'normal',
			'high'
		);

		add_meta_box(
			'_' . Settings::PLUGIN_PREFIX . 'discharge_properties',
			__('Discharge information', 'patient-file'),
			array(__CLASS__, 'create_discharge_view'),
			self::$post_type,
			'normal',
			'high'
		);
	}


	/**
	 * create_finding_view
	 * 
	 * creates the view for editing CPT
	 *
	 * @param	stdClass
	 * @since	0.1.0
	 */
	public static function create_finding_view($post)
	{
		add_filter(static::$object_type . '_data_details', array(__CLASS__, 'get_finding_data_details'));
		parent::create_view($post);
		remove_filter(static::$object_type . '_data_details', array(__CLASS__, 'get_finding_data_details'));
	}


	/**
	 * create_discharge_view
	 * 
	 * creates the view for editing CPT
	 *
	 * @param	stdClass
	 * @since	0.1.0
	 */
	public static function create_discharge_view($post)
	{
		add_filter(static::$object_type . '_data_details', array(__CLASS__, 'get_discharge_data_details'));
		parent::create_view($post);
		remove_filter(static::$object_type . '_data_details', array(__CLASS__, 'get_discharge_data_details'));
	}

	/**
	 * create post title from meta values
	 *
	 * @param	string
	 * @param	array
	 * @return	string
	 */
	protected static function create_post_title(string $post_title, array $postarr): string
	{
		$title = $postarr[Settings::PLUGIN_PREFIX . 'name'] ?? '';
		if ($postarr[Settings::PLUGIN_PREFIX . 'finding_place'] ?? '') {
			$title .= sprintf(' (%s)', $postarr[Settings::PLUGIN_PREFIX . 'finding_place'] ?? '');
		}
		return $title ?? $post_title;
	}


	/**
	 * get_ajax_params
	 *
	 * @return array
	 * @since    0.1.0
	 */
	public static function get_ajax_params()
	{
		return [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce(static::NONCE),
		];
	}


	/**
	 * get_data_details
	 *
	 * @return array
	 */
	protected static function get_data_details()
	{
		$labels	= self::get_labels();
		$result = array(
			Settings::PLUGIN_PREFIX . 'name' => array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'name']
			),
			Settings::PLUGIN_PREFIX . 'age'	=> array(
				'type' => 'number',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'age']
			),
			Settings::PLUGIN_PREFIX . 'sex'	=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'sex']
			),
		);

		return $result;
	}


	/**
	 * get_data_details
	 *
	 * @return array
	 */
	static function get_finding_data_details($result)
	{
		$labels	= self::get_labels();
		$result = array(
			Settings::PLUGIN_PREFIX . 'finding_date'		=> array(
				'type' => 'date-input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'finding_date']
			),
			Settings::PLUGIN_PREFIX . 'finding_place'		=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'finding_place']
			),
			Settings::PLUGIN_PREFIX . 'finder_name'			=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'finder_name']
			),
			Settings::PLUGIN_PREFIX . 'finder_address'		=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'finder_address']
			),
		);

		return $result;
	}


	/**
	 * get_dischargedata_details
	 *
	 * @return array
	 */
	static function get_discharge_data_details($result)
	{
		$labels	= self::get_labels();
		$result = array(
			Settings::PLUGIN_PREFIX . 'discharge_date'		=> array(
				'type' => 'date-input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'discharge_date']
			),
			Settings::PLUGIN_PREFIX . 'discharge_place'		=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'discharge_place']
			),
			Settings::PLUGIN_PREFIX . 'recipient'			=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'recipient']
			),
			Settings::PLUGIN_PREFIX . 'recipient_address'	=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'recipient_address']
			),
			Settings::PLUGIN_PREFIX . 'discharge_condition'	=> array(
				'type' => 'input',
				'label' => $labels[Settings::PLUGIN_PREFIX . 'discharge_condition']
			),
		);

		return $result;
	}


	/**
	 * Stores labels for the data.
	 *
	 * @return array
	 */
	public static function get_labels()
	{
		return array(
			Settings::PLUGIN_PREFIX . 'name'					=> __('Name', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'age'					=> __('Age', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'sex'					=> __('Sex', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'finding_date'			=> __('Finding date', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'finding_place'		=> __('Finding place', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'finder_name'			=> __('Finder', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'finder_address'		=> __('Address(Finder)', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'discharge_date'		=> __('Discharge date', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'discharge_place'		=> __('Discharge place', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'recipient'			=> __('Recipient', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'recipient_address'	=> __('Address(Recipient)', 'patient-file'),
			Settings::PLUGIN_PREFIX . 'discharge_condition'	=> __('Discharge condition', 'patient-file'),
		);
	}


	/**
	 * wp_after_insert_new_post
	 *
	 * creates QR-Code upon post update if not exists and calls parent method
	 * 
	 * @param	int
	 * @param	WP_Post
	 * @param	bool
	 * 
	 * @since	0.1.0
	 */
	public static function wp_after_insert_new_post(int $post_id, \WP_Post $post, bool $update)
	{
		static::LOG_FLAGS & static::LOG_LOG_WP_AFTER_INSERT_NEW_POST && Logger::log(array(
			'Inserting QR-Code for post ID: ' . print_r($post->ID, 1),
			// 'Post-Data: ' . print_r($post,1),
		));
		if ($post->post_type === static::$post_type) {

			$file_path = wp_get_upload_dir()['basedir'] . '/patient-qr-codes/';
			if (!file_exists($file_path)) {
				mkdir($file_path, 0755, true);
			}
			$file_path .= $post->post_name . '.png';

			// create QR-Code only if not exists
			if (!is_file($file_path)) {
				require Settings::PLUGIN_DIR_PATH . '/vendor/phpqrcode.php';
				\QRcode::png($post->guid, $file_path, QR_ECLEVEL_L, 4);
				update_post_meta($post_id, '_kppf_qr_code_url', str_replace(wp_get_upload_dir()['basedir'], wp_get_upload_dir()['baseurl'], $file_path));
			}
		}
	}

	/**
	 * filter: remove_protected_info
	 *
	 * entfernt den "Deschützt:"-Vermek bei der Ansicht einer Bestellung
	 * 
	 * @param	string	Titel
	 * @return	string	Titel ohne Geschützt-Vermerk
	 * @since    0.1.0
	 */
	static function remove_protected_info($title)
	{
		$title = str_replace('Gesch&uuml;tzt: ', '', $title);
		$title = str_replace('Geschützt: ', '', $title);
		return $title;
	}
}
