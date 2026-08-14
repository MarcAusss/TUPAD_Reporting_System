<header class="sticky top-0 z-30 border-b border-slate-100 bg-white/95 backdrop-blur">
    <div class="flex h-18.5 items-center gap-4 px-5 sm:px-7 lg:px-8">
        <button
            type="button"
            class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 lg:hidden"
            @click="sidebarOpen = true">
            <svg
                class="size-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>

        <div class="hidden min-w-0 items-center gap-2 text-sm md:flex">
            <span class="text-slate-400">
                Menu
            </span>

            <span class="text-slate-300">
                /
            </span>

            <span class="truncate font-medium text-slate-700">
                {{ $title ?? 'Dashboard' }}
            </span>
        </div>

        <div class="mx-auto hidden w-full max-w-90 lg:block">
            <label class="relative block">
                <span class="sr-only">
                    Search
                </span>

                <svg
                    class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>

                <input
                    type="search"
                    placeholder="Search"
                    class="h-10 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-government-500 focus:ring-2 focus:ring-government-100">
            </label>
        </div>

        <div
            class="ml-auto flex items-center gap-3"
            x-data="{ profileOpen: false }">
            <button
                type="button"
                class="relative flex size-10 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-50"
                aria-label="Notifications">
                <svg
                    class="size-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                    <path d="M10 21h4" />
                </svg>
            </button>

            <div class="relative">
                <button
                    type="button"
                    class="flex items-center gap-3 rounded-xl px-2 py-1.5 transition hover:bg-slate-50"
                    @click="profileOpen = !profileOpen"
                    @click.outside="profileOpen = false">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-medium text-slate-800">
                            {{ auth()->user()->full_name ?: auth()->user()->username }}
                        </p>

                        <p class="text-[11px] text-slate-400">
                            {{ auth()->user()->role?->name ?? 'User' }}
                        </p>
                    </div>

                    <div
                        class="flex size-10 items-center justify-center rounded-full bg-government-700 text-sm font-semibold text-white">
                        {{ strtoupper(
                    substr(auth()->user()->first_name ?? auth()->user()->username, 0, 1)
                ) }}
                    </div>

                    <svg
                        class="hidden size-4 text-slate-400 sm:block"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path d="m8 10 4 4 4-4" />
                    </svg>
                </button>

                <div
                    x-cloak
                    x-show="profileOpen"
                    x-transition
                    class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg shadow-slate-200/50">
                    <div class="border-b border-slate-100 px-3 py-3">
                        <p class="text-sm font-medium text-slate-800">
                            {{ auth()->user()->full_name ?: auth()->user()->username }}
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            {{ auth()->user()->office?->short_name ?? auth()->user()->office?->name }}
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="mt-2">
                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                            <svg
                                class="size-4"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M10 17l5-5-5-5" />
                                <path d="M15 12H3" />
                                <path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5" />
                            </svg>

                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>