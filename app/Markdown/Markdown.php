<?php

declare(strict_types=1);

namespace App\Markdown;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\InlinesOnly\InlinesOnlyExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Markdown → HTML assaini (posts, FAQ).
 *
 * html_input=strip · pas de liens unsafe · tableaux GFM.
 */
final class Markdown
{
    private MarkdownConverter $converter;
    private MarkdownConverter $inlineConverter;

    public function __construct()
    {
        $safe = [
            'html_input'         => 'strip',
            'allow_unsafe_links' => false,
        ];

        $env = new Environment($safe);
        $env->addExtension(new CommonMarkCoreExtension());
        $env->addExtension(new TableExtension());
        $this->converter = new MarkdownConverter($env);

        $inlineEnv = new Environment($safe);
        $inlineEnv->addExtension(new InlinesOnlyExtension());
        $this->inlineConverter = new MarkdownConverter($inlineEnv);
    }

    public function toHtml(string $markdown): string
    {
        if (trim($markdown) === '') {
            return '';
        }

        return $this->converter->convert($markdown)->getContent();
    }

    public function toInlineHtml(string $markdown): string
    {
        if (trim($markdown) === '') {
            return '';
        }

        return $this->inlineConverter->convert($markdown)->getContent();
    }
}
