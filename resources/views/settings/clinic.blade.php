<x-layouts.app :title="'Configuración de clínica'">

    <div class="mx-auto w-full max-w-5xl">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">
                Configuración de clínica
            </h1>

            <p class="mt-1 text-sm text-zinc-500">
                Personaliza la identidad y terminología del sistema.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('clinic-settings.update') }}"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Identidad
                </h2>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Nombre *
                        </label>

                        <input
                            name="name"
                            value="{{ old('name', $clinic->name) }}"
                            required
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Nombre corto
                        </label>

                        <input
                            name="short_name"
                            value="{{ old('short_name', $clinic->short_name) }}"
                            placeholder="Ej. NeuroMart"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium">
                            Especialidad
                        </label>

                        <input
                            name="specialty"
                            value="{{ old('specialty', $clinic->specialty) }}"
                            placeholder="Ej. Neurología, Odontología, Psicología..."
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Logo
                        </label>

                        @if ($clinic->logo_url)
                            <img
                                src="{{ $clinic->logo_url }}"
                                class="mb-3 h-16 max-w-48 object-contain"
                                alt="{{ $clinic->name }}"
                            >
                        @endif

                        <input
                            type="file"
                            name="logo"
                            accept="image/png,image/jpeg,image/webp"
                            class="block w-full text-sm"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Favicon
                        </label>

                        @if ($clinic->favicon_url)
                            <img
                                src="{{ $clinic->favicon_url }}"
                                class="mb-3 size-10 object-contain"
                                alt=""
                            >
                        @endif

                        <input
                            type="file"
                            name="favicon"
                            class="block w-full text-sm"
                        >
                    </div>

                </div>
            </section>

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Terminología
                </h2>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Profesional
                        </label>

                        <input
                            name="professional_label"
                            value="{{ old('professional_label', $clinic->professional_label) }}"
                            required
                            placeholder="Ej. Neurólogo"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Profesionales
                        </label>

                        <input
                            name="professionals_label"
                            value="{{ old('professionals_label', $clinic->professionals_label) }}"
                            required
                            placeholder="Ej. Neurólogos"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Servicio
                        </label>

                        <input
                            name="service_label"
                            value="{{ old('service_label', $clinic->service_label) }}"
                            required
                            placeholder="Ej. Tratamiento"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Servicios
                        </label>

                        <input
                            name="services_label"
                            value="{{ old('services_label', $clinic->services_label) }}"
                            required
                            placeholder="Ej. Tratamientos"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                </div>
            </section>

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Contacto
                </h2>

                <div class="grid gap-5 md:grid-cols-2">

                    <input
                        name="phone"
                        value="{{ old('phone', $clinic->phone) }}"
                        placeholder="Teléfono"
                        class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                    >

                    <input
                        name="whatsapp"
                        value="{{ old('whatsapp', $clinic->whatsapp) }}"
                        placeholder="WhatsApp"
                        class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                    >

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $clinic->email) }}"
                        placeholder="Correo"
                        class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950 md:col-span-2"
                    >

                    <textarea
                        name="address"
                        rows="3"
                        placeholder="Dirección"
                        class="rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950 md:col-span-2"
                    >{{ old('address', $clinic->address) }}</textarea>

                </div>
            </section>

            <section class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900">

                <h2 class="mb-5 text-lg font-semibold">
                    Regional
                </h2>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Moneda
                        </label>

                        <input
                            name="currency"
                            value="{{ old('currency', $clinic->currency) }}"
                            required
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium">
                            Zona horaria
                        </label>

                        <input
                            name="timezone"
                            value="{{ old('timezone', $clinic->timezone) }}"
                            required
                            class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-950"
                        >
                    </div>

                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="rounded-lg bg-zinc-900 px-6 py-2.5 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900"
                >
                    Guardar configuración
                </button>
            </div>

        </form>

    </div>

</x-layouts.app>