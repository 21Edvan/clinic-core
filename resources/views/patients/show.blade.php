<x-layouts.app :title="$patient->full_name">

    <div class="mx-auto w-full max-w-6xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

            <div>
                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-zinc-200 text-lg font-bold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                        {{ strtoupper(substr($patient->first_name, 0, 1)) }}{{ strtoupper(substr($patient->last_name, 0, 1)) }}
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                            {{ $patient->full_name }}
                        </h1>

                        <p class="text-sm text-zinc-500">
                            Paciente #{{ $patient->id }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="flex flex-wrap gap-2">

                <a
                    href="{{ route('patients.index') }}"
                    class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                >
                    Volver
                </a>

                <a
                    href="{{ route('patients.edit', $patient) }}"
                    class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
                >
                    Editar
                </a>

            </div>

        </div>

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Datos principales --}}
            <div class="space-y-6 lg:col-span-2">

                <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="mb-5 text-lg font-semibold text-zinc-900 dark:text-white">
                        Información personal
                    </h2>

                    <dl class="grid gap-5 sm:grid-cols-2">

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Identidad
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->identity_number ?: 'No registrada' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Fecha de nacimiento
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                @if ($patient->birth_date)
                                    {{ $patient->birth_date->format('d/m/Y') }}
                                    · {{ $patient->birth_date->age }} años
                                @else
                                    No registrada
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Sexo
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                @switch($patient->sex)
                                    @case('female')
                                        Femenino
                                        @break

                                    @case('male')
                                        Masculino
                                        @break

                                    @case('other')
                                        Otro
                                        @break

                                    @case('not_specified')
                                        No especificado
                                        @break

                                    @default
                                        No registrado
                                @endswitch
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Teléfono
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->phone ?: 'No registrado' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Correo
                            </dt>

                            <dd class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->email ?: 'No registrado' }}
                            </dd>
                        </div>

                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wide text-zinc-500">
                                Dirección
                            </dt>

                            <dd class="mt-1 whitespace-pre-line text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->address ?: 'No registrada' }}
                            </dd>
                        </div>

                    </dl>

                </section>

                {{-- Historia médica --}}
                <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="mb-5 text-lg font-semibold text-zinc-900 dark:text-white">
                        Información médica
                    </h2>

                    <div class="grid gap-5 md:grid-cols-2">

                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">

                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Alergias
                            </p>

                            <p class="whitespace-pre-line text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $patient->allergies ?: 'No se han registrado alergias.' }}
                            </p>

                        </div>

                        <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-800">

                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-zinc-500">
                                Condiciones médicas
                            </p>

                            <p class="whitespace-pre-line text-sm text-zinc-700 dark:text-zinc-300">
                                {{ $patient->medical_conditions ?: 'No se han registrado condiciones médicas.' }}
                            </p>

                        </div>

                    </div>

                </section>

                {{-- Aquí aparecerá el historial --}}
                <@if (auth()->user()->isProfessional())

                    <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

                        <div class="mb-5">

                            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                                Historial clínico
                            </h2>

                            <p class="mt-1 text-sm text-zinc-500">
                                Consultas registradas en el expediente.
                            </p>

                        </div>

                        @forelse ($consultations as $consultation)

                            <a
                                href="{{ route(
                                    'consultations.show',
                                    $consultation
                                ) }}"
                                class="mb-3 block rounded-xl border border-zinc-200 p-4 transition hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800/50"
                            >

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                    <div>

                                        <p class="font-semibold text-zinc-900 dark:text-white">
                                            {{ $consultation->consultation_date->format(
                                                'd/m/Y'
                                            ) }}
                                        </p>

                                        <p class="mt-1 text-sm text-zinc-500">
                                            {{ $consultation->professional->name }}
                                        </p>

                                    </div>

                                    <span class="text-sm font-medium">
                                        Ver consulta →
                                    </span>

                                </div>

                                @if ($consultation->diagnosis)

                                    <p class="mt-3 line-clamp-2 text-sm text-zinc-600 dark:text-zinc-400">
                                        {{ $consultation->diagnosis }}
                                    </p>

                                @endif

                            </a>

                        @empty

                            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">

                                <p class="font-medium">
                                    Sin consultas clínicas
                                </p>

                                <p class="mt-1 text-sm text-zinc-500">
                                    Todavía no hay atenciones registradas para este paciente.
                                </p>

                            </div>

                        @endforelse

                    </section>

                @endif

            </div>

            {{-- Columna lateral --}}
            <div class="space-y-6">

                <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="mb-4 text-base font-semibold text-zinc-900 dark:text-white">
                        Contacto de emergencia
                    </h2>

                    <div class="space-y-4">

                        <div>
                            <p class="text-xs uppercase tracking-wide text-zinc-500">
                                Nombre
                            </p>

                            <p class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->emergency_contact_name ?: 'No registrado' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs uppercase tracking-wide text-zinc-500">
                                Teléfono
                            </p>

                            <p class="mt-1 text-sm font-medium text-zinc-900 dark:text-zinc-200">
                                {{ $patient->emergency_contact_phone ?: 'No registrado' }}
                            </p>
                        </div>

                    </div>

                </section>

                <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">

                    <h2 class="mb-4 text-base font-semibold text-zinc-900 dark:text-white">
                        Notas
                    </h2>

                    <p class="whitespace-pre-line text-sm text-zinc-700 dark:text-zinc-300">
                        {{ $patient->notes ?: 'No hay notas registradas.' }}
                    </p>

                </section>

                <section class="rounded-xl border border-red-200 bg-white p-6 shadow-sm dark:border-red-900/50 dark:bg-zinc-900">

                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">
                        Eliminar paciente
                    </h2>

                    <p class="mt-2 text-sm text-zinc-500">
                        El registro quedará eliminado de forma lógica.
                    </p>

                    <form
                        method="POST"
                        action="{{ route('patients.destroy', $patient) }}"
                        class="mt-4"
                        onsubmit="return confirm('¿Seguro que deseas eliminar este paciente?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/30"
                        >
                            Eliminar paciente
                        </button>

                    </form>

                </section>

            </div>

        </div>

    </div>

</x-layouts.app>