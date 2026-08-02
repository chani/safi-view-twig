<?php

declare(strict_types=1);

namespace Safi\Extensions\ViewTwig;

use Safi\Core\Contracts\ViewEngineInterface;
use Twig\Environment;
use Twig\Extension\ExtensionInterface;
use Twig\Loader\FilesystemLoader;

final class TwigViewAdapter implements ViewEngineInterface
{
    private Environment $twig;
    private FilesystemLoader $loader;

    /**
     * @var array<string, callable(): mixed>
     */
    private array $deferredGlobals = [];

    public function __construct(
        string $templateDir,
        string $cacheDir = '',
        bool $debug = false,
    ) {
        $this->loader = new FilesystemLoader($templateDir);
        $options = [
            'auto_reload' => true,
            'strict_variables' => true,
        ];
        if ($cacheDir !== '') {
            $options['cache'] = $cacheDir;
        }
        if ($debug) {
            $options['debug'] = true;
        }
        $this->twig = new Environment($this->loader, $options);
    }

    public function addExtension(ExtensionInterface $extension): void
    {
        $this->twig->addExtension($extension);
    }

    #[\Override]
    public function addGlobal(string $name, mixed $value): void
    {
        if ($value instanceof \Closure) {
            $this->deferredGlobals[$name] = $value;
            return;
        }
        $this->twig->addGlobal($name, $value);
    }

    #[\Override]
    public function registerNamespace(string $namespace, string $path): void
    {
        $this->loader->addPath($path, $namespace);
    }

    public function addDeferredGlobal(string $name, callable $resolver): void
    {
        $this->deferredGlobals[$name] = $resolver;
    }

    #[\Override]
    public function render(string $template, array $context = []): string
    {
        if (!str_ends_with($template, '.twig')) {
            $template .= '.twig';
        }

        foreach ($this->deferredGlobals as $name => $resolver) {
            if (!array_key_exists($name, $context)) {
                $context[$name] = $resolver();
            }
        }

        return $this->twig->render($template, $context);
    }
}
