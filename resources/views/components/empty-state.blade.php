@props([
    'title' => 'No records found.',
    'description' => null,
])

<div class="px-6 py-16 text-center">
    <div class="mx-auto flex size-11 items-center justify-center rounded-xl bg-slate-50 text-slate-400">
        <svg
            class="size-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8"
        >
            <path d="M4 6h16M4 12h16M4 18h10" />
        </svg>
    </div>

    <p class="mt-4 text-sm font-medium text-slate-700">
        {{ $title }}
    </p>

    @if ($description)
        <p class="mt-1 text-sm text-slate-400">
            {{ $description }}
        </p>
    @endif
</div>