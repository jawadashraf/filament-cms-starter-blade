@php
    $isLight = $backgroundClass === 'bg-white';
@endphp

<div class="py-24 sm:py-16 {{ $backgroundClass }} logo-section {{ $isLight ? 'logo-section--light' : 'logo-section--dark' }}">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        @if(! empty($data['title']))
            <h2 class="text-center text-lg font-semibold leading-8 {{ $textClass }}">
                {{ $data['title'] }}
            </h2>
        @endif
        <div class="mx-auto mt-10 grid max-w-lg grid-cols-4 items-center gap-x-8 gap-y-10 sm:max-w-xl sm:grid-cols-6 sm:gap-x-10 lg:mx-0 lg:max-w-none lg:grid-cols-5">
            @foreach($logos as $logo)
                <img
                    class="col-span-2 col-start-2 max-h-12 w-full object-contain sm:col-start-auto lg:col-span-1"
                    src="{{ frontend_asset($logo['url'] ?? null) }}"
                    alt="{{ $logo['title'] ?? '' }}"
                />
            @endforeach
        </div>
    </div>
</div>
