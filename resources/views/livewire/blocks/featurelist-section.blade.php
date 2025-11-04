<div class="bg-white py-12 sm:py-18">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
            <div>
                @if(! empty($data['subtitle']))
                    <h2 class="text-base font-semibold leading-7 text-accent">
                        {{ $data['subtitle'] }}
                    </h2>
                @endif
                @if(! empty($data['title']))
                    <p class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                        {{ $data['title'] }}
                    </p>
                @endif
                @if(! empty($data['content']))
                    <div class="mt-6 text-base leading-7 text-gray-600">
                        {!! $data['content'] !!}
                    </div>
                @endif
            </div>
            <dl class="col-span-2 grid grid-cols-1 gap-x-8 gap-y-10 text-base leading-7 text-gray-600 sm:grid-cols-2 lg:gap-y-16">
                @foreach($features as $feature)
                    <div class="relative pl-9">
                        <dt class="font-semibold text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-0 top-1 h-5 w-5 text-accent" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0L3.293 9.207a1 1 0 111.414-1.414L8.5 11.586l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            {{ $feature['title'] ?? '' }}
                        </dt>
                        @if(! empty($feature['description']))
                            <dd class="mt-2">
                                {!! $feature['description'] !!}
                            </dd>
                        @endif
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
