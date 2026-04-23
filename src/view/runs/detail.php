<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <span><?= $run['status'] ?></span>
    <span><?= $run['model_key'] ?></span>
    <span><?= $run['rendered_prompt'] ?></span>
    <span><?= $run['result_text'] ?></span>
    <span><?= $run['created_at'] ?></span>
</div>
<?php require(__DIR__ . '/../templates/footer.php'); ?>