<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

class TestimonialSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('review_section_header'),
            TextInput::make('review_section_subheader'),
            Repeater::make('testimonials')->schema([
                TextInput::make('rating')->numeric()->minValue(0)->maxValue(5)->step(1),
                RichEditor::make('review'),
                FileUpload::make('picture')->image(),
                TextInput::make('name'),
            ])
                ->collapsed()
                ->cloneable()
                ->collapsible(),
        ];
    }
}
