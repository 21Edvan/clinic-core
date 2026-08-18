@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-300">

        <p class="font-semibold">
            Revisa la información clínica.
        </p>

        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

<div class="space-y-8">

    <section>
        <label
            for="chief_complaint"
            class="mb-2 block text-sm font-semibold text-zinc-700 dark:text-zinc-300"
        >
            Motivo de consulta *
        </label>

        <textarea
            id="chief_complaint"
            name="chief_complaint"
            rows="3"
            required
            placeholder="Describe el motivo principal de la consulta..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old(
            'chief_complaint',
            $consultation?->chief_complaint
                ?? $appointment?->reason
        ) }}</textarea>
    </section>

    <section>
        <label
            for="clinical_evaluation"
            class="mb-2 block text-sm font-semibold text-zinc-700 dark:text-zinc-300"
        >
            Evaluación clínica *
        </label>

        <textarea
            id="clinical_evaluation"
            name="clinical_evaluation"
            rows="7"
            required
            placeholder="Hallazgos, evaluación realizada, evolución del paciente..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old(
            'clinical_evaluation',
            $consultation?->clinical_evaluation
        ) }}</textarea>
    </section>

    <section>
        <label
            for="diagnosis"
            class="mb-2 block text-sm font-semibold text-zinc-700 dark:text-zinc-300"
        >
            Diagnóstico
        </label>

        <textarea
            id="diagnosis"
            name="diagnosis"
            rows="4"
            placeholder="Diagnóstico o impresión clínica..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old(
            'diagnosis',
            $consultation?->diagnosis
        ) }}</textarea>
    </section>

    <section>
        <label
            for="indications"
            class="mb-2 block text-sm font-semibold text-zinc-700 dark:text-zinc-300"
        >
            Indicaciones
        </label>

        <textarea
            id="indications"
            name="indications"
            rows="4"
            placeholder="Indicaciones, recomendaciones, seguimiento..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old(
            'indications',
            $consultation?->indications
        ) }}</textarea>
    </section>

    <section>

        <div class="mb-4">
            <h2 class="font-semibold text-zinc-900 dark:text-white">
                {{ $clinic?->services_label ?? 'Servicios' }} realizados
            </h2>

            <p class="mt-1 text-sm text-zinc-500">
                Selecciona los servicios realizados durante esta consulta.
            </p>
        </div>

        @php
            $selectedServices = collect(
                old(
                    'service_ids',
                    $consultation
                        ? $consultation->services->pluck('id')->all()
                        : []
                )
            )->map(fn ($id) => (int) $id);
        @endphp

        @if ($services->isEmpty())

            <div class="rounded-lg border border-dashed border-zinc-300 p-5 text-sm text-zinc-500 dark:border-zinc-700">
                No hay servicios registrados.
            </div>

        @else

            <div class="grid gap-3 md:grid-cols-2">

                @foreach ($services as $service)

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-zinc-200 p-4 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800/50">

                        <input
                            type="checkbox"
                            name="service_ids[]"
                            value="{{ $service->id }}"
                            @checked(
                                $selectedServices->contains(
                                    $service->id
                                )
                            )
                            class="mt-1 rounded border-zinc-300"
                        >

                        <span class="min-w-0 flex-1">

                            <span class="block font-medium text-zinc-900 dark:text-white">
                                {{ $service->name }}
                            </span>

                            <span class="mt-1 block text-sm text-zinc-500">
                                L {{ number_format(
                                    $service->default_price,
                                    2
                                ) }}
                            </span>

                        </span>

                    </label>

                @endforeach

            </div>

        @endif

    </section>

    <section>
        <label
            for="notes"
            class="mb-2 block text-sm font-semibold text-zinc-700 dark:text-zinc-300"
        >
            Notas adicionales
        </label>

        <textarea
            id="notes"
            name="notes"
            rows="4"
            placeholder="Información adicional relevante para el expediente..."
            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-zinc-900 dark:border-zinc-700 dark:bg-zinc-950 dark:text-white"
        >{{ old(
            'notes',
            $consultation?->notes
        ) }}</textarea>
    </section>

</div>