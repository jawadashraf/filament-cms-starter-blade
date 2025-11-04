<?php

namespace App\Livewire\Blocks;

use Livewire\Component;

abstract class BaseBlock extends Component
{
    public array $data = [];

    public ?string $type = null;

    public function mount(array $data = [], ?string $type = null): void
    {
        $this->data = $data;
        $this->type = $type;
    }
}
