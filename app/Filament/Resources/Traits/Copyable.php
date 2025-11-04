<?php

namespace App\Filament\Resources\Traits;

use Filament\Actions\Action;
use Filament\Actions;
use Filament\Forms\Components\Select;

trait Copyable {
    protected function getCopyAction($fieldsToCopy = [])
    {
        return Action::make('copyFromLocale')
            ->schema([
                Select::make('locale')->options([
                    'nl' => 'Dutch',
                    'en' => 'English',
                    'fr' => 'French',
                ])
                    ->default('nl')
                    ->required(),
            ])
            ->action(function (array $data) use ($fieldsToCopy) {
                $propsToCopy = $fieldsToCopy;
                collect($propsToCopy)->each(function($prop) use ($data) {
                    $dataToCopy = $this->record->getTranslations()[$prop][$data['locale']];
                    $this->record->setTranslation($prop, $this->activeLocale, $dataToCopy);
                });
                $this->record->save();
            })
            ->after(fn ($livewire) => $this->fillForm())
            ->link();
    }
}
