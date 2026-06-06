<?php
class ErrorController
{
    public function get($action)
    {
        if ($action === '403') {
            header('HTTP/1.1 403 Forbidden');
            require __DIR__ . '/../views/errors/403.php';
            return;
        }

        header('HTTP/1.1 404 Not Found');
        require __DIR__ . '/../views/errors/404.php';
    }
}