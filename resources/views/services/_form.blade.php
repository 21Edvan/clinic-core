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
            Nombre del tratamiento *
        </label>

        <input
            id="name"
            name="name"
            type="text"
            required
            autofocus
            value="{{ old('name', $service?->name) }}"
            placeholder="Ej. Limpieza dental"
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >
    </div>

    <div>
        <label
            for="default_price"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Precio base *
        </label>

        <div class="relative">
            <span class="absolute left-3 top-2.5 text-zinc-500">
                L
            </span>

            <input
                id="default_price"
                name="default_price"
                type="number"
                min="0"
                step="0.01"
                required
                value="{{ old('default_price', $service?->default_price ?? '0.00') }}"
                class="w-full rounded-lg border border-zinc-300 bg-white py-2.5 pl-8 pr-3 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
            >
        </div>
    </div>

    <div>
        <label
            for="description"
            class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300"
        >
            Descripción
        </label>

        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Descripción opcional del tratamiento..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old('description', $service?->description) }}</textarea>
    </div>

</div>