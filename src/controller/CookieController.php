<?php

class CookieController
{
    public function compact($uri)
    {
        setcookie('ui', 'compact', time() + 604800, '/');
        header("Location: $uri");
        exit;
    }

    public function conformtable($uri)
    {
        setcookie('ui', 'conformtable', time() + 604800, '/');
        header("Location: $uri");
        exit;
    }
}
