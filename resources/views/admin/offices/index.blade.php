<x-layouts.app>
    <x-slot:title>
        Office Management
    </x-slot:title>

    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-government-700">
                Administration
            </p>

            <h1 class="tupad-page-title mt-1">
                Office Management
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Maintain offices used for personnel assignment and administrative ownership.
            </p>
        </div>

        <a
            href="{{ route('admin.offices.create') }}"
            class="tupad-button-primary">
            Add Office
        </a>
    </div>


    @if (session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
    </div>
    @endif


    <form
        method="GET"
        action="{{ route('admin.offices.index') }}"
        class="tupad-card mb-5 p-4">
        <div class="grid gap-3 lg:grid-cols-[minmax(260px,1fr)_180px_auto]">
            <input
                name="search"
                type="search"
                class="tupad-input"
                value="{{ request('search') }}"
                placeholder="Search office code or name...">

            <select
                name="status"
                class="tupad-select">
                <option value="">
                    All status
                </option>

                <option
                    value="active"
                    @selected(
                    request('status')==='active'
                    )>
                    Active
                </option>

                <option
                    value="inactive"
                    @selected(
                    request('status')==='inactive'
                    )>
                    Inactive
                </option>
            </select>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="tupad-button-primary">
                    Filter
                </button>

                <a
                    href="{{ route('admin.offices.index') }}"
                    class="tupad-button-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>


    <div class="tupad-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Office
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Type
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Address
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Users
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($offices as $office)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="px-5 py-4">
                            <p class="text-sm font-medium text-slate-800">
                                {{ $office->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $office->code }}

                                @if ($office->short_name)
                                · {{ $office->short_name }}
                                @endif
                            </p>
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-600">
                            {{ $office->office_type ?: '—' }}
                        </td>

                        <td class="max-w-xs px-5 py-4 text-sm text-slate-600">
                            {{ $office->address ?: '—' }}
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-600">
                            {{ number_format(
                                    $office->users_count
                                ) }}
                        </td>

                        <td class="px-5 py-4">
                            <span
                                class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium
                                    {{ $office->is_active
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                        : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                                {{ $office->is_active
                                        ? 'Active'
                                        : 'Inactive' }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-right">
                            <a
                                href="{{ route(
                                        'admin.offices.edit',
                                        $office
                                    ) }}"
                                class="text-sm font-medium text-government-700 hover:text-government-900">
                                Manage
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td
                            colspan="6"
                            class="px-6 py-16 text-center">
                            <p class="text-sm font-medium text-slate-700">
                                No offices found.
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Adjust the filters or create an office.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($offices->hasPages())
        <div class="border-t border-slate-100 px-5 py-4">
            {{ $offices->links() }}
        </div>
        @endif
    </div>
</x-layouts.app>