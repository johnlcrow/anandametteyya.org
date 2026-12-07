<?php

declare(strict_types=1);

namespace App;

/**
 * Renders a template from templates/ inside templates/layout.php.
 * Variables passed in $data are available by name in both.
 */
final class View
{
    public static function render(string $template, array $data = [], string $layout = 'layout'): void
    {
        $content = self::capture($template, $data);
        echo self::capture($layout, $data + ['content' => $content]);
    }

    /** Render a partial (no layout) and return it as a string. */
    public static function partial(string $template, array $data = []): string
    {
        return self::capture('partials/' . $template, $data);
    }

    private static function capture(string $template, array $data): string
    {
        $file = BASE_PATH . '/templates/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Template not found: {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
