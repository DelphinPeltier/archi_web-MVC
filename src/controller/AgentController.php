<?php
require_once __DIR__ . '/../model/Agent.php';
class AgentController
{
    private $pdo;
    private $modelIA;

    public function __construct($pdo, $modelIA)
    {
        $this->pdo = $pdo;
        $this->modelIA = $modelIA;
    }

    public function liste()
    {
        $agentModel = new Agent($this->pdo);
        $agents = $agentModel->getAll();
        require __DIR__ . '/../view/agents/liste.php';
    }

    public function nouveau()
    {
        $modelIA = $this->modelIA;
        require __DIR__ . '/../view/agents/nouveau.php';
    }

    public function creer()
    {
        $nom             = trim($_POST['name']            ?? '');
        $description     = trim($_POST['description']     ?? '');
        $model_key       = trim($_POST['model_key']       ?? '');
        $prompt_template = trim($_POST['prompt_template'] ?? '');
        if (empty($nom) || empty($description) || empty($model_key) || empty($prompt_template)) {
            http_response_code(400);
            header("Location: /agents/nouveau");
            exit;
        }
        if (!in_array($model_key, $this->modelIA)) {
            http_response_code(400);
            header("Location: /agents/nouveau");
            exit;
        }
        $agentModel = new Agent($this->pdo);
        $agentModel->create($nom, $description, $model_key, $prompt_template);
        header("Location: /agents/liste");
        exit;
    }
    public function detail()
    {
        $id = $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            http_response_code(404);
            require __DIR__ . '/../view/erreur404.php';
            return;
        }

        $agentModel = new Agent($this->pdo);
        $agent = $agentModel->getById((int)$id);

        if (!$agent) {
            http_response_code(404);
            require __DIR__ . '/../view/erreur404.php';
            return;
        }

        require __DIR__ . '/../view/agents/detail.php';
    }
}
