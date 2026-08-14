<x-layouts.app>
    <x-slot:title>
        Create User
    </x-slot:title>

    <div class="mb-7">
        <a
            href="{{ route('admin.users.index') }}"
            class="text-sm font-medium text-government-700 hover:text-government-900">
            ← User Management
        </a>

        <h1 class="tupad-page-title mt-3">
            Create User Account
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Create an authorized personnel account and assign its access scope.
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.users.store') }}">
        @csrf

        <section class="tupad-card p-6">
            @include('admin.users._form')
        </section>

        <div class="mt-5 flex justify-end gap-3">
            <a
                href="{{ route('admin.users.index') }}"
                class="tupad-button-secondary">
                Cancel
            </a>

            <button
                type="submit"
                class="tupad-button-primary">
                Create Account
            </button>
        </div>
    </form>
</x-layouts.app>