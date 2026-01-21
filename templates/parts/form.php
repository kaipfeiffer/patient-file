<?php
$templates = [
    'wp_select'     => 'Dropdowns zur Auswahl ist noch nicht erstellt',
    'input'         => '<input type="text" name="%2$s" id="%1$s[%2$s]" data-label="%3$s" value="%4$s" class="regular-text" />',
    'decimal'       => '<input type="text" name="%2$s" id="%1$s[%2$s]" data-label="%3$s" value="%4$s" class="regular-text" />',
    'hidden'        => '<input type="hidden" name="%2$s" id="%1$s[%2$s]" value="%4$s"/>',
    'number'        => '<input type="number" name="%2$s" id="%1$s[%2$s]" data-label="%3$s" value="%4$s" class="regular-text" />',
    'date-input'    => '<input type="date" name="%2$s" id="%1$s[%2$s]" data-label="%3$s" value="%4$s" class="regular-text" />',
    'text'          => '<input type="text" name="%2$s" id="%1$s[%2$s]" data-label="%3$s" value="%4$s" class="regular-text" />',
    'textarea'      => '<textarea name="%2$s" id="%1$s[%2$s]" data-label="%3$s" class="large-text" rows="5">%4$s</textarea>',
];
?>
<form method="post" action="<?php echo $_SERVER['REQUEST_URI']?>">
    <h3><?php echo $title ?></h3>
    <table class="form-table" role="presentation">
        <?php if ($columns ?? null) : ?>
            <?php foreach ($columns as $col => $value) : ?>
                <tr class="user-rich-editing-wrap">
                    <th scope="row"><label for="<?= $col ?>"><?= esc_html($labels[$col] ?? $col); ?></label></th>
                    <td>
                        <?php printf(apply_filters("kppf_{$action}_{$col}_template",$templates[$types[$col]],$col, $labels[$col], $value) ,$prefix, $col, $labels[$col], $value); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
                <tr class="user-rich-editing-wrap">
                    <th></th>
                    <td>
                        <?php wp_nonce_field($action,$action.'_wp_nonce'); ?>
                        <input type="hidden" name="action" value="<?= $action  ?>">
                        <input type="submit" name="save-button" id="save-button" class="button button-primary button-large" value="<?php echo __('Save', 'kppf-patient-file'); ?>">
                    </td>
                </tr>
        <?php endif; ?>
    </table>
</form>