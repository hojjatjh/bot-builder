<?php

declare(strict_types=1);

namespace BotBuilder\Tests;

use BotBuilder\PlaceholderReplacer;
use PHPUnit\Framework\TestCase;

final class PlaceholderReplacerTest extends TestCase {
    public function test_it_replaces_known_placeholders(): void {
        $replacer = new PlaceholderReplacer();

        $result = $replacer->replace('Hello {{BOT_NAME}}!', ['BOT_NAME' => 'MyBot']);

        $this->assertSame('Hello MyBot!', $result);
    }

    public function test_it_allows_spaces_inside_placeholders(): void {
        $replacer = new PlaceholderReplacer();

        $result = $replacer->replace('Token: {{ BOT_TOKEN }}', ['BOT_TOKEN' => '123']);

        $this->assertSame('Token: 123', $result);
    }

    public function test_it_leaves_unknown_placeholders_untouched(): void {
        $replacer = new PlaceholderReplacer();

        $result = $replacer->replace('{{A}} and {{B}}', ['A' => 'x']);

        $this->assertSame('x and {{B}}', $result);
    }

    public function test_it_lists_unique_placeholder_keys(): void {
        $replacer = new PlaceholderReplacer();

        $keys = $replacer->placeholders('{{A}} {{B}} {{A}}');

        $this->assertSame(['A', 'B'], $keys);
    }
}