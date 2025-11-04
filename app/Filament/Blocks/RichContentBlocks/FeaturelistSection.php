<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;

class FeaturelistSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title'),
            TextInput::make('subtitle'),
            RichEditor::make('content'),
            Repeater::make('features')->schema([
                TextInput::make('title'),
                RichEditor::make('description'),
            ])
                ->collapsed()
                ->collapsible()
                ->cloneable(),
        ];
    }
}
