<?php
require_once __DIR__ . '/../model/Run.php';
require_once __DIR__ . '/../model/Agent.php';
class RunController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function liste()
    {
        $runModel = new Run($this->pdo);
        $runs = $runModel->getAll();
        require __DIR__ . '/../view/runs/liste.php';
    }

    public function nouveau()
    {
        $agentModel = new Agent($this->pdo);
        $agents = $agentModel->getAll();
        require __DIR__ . '/../view/runs/nouveau.php';
    }

    public function creer()
    {

        $input_text     = trim($_POST['input_text']     ?? '');
        $agent_id        = trim($_POST['agent_id']        ?? '');
        if (empty($input_text) || empty($agent_id)) {
            http_response_code(400);
            header("Location: /runs/nouveau");
            exit;
        }
        $agentModel = new Agent($this->pdo);
        $agent        = $agentModel->getById($agent_id);
        $prompt_template = $agent['prompt_template'];
        $nom_agent = $agent['name'];
        $rendered_prompt = str_replace('{{input_text}}', $input_text, $prompt_template);
        $rendered_prompt = str_replace('{{agent_name}}', $nom_agent, $rendered_prompt);

        $runModel = new Run($this->pdo);
        $runModel->create($input_text, $agent['model_key'], $agent_id, $rendered_prompt);
        header("Location: /runs/liste");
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

        $runModel = new Run($this->pdo);
        $run = $runModel->getById((int)$id);
        if (!$run) {
            http_response_code(404);
            require __DIR__ . '/../view/erreur404.php';
            return;
        }
        if ($run['status'] == 'queued') {
            $résultat_text = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.";
            $runModel->updateRun($id, 'done', $résultat_text);
            header("Location: /runs/" . $id);
            exit;
        }

        require __DIR__ . '/../view/runs/detail.php';
    }
}
