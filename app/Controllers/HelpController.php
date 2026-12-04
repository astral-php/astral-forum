<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Markdown\Markdown;
use Controller\AbstractController;
use Core\Http\Response;
use Core\View;

/**
 * Aide utilisateur (Markdown).
 */
final class HelpController extends AbstractController
{
    public function __construct(
        View $view,
        private Markdown $markdown,
    ) {
        parent::__construct($view);
    }

    public function markdown(): Response
    {
        $path = (defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2))
            . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'MARKDOWN.md';
        $raw = is_file($path) ? (string) file_get_contents($path) : "# Markdown\n\nDocumentation introuvable.";

        return $this->render('help/markdown', [
            'title' => 'Aide Markdown — Astral Forum',
            'html'  => $this->markdown->toHtml($raw),
        ]);
    }
}
