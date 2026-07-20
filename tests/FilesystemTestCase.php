<?php

declare(strict_types=1);

namespace BotBuilder\Tests;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

// Base test case that provides a scratch directory and cleans it up afterwards.
abstract class FilesystemTestCase extends TestCase {
    protected string $workDir;

    protected function setUp(): void {
        $this->workDir = sys_get_temp_dir() . '/botbuilder_' . uniqid();
        mkdir($this->workDir, 0777, true);
    }

    protected function tearDown(): void {
        $this->deleteDir($this->workDir);
    }

    // Create a small template directory and return its path.
    protected function makeTemplate(): string {
        $dir = $this->workDir . '/template';
        mkdir($dir, 0777, true);

        file_put_contents($dir . '/config.php', 'name = {{BOT_NAME}}');
        file_put_contents($dir . '/{{BOT_NAME}}.php', '<?php // {{BOT_NAME}}');

        return $dir;
    }

    private function deleteDir(string $dir): void {
        if (!is_dir($dir)) {
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($items as $item) {
            $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
        }

        rmdir($dir);
    }
}