@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">

        <p class="font-semibold">
            Revisa la información de la cita.
        </p>

        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

<div class="space-y-6">

    {{-- PACIENTE --}}
    <div
        class="relative"
        data-patient-search
        data-search-url="{{ route('appointments.patient-search') }}"
    >
        <label
            for="patient_search"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Paciente *
        </label>

        <input
            type="hidden"
            id="patient_id"
            name="patient_id"
            value="{{ old(
                'patient_id',
                $appointment?->patient_id
            ) }}"
            data-patient-id
        >

        <div class="relative">

            <input
                id="patient_search"
                name="patient_search"
                type="text"
                autocomplete="off"
                value="{{ old(
                    'patient_search',
                    $appointment?->patient?->full_name
                ) }}"
                placeholder="Buscar por nombre, identidad o teléfono..."
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 pr-10 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
                data-patient-input
            >

            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-zinc-400">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="size-5"
                >
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>

            </div>

        </div>

        <div
            class="absolute z-50 mt-2 hidden max-h-72 w-full overflow-y-auto rounded-xl border border-zinc-200 bg-white shadow-xl dark:border-zinc-700 dark:bg-zinc-900"
            data-patient-results
        ></div>

        <p class="mt-2 text-xs text-zinc-500">
            Escribe al menos 2 caracteres y selecciona un paciente.
        </p>

        @error('patient_id')
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- PROFESIONAL --}}
    @if (auth()->user()->isProfessional())

        <div>
            <p class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300">
                {{ $clinic?->professional_label ?? 'Profesional' }}
            </p>

            <div class="rounded-lg border border-zinc-200 bg-zinc-50 px-4 py-3 dark:border-zinc-700 dark:bg-zinc-800/50">

                <p class="font-medium text-zinc-900 dark:text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-1 text-xs text-zinc-500">
                    La cita será asignada automáticamente a tu agenda.
                </p>

            </div>
        </div>

    @else

        <div>
            <label
                for="professional_id"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                {{ $clinic?->professional_label ?? 'Profesional' }} *
            </label>

            <select
                id="professional_id"
                name="professional_id"
                required
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
            >
                <option value="">
                    Seleccionar {{ strtolower($clinic?->professional_label ?? 'profesional') }}
                </option>

                @foreach ($professionals as $professional)
                    <option
                        value="{{ $professional->id }}"
                        @selected(
                            old(
                                'professional_id',
                                $appointment?->professional_id
                            ) == $professional->id
                        )
                    >
                        {{ $professional->name }}
                    </option>
                @endforeach

            </select>

            @if ($professionals->isEmpty())
                <p class="mt-2 text-sm text-amber-600 dark:text-amber-400">
                    No hay profesionales activos. Crea uno desde Configuración → Usuarios.
                </p>
            @endif

            @error('professional_id')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                    {{ $message }}
                </p>
            @enderror
        </div>

    @endif

    {{-- FECHA + DURACIÓN --}}
    <div class="grid gap-5 md:grid-cols-2">

        <div>
            <label
                for="scheduled_at"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                Fecha y hora *
            </label>

            <input
                id="scheduled_at"
                name="scheduled_at"
                type="datetime-local"
                required
                value="{{ old(
                    'scheduled_at',
                    $appointment?->scheduled_at?->format('Y-m-d\TH:i')
                        ?? ($defaultScheduledAt ?? '')
                ) }}"
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
            >

            @error('scheduled_at')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label
                for="duration_minutes"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                Duración *
            </label>

            <select
                id="duration_minutes"
                name="duration_minutes"
                required
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
            >

                @foreach ([15, 30, 45, 60, 90, 120] as $minutes)

                    <option
                        value="{{ $minutes }}"
                        @selected(
                            old(
                                'duration_minutes',
                                $appointment?->duration_minutes ?? 30
                            ) == $minutes
                        )
                    >
                        {{ $minutes }} minutos
                    </option>

                @endforeach

            </select>
        </div>

    </div>

    {{-- MOTIVO --}}
    <div>
        <label
            for="reason"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Motivo de la cita
        </label>

        <input
            id="reason"
            name="reason"
            type="text"
            maxlength="255"
            value="{{ old(
                'reason',
                $appointment?->reason
            ) }}"
            placeholder="Ej. Consulta inicial, seguimiento, evaluación..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
        >
    </div>

    {{-- ESTADO --}}
    @if ($appointment)

        <div>
            <label
                for="status"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                Estado de la cita
            </label>

            <select
                id="status"
                name="status"
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
            >
                <option
                    value="scheduled"
                    @selected(old('status', $appointment->status) === 'scheduled')
                >
                    Programada
                </option>

                <option
                    value="confirmed"
                    @selected(old('status', $appointment->status) === 'confirmed')
                >
                    Confirmada
                </option>

                <option
                    value="completed"
                    @selected(old('status', $appointment->status) === 'completed')
                >
                    Atendida
                </option>

                <option
                    value="cancelled"
                    @selected(old('status', $appointment->status) === 'cancelled')
                >
                    Cancelada
                </option>

                <option
                    value="no_show"
                    @selected(old('status', $appointment->status) === 'no_show')
                >
                    No asistió
                </option>

            </select>
        </div>

    @endif

    {{-- NOTAS --}}
    <div>
        <label
            for="notes"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Notas
        </label>

        <textarea
            id="notes"
            name="notes"
            rows="4"
            placeholder="Información adicional relacionada con la cita..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white dark:focus:ring-zinc-800"
        >{{ old('notes', $appointment?->notes) }}</textarea>
    </div>

</div>