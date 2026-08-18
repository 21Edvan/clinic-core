<x-layouts.app :title="'Tratamientos'">

    <div class="mx-auto w-full max-w-7xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex items-center justify-between">

            <div>
                <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                    Tratamientos
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    Catálogo de servicios y tratamientos odontológicos.
                </p>
            </div>

            <a
                href="{{ route('services.create') }}"
                class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
            >
                + Nuevo tratamiento
            </a>

        </div>

        <div class="mb-6 rounded-xl bg-zinc-100 p-4 dark:bg-zinc-900">

            <form
                method="GET"
                action="{{ route('services.index') }}"
                class="flex gap-3"
            >

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Buscar tratamiento..."
                    class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                >

                <button
                    class="rounded-lg bg-zinc-900 px-6 py-2.5 font-semibold text-white dark:bg-white dark:text-zinc-900"
                >
                    Buscar
                </button>

            </form>

        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">

            <table class="w-full">

                <thead class="bg-zinc-50 dark:bg-zinc-950">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-zinc-500">
                            Tratamiento
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-zinc-500">
                            Precio base
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-zinc-500">
                            Estado
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase text-zinc-500">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">

                    @forelse ($services as $service)

                        <tr>

                            <td class="px-6 py-4">
                                <p class="font-medium text-zinc-900 dark:text-white">
                                    {{ $service->name }}
                                </p>

                                @if ($service->description)
                                    <p class="mt-1 max-w-xl truncate text-sm text-zinc-500">
                                        {{ $service->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-medium">
                                L {{ number_format($service->default_price, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($service->active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-950 dark:text-green-300">
                                        Activo
                                    </span>
                                @else
                                    <span class="rounded-full bg-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                        Inactivo
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-end gap-2">

                                    <a
                                        href="{{ route('services.edit', $service) }}"
                                        class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('services.toggle', $service) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700"
                                        >
                                            {{ $service->active ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-6 py-14 text-center text-zinc-500"
                            >
                                No hay tratamientos registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            @if ($services->hasPages())
                <div class="border-t border-zinc-200 px-6 py-4 dark:border-zinc-800">
                    {{ $services->links() }}
                </div>
            @endif

        </div>

    </div>

</x-layouts.app>