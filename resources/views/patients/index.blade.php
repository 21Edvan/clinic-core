<x-layouts.app :title="'Pacientes'">

    <div class="mx-auto w-full max-w-7xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Pacientes
                </h1>

                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Gestión de pacientes del consultorio.
                </p>
            </div>

            <a
                href="{{ route('patients.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
            >
                + Nuevo paciente
            </a>

        </div>

        <div class="mb-5 rounded-xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="GET"
                action="{{ route('patients.index') }}"
                class="flex flex-col gap-3 sm:flex-row"
            >

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Buscar por nombre, identidad, teléfono o correo..."
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
                >

                <button
                    type="submit"
                    class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900"
                >
                    Buscar
                </button>

                @if ($search)
                    <a
                        href="{{ route('patients.index') }}"
                        class="rounded-lg border border-zinc-300 px-5 py-2.5 text-center text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                    >
                        Limpiar
                    </a>
                @endif

            </form>

        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">

                    <thead class="bg-zinc-50 dark:bg-zinc-950">

                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Paciente
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Identidad
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Teléfono
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Edad
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Acciones
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">

                        @forelse ($patients as $patient)

                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">

                                <td class="px-5 py-4">

                                    <div class="font-medium text-zinc-900 dark:text-white">
                                        {{ $patient->full_name }}
                                    </div>

                                    @if ($patient->email)
                                        <div class="mt-0.5 text-sm text-zinc-500">
                                            {{ $patient->email }}
                                        </div>
                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-zinc-600 dark:text-zinc-300">
                                    {{ $patient->identity_number ?: '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-zinc-600 dark:text-zinc-300">
                                    {{ $patient->phone ?: '—' }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-zinc-600 dark:text-zinc-300">

                                    @if ($patient->birth_date)
                                        {{ $patient->birth_date->age }} años
                                    @else
                                        —
                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="{{ route('patients.show', $patient) }}"
                                            class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('patients.edit', $patient) }}"
                                            class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                        >
                                            Editar
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="5"
                                    class="px-6 py-14 text-center"
                                >

                                    <p class="font-medium text-zinc-700 dark:text-zinc-300">
                                        No se encontraron pacientes.
                                    </p>

                                    <p class="mt-1 text-sm text-zinc-500">
                                        Registra el primer paciente para comenzar.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($patients->hasPages())
                <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-800">
                    {{ $patients->links() }}
                </div>
            @endif

        </div>

    </div>

</x-layouts.app>