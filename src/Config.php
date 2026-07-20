<?php

declare(strict_types=1);

namespace BotBuilder;

use BotBuilder\Exceptions\BotBuilderException;

// Declares the placeholders a template needs and validates the values given for them.
final class Config {
    /** @var array<string, string> */
    private array $defaults = [];

    /** @var array<int, string> */
    private array $required = [];

    // Register a placeholder the template expects.
    public function define(string $key, ?string $default = null, bool $required = false): self {
        if ($default !== null) {
            $this->defaults[$key] = $default;
        }

        if ($required) {
            $this->required[] = $key;
        }

        return $this;
    }

    /**
     * Merge given values with defaults and ensure required keys are present.
     *
     * @param array<string, string> $values
     * @return array<string, string>
     */
    public function resolve(array $values): array {
        $resolved = array_merge($this->defaults, $values);

        $missing = [];
        foreach ($this->required as $key) {
            if (!isset($resolved[$key]) || $resolved[$key] === '') {
                $missing[] = $key;
            }
        }

        if ($missing !== []) {
            throw new BotBuilderException(
                'Missing required values: ' . implode(', ', $missing),
            );
        }

        return $resolved;
    }
}