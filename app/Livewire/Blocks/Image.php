<?php

namespace App\Livewire\Blocks;

class Image extends BaseBlock
{
    public function getImageUrl(): ?string
    {
        $url = $this->data['url'] ?? null;

        if (is_array($url)) {
            return collect($url)->first();
        }

        return $url;
    }

    public function render()
    {
        return view('livewire.blocks.image', [
            'url' => $this->getImageUrl(),
        ]);
    }
}
