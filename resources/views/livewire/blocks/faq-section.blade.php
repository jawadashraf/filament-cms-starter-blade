<div class="bg-white">
    <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8 lg:py-40">
        <div class="mx-auto max-w-4xl divide-y divide-gray-900/10">
            @if(! empty($data['title']))
                <h2 class="text-2xl font-bold leading-10 tracking-tight text-gray-900">
                    {{ $data['title'] }}
                </h2>
            @endif
            <dl class="mt-10 space-y-6 divide-y divide-gray-900/10">
                @foreach($questions as $index => $faq)
                    <div x-data="{ open: false }" class="pt-6">
                        <dt>
                            <button
                                type="button"
                                x-on:click="open = ! open"
                                class="flex w-full items-start justify-between text-left text-gray-900"
                            >
                                <span class="text-base font-semibold leading-7">
                                    {{ $faq['question'] ?? '' }}
                                </span>
                                <span class="ml-6 flex h-7 items-center">
                                    <svg x-show="! open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                    </svg>
                                </span>
                            </button>
                        </dt>
                        <dd x-show="open" x-transition x-cloak class="mt-2">
                            @livewire('blocks.rich-editor', ['data' => ['content' => $faq['answer'] ?? '']], key('faq-'.$index))
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
