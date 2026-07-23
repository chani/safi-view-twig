<?php

/**
 * Safi Microframework - safi-view-twig
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-view-twig
 */

declare(strict_types=1);

namespace Safi\Extensions\ViewTwig;

use Psr\Container\ContainerInterface;
use Safi\Core\Contracts\ContainerRegistrarInterface;
use Safi\Core\Contracts\ServiceProviderInterface;
use Safi\Core\Contracts\ViewEngineInterface;

final class TwigServiceProvider implements ServiceProviderInterface
{
    public function __construct(
        private readonly string $templateDir,
        private readonly string $cacheDir = '',
        private readonly bool $debug = false,
    ) {}

    #[\Override]
    public function register(ContainerRegistrarInterface $registrar): void
    {
        $registrar->set(ViewEngineInterface::class, fn(ContainerInterface $container): ViewEngineInterface => new TwigViewAdapter(
            $this->templateDir,
            $this->cacheDir,
            $this->debug,
        ));
    }

    #[\Override]
    public function boot(ContainerInterface $container): void {}
}
