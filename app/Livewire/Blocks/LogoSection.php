<?php

namespace App\Livewire\Blocks;

class LogoSection extends BaseBlock
{
    public string $backgroundClass = 'bg-primary';

    public string $textClass = 'text-white';

    public function mount(array $data = [], ?string $type = null): void
    {
        parent::mount($data, $type);

        $background = $data['background'] ?? 'default';

        if ($background === 'white') {
            $this->backgroundClass = 'bg-white';
            $this->textClass = 'text-black';
        } else {
            $this->backgroundClass = 'bg-primary';
            $this->textClass = 'text-white';
        }
    }

    public function render()
    {
        return view('livewire.blocks.logo-section', [
            'logos' => $this->data['logos'] ?? [],
        ]);
    }
}
