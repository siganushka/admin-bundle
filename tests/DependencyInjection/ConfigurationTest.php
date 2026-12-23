<?php

declare(strict_types=1);

namespace Siganushka\AdminBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Siganushka\AdminBundle\DependencyInjection\Configuration;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;

class ConfigurationTest extends TestCase
{
    public function testDefaultCookieNames(): void
    {
        $config = $this->process([]);

        static::assertSame('siganushka_admin_theme', $config['theme_cookie']);
        static::assertSame('siganushka_admin_collapse', $config['collapse_cookie']);
    }

    public function testEmptyThemeCookieIsRejected(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->process([['theme_cookie' => '']]);
    }

    public function testEmptyCollapseCookieIsRejected(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->process([['collapse_cookie' => '']]);
    }

    /**
     * @param list<array<string, mixed>> $configs
     *
     * @return array<string, mixed>
     */
    private function process(array $configs): array
    {
        return (new Processor())->processConfiguration(new Configuration(), $configs);
    }
}
