<x-layouts.app :title="'Nuevo tratamiento'">

    <div class="mx-auto w-full max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Nuevo tratamiento
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                Agrega un tratamiento al catálogo del consultorio.
            </p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="POST"
                action="{{ route('services.store') }}"
            >
                @csrf

                @include('services._form', [
                    'treatment' => null
                ])

                <div class="mt-8 flex justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">

                    <a
                        href="{{ route('services.index') }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-sm dark:border-zinc-700"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                    >
                        Guardar tratamiento
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>