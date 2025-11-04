<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;

class DetailSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title'),
            TextInput::make('supertitle'),
            FileUpload::make('image')->image(),
            Select::make('image_position')->options([
                'left' => 'Left',
                'right' => 'Right',
            ]),
            RichEditor::make('description'),
            Repeater::make('features')->schema([
                TextInput::make('title'),
                Textarea::make('description'),
                TextInput::make('button_text'),
                TextInput::make('button_link'),
            ])
                ->collapsed()
                ->collapsible()
                ->cloneable(),
            TextInput::make('cta_button_text'),
            TextInput::make('cta_link'),
        ];
    }
}
