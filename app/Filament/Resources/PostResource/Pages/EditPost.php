<?php

namespace App\Filament\Resources\PostResource\Pages;

use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use Filament\Actions\DeleteAction;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\Traits\Copyable;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    use Translatable;
    use Copyable;

    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->getCopyAction(['title', 'slug', 'short_description', 'content', 'published_at', 'seo']),
            LocaleSwitcher::make(),
            DeleteAction::make(),
        ];
    }

    public function afterSave()
    {
        $this->record->clearCache($this->activeLocale);
    }

}
