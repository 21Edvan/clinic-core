<x-layouts.app :title="'Usuarios'">

    <div class="mx-auto w-full max-w-7xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold">
                    Usuarios
                </h1>

                <p class="mt-1 text-sm text-zinc-500">
                    Administra quién puede acceder al sistema.
                </p>
            </div>

            <a
                href="{{ route('users.create') }}"
                class="rounded-lg bg-zinc-900 px-5 py-2.5 text-center text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
            >
                + Nuevo usuario
            </a>

        </div>

        <div class="mb-5 rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">

            <form
                method="GET"
                action="{{ route('users.index') }}"
                class="flex gap-3"
            >
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Buscar por nombre o correo..."
                    class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                >

                <button
                    class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                >
                    Buscar
                </button>
            </form>

        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-zinc-50 dark:bg-zinc-950">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-zinc-500">
                                Usuario
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-zinc-500">
                                Rol
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-zinc-500">
                                Estado
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-zinc-500">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">

                        @foreach ($users as $user)

                            <tr>

                                <td class="px-5 py-4">
                                    <p class="font-medium">
                                        {{ $user->name }}
                                    </p>

                                    <p class="text-sm text-zinc-500">
                                        {{ $user->email }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-sm">

                                    @switch($user->role)

                                        @case('admin')
                                            Administrador
                                            @break

                                        @case('professional')
                                            {{ $clinic?->professional_label ?? 'Profesional' }}
                                            @break

                                        @case('assistant')
                                            Asistente
                                            @break

                                    @endswitch

                                </td>

                                <td class="px-5 py-4">

                                    @if ($user->active)

                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-950 dark:text-green-300">
                                            Activo
                                        </span>

                                    @else

                                        <span class="rounded-full bg-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                            Inactivo
                                        </span>

                                    @endif

                                </td>

                                <td class="px-5 py-4">

                                    <div class="flex justify-end gap-2">

                                        <a
                                            href="{{ route('users.edit', $user) }}"
                                            class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700"
                                        >
                                            Editar
                                        </a>

                                        @if ($user->id !== auth()->id())

                                            <form
                                                method="POST"
                                                action="{{ route('users.toggle', $user) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-zinc-300 px-3 py-2 text-sm dark:border-zinc-700"
                                                >
                                                    {{ $user->active
                                                        ? 'Desactivar'
                                                        : 'Activar'
                                                    }}
                                                </button>
                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @if ($users->hasPages())
                <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-800">
                    {{ $users->links() }}
                </div>
            @endif

        </div>

    </div>

</x-layouts.app>