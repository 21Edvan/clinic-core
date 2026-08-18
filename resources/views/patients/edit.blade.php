<x-layouts.app :title="'Editar paciente'">

    <div class="mx-auto w-full max-w-5xl">

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Editar paciente
                </h1>

                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $patient->full_name }}
                </p>
            </div>

            <a
                href="{{ route('patients.show', $patient) }}"
                class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
            >
                Volver
            </a>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="POST"
                action="{{ route('patients.update', $patient) }}"
            >
                @csrf
                @method('PUT')

                @include('patients._form', [
                    'patient' => $patient
                ])

                <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">

                    <a
                        href="{{ route('patients.show', $patient) }}"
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