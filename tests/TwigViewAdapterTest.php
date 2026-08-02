<?php

declare(strict_types=1);

namespace Safi\Extensions\ViewTwig\Tests;

use PHPUnit\Framework\TestCase;
use Safi\Extensions\ViewTwig\TwigViewAdapter;

final class TwigViewAdapterTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/safi_twig_test_' . uniqid();
        mkdir($this->tempDir, 0777, true);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->tempDir)) {
            $files = glob($this->tempDir . '/*');
            if (is_array($files)) {
                foreach ($files as $file) {
                    @unlink($file);
                }
            }
            @rmdir($this->tempDir);
        }
    }

    public function testRendersTemplateWithAndWithoutExtension(): void
    {
        file_put_contents($this->tempDir . '/hello.twig', 'Hello {{ name }}!');

        $adapter = new TwigViewAdapter($this->tempDir);

        $result1 = $adapter->render('hello', ['name' => 'Safi']);
        $this->assertSame('Hello Safi!', $result1);

        $result2 = $adapter->render('hello.twig', ['name' => 'Safi']);
        $this->assertSame('Hello Safi!', $result2);
    }

    public function testEvaluatesDeferredGlobalsOnRender(): void
    {
        file_put_contents($this->tempDir . '/user.twig', 'User: {{ user_name }}');

        $adapter = new TwigViewAdapter($this->tempDir);
        $evaluated = false;

        $adapter->addGlobal('user_name', function () use (&$evaluated): string {
            $evaluated = true;
            return 'Jean';
        });

        $this->assertFalse($evaluated, 'Closure should not be evaluated before render');

        $result = $adapter->render('user');

        $this->assertTrue($evaluated, 'Closure must be evaluated during render');
        $this->assertSame('User: Jean', $result);
    }

    public function testRegistersNamespacePathAndResolvesExtension(): void
    {
        $nsDir = $this->tempDir . '/ns';
        mkdir($nsDir);
        file_put_contents($nsDir . '/card.twig', 'Card: {{ title }}');

        $adapter = new TwigViewAdapter($this->tempDir);
        $adapter->registerNamespace('Components', $nsDir);

        $result = $adapter->render('@Components/card', ['title' => 'Dashboard']);
        $this->assertSame('Card: Dashboard', $result);
    }
}
