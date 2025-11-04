<div class="nav">
    @if(! empty($banner))
        <div class="notification text-center py-3 bg-red-600 px-4 text-sm font-medium text-primary-foreground sm:px-6 lg:px-8">
            {!! $banner !!}
        </div>
    @endif
    <nav x-data="{ open: false, language: false }" class="bg-primary text-primary-foreground relative">
        <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
            <div class="relative flex h-16 items-center justify-between">
                <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
                    <button
                        x-on:click="open = ! open"
                        type="button"
                        class="relative inline-flex items-center justify-center rounded-md p-2 text-primary-foreground hover:bg-gray-100 hover:text-black focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                    >
                        <span class="sr-only">Open main menu</span>
                        <template x-if="! open">
                            <svg xmlns="http://www.w3.org/2000/svg" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </template>
                        <template x-if="open">
                            <svg xmlns="http://www.w3.org/2000/svg" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                    </button>
                </div>
                <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-start">
                    <div class="flex flex-shrink-0 items-center">
                        <a href="/{{ $locale }}" class="inline-flex items-center">
                            <img class="h-8 w-auto" src="/logo.svg" alt="{{ data_get($globals ?? [], 'general.copyright') }}" style="top: 1px;" />
                        </a>
                    </div>
                    <div class="hidden sm:ml-6 sm:block">
                        <div class="flex space-x-4">
                            @foreach($navLinks as $item)
                                @php
                                    $href = $item['link'] ?? '#';
                                    $isActive = request()->is(ltrim($href, '/')) || request()->fullUrlIs(url($href));
                                @endphp
                                <a
                                    href="{{ $href }}"
                                    @class([
                                        'rounded-md px-3 py-2 font-medium',
                                        $isActive ? 'bg-gray-100 text-black' : 'text-primary-foreground hover:bg-white/15',
                                    ])
                                    aria-current="{{ $isActive ? 'page' : null }}"
                                >
                                    {{ $item['name'] ?? '' }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                        <div class="relative ml-3">
                            <button
                                type="button"
                                x-on:click="language = ! language"
                                class="mr-3 inline-block rounded-md px-3.5 py-2.5 text-sm font-semibold text-primary-foreground focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                <span class="sr-only">Open language menu</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.28 0 4.307.59 5.786 1.558a.75.75 0 01.093 1.196 12.22 12.22 0 01-1.457 1.078c-.77.473-1.541.844-2.251 1.102-.71.258-1.358.403-1.85.403s-1.139-.145-1.85-.403c-.71-.258-1.481-.629-2.251-1.102a12.224 12.224 0 01-1.457-1.078.75.75 0 01.093-1.196C7.693 3.59 9.72 3 12 3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 10.602a.75.75 0 00-.728-.95h-.02c-1.019 0-2.294-.383-3.554-1.073-.171-.095-.339-.195-.504-.298a.75.75 0 00-.606-.075c-.495.146-1.03.226-1.576.226-.546 0-1.081-.08-1.576-.226a.75.75 0 00-.606.076c-.165.102-.333.202-.504.297-1.26.69-2.535 1.073-3.554 1.073h-.02a.75.75 0 00-.728.95c.41 1.64 1.09 3.056 1.949 4.163.857 1.105 1.888 1.844 2.906 2.154.21.064.425.096.64.096.215 0 .43-.032.64-.096 1.018-.31 2.049-1.049 2.906-2.154.858-1.107 1.539-2.523 1.95-4.163z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-2.28 0-4.307.59-5.786 1.558a.75.75 0 00-.093 1.196C7.12 5.764 8.39 6.257 9.72 6.6c.612.153 1.24.235 1.876.235s1.264-.082 1.876-.235c1.33-.343 2.6-.836 3.598-1.846a.75.75 0 00-.093-1.196C16.307 3.59 14.28 3 12 3z" />
                                </svg>
                            </button>
                            <div x-show="language" x-transition.origin.top.right x-on:click.away="language = false" x-cloak class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                                @foreach($availableLocales as $key => $localeData)
                                    <a href="/{{ $key }}" class="block px-4 py-2 text-sm text-gray-700">
                                        {{ $localeData['native'] ?? strtoupper($key) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                        @if(! empty($ctaText) && ! empty($ctaLink))
                            <a
                                href="{{ $ctaLink }}"
                                class="inline-block rounded-md bg-red-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
                            >
                                {{ $ctaText }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="sm:hidden" x-show="open" x-transition>
            <div class="space-y-1 px-2 pb-3 pt-2">
                @foreach($navLinks as $item)
                    @php
                        $href = $item['link'] ?? '#';
                        $isActive = request()->is(ltrim($href, '/'));
                    @endphp
                    <a
                        href="{{ $href }}"
                        @class([
                            'block rounded-md px-3 py-2 text-base font-medium',
                            $isActive ? 'bg-gray-100 text-black' : 'text-primary-foreground hover:bg-gray-100 hover:text-black',
                        ])
                        aria-current="{{ $isActive ? 'page' : null }}"
                    >
                        {{ $item['name'] ?? '' }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
    <div class="line"></div>
</div>
