<x-layouts.app>
    <x-slot:title>
        Create Office
    </x-slot:title>

    <div class="mb-7">
        <a
            href="{{ route('admin.offices.index') }}"
            class="text-sm font-medium text-government-700 hover:text-government-900">
            ← Office Management
        </a>

        <h1 class="tupad-page-title mt-3">
            Create Office
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Add an office that may be assigned to authorized personnel.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.offices.store') }}">
        @csrf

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
                Create Office
            </button>
        </div>
    </form>
</x-layouts.app>