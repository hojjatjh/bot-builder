<?php

declare(strict_types=1);

namespace BotBuilder\Tests;

use BotBuilder\BotGenerator;
use BotBuilder\Exceptions\BotBuilderException;
use BotBuilder\Template;

final class BotGeneratorTest extends FilesystemTestCase {
    public function test_it_generates_files_with_replaced_content(): void {
        $generator = new BotGenerator(new Template($this->makeTemplate()));

        $files = $generator->generate($this->workDir . '/output', ['BOT_NAME' => 'MyBot']);

        $this->assertContains('config.php', $files);
        $this->assertSame('name = MyBot', file_get_contents($this->workDir . '/output/config.php'));
    }

    public function test_it_replaces_placeholders_in_file_names(): void {
        $generator = new BotGenerator(new Template($this->makeTemplate()));

        $generator->generate($this->workDir . '/output', ['BOT_NAME' => 'MyBot']);

        $this->assertFileExists($this->workDir . '/output/MyBot.php');
    }

    public function test_it_leaves_the_template_untouched(): void {
        $template = $this->makeTemplate();
        $generator = new BotGenerator(new Template($template));

        $generator->generate($this->workDir . '/output', ['BOT_NAME' => 'MyBot']);

        $this->assertFileExists($template . '/{{BOT_NAME}}.php');
        $this->assertSame('name = {{BOT_NAME}}', file_get_contents($template . '/config.php'));
    }

    public function test_it_throws_when_target_exists_without_overwrite(): void {
        $output = $this->workDir . '/output';
        mkdir($output, 0777, true);
        $generator = new BotGenerator(new Template($this->makeTemplate()));

        $this->expectException(BotBuilderException::class);

        $generator->generate($output, ['BOT_NAME' => 'MyBot']);
    }
}