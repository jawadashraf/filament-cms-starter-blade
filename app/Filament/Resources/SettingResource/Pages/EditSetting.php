<?php

namespace App\Filament\Resources\SettingResource\Pages;

use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\SettingResource;
use App\Filament\Resources\Traits\Copyable;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Spatie\ResponseCache\Facades\ResponseCache;

class EditSetting extends EditRecord
{
    use Translatable;
    use Copyable;

    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->getCopyAction(['value']),
            LocaleSwitcher::make(),
            DeleteAction::make(),
        ];
    }

    public function afterSave()
    {
        ResponseCache::clear();
    }

}
