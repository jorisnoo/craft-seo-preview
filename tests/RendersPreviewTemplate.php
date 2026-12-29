<?php

namespace Noo\CraftSeoPreview\Tests;

use craft\web\twig\tokenparsers\ExitTokenParser;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;
use Twig\TwigFunction;

trait RendersPreviewTemplate
{
    private function twig(string $head = ''): Environment
    {
        $twig = new Environment(new FilesystemLoader(dirname(__DIR__).'/src/templates'), ['strict_variables' => true]);
        $twig->addTokenParser(new ExitTokenParser);
        $twig->addFilter(new TwigFilter('t', static fn ($message) => $message));
        $twig->addFunction(new TwigFunction('head', static fn () => $head, ['is_safe' => ['html']]));
        $twig->addFunction(new TwigFunction('beginBody', static fn () => ''));
        $twig->addFunction(new TwigFunction('endBody', static fn () => ''));

        return $twig;
    }
}
