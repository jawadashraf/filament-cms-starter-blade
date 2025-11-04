<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;

class LogoSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title')->default('Our Partners'),
            Select::make('background')->options([
                'default' => 'Default',
                'white' => 'White',
            ])->default('default'),
            Repeater::make('logos')->schema([
                TextInput::make('title'),
                FileUpload::make('url')
                    ->image()
                    ->required(),
            ]),
        ];
    }
}
