<x-layouts.app :title="'Agenda'">

    <div class="mx-auto w-full max-w-7xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Agenda
                </h1>

                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">

                    @if (auth()->user()->isProfessional())
                        Tu agenda de citas.
                    @else
                        Gestiona las citas de {{ $clinic?->name ?? 'la clínica' }}.
                    @endif

                </p>
            </div>

            <a
                href="{{ route('appointments.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
            >
                + Nueva cita
            </a>

        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500">
                    Citas de hoy
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $stats['today'] }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500">
                    Programadas
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $stats['scheduled'] }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500">
                    Confirmadas
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $stats['confirmed'] }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500">
                    Atendidas
                </p>

                <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                    {{ $stats['completed'] }}
                </p>
            </div>

        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <div
                id="appointments-calendar"
                wire:ignore
                data-events-url="{{ route('appointments.events') }}"
                data-create-url="{{ route('appointments.create') }}"
            ></div>

        </div>

    </div>

</x-layouts.app>