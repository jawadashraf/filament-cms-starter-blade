<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;

class ModulesSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('per_page')->numeric()->default(9),
        ];
    }
}
