<?php

declare(strict_types=1);

namespace BotBuilder\Tests;

use BotBuilder\Config;
use BotBuilder\Exceptions\BotBuilderException;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase {
    public function test_it_applies_defaults(): void {
        $config = (new Config())->define('ADMIN_ID', default: '0');

        $resolved = $config->resolve(['BOT_NAME' => 'MyBot']);

        $this->assertSame('0', $resolved['ADMIN_ID']);
        $this->assertSame('MyBot', $resolved['BOT_NAME']);
    }

    public function test_given_values_override_defaults(): void {
        $config = (new Config())->define('ADMIN_ID', default: '0');

        $resolved = $config->resolve(['ADMIN_ID' => '55']);

        $this->assertSame('55', $resolved['ADMIN_ID']);
    }

    public function test_it_throws_when_required_value_is_missing(): void {
        $config = (new Config())->define('BOT_TOKEN', required: true);

        $this->expectException(BotBuilderException::class);

        $config->resolve([]);
    }
}