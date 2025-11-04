<?php

namespace App\Livewire;

use Livewire\Component;

class SiteFooter extends Component
{
    public array $globals = [];

    public function mount(array $globals = []): void
    {
        $this->globals = $globals;
    }

    public function render()
    {
        $footer = $this->globals['footer'] ?? [];

        return view('livewire.site-footer', [
            'linkGroups' => $footer['linkgroups'] ?? [],
            'copyright' => data_get($this->globals, 'general.copyright'),
        ]);
    }
}
