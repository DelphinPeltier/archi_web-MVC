<?php

class Run
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $query = $this->pdo->query("SELECT * FROM run");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = $this->pdo->prepare("SELECT * FROM run WHERE id = :id");
        $query->execute(['id' => $id]);
        return $query->fetch();
    }

    public function create($input_text, $model_key, $agent_id, $rendered_prompt)
    {
        $query = $this->pdo->prepare("INSERT INTO run (input_text,status,model_key, agent_id, rendered_prompt) VALUES (:input_text, 'queued', :model_key, :agent_id, :rendered_prompt)");
        $query->execute(['input_text' => $input_text, 'model_key' => $model_key, 'agent_id' => $agent_id, 'rendered_prompt' => $rendered_prompt]);
    }

    public function updateRun($id, $status, $result_text)
    {
        $query = $this->pdo->prepare("UPDATE run SET status = :status, result_text = :result_text WHERE id = :id");
        $query->execute(['id' => $id, 'status' => $status, 'result_text' => $result_text]);
    }
}
