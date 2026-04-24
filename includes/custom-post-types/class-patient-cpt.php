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
	const NONCE = 'kppf_patient_nonce';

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
	protected static $object_type = 'kppf_patient';

	/**
	 * Post type.
	 *
	 * @var string
	 */
	protected static $post_type = 'kppf_patient';


	/**
	 * Stores plugins data.
	 *
	 * @var array
	 */
	protected static $data = array(
		'kppf_name'					=> null,
		'kppf_age'					=> null,
		'kppf_sex'					=> null,
		'kppf_finding_date'			=> null,
		'kppf_finding_place'		=> null,
		'kppf_finder_name'			=> null,
		'kppf_finder_address'		=> null,
		'kppf_discharge_date'		=> null,
		'kppf_discharge_place'		=> null,
		'kppf_recipient'			=> null,
		'kppf_recipient_address'	=> null,
		'kppf_discharge_condition'	=> null,
		'kppf_qr_code_url'			=> null,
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
				'capability_type' => array('kppf_patient', 'kppf_patients'),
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
			'_kppf_patient_properties',
			__('Patient data', 'patient-file'),
			array(__CLASS__, 'create_view'),
			self::$post_type,
			'normal',
			'high'
		);
		add_meta_box(
			'_kppf_finding_properties',
			__('Finding informationen', 'patient-file'),
			array(__CLASS__, 'create_finding_view'),
			self::$post_type,
			'normal',
			'high'
		);

		add_meta_box(
			'_kppf_discharge_properties',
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
		$title = $postarr['kppf_name'] ?? '';
		if ($postarr['kppf_finding_place'] ?? '') {
			$title .= sprintf(' (%s)', $postarr['kppf_finding_place'] ?? '');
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
			'kppf_name'					=> array('type' => 'input', 'label' => $labels['kppf_name']),
			'kppf_age'					=> array('type' => 'number', 'label' => $labels['kppf_age']),
			'kppf_sex'					=> array('type' => 'input', 'label' => $labels['kppf_sex']),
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
			'kppf_finding_date'			=> array('type' => 'date-input', 'label' => $labels['kppf_finding_date']),
			'kppf_finding_place'		=> array('type' => 'input', 'label' => $labels['kppf_finding_place']),
			'kppf_finder_name'			=> array('type' => 'input', 'label' => $labels['kppf_finder_name']),
			'kppf_finder_address'		=> array('type' => 'input', 'label' => $labels['kppf_finder_address']),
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
			'kppf_discharge_date'		=> array('type' => 'date-input', 'label' => $labels['kppf_discharge_date']),
			'kppf_discharge_place'		=> array('type' => 'input', 'label' => $labels['kppf_discharge_place']),
			'kppf_recipient'			=> array('type' => 'input', 'label' => $labels['kppf_recipient']),
			'kppf_recipient_address'	=> array('type' => 'input', 'label' => $labels['kppf_recipient_address']),
			'kppf_discharge_condition'	=> array('type' => 'input', 'label' => $labels['kppf_discharge_condition']),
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
			'kppf_name'					=> __('Name', 'patient-file'),
			'kppf_age'					=> __('Age', 'patient-file'),
			'kppf_sex'					=> __('Sex', 'patient-file'),
			'kppf_finding_date'			=> __('Finding date', 'patient-file'),
			'kppf_finding_place'		=> __('Finding place', 'patient-file'),
			'kppf_finder_name'			=> __('Finder', 'patient-file'),
			'kppf_finder_address'		=> __('Address(Finder)', 'patient-file'),
			'kppf_discharge_date'		=> __('Discharge date', 'patient-file'),
			'kppf_discharge_place'		=> __('Discharge place', 'patient-file'),
			'kppf_recipient'			=> __('Recipient', 'patient-file'),
			'kppf_recipient_address'	=> __('Address(Recipient)', 'patient-file'),
			'kppf_discharge_condition'	=> __('Discharge condition', 'patient-file'),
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
			'Inserting QR-Code for post ID: ' . print_r($post->ID,1),
			// 'Post-Data: ' . print_r($post,1),
		));
		if ($post->post_type === static::$post_type) {

			$file_path = wp_get_upload_dir()['basedir'] . '/patient-qr-codes/';
			if (!file_exists($file_path)) {
				mkdir($file_path, 0755, true);
			}
			$file_path .= $post->post_name . '.png';
				error_log('Speichere QR-Code in Datei: ' . $file_path);

			// create QR-Code only if not exists
			if (!is_file($file_path)) {
				$result = QrCode_Singleton::get_instance()->write($post->guid, $file_path);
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
