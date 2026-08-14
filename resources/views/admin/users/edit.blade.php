<x-layouts.app>
    <x-slot:title>
        Edit User
    </x-slot:title>

    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a
                href="{{ route('admin.users.index') }}"
                class="text-sm font-medium text-government-700 hover:text-government-900"
            >
                ← User Management
            </a>

            <h1 class="tupad-page-title mt-3">
                Edit User Account
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $user->full_name }}
                ·
                {{ $user->username }}
            </p>
        </div>

        <span
            class="inline-flex w-fit items-center rounded-full border px-3 py-1 text-xs font-medium
            {{ $user->status->value === 'active'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
                : 'border-slate-200 bg-slate-50 text-slate-600' }}"
        >
            {{ $user->status->label() }}
        </span>
    </div>


    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif


    <form
        method="POST"
        action="{{ route('admin.users.update', $user) }}"
    >
        @csrf
        @method('PUT')

        <section class="tupad-card p-6">
            @include('admin.users._form')
        </section>

        <div class="mt-5 flex justify-end gap-3">
            <a
                href="{{ route('admin.users.index') }}"
                class="tupad-button-secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="tupad-button-primary"
            >
                Save Changes
            </button>
        </div>
    </form>


    {{-- <------------------------------------------- Security actions ------------------------------/> --}}

    <section class="tupad-card mt-8 p-6">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">
                Account Security
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Administrative actions affecting account access.
            </p>
        </div>

        <div class="mt-6 grid gap-5 xl:grid-cols-2">

            <form
                method="POST"
                action="{{ route(
                    'admin.users.password.reset',
                    $user
                ) }}"
                class="rounded-xl border border-slate-200 p-5"
            >
                @csrf
                @method('PATCH')

                <h3 class="text-sm font-semibold text-slate-800">
                    Reset Password
                </h3>

                <div class="mt-4 space-y-4">
                    <input
                        name="password"
                        type="password"
                        class="tupad-input"
                        placeholder="New password"
                        required
                    >

                    <input
                        name="password_confirmation"
                        type="password"
                        class="tupad-input"
                        placeholder="Confirm password"
                        required
                    >

                    <button
                        type="submit"
                        class="tupad-button-secondary"
                    >
                        Reset Password
                    </button>
                </div>
            </form>


            <div class="rounded-xl border border-slate-200 p-5">
                <h3 class="text-sm font-semibold text-slate-800">
                    Account Access
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Deactivating an account prevents future access and
                    terminates the account on its next protected request.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">

                    @if ($user->status->value === 'active')
                        <form
                            method="POST"
                            action="{{ route(
                                'admin.users.deactivate',
                                $user
                            ) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="tupad-button-secondary"
                            >
                                Deactivate Account
                            </button>
                        </form>
                    @else
                        <form
                            method="POST"
                            action="{{ route(
                                'admin.users.activate',
                                $user
                            ) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="tupad-button-secondary"
                            >
                                Activate Account
                            </button>
                        </form>
                    @endif

                    @if (auth()->id() !== $user->id)
                        <form
                            method="POST"
                            action="{{ route(
                                'admin.users.destroy',
                                $user
                            ) }}"
                            onsubmit="return confirm(
                                'Remove this user account?'
                            )"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 transition hover:bg-red-50"
                            >
                                Remove Account
                            </button>
                        </form>
                    @endif

                </div>
            </div>

        </div>
    </section>
</x-layouts.app>