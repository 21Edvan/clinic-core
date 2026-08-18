@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-6">

    <div>
        <label
            for="name"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Nombre *
        </label>

        <input
            id="name"
            name="name"
            type="text"
            required
            autofocus
            value="{{ old('name', $user?->name) }}"
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
        >
    </div>

    <div>
        <label
            for="email"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Correo electrónico *
        </label>

        <input
            id="email"
            name="email"
            type="email"
            required
            value="{{ old('email', $user?->email) }}"
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
        >
    </div>

    <div>
        <label
            for="role"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Tipo de usuario *
        </label>

        @if (
            $user
            && $user->id === auth()->id()
        )

            <input
                type="hidden"
                name="role"
                value="{{ $user->role }}"
            >

            <div class="rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2.5 text-sm dark:border-zinc-700 dark:bg-zinc-800">
                Administrador
            </div>

            <p class="mt-2 text-xs text-zinc-500">
                No puedes cambiar tu propio rol.
            </p>

        @else

            <select
                id="role"
                name="role"
                required
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
            >
                <option value="">
                    Seleccionar
                </option>

                <option
                    value="admin"
                    @selected(
                        old('role', $user?->role) === 'admin'
                    )
                >
                    Administrador
                </option>

                <option
                    value="professional"
                    @selected(
                        old('role', $user?->role) === 'professional'
                    )
                >
                    {{ $clinic?->professional_label ?? 'Profesional' }}
                </option>

                <option
                    value="assistant"
                    @selected(
                        old('role', $user?->role) === 'assistant'
                    )
                >
                    Asistente / Secretaria
                </option>
            </select>

        @endif
    </div>

    <div class="grid gap-5 md:grid-cols-2">

        <div>
            <label
                for="password"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                Contraseña {{ $user ? '' : '*' }}
            </label>

            <input
                id="password"
                name="password"
                type="password"
                {{ $user ? '' : 'required' }}
                autocomplete="new-password"
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
            >

            @if ($user)
                <p class="mt-2 text-xs text-zinc-500">
                    Déjala vacía para conservar la actual.
                </p>
            @endif
        </div>

        <div>
            <label
                for="password_confirmation"
                class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
            >
                Confirmar contraseña
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
            >
        </div>

    </div>

</div>