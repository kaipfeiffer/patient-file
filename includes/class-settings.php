<?php

namespace KaiPfeiffer\PatientFile;

// If this file is called directly, abort.
if (! defined('ABSPATH')) {
    die;
}


/**
 * Settings
 * 
 * define settings to use in the classes
 * 
 * @author  Kai Pfeiffer <kp@loworx.com>
 * 
 * @since   0.1.0 
 */
class Settings
{

// Start Settings-Constants
const PLUGIN_DIR_PATH	= '/var/www/html/wp-content/plugins/patient-file/';
const PLUGIN_NAME	= 'Patientenakte';
const PLUGIN_PREFIX	= 'kppf_';
const PLUGIN_TEXT_DOMAIN	= 'patient-file';
const PLUGIN_URL	= 'http://localhost:8080/wp-content/plugins/patient-file/';
const PLUGIN_VERSION	= '0.1.1';

// Custom Post Types
const POST_TYPES = array (
  'kppf_healthcare' => 
  array (
    'labels' => 
    array (
      'name' => 'Therapien',
      'singular_name' => 'Therapien',
      'menu_name' => 'Therapien',
      'add_new' => 'Neues Heilmittel hinzufügen',
      'add_new_item' => 'Neues Heilmittel hinzufügen',
      'new_item' => 'Neues Heilmittel',
      'edit_item' => 'Heilmittel bearbeiten',
      'view_item' => 'Heilmittel ansehen',
      'all_items' => 'Therapien',
    ),
    'public' => true,
    'has_archive' => true,
    'hierarchical' => true,
    'supports' => 
    array (
      0 => 'thumbnail',
      1 => 'custom-fields',
      2 => 'author',
    ),
    'show_in_rest' => true,
    'show_in_menu' => 'edit.php?post_type=kppf_patient',
    'capabilities' => 
    array (
    ),
    'capability_type' => 
    array (
      0 => 'kppf_healthcare',
      1 => 'kppf_healthcares',
    ),
    'map_meta_cap' => true,
  ),
  'kppf_patient' => 
  array (
    'labels' => 
    array (
      'name' => 'Patienten',
      'singular_name' => 'Patient',
      'menu_name' => 'Patienten',
      'add_new' => 'Neuen Patienten hinzufügen',
      'add_new_item' => 'Neuen Patienten hinzufügen',
      'new_item' => 'Neuen Patienten hinzufügen',
      'edit_item' => 'Patienten bearbeiten',
      'view_item' => 'Patient anzeigen',
      'all_items' => 'Alle Patienten',
    ),
    'public' => true,
    'has_archive' => true,
    'supports' => 
    array (
      0 => 'thumbnail',
      1 => 'custom-fields',
      2 => 'author',
    ),
    'show_in_rest' => true,
    'capabilities' => 
    array (
    ),
    'capability_type' => 
    array (
      0 => 'kppf_patient',
      1 => 'kppf_patients',
    ),
    'map_meta_cap' => true,
  ),
);
// End Settings-Constants
}
