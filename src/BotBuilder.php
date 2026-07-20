<?php

declare(strict_types=1);

namespace BotBuilder;

// High-level entry point that ties a template, its config, and the generator together.
final class BotBuilder {
    private Config $config;
    private BotGenerator $generator;

    public function __construct(string $templatePath) {
        $this->config = new Config();
        $this->generator = new BotGenerator(new Template($templatePath));
    }

    // Register an expected placeholder (fluent).
    public function define(string $key, ?string $default = null, bool $required = false): self {
        $this->config->define($key, $default, $required);

        return $this;
    }

    /**
     * Build the bot into the target directory using validated values.
     *
     * @param array<string, string> $values
     * @return array<int, string> Relative paths of the generated files.
     */
    public function build(string $target, array $values, bool $overwrite = false): array {
        $resolved = $this->config->resolve($values);

        return $this->generator->generate($target, $resolved, $overwrite);
    }
}