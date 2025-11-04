<div class="relative {{ $backgroundClass }}">
    <div class="mx-auto max-w-7xl lg:grid lg:grid-cols-12 lg:gap-x-8 lg:px-8">
        <div class="px-6 pb-24 pt-10 sm:pb-32 lg:col-span-7 lg:px-0 xl:col-span-6">
            <div class="mx-auto max-w-2xl lg:mx-0">
                @if(! empty($data['hero_title']))
                    <h1 class="mt-24 text-4xl font-extrabold font-secondary tracking-tight {{ $textColorClass }}">
                        {{ $data['hero_title'] }}
                    </h1>
                @endif
                @if(! empty($data['hero_content']))
                    <div class="mt-6 text-lg leading-8 {{ $textColorClass }}">
                        {!! $data['hero_content'] !!}
                    </div>
                @endif
                @if(! empty($data['buttons']))
                    <div class="mt-10 flex items-center gap-x-6 flex-col md:flex-row space-y-3 md:space-y-0">
                        @foreach($data['buttons'] as $button)
                            @php
                                $variant = $button['variant'] ?? null;
                                $label = $button['label'] ?? null;
                                $url = $button['url'] ?? '#';
                            @endphp
                            @if($label)
                                @if($variant && $variant !== 'transparent')
                                    <a
                                        href="{{ $url }}"
                                        class="inline-block rounded-md bg-{{ $variant }}-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-{{ $variant }}-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-{{ $variant }}-600"
                                    >
                                        {{ $label }}
                                    </a>
                                @else
                                    <a href="{{ $url }}" class="text-sm font-semibold leading-6 {{ $textColorClass }}">
                                        {{ $label }} <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @if(! empty($data['hero_image']))
            <div class="relative lg:col-span-5 lg:-mr-8 xl:absolute xl:inset-0 xl:left-1/2 xl:mr-0">
                <img
                    class="aspect-[3/2] w-full object-cover lg:absolute lg:inset-0 lg:aspect-auto lg:h-full"
                    src="{{ frontend_asset($data['hero_image']) }}"
                    alt=""
                />
            </div>
        @endif
    </div>
</div>
