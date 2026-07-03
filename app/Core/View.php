<?php

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts.app'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require self::path($view);
        $content = ob_get_clean();
        if ($layout === null) {
            echo $content;
            return;
        }
        require self::path($layout);
    }

    private static function path(string $view): string
    {
        $file = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit("View tidak ditemukan: {$view}");
        }
        return $file;
    }
}
