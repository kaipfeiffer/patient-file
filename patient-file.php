<?php

namespace KaiPfeiffer\PatientFile;

use WP_Post;

/**
 * Plugin Name:       Patient File
 * Description:       Manage prescriptions and medical care of patients.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            Kai Pfeiffer
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       patient-file
 * Domain Path: 	  /languages
 *
 * @package PatientFile
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class PatientFilePlugin
{
	const PLUGIN_NAME 			= 'Patient File';
	const PLUGIN_PREFIX 		= 'kppf_';
	const PLUGIN_TEXT_DOMAIN 	= 'patient-file';
	const PLUGIN_VERSION 		= '0.1.0';
	/**
	 * Enable or disable the logger globally
	 * 
	 * @var bool
	 */
	const LOGGER_ENABLED = true;

	/**
	 * LOG_CALL_STATIC
	 * 
	 * log calls from __callStatic
	 */
	const LOG_CALL_STATIC = 1;

	/**
	 * LOG_ADMIN_HOOKS
	 * 
	 * log admin hooks
	 */
	const LOG_ADMIN_HOOKS = 2;

	/**
	 * LOG_LOAD_DEPENDENCIES
	 * 
	 * load dependencies
	 */
	const LOG_LOAD_DEPENDENCIES = 4;

	/**
	 * LOG_ACTIVATE
	 * 
	 * log activation
	 */
	const LOG_ACTIVATE = 8;


	/**
	 * LOG_SCAN_POST_TYPES
	 * 
	 * log post types scan
	 */
	const LOG_SCAN_POST_TYPES = 16;


	/**
	 * LOG_GET_POST_TYPES
	 * 
	 * log post types scan
	 */
	const LOG_GET_POST_TYPES = 32;

	/**
	 * LOG_INIT
	 * 
	 * log activation
	 */
	const LOG_INIT = 128;

	/**
	 * LOG_INIT
	 * 
	 * log activation
	 */
	const LOG_POST_TEMPLATE = 256;

	/**
	 * LOG_FLAGS
	 * 
	 * define which logs are enabled
	 */
	const LOG_FLAGS = 0
			// + 1 // LOG_CALL_STATIC
			// + 2 // LOG_ADMIN_HOOKS
			// + 4 // LOG_LOAD_DEPENDENCIES	
			// + 8 // LOG_ACTIVATE
			// + 16 // LOG_SCAN_POST_TYPES
			// + 32 // LOG_GET_POST_TYPES
			+ 128 // LOG_INIT
		// + 256 // LOG_POST_TEMPLATE
	;

	/**
	 * $is_loaded
	 * 
	 * Marker to check, if required files are defined
	 * 
	 * @var	bool
	 */
	static private $is_loaded = false;


	/**
	 * __callStatic
	 * 
	 * For performace reasons this plugin proviedes a machanism to
	 * load the required classes only if a registered action or filter
	 * is fired. The name of the method contains the class name and the 
	 * required method divided by double underscore ("__").
	 * 
	 * @since   0.1.0 
	 * @static
	 */
	static function __callStatic($name, $arguments)
	{
		if (!self::$is_loaded) {
			self::load_dependencies();
		}

		$method = explode('__', $name);
		$method[0] = __NAMESPACE__ . '\\' . $method[0];
		static::LOG_FLAGS & static::LOG_CALL_STATIC && Logger::log(array('To Call: ' . $name, 'Method: ' . print_r($method, 1)), E_USER_NOTICE);
		if (is_callable($method)) {
			static::LOG_FLAGS & static::LOG_CALL_STATIC && Logger::log(array('Called: ' . $name), E_USER_NOTICE);
			return call_user_func($method, ...$arguments);
		}
		return ($arguments[0] ?? null);
	}


	/**
	 * activate
	 * 
	 * @since   0.1.0 
	 * @static
	 */
	static function activate()
	{
		self::load_dependencies();

		require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-activator.php';

		static::LOG_FLAGS & static::LOG_ACTIVATE && Logger::log(array('Activating plugin'), E_USER_NOTICE);
		Activator::activate();
	}


	/**
	 * admin_hooks
	 * 
	 * @static
	 * @since 0.1.0
	 */
	protected static function admin_hooks()
	{
		$post_types = self::get_post_types();
		foreach ($post_types as $post_type => $args) {
			$plain_post_type = str_replace(Settings::PLUGIN_PREFIX, '', str_replace(Settings::PLUGIN_PREFIX, '', $post_type));
			$classname = str_replace('_', '', ucwords($plain_post_type, '_')) . '_Cpt';
			$file_path = Settings::PLUGIN_DIR_PATH . 'includes' . DIRECTORY_SEPARATOR . 'custom-post-types' . DIRECTORY_SEPARATOR . 'class-' . str_replace('_', '-', $plain_post_type) . '-cpt.php';

			if (is_file($file_path)) {

				add_action('add_meta_boxes_' . $post_type, array(__CLASS__, $classname . '__add_meta_boxes'));
				add_filter('wp_insert_post_data', array(__CLASS__, $classname . '__wp_insert_post_data'), 10, 4);
			}
		}
		add_filter('postmeta_form_keys', array(__CLASS__, 'postmeta_form_keys'), 9, 2);
	}


	/**
	 * deactivate
	 * 
	 * @static
	 * @since   0.1.0 
	 */
	static function deactivate()
	{
		require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-activator.php';
		Activator::deactivate();
	}


	/**
	 * scan_post_types
	 * 
	 * For performance reasons all custom post type definitions
	 * were parsed on first call and stored in the settings class file.
	 * Because theywere defined on every page request.
	 *
	 * @return	string
	 * 
	 * @since    0.1.0
	 * @access   protected
	 */
	protected static function create_plugin_constants(): string
	{
		$new_settings_content = 'const PLUGIN_DIR_PATH	= \'' . plugin_dir_path(__FILE__) . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_NAME	= \'' . static::PLUGIN_NAME . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_PREFIX	= \'' . static::PLUGIN_PREFIX . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_TEXT_DOMAIN	= \'' . static::PLUGIN_TEXT_DOMAIN . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_URL	= \'' . plugin_dir_url(__FILE__) . '\';' . "\n";
		$new_settings_content .= 'const PLUGIN_VERSION	= \'' . static::PLUGIN_VERSION . '\';' . "\n";
		return $new_settings_content;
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
	 * @since    0.1.0
	 * @access   protected
	 */
	protected static function scan_post_types(): array
	{
		$cpt_list =  array();
		$custom_post_types 	= scandir(plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'custom-post-types');
		static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Method:' . print_r($custom_post_types, 1));
		foreach ($custom_post_types as $file_name) {
			if (!in_array($file_name, array('.', '..'))) {
				$cpt_classname = __NAMESPACE__ . '\\' . str_replace('-', '_', ucwords(preg_replace('/\.php$/', '', preg_replace('/^class-/', '', $file_name)), '-'));
				$method = array($cpt_classname, 'get_post_type');
				static::LOG_FLAGS & static::LOG_SCAN_POST_TYPES && Logger::log('Method:' . print_r($method, 1));
				if (is_callable($method)) {
					$cpt_name = call_user_func($method);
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
	 * get_post_types
	 * 
	 * For performance reasons all custom post type definitions
	 * are present in the main file, because the custum post types
	 * where defined on every page request.
	 *
	 * @return	array
	 * 
	 * @since    0.1.0
	 * @access   private
	 */
	static function get_post_types(): array
	{
		$settings_class_path = plugin_dir_path(__FILE__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'class-settings.php';

		$class_name = __NAMESPACE__ . '\\Settings';

		if (class_exists($class_name)) {
			self::load_dependencies();
			static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log('Checking Settings Version: ' . $class_name::PLUGIN_VERSION . ' < ' . static::PLUGIN_VERSION);
			if ($class_name::PLUGIN_VERSION === static::PLUGIN_VERSION) {
				return $class_name::POST_TYPES;
			}

			$settings_file_content = file_get_contents($settings_class_path);
			list($header, $content)	= explode('// Start Settings-Constants', $settings_file_content);
			list($content, $footer)	= explode('// End Settings-Constants', $content);

			$new_settings_content = static::create_plugin_constants();

			$new_settings_content .= "\n" . '// Custom Post Types' . "\n";
			$cpt_list = static::_get_post_types();
			$new_settings_content .= 'const POST_TYPES = ' . var_export($cpt_list, true) . ';';

			$new_registration_file_content = $header . '// Start Settings-Constants' . "\n" . $new_settings_content . "\n" . '// End Settings-Constants' . $footer;
			file_put_contents($settings_class_path, $new_registration_file_content);

			static::LOG_FLAGS & static::LOG_GET_POST_TYPES && Logger::log('Plugin_Version:' . $class_name::PLUGIN_VERSION);
			return $cpt_list;
		}
		return array();
	}


	/**
	 * get_post_types
	 * 
	 * For performance reasons all custom post type definitions
	 * are present in the main file, because the custum post types
	 * where defined on every page request.
	 *
	 * @return	array
	 * 
	 * @since    0.1.0
	 * @access   private
	 */
	static function _get_post_types(): array
	{
		return array(
			'kppf_patient' => array(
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
			),
			// 'kppf_prescription' => array(
			// 	'labels'       => array(
			// 		'name'          => __('Prescriptions', 'patient-file'),
			// 		'singular_name' => __('Prescription', 'patient-file'),
			// 		'menu_name'     => __('Prescriptions', 'patient-file'),
			// 		'add_new'       => __('Add New Prescription', 'patient-file'),
			// 		'add_new_item'  => __('Add New Prescription', 'patient-file'),
			// 		'new_item'      => __('New Prescription', 'patient-file'),
			// 		'edit_item'     => __('Edit Prescription', 'patient-file'),
			// 		'view_item'     => __('View Prescription', 'patient-file'),
			// 		'all_items'     => __('Prescriptions', 'patient-file'),
			// 	),
			// 	'public'       => true,
			// 	'has_archive'  => true,
			// 	'supports'     => array('thumbnail', 'custom-fields', 'author'),
			// 	'show_in_rest' => true,
			// 	'show_in_menu' => 'edit.php?post_type=kppf_patient',
			// 	'capabilities' => array(),
			// 	'capability_type' => array('kppf_prescription', 'kppf_prescriptions'),
			// 	'map_meta_cap'    => true,
			// ),
			'kppf_healthcare' => array(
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
			),
		);
	}


	/**
	 * init
	 * 
	 * Loads textdomain
	 * Registers the custom post types.
	 * 
	 * @static
	 * @since	0.1.0
	 */
	static function init()
	{
		$loaded = load_plugin_textdomain('patient-file', false, dirname(plugin_basename(__FILE__)) . '/languages');

		static::LOG_FLAGS & static::LOG_INIT && Logger::log('Loaded:' . ($loaded ? 'yes' : 'no'));
		$post_types = self::get_post_types();

		foreach ($post_types as $post_type => $args) {
			// error_log(__CLASS__ . '->' . __LINE__ . '->' . "Caps: " . print_r(get_post_type_capabilities((object) $args), 1));
			register_post_type($post_type, $args);
		}
	}


	/**
	 * load_dependencies
	 * 
	 * Load the required dependencies for this plugin and
	 * setup the autoloader
	 *
	 * @since    0.1.0
	 * @access   private
	 */
	static private function load_dependencies()
	{

		if (!self::$is_loaded) {
			/**
			 * The singleton-trait
			 */
			require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'traits' . DIRECTORY_SEPARATOR . 'class-singleton-trait.php';

			/**
			 * The Logger-Class
			 */
			if (static::LOGGER_ENABLED) {
				require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-logger.php';
			} else {
				require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-fake-logger.php';
			}

			/**
			 * The Autoloader
			 */
			require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-autoloader.php';

			/**
			 * Composer Autoloader
			 */
			require_once plugin_dir_path(__FILE__)  . 'vendor/autoload.php';

			/**
			 * Provide new php-methods
			 */
			if (phpversion() < '8.1') {
				require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'compatibility' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR . 'php8-functions.php';
			}

			Logger::set_logger(true);

			static::LOG_FLAGS & static::LOG_LOAD_DEPENDENCIES && Logger::log(array('Initializing Autoloader'));
			Autoloader::run();

			self::$is_loaded	= true;
		}
	}


	/**
	 * init_settings
	 * 
	 * @static
	 * @since	0.1.0
	 */
	protected static function init_settings() {}


	/**
	 * postmeta_form_keys
	 * 
	 * Filter for hook "postmeta_form_keys"
	 * 
	 * Returns empty array to avoid expensive query on post_meta table
	 * 
	 * @param	array
	 * @param	WP_Post
	 * @return	array
	 * 
	 * @static
	 * @since	0.1.0
	 */
	protected static function postmeta_form_keys(array $keys, WP_Post $post): array
	{
		$form_keys = array(
			'kppf_patient' => array(
				'Alter',
				'Geschlecht',
				'Funddatum',
				'Fundort',
				'Findername',
				'Adresse(Finder)',
				'Entlassungsdatum',
				'Entlassungsort',
				'Empfänger',
				'Adresse(Empfänger)',
				'Entlassungszustand',
			),
			'kppf_prescription' => array(
				'Medikament/Therapie',
				'Menge',
				'Einheit',
				'Dosierung',
				'Anwendungshinweise',
				'Verordnungsdatum',
				'Verordnungsgrund',
			),
			'kppf_healthcare' => array(
				'Medikament/Therapie',
				'Beschreibung',
				'Code',
			),
		);

		if (array_key_exists($post->post_type, $form_keys)) {
			$keys = $form_keys[$post->post_type];
		}

		return [];
	}


	/**
	 * post_type_template
	 * 
	 * Filter for hook "post_type_template"
	 * 
	 * @param	string
	 * @return	string
	 * @static
	 * @since 0.1.0
	 */
	static function post_type_template(string $single): string
	{

		global $post; {

			global $post;
			$post->post_type;
			$plain_post_type = str_replace(static::PLUGIN_PREFIX, '', $post->post_type);
			$classname = '\\KaiPfeiffer\\PatientFile\\' . str_replace('_', '', ucwords($plain_post_type, '_')) . '_Cpt';
			$template_path = plugin_dir_path(__FILE__) . 'templates' . DIRECTORY_SEPARATOR . 'single-' . $post->post_type . '.php';
			self::LOG_FLAGS & self::LOG_POST_TEMPLATE && Logger::log('STYLE_FILE:' . $template_path);
			/* Überprüft, ob der CPT angezeigt wird */

			if (is_file($template_path)) {
				self::load_dependencies();
				return $template_path;
			}


			return $single;
		}

		self::LOG_FLAGS & self::LOG_POST_TEMPLATE && Logger::log('STYLE_FILE:' . $single);
		/* Überprüft, ob der CPT angezeigt wird */
		if ($post->post_type === static::$post_type) {
			$plugin_dir_path    = Settings::PLUGIN_DIR_PATH;
			$plugin_url		    = Settings::PLUGIN_URL;
			$plugin_version     = Settings::PLUGIN_VERSION;

			$filename	=  $plugin_dir_path . implode(DIRECTORY_SEPARATOR, array('templates', static::$post_type . '-single.php'));

			if (file_exists($filename)) {
				// $style_id für Template festlegen
				$style_id	= static::$post_type . '_single_css';
				$script_id	= static::$post_type . '_single_js';
				// Wenn Style noch nicht enqeued wurde
				if (!wp_style_is($style_id, 'enqueued')) {
					$style_url	= $plugin_url . implode(DIRECTORY_SEPARATOR, array('public', 'css', static::$post_type . '-single.css'));
					$style_file = $plugin_dir_path . implode(DIRECTORY_SEPARATOR, array('public', 'css', static::$post_type . '-single.css'));

					self::LOG_FLAGS & self::LOG_POST_TEMPLATE && Logger::log('STYLE_FILE:' . $style_file);
					// ... und CSS-Datei existiert
					if (file_exists($style_file)) {
						// Style einbinden
						wp_enqueue_style($style_id, $style_url, array(), $plugin_version, 'all');
					}
				}
				if (!wp_script_is($script_id, 'enqueued')) {
					$script_url	= $plugin_url . implode(DIRECTORY_SEPARATOR, array('public', 'js', static::$post_type . '-single.js'));
					$script_file = $plugin_dir_path . implode(DIRECTORY_SEPARATOR, array('public', 'js', static::$post_type . '-single.js'));

					// ... und JS-Datei existiert
					if (file_exists($script_file)) {
						// Style einbinden
						wp_enqueue_script($script_id, $script_url, array(), $plugin_version, 'all');
						$params = static::get_ajax_params();
					}
				}
				return $filename;
			}
		}

		return $single;
	}


	/**
	 * public_hooks
	 * 
	 * @static
	 * @since 0.1.0
	 */
	protected static function public_hooks()
	{
		add_action('init', array(__CLASS__, 'init'));
		add_filter('single_template', array(__CLASS__, 'post_type_template'));
	}


	/**
	 * reading_list_block_init
	 * 
	 * template to register block types. Currently unsused
	 * 
	 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
	 * Behind the scenes, it also registers all assets so they can be enqueued
	 * through the block editor in the corresponding context.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	static function reading_list_block_init()
	{
		/**
		 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
		 * based on the registered block metadata.
		 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
		 *
		 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
		 */
		if (function_exists('wp_register_block_types_from_metadata_collection')) {
			/**
			 * Registers the block type(s) from the `blocks-manifest.php` file.
			 * 
			 * Additional arguments for the method "register_block_type" must be
			 * injected by the filter "register_block_type_args"
			 * https://developer.wordpress.org/reference/hooks/register_block_type_args/
			 * 
			 * The template for the key 'render_callback' can be defined in the entry
			 * 'render' => 'file:./render.php', in the block.json file.
			 */

			// phpcs:ignore existence of function is checked above
			wp_register_block_types_from_metadata_collection(__DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php');
			return;
		}

		/**
		 * Registers the block(s) metadata from the `blocks-manifest.php` file.
		 * Added to WordPress 6.7 to improve the performance of block type registration.
		 *
		 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
		 */
		if (function_exists('wp_register_block_metadata_collection')) {

			// phpcs:ignore existence of function is checked above
			wp_register_block_metadata_collection(__DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php');
		}

		/**
		 * Registers the block type(s) in the `blocks-manifest.php` file.
		 *
		 * @see https://developer.wordpress.org/reference/functions/register_block_type/
		 */
		$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
		foreach (array_keys($manifest_data) as $block_type) {
			$slug = str_replace('-', '_', $block_type);
			register_block_type(__DIR__ . "/build/{$block_type}", array('render_callback' => array(__CLASS__, 'render_callback')));
		}
	}


	/**
	 * Render callback for the dynamic block.
	 * 
	 * fallback, if method "wp_register_block_types_from_metadata_collection" is not available.
	 * Currently unused
	 * 
	 * @param array $attributes Block attributes.
	 * @param string $param Block parameters.
	 * @param WP_Block_Type $object Block type object.
	 * @return string Rendered block HTML.
	 * 
	 * @static
	 * @since	0.1.0
	 */
	static function render_callback($attributes, $param, $object)
	{
		$slug = ((explode('/', $object->name ?? '/'))[0]);
		$file_name = __DIR__ . "/build/{$slug}/render.php";

		if (file_exists($file_name)) {
			ob_start();
			include $file_name;
			return ob_get_clean();
		}
	}


	/**
	 * wp_insert_post_data
	 * 
	 * Filter for hook "wp_insert_post_data"
	 * 
	 * If filter exists in current post type
	 * load class with autoloader and call filter method
	 *
	 * @param	array
	 * @param	array
	 * @return	array
	 * 
	 * @static
	 * @since	0.1.0
	 */
	public static function to_delete_wp_insert_post_data(array $data, array $postarr, array $unsanitized_postarr, bool $update): array
	{
		$post_types = array_keys(self::get_post_types() ?? []);
		if (in_array($data['post_type'], $post_types)) {
			$plain_post_type = str_replace(Settings::PLUGIN_PREFIX, '', str_replace(Settings::PLUGIN_PREFIX, '', $data['post_type']));
			$classname = '\\KaiPfeiffer\\PatientFile\\' . str_replace('_', '', ucwords($plain_post_type, '_')) . '_Cpt';
			$method = array($classname, 'wp_insert_post_data');
			if (is_callable($method)) {
				$data = call_user_func($method, $data, $postarr, $unsanitized_postarr, $update);
			}
		}
		return $data;
	}

	/**
	 * run
	 * 
	 * @static
	 * @since 0.1.0
	 */
	static function run()
	{
		register_activation_hook(__FILE__, array(__CLASS__, 'activate'));
		register_deactivation_hook(__FILE__, array(__CLASS__, 'deactivate'));

		/**
		 * The Settings-Class
		 */
		$settings_class_file = plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-settings.php';
		if (!is_file($settings_class_file)) {
			$settings_defaults_file = plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-default-settings.php';
			if (is_file($settings_defaults_file)) {
				copy($settings_defaults_file, $settings_class_file);
			}
		}
		require plugin_dir_path(__FILE__) . 'includes' . DIRECTORY_SEPARATOR . 'class-settings.php';

		if (self::LOG_FLAGS >= static::LOG_GET_POST_TYPES) {
			self::load_dependencies();
		}

		self::public_hooks();

		if (is_admin()) {
			self::admin_hooks();
		}
	}
}
PatientFilePlugin::run();
