<?php

namespace App\Livewire;

use Illuminate\Support\Str;
use Livewire\Component;

class ContentRenderer extends Component
{
    public array $sections = [];

    public function mount(array $sections = []): void
    {
        $this->sections = $sections;
    }

    public function render()
    {
        return view('livewire.content-renderer');
    }

    public function componentAlias(string $type): string
    {
        if (blank($type)) {
            return 'blocks.not-found-section';
        }

        $studly = Str::studly(str_replace(' ', '', ucwords(str_replace('_', ' ', $type))));
        $class = "App\\Livewire\\Blocks\\{$studly}";

        if (class_exists($class)) {
            return 'blocks.' . Str::kebab($studly);
        }

        return 'blocks.not-found-section';
    }
}
