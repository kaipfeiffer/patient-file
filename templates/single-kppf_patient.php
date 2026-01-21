<?php

namespace KaiPfeiffer\PatientFile;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The template for displaying a single Patient File CPT
 *
 * @package KaiPfeiffer\PatientFile\Templates
 */

$newest_first = function ($a, $b) {
    return $a['created'] < $b['created'];
};

$kppf_tasks_no_data_available = function ($message) {
    return __('No open tasks for today.', 'patient-file');
};

$kppf_before_display_data_filter = function ($data) {
    $health_cares   = array();
    foreach ($data as $index => $row) {
        $health_cares[$row['healthcare_id']] = null;
    }

    $health_cares          = get_posts(array('post_type' => 'kppf_healthcare', 'post__in' => array_keys($health_cares)));

    $health_cares_by_key   = array();

    foreach ($health_cares as $row) {
        $health_cares_by_key[$row->ID]   = $row->post_title;
    }
    foreach ($data as $index => $row) {
        $data[$index]['healthcare_id'] = $health_cares_by_key[$row['healthcare_id']];
    }
    return $data;
};

$post_meta = get_post_meta($post->ID);
foreach ($post_meta as $key => $value) {
    if (is_array($value) && count($value) === 1) {
        $post_meta[$key] = $value[0];
    }
}


$has_caps = false;
$user = wp_get_current_user();
$data_row_template  = '<p><strong class="kppf-label">%1$s:</strong> %2$s</p>';

Logger::log('Processing action form submission:' . print_r($_POST, 1));
if (isset($_POST['action'])) {
    $action = sanitize_key($_POST['action']);
    switch ($action) {
        case 'cares':
        case 'tasks': {
                $has_caps = current_user_can('read_kppf_patients');
                break;
            }
        case 'diagnoses':
        case 'prescriptions': {
                $has_caps = current_user_can('edit_kppf_prescriptions');
                break;
            }
    }

    if ($has_caps  && wp_verify_nonce($_POST[$action . '_wp_nonce'], $action)) {
        $sanitize_method = __NAMESPACE__ . '\\' . ucfirst($action) . '_Model::sanitize';
        $create_method = __NAMESPACE__ . '\\' . ucfirst($action) . '_Model::create';

        if (is_callable($sanitize_method)) {
            $data   = call_user_func($sanitize_method, $_POST);
            $data['patient_id'] = $post->ID;
            $data['creator_id'] = get_current_user_id();
            if (count($data) && is_callable($create_method)) {
                $row    = call_user_func($create_method, $data);
            }
        }
        if (wp_redirect(get_permalink())) {
            exit;
        }
    } else {
        Logger::log('No permission to perform action ' . $action . ' or nonce verification failed.');
    }
}

// Get open prescriptions
$sql = sprintf(
    'SELECT 
            "" `patient_id`,
            "" `amount`,
            `p`.`id` `prescription_id`,
            "" `unit`,
            `po`.`post_title` `task`,
            ""  `notice`
            ,SUBDATE(CAST(`p`.`start` AS DATE),CURDATE())
        FROM 
            `wp_kppf_prescription` `p` 
        JOIN
            `wp_posts` `po`
        ON
            `po`.`ID` = `p`.`healthcare_id`
        LEFT JOIN 
            `wp_kppf_cares` `c`
        ON
            `c`.`prescription_id` = `p`.`id`
        AND
            CAST(`c`.`created` AS DATE) = CURDATE()
        WHERE 
            CAST(`p`.`start` AS DATE) <= CURDATE()
        AND
            CAST(`p`.`until` AS DATE) >= CURDATE()
        GROUP BY
            `p`.`id`;',
    $wpdb->prefix . 'kppf_prescription',
    $wpdb->prefix . 'kppf_cares'
);
$tasks = $wpdb->get_results($sql, ARRAY_A);


$health_cares   = array();
foreach ($tasks as $index => $row) {
    if (isset($row['healthcare_id'])) {
        $health_cares[$row['healthcare_id']] = null;
    }
}

$health_cares    = get_posts(array('post_type' => 'kppf_healthcare', 'post__in' => array_keys($health_cares)));


$health_cares_by_key   = array();

foreach ($health_cares as $row) {
    $health_cares_by_key[$row->ID]   = $row->post_title;
}

$labels = Cares_Model::get_labels();
$input_types = Cares_Model::get_input_types();


?><html>

<head>
    <title><?= $post->post_title ?></title>
    <?php wp_admin_css('install', true); ?>
    <style>
        main {
            font-size: 16px;
        }

        input,
        input[type=date],
        input[type=datetime-local],
        input[type=datetime],
        input[type=email],
        input[type=month],
        input[type=number],
        input[type=password],
        input[type=search],
        input[type=tel],
        input[type=text],
        input[type=time],
        input[type=url],
        input[type=week],
        textarea,
        select {
            width: 100%;
            font-size: 15px;
            padding: 3px 5px;
        }

        details[open] {
            padding-bottom: 1.5em;
        }

        details>summary {
            background-color: #eee;
            border: 1px solid #ccc;
            padding: 0.2em 0.5em;
        }

        details>details>summary {
            font-size: 0.8em;
            background-color: unset;
            border: unset;
        }

        .kppf-data-h2 {
            display: inline;
            border-bottom: unset;
        }

        .kppf-data-table {
            width: 100%;
            border-spacing: 0;
            border-collapse: collapse;
            margin: 1em 0;
        }

        .kppf-data-table textarea {
            height: 2.5em;
        }

        .kppf-data-table form {
            margin: 0;
        }

        input.button-primary[type=submit] {
            background: #2271b1;
            border-color: #2271b1;
            color: #fff;
            padding: 5px 10px;
            text-decoration: none;
            text-shadow: none;
        }

        .kppf-data-td,
        .kppf-data-th {
            border: 1px solid #ccc;
            margin: 0;
            padding: 2px;
        }

        @media screen,
        print and (min-width: 600px) {
            body {
                margin: 1em auto;
            }

            main {
                font-size: 20px;
            }

            .kppf-columns {
                display: grid;
                gap: 1rem;
            }

            .kppf-columns-2 {
                grid-template-columns: repeat(2, 1fr);
            }

            .kppf-label {
                width: 150px;
                display: inline-block;
            }
        }

        @media print {
            details {
                display: none;
            }

            body {
                margin: 15mm auto;
            }
        }
    </style>
</head>

<body>
    <main class="wp-block-group has-global-padding is-layout-constrained wp-block-group-is-layout-constrained">
        <?php printf('<h1>%1$s %2$s</h1>', __('Patient File for', 'patient-file'), $post->post_title); ?>
        <div class="kppf-columns kppf-columns-2">
            <div>
                <?php printf($data_row_template, __('Patient Name', 'patient-file'), $post_meta['_kppf_name']); ?>
                <?php printf($data_row_template, __('Patient ID', 'patient-file'), $post->ID); ?>
                <?php printf($data_row_template, __('Date of Finding', 'patient-file'), date_i18n(get_option('date_format'), strtotime($post_meta['_kppf_finding_date']))); ?>
                <?php printf($data_row_template, __('Sex', 'patient-file'), $post_meta['_kppf_sex']); ?>
                <?php printf($data_row_template, __('Age', 'patient-file'), $post_meta['_kppf_age']); ?>
            </div>
            <div>
                <img src="<?php echo $post_meta['_kppf_qr_code_url']; ?>" alt="<?php printf(__('QR-Code for %s', 'patient-file'), $post->post_title); ?>" />
            </div>
        </div>
        <details open>
            <summary>
                <?php printf('<h2 class="kppf-data-h2">%s</h2>', __('Care Plan', 'patient-file')); ?>
            </summary>

            <?php if (current_user_can('read_kppf_patients')): ?>
                <p>
                    <?php echo __('Tasks to be completed:', 'patient-file');
                    ?>
                </p>
                <?php
                add_filter('kppf-no-data-available', $kppf_tasks_no_data_available);
                Data_Table_Helper::display_check_list(
                    Tasks_Controller::class,
                    $post->ID
                );
                remove_filter('kppf-no-data-available', $kppf_tasks_no_data_available);
                ?>
                <details>
                    <summary>
                        <?php printf('<span">%s</span>', __('Create Care Notice', 'patient-file')); ?>
                    </summary>
                    <?php
                    $content    =
                        $labels = Cares_Model::get_labels();
                    $input_types = Cares_Model::get_input_types();

                    foreach ($content as $key => $value) {
                        $content[$key] = '';
                    }
                    Logger::log('Rendering Care Notice Form');
                    Form_Helper::render_form('', $content, $labels, $input_types, 'cares');
                    ?>
                </details>
        </details>
    <?php else: ?>
        <p>
            <?php echo __('You are not allowed to create care documentation.', 'patient-file') ?>

        </p>
    <?php endif; ?>
    <?php if (current_user_can('edit_kppf_prescriptions')): ?>
        <details>
            <summary>
                <?php printf('<h2 class="kppf-data-h2">%s</h2>', __('Diagnoses', 'patient-file')); ?>
            </summary>
            <?php
            Data_Table_Helper::display(
                Diagnoses_Controller::class,
                array('patient_id' => $post->ID),
                $newest_first
            );
            ?>
            <details>
                <summary>
                    <?php printf('<span>%s</span>', __('Create Diagnosis', 'patient-file')); ?>
                </summary>
                <?php
                $content    =
                    $labels = Diagnoses_Model::get_labels();
                $input_types = Diagnoses_Model::get_input_types();

                foreach ($content as $key => $value) {
                    $content[$key] = '';
                }
                Form_Helper::render_form('', $content, $labels, $input_types, 'diagnoses');
                ?>
            </details>
            <h2 class="kppf-data-h2"><?php echo __('Prescriptions', 'patient-file') ?></h2>
            <?php
            add_filter('kppf-before-display-data-filter', $kppf_before_display_data_filter);
            Data_Table_Helper::display(
                Prescriptions_Controller::class,
                array('patient_id' => $post->ID),
                $newest_first
            );
            remove_filter('kppf-before-display-data-filter', $kppf_before_display_data_filter);
            ?>
            <details>
                <summary>
                    <?php printf('<span>%s</span>', __('Create Prescription', 'patient-file')); ?>
                </summary>
                <?php
                $content    =
                    $labels = Prescriptions_Model::get_labels();
                $input_types = Prescriptions_Model::get_input_types();

                foreach ($content as $key => $value) {
                    $content[$key] = '';
                }
                Logger::log('Rendering Prescription Form');

                add_filter('kppf_prescriptions_healthcare_id_template', function ($template, $col, $label, $value) {
                    ob_start();
                    wp_dropdown_pages(array('post_type' => 'kppf_healthcare', 'name' => $col));
                    return ob_get_clean();
                }, 10, 4);
                Form_Helper::render_form('', $content, $labels, $input_types, 'prescriptions');
                ?>
            </details>
        </details>
    <?php else: ?>
        <p>
            <?php echo __('You are not allowed to view diagnoses.', 'patient-file'); ?>
        </p>
    <?php endif; ?>
    <details>
        <summary>
            <?php printf('<h2 class="kppf-data-h2">%s</h2>', __('Care Protocol', 'patient-file')); ?>
        </summary>
        <?php
        Data_Table_Helper::display(
            Cares_Controller::class,
            array('patient_id' => $post->ID),
            $newest_first
        );
        ?>
    </details>
    <details style="display: none;">
        <summary>
            <?php printf('<h2 class="kppf-data-h2">%s</h2>', __('Care Protocol', 'patient-file')); ?>
        </summary>
        <pre>
                <?php print_r($user); ?>
            </pre>
    </details>
    </main>
</body>

</html>