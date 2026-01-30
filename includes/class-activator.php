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
class Activator
{
	/**
	 * LOG_ACTIVATE_MODELS
	 * 
	 * log model activation
	 */
	const LOG_ACTIVATE_MODELS = 1;


	/**
	 * LOG_SCAN_POST_TYPES
	 * 
	 * log post types scan
	 */
	const LOG_SCAN_POST_TYPES = 2;


	/**
	 * LOG_GET_POST_TYPES
	 * 
	 * log post types scan
	 */
	const LOG_GET_POST_TYPES = 4;


	/**
	 * LOG_UPDATE_PLUGIN
	 * 
	 * log plugin update process
	 */
	const LOG_UPDATE_PLUGIN = 8;


	/**
	 * LOG_FLAGS
	 * 
	 * set logging flags
	 */
	const LOG_FLAGS = 0
			| 1 // LOG_ACTIVATE_MODELS
			| 2 // LOG_SCAN_POST_TYPES
			| 4 // LOG_GET_POST_TYPES
			| 8 // LOG_UPDATE_PLUGIN
	;

	/**
	 * $plugin_info
	 * 
	 * holds plugin information
	 * 
	 * @var	array
	 */
	static $plugin_info = null;


	/**
	 * get_roles
	 * 
	 * define roles and capabilities
	 *
	 * @return	array
	 * 
	 * @since    0.1.0
	 * @access   protected
	 */
	static protected function get_roles()
	{
		return array(
			'patient_manager' => array(
				'name'        => 'Patient Manager',
				'capabilities' => array(
					'read'                   				=> true,
					'edit_posts'             				=> true,
					'edit_others_posts'             		=> true,
					'delete_posts'           				=> true,
					'publish_posts'          				=> true,
					'upload_files'           				=> true,
					'edit_kppf_patient' 					=> true,
					'read_kppf_patient' 					=> true,
					'read_kppf_patients' 					=> true,
					'delete_kppf_patient' 					=> true,
					'edit_kppf_patients' 					=> true,
					'edit_others_kppf_patients' 			=> true,
					'delete_kppf_patients' 					=> true,
					'publish_kppf_patients' 				=> true,
					'read_private_kppf_patients' 			=> true,
					'delete_private_kppf_patients' 			=> true,
					'delete_published_kppf_patients' 		=> true,
					'delete_others_kppf_patients' 			=> true,
					'edit_private_kppf_patients' 			=> true,
					'edit_published_kppf_patients' 			=> true,

					'edit_kppf_prescription' 				=> true,
					'read_kppf_prescription' 				=> true,
					'delete_kppf_prescription' 				=> true,
					'edit_kppf_prescriptions' 				=> true,
					'edit_others_kppf_prescriptions' 		=> true,
					'delete_kppf_prescriptions' 			=> true,
					'publish_kppf_prescriptions' 			=> true,
					'read_private_kppf_prescriptions' 		=> true,
					'delete_private_kppf_prescriptions'  	=> true,
					'delete_published_kppf_prescriptions'	=> true,
					'delete_others_kppf_prescriptions' 		=> true,
					'edit_private_kppf_prescriptions' 		=> true,
					'edit_published_kppf_prescriptions'  	=> true,
					'publish_kppf_prescriptions' 			=> true,
					'read_private_kppf_prescriptions' 		=> true,
					'delete_private_kppf_prescriptions' 	=> true,
					'delete_published_kppf_prescriptions' 	=> true,
					'delete_others_kppf_prescriptions' 		=> true,
					'edit_private_kppf_prescriptions' 		=> true,
					'edit_published_kppf_prescriptions' 	=> true,

					'edit_healthcare' 						=> true,
					'read_healthcare' 						=> true,
					'delete_healthcare' 					=> true,
					'edit_kppf_healthcares' 				=> true,
					'edit_others_kppf_healthcares' 			=> true,
					'delete_kppf_healthcares' 				=> true,
					'publish_kppf_healthcares' 				=> true,
					'read_private_kppf_healthcares' 		=> true,
					'delete_private_kppf_healthcares' 		=> true,
					'delete_published_kppf_healthcares' 	=> true,
					'delete_others_kppf_healthcares' 		=> true,
					'edit_private_kppf_healthcares' 		=> true,
					'edit_published_kppf_healthcares' 		=> true,
					'publish_kppf_healthcares' 				=> true,
					'read_private_kppf_healthcares' 		=> true,
					'delete_private_kppf_healthcares' 		=> true,
					'delete_published_kppf_healthcares' 	=> true,
					'delete_others_kppf_healthcares' 		=> true,
					'edit_private_kppf_healthcares' 		=> true,
					'edit_published_kppf_healthcares' 		=> true,
				),
			),
			'patient_station' => array(
				'name'        => 'Patient Station',
				'capabilities' => array(
					'read'                   			=> true,
					'edit_posts'             			=> true,
					'edit_kppf_patient'           		=> true,
					'edit_kppf_patients'          		=> true,
					'edit_others_kppf_patients' 		=> true,
					'edit_private_kppf_patients' 		=> true,
					'edit_published_kppf_patients' 		=> true,
					'publish_kppf_patients' 			=> true,
					'read_kppf_patient'           		=> true,
					'read_kppf_patients' 				=> true,
					'read_private_kppf_patients'  		=> true,

					'edit_kppf_prescription'      		=> true,
					'edit_kppf_prescriptions'     		=> true,
					'edit_private_kppf_prescriptions' 	=> true,
					'edit_published_kppf_prescriptions'	=> true,
					'edit_others_kppf_prescriptions'	=> true,
					'publish_kppf_prescriptions' 		=> true,
					'read_kppf_prescription'      		=> true,

					'edit_healthcare'     	 			=> true,
					'edit_kppf_healthcares'     		=> true,
					'edit_others_kppf_healthcares' 		=> true,
					'edit_private_kppf_healthcares' 	=> true,
					'edit_published_kppf_healthcares' 	=> true,
					'publish_kppf_healthcares' 			=> true,
					'read_healthcare'        			=> true,
				),
			),
			'patient_caregiver' => array(
				'name'        => 'Patient Caregiver',
				'capabilities' => array(
					'read'                 			=> true,
					'read_kppf_patient'     		=> true,
					'read_kppf_patients'        	=> true,
					'read_private_kppf_patients'	=> true,
					'read_kppf_prescription'    	=> true,
					'read_kppf_prescriptions'    	=> true,
					'read_healthcare'     			=> true,
					'read_kppf_healthcares'     	=> true,
				),
			),
		);
	}


	/**
	 * set_plugin_info
	 * 
	 * initiates plugin information
	 *
	 * @param	string	$plugin_file
	 * 
	 * @since    0.1.1
	 * @access   protected
	 */
	static protected function init_plugin_info($plugin_file)
	{
		if (!static::$plugin_info) {
			preg_match_all('/[A-Z]/', __NAMESPACE__, $matches);
			static::$plugin_info = get_plugin_data($plugin_file);
			static::$plugin_info['prefix']	= strtolower(implode('', $matches[0])) . '_';
		}
	}


	/**
	 * activate
	 *
	 * wordpress activation hook
	 *
	 * @access  public
	 * @since   0.1.0 
	 * @static
	 */
	public static function activate($plugin_file)
	{
		$roles 		= self::get_roles();
		foreach ($roles as $role_key => $role_data) {
			// Create role if it doesn't exist
			if (! get_role($role_key)) {
				add_role($role_key, $role_data['name'], $role_data['capabilities']);
				if ('patient_manager' === $role_key) {
					$user = wp_get_current_user();
					$user->add_role($role_key);
				}
			} else {
				remove_role($role_key);
				add_role($role_key, $role_data['name'], $role_data['capabilities']);
			}
		}
		$models	= array(
			'Prescriptions_Model',
			'Diagnoses_Model',
			'Cares_Model',
		);


		static::LOG_FLAGS && require plugin_dir_path(__FILE__) . 'class-logger.php';
		foreach ($models as $model) {
			$method	= array(__NAMESPACE__ . '\\' . $model, 'db_delta');

			static::LOG_FLAGS & static::LOG_ACTIVATE_MODELS && Logger::log(array('Activating model: ' . $model));
			static::LOG_FLAGS & static::LOG_ACTIVATE_MODELS && Logger::log(array('Callable: ' . (is_callable($method) ? 'yes' : 'no')));
			if (is_callable($method)) {
				call_user_func($method);
			}
		}

		$settings_class_file = plugin_dir_path(__FILE__) . 'class-settings.php';
		if (!is_file($settings_class_file)) {
			$settings_defaults_file = plugin_dir_path(__FILE__) . 'class-default-settings.php';
			if (is_file($settings_defaults_file)) {
				copy($settings_defaults_file, $settings_class_file);
				require $settings_class_file;
			}
		}
		static::create_settings_file($plugin_file);
	}


	/**
	 * create_plugin_constant
	 * 
	 * define plugin constants for settings file
	 *
	 * @return	string
	 * 
	 * @since    0.1.1
	 * @access   protected
	 */
	protected static function create_plugin_constants($plugin_file): string
	{
		$new_settings_content = 'const PLUGIN_DIR_PATH	= \'' . plugin_dir_path($plugin_file) . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_NAME	= \'' . static::$plugin_info['Name'] . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_PREFIX	= \'' . static::$plugin_info['prefix'] . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_TEXT_DOMAIN	= \'' . static::$plugin_info['TextDomain'] . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_URL	= \'' . plugin_dir_url($plugin_file) . '\';' . "\n";

		static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log('PLUGIN_PREFIX:' . Settings::PLUGIN_PREFIX);
		if (!Settings::PLUGIN_PREFIX) {
			$new_settings_content .= 'const PLUGIN_VERSION	= \'' . Settings::PLUGIN_VERSION . '\';' . "\n";
		} else {
			$new_settings_content .= 'const PLUGIN_VERSION	= \'' . static::$plugin_info['Version'] . '\';' . "\n";
		}
		return $new_settings_content;
	}


	/**
	 * create_settings_file
	 * 
	 * creates the settings file width all relevant plugin information
	 * it lists
	 * 
	 * - custom-post-types
	 * 
	 * @return	void
	 * 
	 * @since    0.1.1
	 * @access   protected
	 */
	protected static function create_settings_file($plugin_file)
	{
		static::init_plugin_info($plugin_file);

		$settings_class_path = plugin_dir_path(__FILE__) . 'class-settings.php';

		$settings_file_content = file_get_contents($settings_class_path);
		list($header, $content)	= explode('// Start Settings-Constants', $settings_file_content);
		list($content, $footer)	= explode('// End Settings-Constants', $content);
		static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log(array('SettingsFilePath:' . $settings_class_path, 'File-Content:' . $content, 'Header:' . $header, 'Footer:' . $footer));

		$new_settings_content = static::create_plugin_constants($plugin_file);

		if (Settings::PLUGIN_PREFIX) {
			$new_settings_content .= "\n" . '// Custom Post Types' . "\n";
			// $cpt_list = static::_get_post_types();
			$cpt_list = static::scan_post_types();
			$new_settings_content .= 'const POST_TYPES = ' . var_export($cpt_list, true) . ';';
		} else {
			$new_settings_content .= "\n" . '// Custom Post Types' . "\n";
			$new_settings_content .= 'const POST_TYPES = array();';
		}

		$new_registration_file_content = $header . '// Start Settings-Constants' . "\n" . $new_settings_content . "\n" . '// End Settings-Constants' . $footer;

		static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log(array('SettingsFilePath:' . $settings_class_path, 'File-Content:' . $new_registration_file_content));

		$written = file_put_contents($settings_class_path, $new_registration_file_content);

		static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log(['Written:' . $written, 'Location:' . get_permalink()]);

		header('refresh:0');
	}


	/**
	 * scan_post_types
	 * 
	 * For performance reasons all custom post type definitions
	 * were parsed on first call and stored in the settings class file.
	 * Because theywere defined on every page request.
	 *
	 * @return	array
	 * 
	 * @since    0.1.1
	 * @access   protected
	 */
	protected static function scan_post_types(): array
	{
		$cpt_list =  array();
		$custom_post_types 	= scandir(plugin_dir_path(__FILE__) . 'custom-post-types');
		static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Method:' . print_r($custom_post_types, 1));
		foreach ($custom_post_types as $file_name) {
			if (!in_array($file_name, array('.', '..'))) {
				$cpt_classname = __NAMESPACE__ . '\\' . str_replace('-', '_', ucwords(preg_replace('/\.php$/', '', preg_replace('/^class-/', '', $file_name)), '-'));
				$method = array($cpt_classname, 'get_post_type');
				static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Method:' . print_r($method, 1));
				if (is_callable($method)) {
					$cpt_name = call_user_func($method);
					static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Posttype:' . print_r($cpt_name, 1));
					$method = array($cpt_classname, 'get_custom_post_type_definition');
					if (is_callable($method)) {
						$cpt_definition = call_user_func($method);
						$cpt_list[$cpt_name] = $cpt_definition;
					}
					static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Classname:' . $cpt_classname);
				}
			}
		}
		return $cpt_list;
	}


	/**
	 * update_plugin
	 * 
	 * checks for the recently installed version and applies
	 * all new changes.
	 * 
	 * @param	class
	 * @return	void
	 * 
	 * @since	0.1.1
	 * @access	protected
	 */
	public static function update_plugin($plugin_file)
	{
		static::init_plugin_info($plugin_file);

		// static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # Plugin Version: ' . print_r($matches, 1));
		static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # Plugin_Info: ' . print_r(static::$plugin_info, 1));

		$version	= get_option(static::$plugin_info['prefix'] . '_version', '0.1.0');

		if ($version < static::$plugin_info['Version']) {

			switch ($version) {
				case '0.0.0':
					$categories = get_categories(array(
						'taxonomy'		=> 'patient_cat',
						'hide_empty'	=> false,
						'parent'		=> 0,
					));

					if ($categories && !($categories instanceof \WP_Error)) {
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # ' . json_encode($categories));
						$patient_term = array_shift($categories);
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # ' . json_encode($patient_term));
						$patient_props = $patient_term->term_id;
					} else {
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # ERROR ' . json_encode($categories));
						wp_insert_category(array(
							'taxonomy'             => 'patient_cat',
							'cat_name'             => __('Patient properties', 'patient-file'),
							'category_nicename'    => 'patientprops',
							'category_parent'      => 0,
						));
					}

					if (!$patient_props) {
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # EXISTS NOT');
						$patient_props = wp_insert_category(array(
							'taxonomy'             => 'patient_cat',
							'cat_name'             => __('Patient properties', 'patient-file'),
							'category_nicename'    => 'patientprops',
							'category_parent'      => 0,
						));
					}

					$term_list = get_terms(
						array(
							'name'				=> 'Produkteigenschaften',
							'taxonomy'			=> 'product_cat',
							'category_nicename'	=> 'productprops',
							'parent'			=> 0,
							'hide_empty'		=> false,
						)
					);
					if ($term_list && !($term_list instanceof \WP_Error)) {
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # ' . json_encode($term_list));
						$product_term = array_shift($term_list);
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # ' . json_encode($product_term));
						$product_props = $product_term->term_id;
					}

					// Falls die Kategorie 'Produkteigenschaften' noch nicht existiert
					if (!$product_props) {
						static::LOG_FLAGS & static::LOG_UPDATE_PLUGIN && Logger::log(' # EXISTS NOT');
						$product_props = wp_insert_category(array(
							'taxonomy'             => 'product_cat',
							'cat_name'             => 'Produkteigenschaften',
							'category_nicename'    => 'productprops',
							'category_parent'      => 0,
						));
					}
					// future updates go here
					break;
			}
			update_option(static::$plugin_info['prefix'] . '_version', static::$plugin_info['Version'], false);
		}

		static::create_settings_file($plugin_file);
	}


	/**
	 * deactivate
	 *
	 * wordpress activation hook
	 *
	 * @access  public
	 * @since   0.1.0 
	 * @static
	 */
	public static function deactivate()
	{
		$roles 		= self::get_roles();

		foreach ($roles as $role_key => $role_data) {
			remove_role($role_key);
		}
	}
}
