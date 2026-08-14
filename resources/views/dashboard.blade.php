<x-layouts.app>
    <x-slot:title>
        National Overview
    </x-slot:title>

    {{-- <------------------------------------------- Page heading ------------------------------/> --}}

    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-government-700">
                TUPAD Program Monitoring
            </p>

            <h1 class="tupad-page-title mt-1">
                Program Overview
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Consolidated monitoring of allocations, projects,
                beneficiaries, implementation, and financial utilization.
            </p>
        </div>

        <button
            type="button"
            class="tupad-button-secondary">
            01–14 Aug 2026

            <svg
                class="size-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8">
                <path d="m8 10 4 4 4-4" />
            </svg>
        </button>
    </div>


    {{-- <------------------------------------------- Top statistics ------------------------------/> --}}

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="Total ADLs"
            value="24"
            meta="Active funding records"
            trend="+3" />

        <x-stat-card
            label="Total Grant Amount"
            value="₱82.4M"
            meta="Current recorded grants" />

        <x-stat-card
            label="Allocated Amount"
            value="₱64.8M"
            meta="78.6% utilization"
            trend="78.6%" />

        <x-stat-card
            label="Remaining Balance"
            value="₱17.6M"
            meta="Available for allocation" />
    </div>


    {{-- <------------------------------------------- Main overview ------------------------------/> --}}

    <div class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(310px,0.75fr)]">
        <section class="tupad-card p-5 sm:p-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-800">
                        ADL Utilization
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Monthly allocation utilization
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-2xl font-semibold text-slate-900">
                        78.6%
                    </p>

                    <p class="text-xs text-emerald-600">
                        +4.2% this month
                    </p>
                </div>
            </div>

            <div class="mt-8 h-72.5">
                <svg
                    viewBox="0 0 800 300"
                    class="h-full w-full"
                    preserveAspectRatio="none">
                    <defs>
                        <linearGradient
                            id="areaGradient"
                            x1="0"
                            y1="0"
                            x2="0"
                            y2="1">
                            <stop
                                offset="0%"
                                stop-color="#4e82a8"
                                stop-opacity=".22" />

                            <stop
                                offset="100%"
                                stop-color="#4e82a8"
                                stop-opacity="0" />
                        </linearGradient>
                    </defs>

                    <path
                        d="M0,240
                           C55,220 70,230 110,205
                           S175,225 220,180
                           S295,190 330,150
                           S390,170 430,120
                           S500,150 540,105
                           S610,135 650,80
                           S720,105 800,45
                           L800,300
                           L0,300 Z"
                        fill="url(#areaGradient)" />

                    <path
                        d="M0,240
                           C55,220 70,230 110,205
                           S175,225 220,180
                           S295,190 330,150
                           S390,170 430,120
                           S500,150 540,105
                           S610,135 650,80
                           S720,105 800,45"
                        fill="none"
                        stroke="#356888"
                        stroke-width="3"
                        stroke-linecap="round" />
                </svg>
            </div>
        </section>


        {{-- <------------------------------------------- Project status ------------------------------/> --}}

        <section class="tupad-card p-5 sm:p-6">
            <div>
                <p class="text-sm font-medium text-slate-800">
                    Project Status
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Current project distribution
                </p>
            </div>

            <div class="mt-6 space-y-5">
                @foreach ([
                ['Profiling', 38, '38%'],
                ['Evaluation', 24, '24%'],
                ['Approval', 16, '16%'],
                ['Implementation', 64, '64%'],
                ['Payment', 28, '28%'],
                ] as [$label, $value, $percent])
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-slate-600">
                            {{ $label }}
                        </span>

                        <span class="font-medium text-slate-800">
                            {{ $value }}
                        </span>
                    </div>

                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div
                            class="h-full rounded-full bg-government-600"
                            style="width: {{ $percent }}"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </div>


    {{-- <------------------------------------------- Performance ------------------------------/> --}}

    <section class="mt-10">
        <x-section-header
            title="Project Performance"
            description="Monitoring by geographic assignment">
            <x-slot:actions>
                <button class="tupad-button-secondary">
                    Province
                </button>
            </x-slot:actions>
        </x-section-header>

        <div class="tupad-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-100 text-left">
                            <th class="px-6 py-4 text-xs font-medium text-slate-400">
                                Province / Area
                            </th>

                            <th class="px-6 py-4 text-xs font-medium text-slate-400">
                                Projects
                            </th>

                            <th class="px-6 py-4 text-xs font-medium text-slate-400">
                                Beneficiaries
                            </th>

                            <th class="px-6 py-4 text-xs font-medium text-slate-400">
                                Utilization
                            </th>

                            <th class="px-6 py-4 text-xs font-medium text-slate-400">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ([
                        ['Sample Province A', '42', '2,140', '82%', 'On-going Implementation'],
                        ['Sample Province B', '35', '1,780', '74%', 'For Approval'],
                        ['Sample Province C', '28', '1,265', '68%', 'For Compliance'],
                        ['Sample Province D', '21', '980', '91%', 'Completed'],
                        ] as $row)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4 text-sm font-medium text-slate-800">
                                {{ $row[0] }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $row[1] }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $row[2] }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex min-w-37.5 items-center gap-3">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                        <div
                                            class="h-full rounded-full bg-government-600"
                                            style="width: {{ $row[3] }}"></div>
                                    </div>

                                    <span class="text-xs font-medium text-slate-600">
                                        {{ $row[3] }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <x-status-badge :status="$row[4]" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>


    {{-- <------------------------------------------- Priority items ------------------------------/> --}}

    <section class="mt-10">
        <x-section-header
            title="Priority Items"
            description="Records requiring operational attention" />

        <div class="grid gap-5 lg:grid-cols-3">
            @foreach ([
            [
            'Compliance Required',
            '12 projects have outstanding compliance requirements.',
            'Review Projects',
            ],
            [
            'Pending Approval',
            '8 evaluated projects are awaiting approval action.',
            'View Approvals',
            ],
            [
            'For Payment',
            '15 projects have completed post-documentation.',
            'Review Payments',
            ],
            ] as $item)
            <article class="tupad-card p-5">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 size-2.5 shrink-0 rounded-full bg-amber-500"></div>

                    <div>
                        <h3 class="text-sm font-semibold text-slate-800">
                            {{ $item[0] }}
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            {{ $item[1] }}
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    class="tupad-button-secondary mt-6 w-full">
                    {{ $item[2] }}
                </button>
            </article>
            @endforeach
        </div>
    </section>
</x-layouts.app>