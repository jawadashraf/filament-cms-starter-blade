<?php

namespace App\Filament\Blocks\RichContentBlocks;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use App\Filament\Blocks\BaseBlock;
use Filament\Forms;

class PricingSection extends BaseBlock
{
    static function schema(Schema $schema)
    {
        return [
            TextInput::make('title_monthly'),
            TextInput::make('title_yearly'),
            Repeater::make('columns')->schema([
                TextInput::make('title'),
                Checkbox::make('most_popular'),
                TextInput::make('button_title'),
                TextInput::make('button_link'),
                TextInput::make('price_monthly')->numeric(),
                TextInput::make('price_yearly')->numeric(),
            ])->cloneable(),
            Repeater::make('features')->schema([
                TextInput::make('title'),
                RichEditor::make('more_info'),
                Textarea::make('tiers')->helperText('Separate each tier with a comma.'),
            ])->cloneable()
        ];
    }
}
