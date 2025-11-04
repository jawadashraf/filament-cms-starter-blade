<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;

class TitleSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title'),
            TextInput::make('subtitle'),
            Select::make('variant')->options([
                'default' => 'Default',
                'plain' => 'Plain',
            ])->default('default'),
            RichEditor::make('description'),
            Repeater::make('buttons')->schema([
                TextInput::make('label'),
                TextInput::make('url'),
                Select::make('variant')->options([
                    'red' => 'Red',
                    'transparent' => 'Transparent',
                ]),
            ])
                ->collapsed()
                ->collapsible()
                ->cloneable(),
        ];
    }
}
