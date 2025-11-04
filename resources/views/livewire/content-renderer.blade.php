@foreach($sections as $index => $section)
    @php
        $alias = $this->componentAlias($section['type'] ?? '');
        $data = $section['data'] ?? [];
    @endphp
    <div class="relative">
        @livewire($alias, ['data' => $data, 'type' => $section['type'] ?? null], key($index.'-'.$alias))
    </div>
@endforeach
