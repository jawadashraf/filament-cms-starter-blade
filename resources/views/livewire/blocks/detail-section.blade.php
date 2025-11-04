<div class="overflow-hidden bg-white py-12 sm:py-18">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2">
            <div class="{{ $containerClasses }}">
                <div class="lg:max-w-lg">
                    @if(! empty($data['supertitle']))
                        <h2 class="text-base font-semibold leading-7 text-primary">
                            {{ $data['supertitle'] }}
                        </h2>
                    @endif
                    @if(! empty($data['title']))
                        <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            {{ $data['title'] }}
                        </p>
                    @endif
                    @if(! empty($data['description']))
                        <div class="mt-6 text-lg leading-8 text-gray-600">
                            {!! $data['description'] !!}
                        </div>
                    @endif
                    @if(! empty($data['features']))
                        <dl class="mt-10 max-w-xl space-y-8 text-base leading-7 text-gray-600 lg:max-w-none">
                            @foreach($data['features'] as $feature)
                                <div class="relative pl-9">
                                    <dt class="inline font-semibold text-gray-900">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-1 top-1 h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0L3.293 9.207a1 1 0 111.414-1.414L8.5 11.586l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ $feature['title'] ?? '' }}
                                    </dt>
                                    <dd class="inline">
                                        {{ $feature['description'] ?? '' }}
                                        @if(! empty($feature['button_link']))
                                            <a href="{{ $feature['button_link'] }}" class="text-sm text-primary font-semibold leading-6">
                                                {{ $feature['button_text'] ?? '' }} <span aria-hidden="true">→</span>
                                            </a>
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                    @if(! empty($data['cta_link']))
                        <div class="mt-5 text-center">
                            <a href="{{ $data['cta_link'] }}" class="inline-block rounded-md bg-red-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                {{ $data['cta_button_text'] ?? __('Learn more') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @if(! empty($data['image']))
                @if($position === 'right')
                    <img src="{{ frontend_asset($data['image'], 'DETAIL_SECTION') }}" alt="Product screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[57rem] md:-ml-4 lg:-ml-0" />
                @else
                    <div class="flex items-start justify-end lg:order-first">
                        <img src="{{ frontend_asset($data['image'], 'DETAIL_SECTION') }}" alt="Product screenshot" class="w-[48rem] max-w-none rounded-xl shadow-xl ring-1 ring-gray-400/10 sm:w-[57rem] md:-ml-4 lg:-ml-0" />
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
