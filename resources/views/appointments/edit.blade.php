<x-layouts.app :title="'Editar cita'">

    <div class="mx-auto w-full max-w-3xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Cita de {{ $appointment->patient->full_name }}
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    {{ $appointment->scheduled_at->format('d/m/Y h:i A') }}
                </p>

                @if ($appointment->professional)
                    <p class="mt-1 text-sm text-zinc-500">
                        {{ $clinic?->professional_label ?? 'Profesional' }}:
                        {{ $appointment->professional->name }}
                    </p>
                @endif

                @if ($appointment->creator)
                    <p class="mt-1 text-xs text-zinc-400">
                        Creada por {{ $appointment->creator->name }}
                        el {{ $appointment->created_at->format('d/m/Y h:i A') }}
                    </p>
                @endif
            </div>

            <a
                href="{{ route('appointments.index') }}"
                class="rounded-lg border border-zinc-300 px-4 py-2 text-center text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
            >
                Volver a agenda
            </a>

        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="POST"
                action="{{ route('appointments.update', $appointment) }}"
            >
                @csrf
                @method('PUT')

                @if (
                    auth()->user()->isProfessional()
                    && $appointment->professional_id === auth()->id()
                )

                    <div class="mb-6">

                        @if ($appointment->consultation)

                            <a
                                href="{{ route(
                                    'consultations.show',
                                    $appointment->consultation
                                ) }}"
                                class="inline-flex rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                            >
                                Ver consulta clínica
                            </a>

                        @elseif (
                            ! in_array(
                                $appointment->status,
                                ['cancelled', 'no_show'],
                                true
                            )
                        )

                            <a
                                href="{{ route(
                                    'consultations.create',
                                    $appointment
                                ) }}"
                                class="inline-flex rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                            >
                                Atender paciente
                            </a>

                        @endif

                    </div>

                @endif

                @include('appointments._form', [
                    'appointment' => $appointment,
                ])

                <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">

                    <a
                        href="{{ route('appointments.index') }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                    >
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>