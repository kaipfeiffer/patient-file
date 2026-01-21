<?php
$headings = array_shift($display_data);

?>
<table class="kppf-data-table">
    <thead class="kppf-data-thead">
        <tr>
            <?php foreach ($headings as $heading): ?>
                <th class="kppf-data-th">
                    <?php echo $heading; ?>
                </th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody class="kppf-data-tbody">
        <?php foreach ($display_data as $row): ?>
            <tr>
                <?php foreach ($row as $column): ?>
                    <td class="kppf-data-td">
                        <?= $column; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>