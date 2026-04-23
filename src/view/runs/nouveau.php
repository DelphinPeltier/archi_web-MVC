<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <form action="/runs/create" method="post">

        <label for="input_text">Description</label>
        <input type="text" id="input_text" name="input_text">
        <label for="agent_id">Agent</label>
        <select name="agent_id" id="agent_id">
            <?php foreach ($agents as $agent) : ?>
                <option value="<?= $agent['id'] ?>" <?= $agent['id'] == $_GET['id'] ? 'selected' : '' ?>><?= $agent['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Créer</button>
    </form>
</div>
<?php require(__DIR__ . '/../templates/footer.php'); ?>