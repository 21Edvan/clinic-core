<x-layouts.app :title="'Editar consulta'">

    <div class="mx-auto w-full max-w-5xl">

        <div class="mb-6">

            <p class="text-sm font-medium text-zinc-500">
                Editar consulta clínica
            </p>

            <h1 class="mt-1 text-2xl font-bold">
                {{ $consultation->patient->full_name }}
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                {{ $consultation->consultation_date->format(
                    'd/m/Y h:i A'
                ) }}
            </p>

        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="POST"
                action="{{ route(
                    'consultations.update',
                    $consultation
                ) }}"
            >
                @csrf
                @method('PUT')

                @include('consultations._form', [
                    'consultation' => $consultation,
                    'appointment' => $consultation->appointment,
                ])

                <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">

                    <a
                        href="{{ route(
                            'consultations.show',
                            $consultation
                        ) }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-sm dark:border-zinc-700"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                    >
                        Guardar cambios
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>