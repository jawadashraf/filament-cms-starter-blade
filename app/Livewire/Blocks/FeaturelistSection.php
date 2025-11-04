<?php

namespace App\Livewire\Blocks;

class FeaturelistSection extends BaseBlock
{
    public function render()
    {
        return view('livewire.blocks.featurelist-section', [
            'features' => $this->data['features'] ?? [],
        ]);
    }
}
