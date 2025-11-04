<?php

namespace App\Filament\Blocks;

use Str;
use ReflectionClass;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Builder;

class BaseBlock
{
    static function getName()
    {
        return Str::snake((new ReflectionClass(static::class))->getShortName());
    }

    static function make(Schema $schema)
    {
        return Block::make(static::getName())
            ->schema(static::schema($schema));
    }

    static function schema(Schema $schema)
    {
        return [];
    }

}
