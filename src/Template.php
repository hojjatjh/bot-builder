<?php

declare(strict_types=1);

namespace BotBuilder;

use BotBuilder\Exceptions\BotBuilderException;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

// Represents the base/stub directory and reads its files without modifying them.
final class Template {
    public function __construct(private readonly string $path) {
        if (!is_dir($this->path)) {
            throw new BotBuilderException("Template directory not found: {$this->path}");
        }
    }

    public function path(): string {
        return $this->path;
    }

    /**
     * List every file in the template as a path relative to its root.
     *
     * @return array<int, string>
     */
    public function files(): array {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->path, FilesystemIterator::SKIP_DOTS),
        );

        $files = [];
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $files[] = $this->toRelative($file->getPathname());
            }
        }

        sort($files);

        return $files;
    }

    public function read(string $relativePath): string {
        $full = $this->path . DIRECTORY_SEPARATOR . $relativePath;

        if (!is_file($full)) {
            throw new BotBuilderException("Template file not found: {$relativePath}");
        }

        return (string)file_get_contents($full);
    }

    // Convert an absolute path into a forward-slashed path relative to the root.
    private function toRelative(string $absolute): string {
        $relative = substr($absolute, strlen($this->path) + 1);

        return str_replace(DIRECTORY_SEPARATOR, '/', $relative);
    }
}