<x-layouts.base
    :title="$page['title'] ?? null"
    :seo="$page['seo'] ?? []"
    :globals="$globals"
    :current-locale="$currentLocale"
    :available-locales="$availableLocales"
>
    <livewire:content-renderer :sections="$page['content'] ?? []" />
</x-layouts.base>
