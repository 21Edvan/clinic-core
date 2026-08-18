@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
        <p class="font-semibold">Hay información que debes revisar.</p>

        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-8">

    {{-- Información personal --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                Información personal
            </h2>

            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Datos generales de identificación del paciente.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label
                    for="first_name"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Nombres *
                </label>

                <input
                    id="first_name"
                    name="first_name"
                    type="text"
                    value="{{ old('first_name', $patient?->first_name) }}"
                    required
                    autofocus
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="last_name"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Apellidos *
                </label>

                <input
                    id="last_name"
                    name="last_name"
                    type="text"
                    value="{{ old('last_name', $patient?->last_name) }}"
                    required
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="identity_number"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Identidad
                </label>

                <input
                    id="identity_number"
                    name="identity_number"
                    type="text"
                    value="{{ old('identity_number', $patient?->identity_number) }}"
                    placeholder="0801-1990-00000"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="birth_date"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Fecha de nacimiento
                </label>

                <input
                    id="birth_date"
                    name="birth_date"
                    type="date"
                    value="{{ old('birth_date', $patient?->birth_date?->format('Y-m-d')) }}"
                    max="{{ now()->format('Y-m-d') }}"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="sex"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Sexo
                </label>

                <select
                    id="sex"
                    name="sex"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
                    <option value="">Seleccionar</option>

                    <option
                        value="female"
                        @selected(old('sex', $patient?->sex) === 'female')
                    >
                        Femenino
                    </option>

                    <option
                        value="male"
                        @selected(old('sex', $patient?->sex) === 'male')
                    >
                        Masculino
                    </option>

                    <option
                        value="other"
                        @selected(old('sex', $patient?->sex) === 'other')
                    >
                        Otro
                    </option>

                    <option
                        value="not_specified"
                        @selected(old('sex', $patient?->sex) === 'not_specified')
                    >
                        No especificado
                    </option>
                </select>
            </div>

        </div>
    </section>

    <hr class="border-zinc-200 dark:border-zinc-800">

    {{-- Contacto --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                Contacto
            </h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label
                    for="phone"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Teléfono
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone', $patient?->phone) }}"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="email"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Correo electrónico
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $patient?->email) }}"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div class="md:col-span-2">
                <label
                    for="address"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Dirección
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >{{ old('address', $patient?->address) }}</textarea>
            </div>

        </div>
    </section>

    <hr class="border-zinc-200 dark:border-zinc-800">

    {{-- Información médica --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                Información médica
            </h2>

            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Antecedentes importantes para la atención odontológica.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label
                    for="allergies"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Alergias
                </label>

                <textarea
                    id="allergies"
                    name="allergies"
                    rows="4"
                    placeholder="Ej. Penicilina, látex..."
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >{{ old('allergies', $patient?->allergies) }}</textarea>
            </div>

            <div>
                <label
                    for="medical_conditions"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Condiciones médicas
                </label>

                <textarea
                    id="medical_conditions"
                    name="medical_conditions"
                    rows="4"
                    placeholder="Ej. Hipertensión, diabetes..."
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >{{ old('medical_conditions', $patient?->medical_conditions) }}</textarea>
            </div>

        </div>
    </section>

    <hr class="border-zinc-200 dark:border-zinc-800">

    {{-- Contacto de emergencia --}}
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">
                Contacto de emergencia
            </h2>
        </div>

        <div class="grid gap-5 md:grid-cols-2">

            <div>
                <label
                    for="emergency_contact_name"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Nombre
                </label>

                <input
                    id="emergency_contact_name"
                    name="emergency_contact_name"
                    type="text"
                    value="{{ old('emergency_contact_name', $patient?->emergency_contact_name) }}"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

            <div>
                <label
                    for="emergency_contact_phone"
                    class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
                >
                    Teléfono
                </label>

                <input
                    id="emergency_contact_phone"
                    name="emergency_contact_phone"
                    type="text"
                    value="{{ old('emergency_contact_phone', $patient?->emergency_contact_phone) }}"
                    class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
                >
            </div>

        </div>
    </section>

    <hr class="border-zinc-200 dark:border-zinc-800">

    {{-- Notas --}}
    <section>
        <label
            for="notes"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Notas generales
        </label>

        <textarea
            id="notes"
            name="notes"
            rows="5"
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm text-zinc-900 shadow-sm outline-none focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white dark:focus:ring-zinc-800"
        >{{ old('notes', $patient?->notes) }}</textarea>
    </section>

</div>