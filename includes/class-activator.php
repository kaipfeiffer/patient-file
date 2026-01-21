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
	const LOG_ACTIVATE_MODELS = 1;

	const LOG_FLAGS = 0
			| 1 // LOG_ACTIVATE_MODELS
	;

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
	 * activate
	 *
	 * wordpress activation hook
	 *
	 * @access  public
	 * @since   0.1.0 
	 * @static
	 */
	public static function activate()
	{
		$roles 		= self::get_roles();
		foreach ($roles as $role_key => $role_data) {
			// Create role if it doesn't exist
			if (! get_role($role_key)) {
				add_role($role_key, $role_data['name'], $role_data['capabilities']);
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
		foreach ($models as $model) {
			$method	= array(__NAMESPACE__ . '\\' . $model, 'db_delta');

			static::LOG_FLAGS & static::LOG_ACTIVATE_MODELS && Logger::log(array('Activating model: ' . $model));
			static::LOG_FLAGS & static::LOG_ACTIVATE_MODELS && Logger::log(array('Callable: ' . (is_callable($method) ? 'yes' : 'no')));	
			if (is_callable($method)) {
				call_user_func($method);
			}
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
	public static function deactivate()
	{
		$roles 		= self::get_roles();
		
		foreach ($roles as $role_key => $role_data) {
			remove_role($role_key);
		}
	}
}
