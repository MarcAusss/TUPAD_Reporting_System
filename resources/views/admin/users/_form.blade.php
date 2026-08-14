@php
$editing = isset($user);
@endphp

<div class="grid gap-5 lg:grid-cols-2">

    <div>
        <label
            for="office_id"
            class="mb-2 block text-sm font-medium text-slate-700">
            Office
        </label>

        <select
            id="office_id"
            name="office_id"
            class="tupad-select"
            required>
            <option value="">
                Select office
            </option>

            @foreach ($offices as $office)
            <option
                value="{{ $office->id }}"
                @selected(
                old( 'office_id' ,
                $user->office_id ?? null
                ) == $office->id
                )
                >
                {{ $office->name }}
            </option>
            @endforeach
        </select>

        @error('office_id')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="role_id"
            class="mb-2 block text-sm font-medium text-slate-700">
            Access Level
        </label>

        <select
            id="role_id"
            name="role_id"
            class="tupad-select"
            required>
            <option value="">
                Select access level
            </option>

            @foreach ($roles as $role)
            <option
                value="{{ $role->id }}"
                @selected(
                old( 'role_id' ,
                $user->role_id ?? null
                ) == $role->id
                )
                >
                {{ $role->name }}
            </option>
            @endforeach
        </select>

        @error('role_id')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="first_name"
            class="mb-2 block text-sm font-medium text-slate-700">
            First Name
        </label>

        <input
            id="first_name"
            name="first_name"
            type="text"
            class="tupad-input"
            required
            value="{{ old(
                'first_name',
                $user->first_name ?? ''
            ) }}">

        @error('first_name')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="middle_name"
            class="mb-2 block text-sm font-medium text-slate-700">
            Middle Name
            <span class="font-normal text-slate-400">
                Optional
            </span>
        </label>

        <input
            id="middle_name"
            name="middle_name"
            type="text"
            class="tupad-input"
            value="{{ old(
                'middle_name',
                $user->middle_name ?? ''
            ) }}">

        @error('middle_name')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="last_name"
            class="mb-2 block text-sm font-medium text-slate-700">
            Last Name
        </label>

        <input
            id="last_name"
            name="last_name"
            type="text"
            class="tupad-input"
            required
            value="{{ old(
                'last_name',
                $user->last_name ?? ''
            ) }}">

        @error('last_name')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="position"
            class="mb-2 block text-sm font-medium text-slate-700">
            Position
        </label>

        <input
            id="position"
            name="position"
            type="text"
            class="tupad-input"
            required
            value="{{ old(
                'position',
                $user->position ?? ''
            ) }}">

        @error('position')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="username"
            class="mb-2 block text-sm font-medium text-slate-700">
            Username
        </label>

        <input
            id="username"
            name="username"
            type="text"
            autocomplete="off"
            class="tupad-input"
            required
            value="{{ old(
                'username',
                $user->username ?? ''
            ) }}">

        @error('username')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="email"
            class="mb-2 block text-sm font-medium text-slate-700">
            Email
            <span class="font-normal text-slate-400">
                Optional
            </span>
        </label>

        <input
            id="email"
            name="email"
            type="email"
            class="tupad-input"
            value="{{ old(
                'email',
                $user->email ?? ''
            ) }}">

        @error('email')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>

</div>


{{-- <------------------------------------------- Geographic scope ------------------------------/> --}}

<div class="mt-8 border-t border-slate-100 pt-7">
    <div class="mb-5">
        <h3 class="text-sm font-semibold text-slate-900">
            Geographic Assignment
        </h3>

        <p class="mt-1 text-xs leading-5 text-slate-400">
            Apply geographic restrictions where required by the user's access level.
        </p>
    </div>

    <div class="grid gap-5 lg:grid-cols-3">

        <div>
            <label
                for="province_id"
                class="mb-2 block text-sm font-medium text-slate-700">
                Province
            </label>

            <select
                id="province_id"
                name="province_id"
                class="tupad-select">
                <option value="">
                    No province assignment
                </option>

                @foreach ($provinces as $province)
                <option
                    value="{{ $province->id }}"
                    @selected(
                    old( 'province_id' ,
                    $user->province_id ?? null
                    ) == $province->id
                    )
                    >
                    {{ $province->name }}
                </option>
                @endforeach
            </select>
        </div>


        <div>
            <label
                for="district_id"
                class="mb-2 block text-sm font-medium text-slate-700">
                District
            </label>

            <select
                id="district_id"
                name="district_id"
                class="tupad-select">
                <option value="">
                    No district assignment
                </option>

                @foreach ($districts as $district)
                <option
                    value="{{ $district->id }}"
                    @selected(
                    old( 'district_id' ,
                    $user->district_id ?? null
                    ) == $district->id
                    )
                    >
                    {{ $district->name }}
                </option>
                @endforeach
            </select>
        </div>


        <div>
            <label
                for="lgu_id"
                class="mb-2 block text-sm font-medium text-slate-700">
                LGU
            </label>

            <select
                id="lgu_id"
                name="lgu_id"
                class="tupad-select">
                <option value="">
                    No LGU assignment
                </option>

                @foreach ($lgus as $lgu)
                <option
                    value="{{ $lgu->id }}"
                    @selected(
                    old( 'lgu_id' ,
                    $user->lgu_id ?? null
                    ) == $lgu->id
                    )
                    >
                    {{ $lgu->name }}
                </option>
                @endforeach
            </select>
        </div>

    </div>
</div>


{{-- <------------------------------------------- Account status ------------------------------/> --}}

<div class="mt-8 border-t border-slate-100 pt-7">
    <label
        for="status"
        class="mb-2 block text-sm font-medium text-slate-700">
        Account Status
    </label>

    <select
        id="status"
        name="status"
        class="tupad-select max-w-sm"
        required>
        <option
            value="active"
            @selected(
            old( 'status' ,
            $user->status->value ?? 'active'
            ) === 'active'
            )
            >
            Active
        </option>

        <option
            value="inactive"
            @selected(
            old( 'status' ,
            $user->status->value ?? ''
            ) === 'inactive'
            )
            >
            Inactive
        </option>
    </select>
</div>


@if (! $editing)

{{-- <------------------------------------------- Initial password ------------------------------/> --}}

<div class="mt-8 border-t border-slate-100 pt-7">
    <div class="grid gap-5 lg:grid-cols-2">

        <div>
            <label
                for="password"
                class="mb-2 block text-sm font-medium text-slate-700">
                Initial Password
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="tupad-input"
                required>

            @error('password')
            <p class="mt-2 text-xs text-red-600">
                {{ $message }}
            </p>
            @enderror
        </div>


        <div>
            <label
                for="password_confirmation"
                class="mb-2 block text-sm font-medium text-slate-700">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="tupad-input"
                required>
        </div>

    </div>

    <p class="mt-3 text-xs leading-5 text-slate-400">
        Use at least 12 characters with uppercase, lowercase,
        numbers, and symbols.
    </p>
</div>

@endif