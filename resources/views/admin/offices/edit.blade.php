<x-layouts.app>
    <x-slot:title>
        Edit Office
    </x-slot:title>

    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a
                href="{{ route('admin.offices.index') }}"
                class="text-sm font-medium text-government-700 hover:text-government-900">
                ← Office Management
            </a>

            <h1 class="tupad-page-title mt-3">
                Edit Office
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $office->code }}
                ·
                {{ $office->name }}
            </p>
        </div>

        <span
            class="inline-flex w-fit rounded-full border px-3 py-1 text-xs font-medium
            {{ $office->is_active
                ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                : 'border-slate-200 bg-slate-50 text-slate-600' }}">
            {{ $office->is_active
                ? 'Active'
                : 'Inactive' }}
        </span>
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
        method="POST"
        action="{{ route(
            'admin.offices.update',
            $office
        ) }}">
        @csrf
        @method('PUT')

        <section class="tupad-card p-6">
            @include('admin.offices._form')
        </section>

        <div class="mt-5 flex justify-end gap-3">
            <a
                href="{{ route('admin.offices.index') }}"
                class="tupad-button-secondary">
                Cancel
            </a>

            <button
                type="submit"
                class="tupad-button-primary">
                Save Changes
            </button>
        </div>
    </form>


    <section class="tupad-card mt-8 p-6">
        <h2 class="text-lg font-semibold text-slate-900">
            Office Status
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Control whether this office can be selected for new assignments.
        </p>

        <div class="mt-5 flex flex-wrap gap-3">
            @if ($office->is_active)
            <form
                method="POST"
                action="{{ route(
                        'admin.offices.deactivate',
                        $office
                    ) }}">
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="tupad-button-secondary">
                    Deactivate Office
                </button>
            </form>
            @else
            <form
                method="POST"
                action="{{ route(
                        'admin.offices.activate',
                        $office
                    ) }}">
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="tupad-button-secondary">
                    Activate Office
                </button>
            </form>
            @endif

            @if ($office->users()->count() === 0)
            <form
                method="POST"
                action="{{ route(
                        'admin.offices.destroy',
                        $office
                    ) }}"
                onsubmit="return confirm(
                        'Remove this office?'
                    )">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 transition hover:bg-red-50">
                    Remove Office
                </button>
            </form>
            @endif
        </div>
    </section>
</x-layouts.app>