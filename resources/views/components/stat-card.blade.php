@props([
'label',
'value',
'meta' => null,
'trend' => null,
])

<div class="tupad-card min-h-37.5 p-5">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-700">
                {{ $label }}
            </p>

            @if ($meta)
            <p class="mt-1 text-xs text-slate-400">
                {{ $meta }}
            </p>
            @endif
        </div>

        <div class="flex size-9 items-center justify-center rounded-xl bg-government-50 text-government-700">
            {{ $icon ?? '' }}
        </div>
    </div>

    <div class="mt-7 flex items-end justify-between gap-4">
        <p class="text-3xl font-semibold tracking-[-0.035em] text-slate-900">
            {{ $value }}
        </p>

        @if ($trend)
        <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
            {{ $trend }}
        </span>
        @endif
    </div>
</div>