<div class="grid gap-5 lg:grid-cols-2">

    <div>
        <label
            for="code"
            class="mb-2 block text-sm font-medium text-slate-700">
            Office Code
        </label>

        <input
            id="code"
            name="code"
            type="text"
            class="tupad-input"
            value="{{ old(
                'code',
                $office->code ?? ''
            ) }}"
            required>

        @error('code')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="short_name"
            class="mb-2 block text-sm font-medium text-slate-700">
            Short Name
        </label>

        <input
            id="short_name"
            name="short_name"
            type="text"
            class="tupad-input"
            value="{{ old(
                'short_name',
                $office->short_name ?? ''
            ) }}">

        @error('short_name')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div class="lg:col-span-2">
        <label
            for="name"
            class="mb-2 block text-sm font-medium text-slate-700">
            Office Name
        </label>

        <input
            id="name"
            name="name"
            type="text"
            class="tupad-input"
            value="{{ old(
                'name',
                $office->name ?? ''
            ) }}"
            required>

        @error('name')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="office_type"
            class="mb-2 block text-sm font-medium text-slate-700">
            Office Type
        </label>

        <input
            id="office_type"
            name="office_type"
            type="text"
            class="tupad-input"
            placeholder="Regional Office, Provincial Office, Field Office..."
            value="{{ old(
                'office_type',
                $office->office_type ?? ''
            ) }}">

        @error('office_type')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div>
        <label
            for="is_active"
            class="mb-2 block text-sm font-medium text-slate-700">
            Status
        </label>

        <select
            id="is_active"
            name="is_active"
            class="tupad-select"
            required>
            <option
                value="1"
                @selected(
                old( 'is_active' ,
                isset($office)
                ? (int) $office->is_active
                : 1
                ) == 1
                )
                >
                Active
            </option>

            <option
                value="0"
                @selected(
                old( 'is_active' ,
                isset($office)
                ? (int) $office->is_active
                : 1
                ) == 0
                )
                >
                Inactive
            </option>
        </select>

        @error('is_active')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>


    <div class="lg:col-span-2">
        <label
            for="address"
            class="mb-2 block text-sm font-medium text-slate-700">
            Address
        </label>

        <textarea
            id="address"
            name="address"
            rows="3"
            class="tupad-input">{{ old(
            'address',
            $office->address ?? ''
        ) }}</textarea>

        @error('address')
        <p class="mt-2 text-xs text-red-600">
            {{ $message }}
        </p>
        @enderror
    </div>

</div>