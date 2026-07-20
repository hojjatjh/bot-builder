<?php

declare(strict_types=1);

namespace BotBuilder;

use BotBuilder\Exceptions\BotBuilderException;

// Builds a new project by copying a template and replacing its placeholders.
final class BotGenerator {
    public function __construct(
        private readonly Template            $template,
        private readonly PlaceholderReplacer $replacer = new PlaceholderReplacer(),
    ) {
    }

    /**
     * Build the template into the target directory using the given values.
     * Placeholders inside file paths are replaced too. The template stays untouched.
     *
     * @param array<string, string> $values
     * @return array<int, string> Relative paths of the generated files.
     */
    public function generate(string $target, array $values, bool $overwrite = false): array {
        if (is_dir($target) && !$overwrite) {
            throw new BotBuilderException("Target directory already exists: {$target}");
        }

        $generated = [];
        foreach ($this->template->files() as $relativePath) {
            $outputPath = $this->replacer->replace($relativePath, $values);
            $content = $this->replacer->replace($this->template->read($relativePath), $values);

            $this->write($target . '/' . $outputPath, $content);
            $generated[] = $outputPath;
        }

        return $generated;
    }

    // Write a file, creating its parent directories when needed.
    private function write(string $path, string $content): void {
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new BotBuilderException("Could not create directory: {$dir}");
        }

        if (file_put_contents($path, $content) === false) {
            throw new BotBuilderException("Could not write file: {$path}");
        }
    }
}