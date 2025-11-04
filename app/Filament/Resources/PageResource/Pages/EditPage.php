<?php

namespace App\Filament\Resources\PageResource\Pages;

use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\Traits\Copyable;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    use Translatable;
    use Copyable;

    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->getCopyAction(['title', 'slug', 'content', 'seo']),
            LocaleSwitcher::make(),
            DeleteAction::make(),
        ];
    }

    public function afterSave()
    {
        $this->record->clearCache($this->activeLocale);
    }

}
