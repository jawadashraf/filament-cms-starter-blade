<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;

class HeroSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            Select::make('background')->options([
                'black' => 'Black',
                'primary' => 'Primary',
                'secondary' => 'Secondary',
                'white' => 'White',
            ]),
            FileUpload::make('hero_image')->image(),
            TextInput::make('hero_title'),
            RichEditor::make('hero_content'),
            Repeater::make('buttons')->schema([
                TextInput::make('label'),
                TextInput::make('url'),
                TextInput::make('variant'),
            ]),
        ];
    }
}
