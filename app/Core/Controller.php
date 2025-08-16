<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected string $viewsPath;

    public function __construct()
    {
        $this->viewsPath = rtrim(\dirname(__DIR__, 2) . '/views', '/\\') . DIRECTORY_SEPARATOR;
    }

    protected function render(string $template, array $data = []): string
    {
        $file = $this->viewsPath . ltrim($template, '/\\') . '.php';

        if (!is_file($file)) {
            http_response_code(500);
            return "View not found: {$template}";
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return ob_get_clean();
    }

    protected function view(string $template, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $content = $this->render($template, $data);
        if ($layout === null) {
            return $content;
        }
        $title = $data['title'] ?? null;
        return $this->render($layout, ['content' => $content, 'title' => $title]);
    }
}
