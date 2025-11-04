@php
    $basePath = $meta['base_path'] ?? '/' . request()->path();
    $basePathNormalized = rtrim($basePath, '/');
    $currentPage = $meta['current_page'] ?? 1;
    $lastPage = $meta['last_page'] ?? 1;
    $perPage = $meta['per_page'] ?? count($posts);
@endphp

<div class="bg-white">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="flex flex-col items-start justify-between">
                    <div class="relative w-full">
                        @if(! empty($post['featured_image']))
                            <img
                                src="{{ frontend_asset($post['featured_image'], 'BLOG_CARD') }}"
                                alt="{{ $post['title'] ?? '' }}"
                                class="aspect-[16/9] w-full rounded-2xl bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]"
                            />
                        @endif
                        <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>
                    </div>
                    <div class="max-w-xl">
                        <div class="mt-8 flex items-center gap-x-4 text-xs">
                            @if(! empty($post['datetime_readable']))
                                <time datetime="{{ $post['datetime'] ?? '' }}" class="text-gray-500">
                                    {{ $post['datetime_readable'] }}
                                </time>
                            @endif
                        </div>
                        <div class="group relative">
                            <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                                <a href="{{ "{$basePathNormalized}/{$post['slug']}" }}">
                                    <span class="absolute inset-0"></span>
                                    {{ $post['title'] ?? '' }}
                                </a>
                            </h3>
                            @if(! empty($post['short_description']))
                                <p class="mt-3 line-clamp-3 text-sm leading-6 text-gray-600">
                                    {{ $post['short_description'] }}
                                </p>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
    <div class="flex justify-center items-center py-10">
        <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
            @php
                $prevPage = max($currentPage - 1, 1);
                $nextPage = min($currentPage + 1, $lastPage);
                $buildUrl = function ($page) use ($basePathNormalized) {
                    return url($basePathNormalized) . '?page=' . $page;
                };
            @endphp
            <a href="{{ $buildUrl($prevPage) }}" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                <span class="sr-only">Previous</span>
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            @for($page = 1; $page <= $lastPage; $page++)
                <a
                    href="{{ $buildUrl($page) }}"
                    @class([
                        'relative inline-flex items-center px-4 py-2 text-sm font-semibold ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0',
                        'relative z-10 bg-red-600 text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600' => $page === $currentPage,
                    ])
                >
                    {{ $page }}
                </a>
            @endfor
            <a href="{{ $buildUrl($nextPage) }}" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                <span class="sr-only">Next</span>
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5L15.75 12l-7.5 7.5" />
                </svg>
            </a>
        </nav>
    </div>
</div>
