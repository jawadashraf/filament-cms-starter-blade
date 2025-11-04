<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;

class StatsSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title'),
            RichEditor::make('subtitle'),
            Repeater::make('statistics')->schema([
                TextInput::make('label'),
                TextInput::make('quantity'),
            ])->cloneable(),
        ];
    }
}
