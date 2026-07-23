<?php

declare(strict_types=1);

namespace Safi\Extensions\ViewTwig\Tests;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Safi\Core\Contracts\ContainerRegistrarInterface;
use Safi\Core\Contracts\ViewEngineInterface;
use Safi\Extensions\ViewTwig\TwigServiceProvider;

final class TwigServiceProviderTest extends TestCase
{
    public function testRegistersViewEngineInterface(): void
    {
        $provider = new TwigServiceProvider(sys_get_temp_dir());
        $registrar = $this->createMock(ContainerRegistrarInterface::class);
        $container = $this->createMock(ContainerInterface::class);

        $registrar->expects($this->once())
            ->method('set')
            ->with(ViewEngineInterface::class, $this->isInstanceOf(\Closure::class));

        $provider->register($registrar);
        $provider->boot($container);
    }
}
