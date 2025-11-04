<?php

namespace App\Livewire\Blocks;

class HeroSection extends BaseBlock
{
    public string $backgroundClass = 'bg-primary';

    public string $textColorClass = 'text-white';

    public function mount(array $data = [], ?string $type = null): void
    {
        parent::mount($data, $type);

        $background = $data['background'] ?? null;
        $this->backgroundClass = $background ? 'bg-' . $background : 'bg-primary';
        $this->textColorClass = $this->backgroundClass === 'bg-white' ? 'text-black' : 'text-white';
    }

    public function render()
    {
        return view('livewire.blocks.hero-section');
    }
}
