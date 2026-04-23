<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <span><?= $agent['name'] ?></span>
    <span><?= $agent['description'] ?></span>
    <span><?= $agent['model_key'] ?></span>
    <span><?= $agent['prompt_template'] ?></span>
    <a href="/runs/nouveau/<?= $agent['id'] ?>">run</a>
</div>
<?php require(__DIR__ . '/../templates/footer.php'); ?>