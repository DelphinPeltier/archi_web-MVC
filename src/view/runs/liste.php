<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <table>
        <tr>
            <th>Input text</th>
            <th>Status</th>
            <th>Model key</th>
            <th>Created at</th>
            <th>Action</th>
        </tr>
        <?php foreach ($runs as $run) : ?>
            <tr>
                <td><?= $run['input_text'] ?></td>
                <td><?= $run['status'] ?></td>
                <td><?= $run['model_key'] ?></td>
                <td><?= $run['created_at'] ?></td>
                <td><a href="/runs/<?= $run['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>


<?php require(__DIR__ . '/../templates/footer.php'); ?>