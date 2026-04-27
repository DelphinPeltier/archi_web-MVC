<?php

function dbconnect()
{
    return new PDO(
        'mysql:host=IP;dbname=agentflow',
        'AgentFlow',
        'mdp'
    );
}
