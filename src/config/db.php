<?php

function dbconnect()
{
    return new PDO(
        'mysql:host=192.168.1.59;dbname=agentflow',
        'AgentFlow',
        'claudesonnet4.5'
    );
}
