@php
    $blogPath = '/' . ltrim($currentLocale . c('routes.blog'), '/');
    $breadcrumbs = [
        ['name' => __('Blog'), 'href' => $blogPath, 'current' => false],
        ['name' => $post['title'] ?? '', 'href' => "{$blogPath}/{$post['slug']}", 'current' => true],
    ];
@endphp

<x-layouts.base
    :title="$post['title'] ?? null"
    :seo="$post['seo'] ?? []"
    :globals="$globals"
    :current-locale="$currentLocale"
    :available-locales="$availableLocales"
>
    <nav class="flex py-3 px-6" aria-label="Breadcrumb">
        <div class="mx-auto max-w-3xl container">
            <ol role="list" class="flex items-center space-x-4">
                @foreach($breadcrumbs as $breadcrumb)
                    <li>
                        <div class="flex items-center">
                            <a href="{{ $breadcrumb['href'] }}" class="mr-4 text-sm font-medium text-gray-500 hover:text-gray-700" aria-current="{{ $breadcrumb['current'] ? 'page' : null }}">
                                {{ $breadcrumb['name'] }}
                            </a>
                            @if(! $breadcrumb['current'])
                                <svg class="h-5 w-5 flex-shrink-0 text-gray-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                </svg>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </nav>
    <div class="bg-white px-6 py-12 pb-2 lg:px-8">
        <div class="mx-auto max-w-3xl container text-base leading-7 text-gray-700">
            <h1 class="font-secondary mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                {{ $post['title'] ?? '' }}
            </h1>
            @if(! empty($post['short_description']))
                <p class="mt-6 text-xl leading-8 mb-5">
                    {{ $post['short_description'] }}
                </p>
            @endif
            <div class="bg-white">
                <livewire:content-renderer :sections="$post['content'] ?? []" />
            </div>
        </div>
    </div>
</x-layouts.base>
