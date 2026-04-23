<?php require(__DIR__ . '/../templates/header.php'); ?>
<div class="container <?php if (isset($_COOKIE['ui']) && $_COOKIE['ui'] === 'compact') { ?>compact<?php } else { ?>conformtable<?php } ?>">
    <form action="/agents/create" method="post">
        <span class="error"></span>
        <label for="name">Nom</label>
        <input type="text" id="name" name="name">
        <label for="description">Description</label>
        <input type="text" id="description" name="description">
        <label for="model_key">Modèle</label>
        <select name="model_key" id="model_key">
            <?php foreach ($modelIA as $model) : ?>
                <option value="<?= $model ?>"><?= $model ?></option>
            <?php endforeach; ?>
        </select>
        <p>Utilisez {{input_text}} pour insérer le texte de l'utilisateur</p>
        <p>Utilisez {{agent_name}} pour insérer le nom de l'agent</p>
        <span>Exemple : "Bonjour {{agent_name}}, {{input_text}}"</span>
        <label for="prompt_template">Prompt</label>
        <textarea name="prompt_template" id="prompt_template" cols="30" rows="10">
            Tu es un agent IA spécialisé dans la tâche suivante : {{agent_name}}.
Objectif :
- Produire un résultat clair, structuré, et actionnable.
Contraintes :
- Répondre en français.
- Utiliser des listes à puces quand c’est pertinent.
- Rester concis.
Texte d’entrée :
{{input_text}}
Réponse attendue :
- Résultat :
- Points clés :
- Prochain pas :
        </textarea>
        <button type="submit">Créer</button>
    </form>
</div>


<?php require(__DIR__ . '/../templates/footer.php'); ?>