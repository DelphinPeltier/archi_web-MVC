<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <table>
        <tr>
            <th>Name</th>
            <th>Model key</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($agents as $agent) : ?>
            <tr>
                <td><?= $agent['name'] ?></td>
                <td><?= $agent['model_key'] ?></td>
                <td><a href="/agents/<?= $agent['id'] ?>">Voir</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>


<?php require(__DIR__ . '/../templates/footer.php'); ?>