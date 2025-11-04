<?php

namespace App\Livewire\Blocks;

class DetailSection extends BaseBlock
{
    public string $position = 'right';

    public string $containerClasses = 'lg:pr-8 lg:pt-4';

    public function mount(array $data = [], ?string $type = null): void
    {
        parent::mount($data, $type);

        $this->position = $data['image_position'] ?? 'right';
        $this->containerClasses = $this->position === 'left'
            ? 'lg:ml-auto lg:pl-4 lg:pt-4'
            : 'lg:pr-8 lg:pt-4';
    }

    public function render()
    {
        return view('livewire.blocks.detail-section');
    }
}
