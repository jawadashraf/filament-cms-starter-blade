<?php

namespace App\Livewire\Blocks;

class BlogSection extends BaseBlock
{
    public function render()
    {
        return view('livewire.blocks.blog-section', [
            'posts' => $this->data['items'] ?? [],
            'meta' => $this->data['meta'] ?? [],
        ]);
    }
}
