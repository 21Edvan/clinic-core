<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationController extends Controller
{
    public function create(Appointment $appointment)
    {
        $this->ensureProfessional();
        $this->ensureAssignedProfessional($appointment);

        if (
            in_array(
                $appointment->status,
                ['cancelled', 'no_show'],
                true
            )
        ) {
            abort(
                422,
                'No se puede atender una cita cancelada o marcada como no asistió.'
            );
        }

        $existingConsultation =
            $appointment->consultation;

        if ($existingConsultation) {
            return redirect()->route(
                'consultations.show',
                $existingConsultation
            );
        }

        $appointment->load([
            'patient',
            'professional',
        ]);

        $services = Service::query()
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view(
            'consultations.create',
            compact(
                'appointment',
                'services'
            )
        );
    }

    public function store(
        Request $request,
        Appointment $appointment
    ) {
        $this->ensureProfessional();
        $this->ensureAssignedProfessional($appointment);

        if (
            in_array(
                $appointment->status,
                ['cancelled', 'no_show'],
                true
            )
        ) {
            abort(
                422,
                'No se puede atender esta cita.'
            );
        }

        if ($appointment->consultation()->exists()) {
            throw ValidationException::withMessages([
                'consultation' =>
                    'Esta cita ya tiene una consulta clínica registrada.',
            ]);
        }

        $validated =
            $this->validateConsultation($request);

        $serviceIds =
            $validated['service_ids'] ?? [];

        unset($validated['service_ids']);

        $consultation = DB::transaction(
            function () use (
                $appointment,
                $validated,
                $serviceIds
            ) {
                $consultation =
                    Consultation::create([
                        'appointment_id' =>
                            $appointment->id,

                        'patient_id' =>
                            $appointment->patient_id,

                        'professional_id' =>
                            auth()->id(),

                        'consultation_date' =>
                            now(),

                        'chief_complaint' =>
                            $validated['chief_complaint'],

                        'clinical_evaluation' =>
                            $validated['clinical_evaluation'],

                        'diagnosis' =>
                            $validated['diagnosis'] ?? null,

                        'indications' =>
                            $validated['indications'] ?? null,

                        'notes' =>
                            $validated['notes'] ?? null,
                    ]);

                $this->syncServices(
                    $consultation,
                    $serviceIds
                );

                $appointment->update([
                    'status' => 'completed',
                ]);

                return $consultation;
            }
        );

        return redirect()
            ->route(
                'consultations.show',
                $consultation
            )
            ->with(
                'success',
                'Consulta clínica registrada correctamente.'
            );
    }

    public function show(
        Consultation $consultation
    ) {
        /*
         * Solo profesionales pueden consultar
         * información clínica.
         *
         * Cualquier profesional de la clínica puede
         * consultar el expediente.
         */
        $this->ensureProfessional();

        $consultation->load([
            'patient',
            'professional',
            'appointment',
            'services',
        ]);

        return view(
            'consultations.show',
            compact('consultation')
        );
    }

    public function edit(
        Consultation $consultation
    ) {
        $this->ensureProfessional();
        $this->ensureConsultationOwner(
            $consultation
        );

        $consultation->load([
            'patient',
            'professional',
            'appointment',
            'services',
        ]);

        $selectedIds = $consultation
            ->services
            ->pluck('id');

        $services = Service::query()
            ->where(function ($query) use ($selectedIds) {
                $query
                    ->where('active', true)
                    ->orWhereIn(
                        'id',
                        $selectedIds
                    );
            })
            ->orderBy('name')
            ->get();

        return view(
            'consultations.edit',
            compact(
                'consultation',
                'services'
            )
        );
    }

    public function update(
        Request $request,
        Consultation $consultation
    ) {
        $this->ensureProfessional();
        $this->ensureConsultationOwner(
            $consultation
        );

        $validated =
            $this->validateConsultation($request);

        $serviceIds =
            $validated['service_ids'] ?? [];

        unset($validated['service_ids']);

        DB::transaction(
            function () use (
                $consultation,
                $validated,
                $serviceIds
            ) {
                $consultation->update([
                    'chief_complaint' =>
                        $validated['chief_complaint'],

                    'clinical_evaluation' =>
                        $validated['clinical_evaluation'],

                    'diagnosis' =>
                        $validated['diagnosis'] ?? null,

                    'indications' =>
                        $validated['indications'] ?? null,

                    'notes' =>
                        $validated['notes'] ?? null,
                ]);

                $this->syncServices(
                    $consultation,
                    $serviceIds
                );
            }
        );

        return redirect()
            ->route(
                'consultations.show',
                $consultation
            )
            ->with(
                'success',
                'Consulta clínica actualizada correctamente.'
            );
    }

    private function validateConsultation(
        Request $request
    ): array {
        return $request->validate([
            'chief_complaint' => [
                'required',
                'string',
                'max:5000',
            ],

            'clinical_evaluation' => [
                'required',
                'string',
                'max:10000',
            ],

            'diagnosis' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'indications' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'service_ids' => [
                'nullable',
                'array',
            ],

            'service_ids.*' => [
                'integer',
                'distinct',
                'exists:services,id',
            ],
        ]);
    }

    private function syncServices(
        Consultation $consultation,
        array $serviceIds
    ): void {
        $consultation->load('services');

        $existingServices =
            $consultation
                ->services
                ->keyBy('id');

        $services = Service::query()
            ->whereIn(
                'id',
                $serviceIds
            )
            ->get();

        $syncData = [];

        foreach ($services as $service) {
            $existing =
                $existingServices->get(
                    $service->id
                );

            $syncData[$service->id] = [
                'quantity' => 1,

                /*
                 * Si ya estaba registrado,
                 * conservamos el precio histórico.
                 */
                'unit_price' =>
                    $existing
                        ? $existing->pivot->unit_price
                        : $service->default_price,
            ];
        }

        $consultation
            ->services()
            ->sync($syncData);
    }

    private function ensureProfessional(): void
    {
        $user = auth()->user();

        abort_unless(
            $user
            && $user->active
            && $user->isProfessional(),
            403
        );
    }

    private function ensureAssignedProfessional(
        Appointment $appointment
    ): void {
        abort_unless(
            $appointment->professional_id
                === auth()->id(),
            403
        );
    }

    private function ensureConsultationOwner(
        Consultation $consultation
    ): void {
        abort_unless(
            $consultation->professional_id
                === auth()->id(),
            403
        );
    }
}