<?php

namespace App\Filament\Resources;

use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Builder\Block;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\SettingResource\Pages\ListSettings;
use App\Filament\Resources\SettingResource\Pages\CreateSetting;
use App\Filament\Resources\SettingResource\Pages\EditSetting;
use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Resources\SettingResource\RelationManagers;
use App\Models\Setting;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    use Translatable;
    protected static ?string $model = Setting::class;
    protected static ?string $recordTitleAttribute = 'key';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')->required(),
                TextInput::make('group')->required(),
                Builder::make('value')
                    ->blocks([
                        Block::make('string')
                            ->schema([
                                TextInput::make('value'),
                            ]),
                        Block::make('rich_editor')
                            ->schema([
                                RichEditor::make('value'),
                            ]),
                        Block::make('navlink')
                            ->schema([
                                Repeater::make('value')->schema([
                                    TextInput::make('name'),
                                    Textarea::make('link'),
                                ])
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable(),
                            ]),
                        Block::make('footer')
                            ->schema([
                                Repeater::make('value')->schema([
                                    TextInput::make('title'),
                                    Repeater::make('links')->schema([
                                        TextInput::make('name'),
                                        Textarea::make('link'),
                                    ])
                                        ->collapsed()
                                        ->collapsible()
                                        ->cloneable(),
                                ])
                                    ->collapsed()
                                    ->collapsible()
                                    ->cloneable(),
                            ]),
                    ])
                    ->collapsible()
                    ->maxItems(1)
                    ->reorderable(false)
                    ->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->searchable(),
                TextColumn::make('group')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSettings::route('/'),
            'create' => CreateSetting::route('/create'),
            'edit' => EditSetting::route('/{record}/edit'),
        ];
    }
}
