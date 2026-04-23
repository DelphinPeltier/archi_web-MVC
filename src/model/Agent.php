<?php

class Agent
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $query = $this->pdo->query("SELECT * FROM agent");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM agent WHERE id = :id");
        $query->execute(['id' => $id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $description, $model_key, $prompt_template)
    {
        $query = $this->pdo->prepare("INSERT INTO agent (name, description, model_key, prompt_template) VALUES (:name, :description, :model_key, :prompt_template)");
        $query->execute(['name' => $name, 'description' => $description, 'model_key' => $model_key, 'prompt_template' => $prompt_template]);
    }
}
