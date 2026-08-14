<x-layouts.app>
    <x-slot:title>
        Geographic Management
    </x-slot:title>

    @php
    $canManage = auth()->user()?->hasPermission('geography.manage');
    @endphp

    <div class="mb-7">
        <p class="text-sm font-medium text-government-700">
            Administration
        </p>

        <h1 class="tupad-page-title mt-1">
            Geographic Management
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Maintain the Province, District, LGU, and BLGU hierarchy used by TUPAD records.
        </p>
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

    @if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


    {{-- <------------------------------------------- Province section ------------------------------/> --}}

    <section class="tupad-card p-6">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">
            <div>
                <h2 class="tupad-section-title">
                    Provinces
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Highest geographic level in the current project hierarchy.
                </p>
            </div>
        </div>

        @if ($canManage)
        <form
            method="POST"
            action="{{ route('admin.geography.provinces.store') }}"
            class="mt-6 grid gap-3 lg:grid-cols-[180px_1fr_160px_auto]">
            @csrf

            <input
                name="code"
                class="tupad-input"
                placeholder="Province code"
                required>

            <input
                name="name"
                class="tupad-input"
                placeholder="Province name"
                required>

            <select
                name="is_active"
                class="tupad-select">
                <option value="1">
                    Active
                </option>

                <option value="0">
                    Inactive
                </option>
            </select>

            <button
                type="submit"
                class="tupad-button-primary">
                Add Province
            </button>
        </form>
        @endif

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Code
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Province
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Districts
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            LGUs
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        @if ($canManage)
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($provinces as $province)
                    <tr>
                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $province->code }}
                        </td>

                        <td class="px-4 py-4 text-sm font-medium text-slate-800">
                            {{ $province->name }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $province->districts_count }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $province->lgus_count }}
                        </td>

                        <td class="px-4 py-4 text-sm">
                            {{ $province->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        @if ($canManage)
                        <td class="px-4 py-4 text-right">
                            <details class="inline-block text-left">
                                <summary class="cursor-pointer text-sm font-medium text-government-700">
                                    Manage
                                </summary>

                                <div class="mt-3 w-80 rounded-xl border border-slate-200 bg-white p-4 shadow-lg">
                                    <form
                                        method="POST"
                                        action="{{ route(
                                                    'admin.geography.provinces.update',
                                                    $province
                                                ) }}"
                                        class="space-y-3">
                                        @csrf
                                        @method('PUT')

                                        <input
                                            name="code"
                                            value="{{ $province->code }}"
                                            class="tupad-input"
                                            required>

                                        <input
                                            name="name"
                                            value="{{ $province->name }}"
                                            class="tupad-input"
                                            required>

                                        <select
                                            name="is_active"
                                            class="tupad-select">
                                            <option
                                                value="1"
                                                @selected($province->is_active)
                                                >
                                                Active
                                            </option>

                                            <option
                                                value="0"
                                                @selected(! $province->is_active)
                                                >
                                                Inactive
                                            </option>
                                        </select>

                                        <button class="tupad-button-primary">
                                            Save
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route(
                                                    'admin.geography.provinces.destroy',
                                                    $province
                                                ) }}"
                                        class="mt-3"
                                        onsubmit="return confirm('Remove this province?')">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="text-sm font-medium text-red-700">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </details>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>


    {{-- <------------------------------------------- District section ------------------------------/> --}}

    <section class="tupad-card mt-6 p-6">
        <h2 class="tupad-section-title">
            Districts
        </h2>

        @if ($canManage)
        <form
            method="POST"
            action="{{ route('admin.geography.districts.store') }}"
            class="mt-6 grid gap-3 lg:grid-cols-[220px_160px_1fr_150px_auto]">
            @csrf

            <select
                name="province_id"
                class="tupad-select"
                required>
                <option value="">
                    Select province
                </option>

                @foreach ($provinces->where('is_active', true) as $province)
                <option value="{{ $province->id }}">
                    {{ $province->name }}
                </option>
                @endforeach
            </select>

            <input
                name="code"
                class="tupad-input"
                placeholder="District code"
                required>

            <input
                name="name"
                class="tupad-input"
                placeholder="District name"
                required>

            <select
                name="is_active"
                class="tupad-select">
                <option value="1">
                    Active
                </option>

                <option value="0">
                    Inactive
                </option>
            </select>

            <button class="tupad-button-primary">
                Add District
            </button>
        </form>
        @endif

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Province
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Code
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            District
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            LGUs
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        @if ($canManage)
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($districts as $district)
                    <tr>
                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $district->province?->name }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $district->code }}
                        </td>

                        <td class="px-4 py-4 text-sm font-medium text-slate-800">
                            {{ $district->name }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $district->lgus_count }}
                        </td>

                        <td class="px-4 py-4 text-sm">
                            {{ $district->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        @if ($canManage)
                        <td class="px-4 py-4 text-right">
                            <form
                                method="POST"
                                action="{{ route(
                                            'admin.geography.districts.destroy',
                                            $district
                                        ) }}"
                                onsubmit="return confirm('Remove this district?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-sm font-medium text-red-700">
                                    Remove
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>


    {{-- <------------------------------------------- LGU section ------------------------------/> --}}

    <section class="tupad-card mt-6 p-6">
        <h2 class="tupad-section-title">
            LGUs
        </h2>

        @if ($canManage)
        <form
            method="POST"
            action="{{ route('admin.geography.lgus.store') }}"
            class="mt-6 grid gap-3 lg:grid-cols-3">
            @csrf

            <select
                name="province_id"
                class="tupad-select"
                required>
                <option value="">
                    Select province
                </option>

                @foreach ($provinces->where('is_active', true) as $province)
                <option value="{{ $province->id }}">
                    {{ $province->name }}
                </option>
                @endforeach
            </select>

            <select
                name="district_id"
                class="tupad-select">
                <option value="">
                    No district
                </option>

                @foreach ($districts->where('is_active', true) as $district)
                <option value="{{ $district->id }}">
                    {{ $district->province?->name }}
                    —
                    {{ $district->name }}
                </option>
                @endforeach
            </select>

            <input
                name="code"
                class="tupad-input"
                placeholder="LGU code"
                required>

            <input
                name="name"
                class="tupad-input"
                placeholder="LGU name"
                required>

            <input
                name="type"
                class="tupad-input"
                placeholder="Municipality / City">

            <select
                name="is_active"
                class="tupad-select">
                <option value="1">
                    Active
                </option>

                <option value="0">
                    Inactive
                </option>
            </select>

            <div class="lg:col-span-3">
                <button class="tupad-button-primary">
                    Add LGU
                </button>
            </div>
        </form>
        @endif

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Province
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            District
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            LGU
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Type
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            BLGUs
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        @if ($canManage)
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($lgus as $lgu)
                    <tr>
                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $lgu->province?->name }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $lgu->district?->name ?: '—' }}
                        </td>

                        <td class="px-4 py-4">
                            <p class="text-sm font-medium text-slate-800">
                                {{ $lgu->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $lgu->code }}
                            </p>
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $lgu->type ?: '—' }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $lgu->blgus_count }}
                        </td>

                        <td class="px-4 py-4 text-sm">
                            {{ $lgu->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        @if ($canManage)
                        <td class="px-4 py-4 text-right">
                            <form
                                method="POST"
                                action="{{ route(
                                            'admin.geography.lgus.destroy',
                                            $lgu
                                        ) }}"
                                onsubmit="return confirm('Remove this LGU?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-sm font-medium text-red-700">
                                    Remove
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>


    {{-- <------------------------------------------- BLGU section ------------------------------/> --}}

    <section class="tupad-card mt-6 p-6">
        <h2 class="tupad-section-title">
            BLGUs
        </h2>

        @if ($canManage)
        <form
            method="POST"
            action="{{ route('admin.geography.blgus.store') }}"
            class="mt-6 grid gap-3 lg:grid-cols-[1fr_180px_1fr_150px_auto]">
            @csrf

            <select
                name="lgu_id"
                class="tupad-select"
                required>
                <option value="">
                    Select LGU
                </option>

                @foreach ($lgus->where('is_active', true) as $lgu)
                <option value="{{ $lgu->id }}">
                    {{ $lgu->province?->name }}
                    —
                    {{ $lgu->name }}
                </option>
                @endforeach
            </select>

            <input
                name="code"
                class="tupad-input"
                placeholder="BLGU code"
                required>

            <input
                name="name"
                class="tupad-input"
                placeholder="Barangay / BLGU name"
                required>

            <select
                name="is_active"
                class="tupad-select">
                <option value="1">
                    Active
                </option>

                <option value="0">
                    Inactive
                </option>
            </select>

            <button class="tupad-button-primary">
                Add BLGU
            </button>
        </form>
        @endif

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            LGU
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Code
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            BLGU
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">
                            Status
                        </th>

                        @if ($canManage)
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">
                            Action
                        </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($blgus as $blgu)
                    <tr>
                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $blgu->lgu?->name }}
                        </td>

                        <td class="px-4 py-4 text-sm text-slate-600">
                            {{ $blgu->code }}
                        </td>

                        <td class="px-4 py-4 text-sm font-medium text-slate-800">
                            {{ $blgu->name }}
                        </td>

                        <td class="px-4 py-4 text-sm">
                            {{ $blgu->is_active ? 'Active' : 'Inactive' }}
                        </td>

                        @if ($canManage)
                        <td class="px-4 py-4 text-right">
                            <form
                                method="POST"
                                action="{{ route(
                                            'admin.geography.blgus.destroy',
                                            $blgu
                                        ) }}"
                                onsubmit="return confirm('Remove this BLGU?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-sm font-medium text-red-700">
                                    Remove
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>