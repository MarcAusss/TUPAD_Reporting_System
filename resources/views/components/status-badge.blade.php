@props([
'status',
])

@php
$classes = match ($status) {
'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',

'Approved' => 'bg-blue-50 text-blue-700 border-blue-100',

'For Compliance' => 'bg-amber-50 text-amber-700 border-amber-100',

'For Approval' => 'bg-violet-50 text-violet-700 border-violet-100',

'For Payment' => 'bg-cyan-50 text-cyan-700 border-cyan-100',

'On-going Implementation' => 'bg-indigo-50 text-indigo-700 border-indigo-100',

default => 'bg-slate-50 text-slate-600 border-slate-200',
};
@endphp

<span
    {{ $attributes->merge([
        'class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-medium {$classes}"
    ]) }}>
    <span class="size-1.5 rounded-full bg-current"></span>

    {{ $status }}
</span>