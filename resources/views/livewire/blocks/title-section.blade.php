@php
    $variant = $data['variant'] ?? 'default';
    $buttons = $data['buttons'] ?? [];
@endphp

<div class="title-with-subtitle {{ $variant === 'plain' ? 'bg-white' : '' }}">
    @if($variant === 'plain')
        <div class="mx-auto max-w-4xl text-center">
            @if(! empty($data['subtitle']))
                <p class="text-base font-semibold leading-7 text-accent">
                    {{ $data['subtitle'] }}
                </p>
            @endif
            @if(! empty($data['title']))
                <h1 class="font-secondary mt-2 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    {{ $data['title'] }}
                </h1>
            @endif
        </div>
        @if(! empty($data['description']))
            <div class="mx-auto mt-6 max-w-2xl text-center text-lg leading-8 text-gray-600">
                {!! $data['description'] !!}
            </div>
        @endif
    @else
        <div class="bg-part bg-secondary"></div>
        <div class="header">
            @if(! empty($data['title']))
                <h1 class="font-secondary text-center text-4xl font-bold sm:tracking-tight">
                    {{ $data['title'] }}
                </h1>
            @endif
            @if(! empty($data['subtitle']))
                <p class="subtitle text-xl mt-3 text-center mb-0">
                    {{ $data['subtitle'] }}
                </p>
            @endif
            @if(! empty($data['description']))
                <p class="subtitle text-xl mt-3 text-center mb-0">
                    {!! $data['description'] !!}
                </p>
            @endif
        </div>
    @endif

    @if(! empty($buttons))
        <div class="mt-10 flex items-center justify-center gap-x-6">
            @foreach($buttons as $button)
                @if(! empty($button['label']))
                    <a href="{{ $button['url'] ?? '#' }}" class="rounded-md bg-red-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                        {{ $button['label'] }}
                    </a>
                @endif
            @endforeach
        </div>
    @endif
</div>
