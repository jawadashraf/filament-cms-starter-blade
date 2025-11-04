<?php

namespace App\Livewire\Blocks;

class FaqSection extends BaseBlock
{
    public function render()
    {
        return view('livewire.blocks.faq-section', [
            'questions' => $this->data['questions'] ?? [],
        ]);
    }
}
