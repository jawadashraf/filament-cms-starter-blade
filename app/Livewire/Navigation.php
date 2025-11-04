<?php

namespace App\Livewire;

use Livewire\Component;

class Navigation extends Component
{
    public array $globals = [];

    public string $locale;

    public array $availableLocales = [];

    public function mount(array $globals = [], ?string $locale = null, array $availableLocales = []): void
    {
        $this->globals = $globals;
        $this->locale = $locale ?? app()->getLocale();
        $this->availableLocales = $availableLocales;
    }

    public function render()
    {
        $nav = $this->globals['nav'] ?? [];

        return view('livewire.navigation', [
            'banner' => $nav['banner'] ?? null,
            'navLinks' => $nav['navlinks'] ?? [],
            'ctaText' => $nav['nav_cta_text'] ?? null,
            'ctaLink' => $nav['nav_cta_link'] ?? null,
            'globals' => $this->globals,
        ]);
    }
}
