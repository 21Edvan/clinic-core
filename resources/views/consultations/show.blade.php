<x-layouts.app :title="'Consulta clínica'">

    <div class="mx-auto w-full max-w-5xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div>

                <p class="text-sm font-medium text-zinc-500">
                    Expediente clínico
                </p>

                <h1 class="mt-1 text-2xl font-bold">
                    {{ $consultation->patient->full_name }}
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    {{ $consultation->consultation_date->format(
                        'd/m/Y h:i A'
                    ) }}
                    ·
                    {{ $consultation->professional->name }}
                </p>

            </div>

            <div class="flex gap-2">

                <a
                    href="{{ route(
                        'patients.show',
                        $consultation->patient
                    ) }}"
                    class="rounded-lg border border-zinc-300 px-4 py-2 text-sm dark:border-zinc-700"
                >
                    Expediente
                </a>

                @if (
                    $consultation->professional_id
                        === auth()->id()
                )

                    <a
                        href="{{ route(
                            'consultations.edit',
                            $consultation
                        ) }}"
                        class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                    >
                        Editar
                    </a>

                @endif

            </div>

        </div>

        <div class="space-y-6">

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                    Motivo de consulta
                </h2>

                <p class="mt-3 whitespace-pre-line text-zinc-900 dark:text-zinc-200">
                    {{ $consultation->chief_complaint }}
                </p>

            </section>

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                    Evaluación clínica
                </h2>

                <p class="mt-3 whitespace-pre-line text-zinc-900 dark:text-zinc-200">
                    {{ $consultation->clinical_evaluation }}
                </p>

            </section>

            <div class="grid gap-6 md:grid-cols-2">

                <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                        Diagnóstico
                    </h2>

                    <p class="mt-3 whitespace-pre-line">
                        {{ $consultation->diagnosis
                            ?: 'No registrado.'
                        }}
                    </p>

                </section>

                <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                        Indicaciones
                    </h2>

                    <p class="mt-3 whitespace-pre-line">
                        {{ $consultation->indications
                            ?: 'No registradas.'
                        }}
                    </p>

                </section>

            </div>

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                    {{ $clinic?->services_label ?? 'Servicios' }}
                </h2>

                @if ($consultation->services->isEmpty())

                    <p class="mt-3 text-sm text-zinc-500">
                        No se registraron servicios.
                    </p>

                @else

                    <div class="mt-4 divide-y divide-zinc-200 dark:divide-zinc-800">

                        @foreach ($consultation->services as $service)

                            <div class="flex items-center justify-between py-3">

                                <span class="font-medium">
                                    {{ $service->name }}
                                </span>

                                <span class="text-sm text-zinc-500">
                                    L {{ number_format(
                                        $service->pivot->unit_price,
                                        2
                                    ) }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                @endif

            </section>

            @if ($consultation->notes)

                <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="text-sm font-semibold uppercase tracking-wide text-zinc-500">
                        Notas adicionales
                    </h2>

                    <p class="mt-3 whitespace-pre-line">
                        {{ $consultation->notes }}
                    </p>

                </section>

            @endif

        </div>

    </div>

</x-layouts.app>