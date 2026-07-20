<?php

declare(strict_types=1);

namespace BotBuilder\Tests;

use BotBuilder\BotBuilder;
use BotBuilder\Exceptions\BotBuilderException;

final class BotBuilderTest extends FilesystemTestCase {
    public function test_it_builds_with_defined_values(): void {
        $builder = new BotBuilder($this->makeTemplate());
        $builder->define('BOT_NAME', required: true);

        $files = $builder->build($this->workDir . '/output', ['BOT_NAME' => 'MyBot']);

        $this->assertContains('config.php', $files);
        $this->assertSame('name = MyBot', file_get_contents($this->workDir . '/output/config.php'));
    }

    public function test_it_throws_when_required_value_is_missing(): void {
        $builder = new BotBuilder($this->makeTemplate());
        $builder->define('BOT_NAME', required: true);

        $this->expectException(BotBuilderException::class);

        $builder->build($this->workDir . '/output', []);
    }
}