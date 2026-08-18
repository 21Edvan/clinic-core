<x-layouts.app :title="'Atender paciente'">

    <div class="mx-auto w-full max-w-5xl">

        <div class="mb-6">

            <p class="text-sm font-medium text-zinc-500">
                Consulta clínica
            </p>

            <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">
                {{ $appointment->patient->full_name }}
            </h1>

        </div>

        <div class="mb-6 grid gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase text-zinc-500">
                    Paciente
                </p>

                <p class="mt-2 font-semibold">
                    {{ $appointment->patient->full_name }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase text-zinc-500">
                    {{ $clinic?->professional_label ?? 'Profesional' }}
                </p>

                <p class="mt-2 font-semibold">
                    {{ $appointment->professional->name }}
                </p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                <p class="text-xs font-medium uppercase text-zinc-500">
                    Cita
                </p>

                <p class="mt-2 font-semibold">
                    {{ $appointment->scheduled_at->format(
                        'd/m/Y h:i A'
                    ) }}
                </p>
            </div>

        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="POST"
                action="{{ route(
                    'consultations.store',
                    $appointment
                ) }}"
            >
                @csrf

                @include('consultations._form', [
                    'consultation' => null,
                    'appointment' => $appointment,
                ])

                <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">

                    <a
                        href="{{ route(
                            'appointments.edit',
                            $appointment
                        ) }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-sm font-medium dark:border-zinc-700"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                    >
                        Guardar consulta
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>