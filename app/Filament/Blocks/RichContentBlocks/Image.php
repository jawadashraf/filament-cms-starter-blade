<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

class Image extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            FileUpload::make('url')
                ->image()
                ->required(),
            TextInput::make('alt')
                ->required(),
        ];
    }
}
