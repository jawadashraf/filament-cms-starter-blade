<?php

namespace App\Livewire\Blocks;

class TestimonialSection extends BaseBlock
{
    public bool $isValid = false;

    public array $featured = [];

    public array $columns = [];

    public function mount(array $data = [], ?string $type = null): void
    {
        parent::mount($data, $type);

        $testimonials = collect($data['testimonials'] ?? [])
            ->map(function ($testimonial) {
                return [
                    'body' => $testimonial['review'] ?? '',
                    'author' => [
                        'name' => $testimonial['name'] ?? '',
                        'image' => $testimonial['picture'] ?? null,
                    ],
                ];
            })
            ->filter(fn ($testimonial) => filled($testimonial['body']))
            ->values()
            ->all();

        if (count($testimonials) < 3) {
            $this->isValid = false;
            return;
        }

        $this->isValid = true;
        $this->featured = array_shift($testimonials);

        $columnCount = 3;
        $columns = array_fill(0, $columnCount, []);

        foreach ($testimonials as $index => $testimonial) {
            $columns[$index % $columnCount][] = $testimonial;
        }

        $this->columns = $columns;
    }

    public function render()
    {
        return view('livewire.blocks.testimonial-section');
    }
}
