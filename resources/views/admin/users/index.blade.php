<x-layouts.app>
    <x-slot:title>
        User Management
    </x-slot:title>

    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-government-700">
                Administration
            </p>

            <h1 class="tupad-page-title mt-1">
                User Management
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage authorized personnel, access levels,
                office assignments, and account status.
            </p>
        </div>

        <a
            href="{{ route('admin.users.create') }}"
            class="tupad-button-primary">
            Add User
        </a>
    </div>


    @if (session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
    @endif


    {{-- <------------------------------------------- Filters ------------------------------/> --}}

    <form
        method="GET"
        action="{{ route('admin.users.index') }}"
        class="tupad-card mb-5 p-4">
        <div class="grid gap-3 lg:grid-cols-[minmax(240px,1fr)_200px_220px_170px_auto]">

            <input
                name="search"
                type="search"
                class="tupad-input"
                value="{{ request('search') }}"
                placeholder="Search user, position, username...">

            <select
                name="role"
                class="tupad-select">
                <option value="">
                    All roles
                </option>

                @foreach ($roles as $role)
                <option
                    value="{{ $role->id }}"
                    @selected(
                    request('role')==$role->id
                    )
                    >
                    {{ $role->name }}
                </option>
                @endforeach
            </select>

            <select
                name="office"
                class="tupad-select">
                <option value="">
                    All offices
                </option>

                @foreach ($offices as $office)
                <option
                    value="{{ $office->id }}"
                    @selected(
                    request('office')==$office->id
                    )
                    >
                    {{ $office->short_name ?: $office->name }}
                </option>
                @endforeach
            </select>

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
                    href="{{ route('admin.users.index') }}"
                    class="tupad-button-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>


    {{-- <------------------------------------------- User table ------------------------------/> --}}

    <div class="tupad-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">

                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Personnel
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Office
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Role
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Assignment
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-medium text-slate-500">
                            Last Login
                        </th>

                        <th class="px-5 py-4 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($users as $user)
                    <tr class="transition hover:bg-slate-50/70">

                        <td class="px-5 py-4">
                            <p class="text-sm font-medium text-slate-800">
                                {{ $user->full_name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $user->username }}
                                @if ($user->position)
                                · {{ $user->position }}
                                @endif
                            </p>
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-600">
                            {{ $user->office?->short_name
                                    ?: $user->office?->name
                                    ?: '—' }}
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-600">
                            {{ $user->role?->name ?? '—' }}
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-600">
                            {{ $user->lgu?->name
                                    ?? $user->district?->name
                                    ?? $user->province?->name
                                    ?? 'National / Unrestricted' }}
                        </td>

                        <td class="px-5 py-4">
                            <span
                                class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium
                                    {{ $user->status->value === 'active'
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                                        : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                                {{ $user->status->label() }}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-sm text-slate-500">
                            {{ $user->last_login_at
                                    ? $user->last_login_at->format('M d, Y h:i A')
                                    : 'Never' }}
                        </td>

                        <td class="px-5 py-4 text-right">
                            <a
                                href="{{ route(
                                        'admin.users.edit',
                                        $user
                                    ) }}"
                                class="text-sm font-medium text-government-700 hover:text-government-900">
                                Manage
                            </a>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td
                            colspan="7"
                            class="px-6 py-16 text-center">
                            <p class="text-sm font-medium text-slate-700">
                                No user accounts found.
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Adjust the filters or create an account.
                            </p>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>


        @if ($users->hasPages())
        <div class="border-t border-slate-100 px-5 py-4">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</x-layouts.app>