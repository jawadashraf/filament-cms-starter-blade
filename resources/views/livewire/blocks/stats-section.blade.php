<div class="py-12">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="text-center mb-6">
            @if(! empty($data['title']))
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                    {{ $data['title'] }}
                </h2>
            @endif
            @if(! empty($data['subtitle']))
                <div class="mt-4 text-lg leading-8 text-red-300">
                    {!! $data['subtitle'] !!}
                </div>
            @endif
        </div>
        <div class="bg-red-600 mx-auto max-w-2xl lg:max-w-none rounded-lg">
            <dl class="grid grid-cols-1 gap-0.5 overflow-hidden rounded-2xl text-center sm:grid-cols-2 lg:grid-cols-{{ $gridCols }}">
                @foreach($statistics as $stat)
                    <div class="flex flex-col bg-white/5 p-8">
                        <dt class="text-sm font-semibold leading-6 text-red-300">{{ $stat['label'] ?? '' }}</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-white">{{ $stat['quantity'] ?? '' }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</div>
