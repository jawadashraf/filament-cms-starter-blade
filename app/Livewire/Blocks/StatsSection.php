<?php

namespace App\Livewire\Blocks;

class StatsSection extends BaseBlock
{
    public function render()
    {
        $statistics = $this->data['statistics'] ?? [];
        $count = max(count($statistics), 1);
        $gridCols = min($count, 6);

        return view('livewire.blocks.stats-section', [
            'statistics' => $statistics,
            'gridCols' => $gridCols,
        ]);
    }
}
