<?php

namespace Shazzoo\LegalPages;

final class Plugin
{
    public static function key(): string
    {
        return 'shazzoo/legal-pages';
    }

    public static function provider(): string
    {
        return LegalPagesServiceProvider::class;
    }
}
