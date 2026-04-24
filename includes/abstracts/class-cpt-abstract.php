<?php

namespace KaiPfeiffer\PatientFile;

if (!defined('ABSPATH')) {
	exit;
}
use  \KaiPfeiffer\WPBase\Abstracts\CptAbstract;

abstract class CPT_Abstract extends CptAbstract
{


	const LOG_POST_TYPE_TEMPLATE = 1;

	const LOG_WP_INSERT_POST_DATA = 2;

	const LOG_LOG_WP_AFTER_INSERT_NEW_POST = 4;



    /**
     * get_plugin_dir_path
     * 
     * @return string    the path to the plugin directory
     */
	protected static function get_plugin_dir_path(): string
	{
		return SETTINGS::PLUGIN_DIR_PATH;
	}


	/**
	 * get_plugin_url
	 * 
	 * @return string    the url to the plugin directory
	 */
	protected static function get_plugin_url(): string
	{
		return SETTINGS::PLUGIN_URL;
	}


	/**
	 * get_plugin_version
	 * 
	 * @return string    the version of the plugin
	 */
	protected static function get_plugin_version(): string
	{
		return SETTINGS::PLUGIN_VERSION;
	}


	/**
	 * wp_insert_post_data
	 *
	 * @param	array
	 * @param	array
	 * @return	array
	 * @since	0.1.0
	 */
	public static function wp_insert_post_data(array $data, array $postarr, array $unsanitized_postarr, bool $update): array
	{
		if ($data['post_type'] === static::$post_type) {
			// after insert action only for new posts
			if (!$update) {
				static::$after_insert = true;
			} elseif (is_callable(array(static::class, 'wp_after_insert_new_post'))) {
				static::$after_insert = false;
				add_action('wp_insert_post', array(static::class, 'wp_after_insert_new_post'), 10, 3);
			}

			$data['post_title'] =  static::create_post_title($data['post_title'] ?? '', $postarr); //Updates the post title to your new title.
			$data['post_content'] =  static::create_post_content($data['post_content'] ?? '', $postarr);
			$data['post_excerpt'] =  static::create_post_excerpt($data['post_excerpt'] ?? '', $postarr);


			if (isset($postarr) && isset($postarr['ID'])) {
				$post_id = intval($postarr['ID']);

				foreach (static::$data as $key => $value) {
					if (isset($postarr[$key])) {
						if (0 <= strpos($key, static::$post_type)) {
							if (isset(static::$handlers[$key]) && is_callable(static::$handlers[$key])) {
								$new_value = call_user_func(static::$handlers[$key], $postarr[$key]);
							} else {
								$new_value = $postarr[$key];
							}
							$meta_id = update_post_meta(
								$post_id,
								'_' . $key,
								$new_value
							);
							static::$data[$key] = $new_value;
						} else {
							static::$data[$key] = '';
						}
					}
					// delete deactiveted checkboxes
					else {
						$meta_id = delete_post_meta(
							$post_id,
							'_' . $key,
							''
						);
					}
				}
			}
		}

		return $data; // Returns the modified data.
	}
}
