<div class="p-6">
    <div class="rounded-md border border-dashed border-gray-300 bg-white p-6">
        <p class="text-sm text-gray-500">
            Unknown block type: {{ $type }}
        </p>
        <pre class="mt-4 overflow-x-auto text-xs">{{ json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
    </div>
</div>
