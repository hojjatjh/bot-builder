<?php

declare(strict_types=1);

namespace BotBuilder;

// Replaces {{KEY}} tokens inside template content with real values.
final class PlaceholderReplacer {
    public function __construct(
        private readonly string $open = '{{',
        private readonly string $close = '}}',
    ) {
    }

    /**
     * Replace every {{KEY}} in the content with its matching value.
     * Unknown placeholders are left untouched.
     *
     * @param array<string, string> $values
     */
    public function replace(string $content, array $values): string {
        return preg_replace_callback(
            $this->pattern(),
            static function (array $match) use ($values): string {
                return $values[$match[1]] ?? $match[0];
            },
            $content,
        ) ?? $content;
    }

    /**
     * List the unique placeholder keys found in the content.
     *
     * @return array<int, string>
     */
    public function placeholders(string $content): array {
        preg_match_all($this->pattern(), $content, $matches);

        return array_values(array_unique($matches[1]));
    }

    // Matches {{ KEY }} allowing optional inner spaces; key = letters, digits, underscore.
    private function pattern(): string {
        $open = preg_quote($this->open, '/');
        $close = preg_quote($this->close, '/');

        return "/{$open}\\s*([A-Za-z0-9_]+)\\s*{$close}/";
    }
}