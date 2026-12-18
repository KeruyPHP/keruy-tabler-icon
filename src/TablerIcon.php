<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyTablerIcon;

use Stringable;
use LogicException;

final readonly class TablerIcon implements Stringable
{
    private function __construct(private TablerIconName $name)
    {
    }

    public static function make(TablerIconName $name): self
    {
        return new self($name);
    }

    public function __toString(): string
    {
        static $icons = [];

        $id = $this->name->value;
        $style = str_starts_with($id, 'tabler-filled-') ? 'filled' : 'outline';
        $set = $icons[$style] ??= require __DIR__ . '/../resources/tabler/' . $style . '.php';
        $body = $set['icons'][$id] ?? throw new LogicException("Missing Tabler icon: $id.");

        return '<svg xmlns="http://www.w3.org/2000/svg" class="tabler-icon" width="1em" height="1em"'
            . ' aria-hidden="true" focusable="false"' . $set['attributes'] . '>' . $body . '</svg>';
    }
}
