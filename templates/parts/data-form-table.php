<?php
$templates = [
    'wp_select'     => 'Dropdowns zur Auswahl ist noch nicht erstellt',
    'input'         => '<input type="text" name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" placeholder="%4$s" value="%4$s" class="regular-text" />',
    'decimal'       => '<input type="text" name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" placeholder="%4$s" value="%4$s" class="regular-text" />',
    'hidden'        => '<input type="hidden" name="%2$s" id="%1$s[%2$s]"  form="%1$s" placeholder="%4$s" value="%4$s"/>',
    'number'        => '<input type="number" name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" placeholder="%4$s" value="%4$s" class="regular-text" />',
    'date-input'    => '<input type="date" name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" placeholder="%4$s" value="%4$s" class="regular-text" />',
    'text'          => '<input type="text" name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" placeholder="%4$s" value="%4$s" class="regular-text" />',
    'textarea'      => '<textarea name="%2$s" id="%1$s[%2$s]"  form="%1$s" data-label="%3$s" class="large-text" placeholder="%4$s" rows="5"></textarea>',
    'label'         => '%4$s',
];
// print_r($labels);
?>
<table class="kppf-data-table">
    <thead class="kppf-data-thead">
        <tr>
            <?php foreach ($headings as $heading): ?>
                <?php if ($heading): ?>
                    <th class="kppf-data-th">
                        <?php echo $heading; ?>
                    </th>
                <?php endif; ?>
            <?php endforeach; ?>
            <th class="kppf-data-th"><?php echo __('Confirm', 'patient-file'); ?>
            </th>
        </tr>
    </thead>
    <tbody class="kppf-data-tbody">
        <?php foreach ($data as $row):
            $hidden_columns = array();  
        ?>

            <tr>
                <?php foreach ($row as $column => $value):
                    if (isset($input_types[$column]) && $input_types[$column] === 'hidden') {
                        $hidden_columns[$column] = $value;
                    } elseif (isset($input_types[$column])) {
                        // Wenn typ hidden Spalte hier sammeln
                ?>
                        <td class="kppf-data-td">
                            <?php printf(
                                $templates[$input_types[$column]],
                                'prescription' . $row['prescription_id'],
                                $column,
                                $labels[$column]['label'],
                                $value
                            ); ?>
                        </td>
                <?php

                    }
                endforeach; ?>
                <td class="kppf-data-td">
                    <form method="post" action="<?php echo get_permalink(); ?>" id="prescription<?= $row['prescription_id'] ?>">
                        <?php foreach ($hidden_columns as $column => $value): ?>
                            <input type="hidden" name="<?= $column; ?>" value="<?= $value; ?>" />
                        <?php endforeach; ?>
                        <input type="hidden" name="action" value="<?= $action  ?>">
                        <?php wp_nonce_field($action,$action.'_wp_nonce'); ?>
                        <input type="submit" class="button button-primary button-large" value="<?php echo __('Save', 'patient-file'); ?>" />
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>