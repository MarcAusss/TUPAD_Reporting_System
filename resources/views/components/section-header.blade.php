@props([
'title',
'description' => null,
])

<div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
    <div>
        <h2 class="tupad-section-title">
            {{ $title }}
        </h2>

        @if ($description)
        <p class="mt-1 text-sm text-slate-400">
            {{ $description }}
        </p>
        @endif
    </div>

    @if (isset($actions))
    <div class="flex items-center gap-2">
        {{ $actions }}
    </div>
    @endif
</div>