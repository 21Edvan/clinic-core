function showMessage(container, message) {
    container.innerHTML = '';

    const item = document.createElement('div');

    item.className =
        'px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400';

    item.textContent = message;

    container.appendChild(item);
    container.classList.remove('hidden');
}

function hideResults(container) {
    container.classList.add('hidden');
}

function renderPatients(
    container,
    patients,
    input,
    patientIdInput
) {
    container.innerHTML = '';

    if (!patients.length) {
        showMessage(
            container,
            'No se encontraron pacientes.'
        );

        return;
    }

    patients.forEach((patient) => {

        const button =
            document.createElement('button');

        button.type = 'button';

        button.className =
            'block w-full border-b border-zinc-100 px-4 py-3 text-left last:border-b-0 hover:bg-zinc-50 dark:border-zinc-800 dark:hover:bg-zinc-800';

        const name =
            document.createElement('div');

        name.className =
            'font-medium text-zinc-900 dark:text-white';

        name.textContent =
            patient.name;

        button.appendChild(name);

        const details =
            document.createElement('div');

        details.className =
            'mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-zinc-500 dark:text-zinc-400';

        if (patient.identity_number) {

            const identity =
                document.createElement('span');

            identity.textContent =
                `Identidad: ${patient.identity_number}`;

            details.appendChild(identity);
        }

        if (patient.phone) {

            const phone =
                document.createElement('span');

            phone.textContent =
                `Tel: ${patient.phone}`;

            details.appendChild(phone);
        }

        if (details.children.length) {
            button.appendChild(details);
        }

        button.addEventListener(
            'mousedown',
            (event) => {

                event.preventDefault();

                input.value =
                    patient.name;

                patientIdInput.value =
                    patient.id;

                hideResults(container);
            }
        );

        container.appendChild(button);
    });

    container.classList.remove('hidden');
}

function initializePatientSearch() {

    document
        .querySelectorAll('[data-patient-search]')
        .forEach((wrapper) => {

            if (
                wrapper.dataset.patientSearchInitialized
                === 'true'
            ) {
                return;
            }

            const input =
                wrapper.querySelector(
                    '[data-patient-input]'
                );

            const patientIdInput =
                wrapper.querySelector(
                    '[data-patient-id]'
                );

            const results =
                wrapper.querySelector(
                    '[data-patient-results]'
                );

            const searchUrl =
                wrapper.dataset.searchUrl;

            if (
                !input
                || !patientIdInput
                || !results
                || !searchUrl
            ) {
                return;
            }

            let timer = null;
            let controller = null;

            input.addEventListener(
                'input',
                () => {

                    /*
                     * Si cambia manualmente el texto,
                     * deja de existir una selección válida.
                     */
                    patientIdInput.value = '';

                    clearTimeout(timer);

                    const query =
                        input.value.trim();

                    if (query.length < 2) {
                        hideResults(results);
                        return;
                    }

                    showMessage(
                        results,
                        'Buscando...'
                    );

                    timer = setTimeout(
                        async () => {

                            if (controller) {
                                controller.abort();
                            }

                            controller =
                                new AbortController();

                            try {

                                const url = new URL(
                                    searchUrl,
                                    window.location.origin
                                );

                                url.searchParams.set(
                                    'q',
                                    query
                                );

                                const response =
                                    await fetch(
                                        url.toString(),
                                        {
                                            headers: {
                                                Accept:
                                                    'application/json',
                                            },

                                            signal:
                                                controller.signal,
                                        }
                                    );

                                if (!response.ok) {
                                    throw new Error();
                                }

                                const patients =
                                    await response.json();

                                renderPatients(
                                    results,
                                    patients,
                                    input,
                                    patientIdInput
                                );

                            } catch (error) {

                                if (
                                    error.name
                                    === 'AbortError'
                                ) {
                                    return;
                                }

                                showMessage(
                                    results,
                                    'No fue posible realizar la búsqueda.'
                                );
                            }
                        },
                        300
                    );
                }
            );

            document.addEventListener(
                'click',
                (event) => {

                    if (
                        !wrapper.contains(
                            event.target
                        )
                    ) {
                        hideResults(results);
                    }
                }
            );

            wrapper.dataset.patientSearchInitialized =
                'true';
        });
}

document.addEventListener(
    'DOMContentLoaded',
    initializePatientSearch
);

document.addEventListener(
    'livewire:navigated',
    initializePatientSearch
);