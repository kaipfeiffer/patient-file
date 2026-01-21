<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
	die;
}

class Healthcare_Cpt extends CPT_Abstract
{
	/** 
	 * NONCE
	 * 
	 * Der String, mit dem das Nonce für die Bearbeitung der 
	 * Ticker-Texte generiert wird
	 * 
	 * @const string
	 */
	const NONCE = 'kppf_healthcare_nonce';

	const CLASSNAME	= __CLASS__;

	/**
	 * This is the name of this object type.
	 *
	 * @var string
	 */
	protected static $object_type = 'kppf_healthcare';

	/**
	 * Post type.
	 *
	 * @var string
	 */
	protected static $post_type = 'kppf_healthcare';


	/**
	 * Stores plugins data.
	 *
	 * @var array
	 */
	protected static $data = array(
		'kppf_name'					=> null,
		'kppf_type'					=> null,
		'kppf_description'			=> null,
		'kppf_url'					=> null,
	);


	/**
	 * create meta boxes
	 *
	 * @since    0.1.0
	 */
	public static function get_custom_post_type_definition()
	{
		return array(
			'labels'       => array(
				'name'          => __('Healthcare', 'patient-file'),
				'singular_name' => __('Healthcare', 'patient-file'),
				'menu_name'     => __('Healthcare', 'patient-file'),
				'add_new'       => __('Add New Healthcare', 'patient-file'),
				'add_new_item'  => __('Add New Healthcare', 'patient-file'),
				'new_item'      => __('New Healthcare', 'patient-file'),
				'edit_item'     => __('Edit Healthcare', 'patient-file'),
				'view_item'     => __('View Healthcare', 'patient-file'),
				'all_items'     => __('Healthcare', 'patient-file'),
			),
			'public'       => true,
			'has_archive'  => true,
			'hierarchical' => true,
			'supports'     => array('thumbnail', 'custom-fields', 'author'),
			'show_in_rest' => true,
			'show_in_menu' => 'edit.php?post_type=kppf_patient',
			'capabilities' => array(),
			'capability_type' => array('kppf_healthcare', 'kppf_healthcares'),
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
		Logger::log('Adding meta boxes for Healthcare_Cpt', E_USER_NOTICE);
		add_meta_box(
			'_kppf_healthcare_properties',
			__('Healthcare Data', 'patient-file'),
			array(__CLASS__, 'create_view'),
			self::$post_type,
			'normal',
			'high'
		);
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
		if ($postarr['kppf_type'] ?? '') {
			$title .= sprintf(' (%s)', $postarr['kppf_type'] ?? '');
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
			'kppf_type'					=> array('type' => 'input', 'label' => $labels['kppf_type']),
			'kppf_description'			=> array('type' => 'textarea', 'label' => $labels['kppf_description']),
			'kppf_url'					=> array('type' => 'input', 'label' => $labels['kppf_url']),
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
			'kppf_type'					=> __('Type', 'patient-file'),
			'kppf_description'			=> __('Description', 'patient-file'),
			'kppf_url'					=> __('URL', 'patient-file'),
		);
	}
}
