<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class AppointmentController extends Controller
{
    private const MAX_DURATION_MINUTES = 120;

    public function index()
    {
        $today = now()->toDateString();

        $todayQuery = $this
            ->appointmentsForCurrentUser()
            ->whereDate('scheduled_at', $today);

        $stats = [
            'today' => (clone $todayQuery)
                ->where('status', '!=', 'cancelled')
                ->count(),

            'scheduled' => (clone $todayQuery)
                ->where('status', 'scheduled')
                ->count(),

            'confirmed' => (clone $todayQuery)
                ->where('status', 'confirmed')
                ->count(),

            'completed' => (clone $todayQuery)
                ->where('status', 'completed')
                ->count(),
        ];

        return view(
            'appointments.index',
            compact('stats')
        );
    }

    public function events(Request $request): JsonResponse
    {
        $start = Carbon::parse(
            $request->query('start')
        );

        $end = Carbon::parse(
            $request->query('end')
        );

        $appointments = $this
            ->appointmentsForCurrentUser()
            ->with([
                'patient',
                'professional',
            ])
            ->where('scheduled_at', '>=', $start)
            ->where('scheduled_at', '<', $end)
            ->orderBy('scheduled_at')
            ->get();

        $events = $appointments->map(
            function (Appointment $appointment) {

                $appointmentEnd = $appointment
                    ->scheduled_at
                    ->copy()
                    ->addMinutes(
                        $appointment->duration_minutes
                    );

                $statusLabel = match ($appointment->status) {
                    'scheduled' => 'Programada',
                    'confirmed' => 'Confirmada',
                    'completed' => 'Atendida',
                    'cancelled' => 'Cancelada',
                    'no_show' => 'No asistió',
                    default => 'Cita',
                };

                return [
                    'id' => (string) $appointment->id,

                    'title' =>
                        $appointment->patient->full_name
                        . ' · '
                        . $statusLabel,

                    'start' =>
                        $appointment
                            ->scheduled_at
                            ->format('Y-m-d\TH:i:s'),

                    'end' =>
                        $appointmentEnd
                            ->format('Y-m-d\TH:i:s'),

                    'url' => route(
                        'appointments.edit',
                        $appointment
                    ),

                    'extendedProps' => [
                        'status' =>
                            $appointment->status,

                        'reason' =>
                            $appointment->reason,

                        'professional' =>
                            $appointment
                                ->professional
                                ?->name,
                    ],
                ];
            }
        );

        return response()->json($events);
    }

    public function patientSearch(
        Request $request
    ): JsonResponse {
        $search = trim(
            (string) $request->query('q')
        );

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $terms = preg_split(
            '/\s+/',
            $search,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $patients = Patient::query()
            ->select([
                'id',
                'first_name',
                'last_name',
                'identity_number',
                'phone',
                'email',
            ])
            ->where(function ($query) use ($terms) {

                foreach ($terms as $term) {

                    $query->where(
                        function ($query) use ($term) {

                            $query
                                ->where(
                                    'first_name',
                                    'like',
                                    "%{$term}%"
                                )
                                ->orWhere(
                                    'last_name',
                                    'like',
                                    "%{$term}%"
                                )
                                ->orWhere(
                                    'identity_number',
                                    'like',
                                    "%{$term}%"
                                )
                                ->orWhere(
                                    'phone',
                                    'like',
                                    "%{$term}%"
                                )
                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$term}%"
                                );
                        }
                    );
                }
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(15)
            ->get();

        return response()->json(
            $patients->map(
                fn (Patient $patient) => [
                    'id' => $patient->id,

                    'name' =>
                        $patient->full_name,

                    'identity_number' =>
                        $patient->identity_number,

                    'phone' =>
                        $patient->phone,
                ]
            )
        );
    }

    public function create(Request $request)
    {
        $user = auth()->user();

        $professionals = collect();

        /*
         * Un profesional no necesita selector.
         * Secretaria/admin sí.
         */
        if (! $user->isProfessional()) {
            $professionals = User::query()
                ->where(
                    'role',
                    User::ROLE_PROFESSIONAL
                )
                ->where('active', true)
                ->orderBy('name')
                ->get([
                    'id',
                    'name',
                ]);
        }

        if ($request->filled('scheduled_at')) {

            $defaultScheduledAt = Carbon::parse(
                $request->query('scheduled_at')
            )->format('Y-m-d\TH:i');

        } else {

            $defaultScheduledAt = now()
                ->addHour()
                ->startOfHour()
                ->format('Y-m-d\TH:i');
        }

        return view(
            'appointments.create',
            compact(
                'professionals',
                'defaultScheduledAt'
            )
        );
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $this->validateAppointment(
            $request,
            false,
            $user
        );

        /*
         * Profesional:
         * se asigna automáticamente a sí mismo.
         *
         * Secretaria/admin:
         * usan el profesional seleccionado.
         */
        $professionalId =
            $user->isProfessional()
                ? $user->id
                : (int) $validated['professional_id'];

        $start = Carbon::parse(
            $validated['scheduled_at']
        );

        if (
            $this->hasConflict(
                $professionalId,
                $start,
                (int) $validated['duration_minutes']
            )
        ) {
            throw ValidationException::withMessages([
                'scheduled_at' =>
                    'Ya existe otra cita que ocupa parte de este horario para el profesional seleccionado.',
            ]);
        }

        $validated['professional_id'] =
            $professionalId;

        $validated['created_by'] =
            $user->id;

        $validated['status'] =
            'scheduled';

        $appointment = Appointment::create(
            $validated
        );

        return redirect()
            ->route(
                'appointments.edit',
                $appointment
            )
            ->with(
                'success',
                'Cita programada correctamente.'
            );
    }

    public function edit(
        Appointment $appointment
    ) {
        $this->ensureCanManageAppointment(
            $appointment
        );

        $appointment->load([
            'patient',
            'professional',
            'creator',
            'consultation',
        ]);

        $user = auth()->user();

        $professionals = collect();

        if (! $user->isProfessional()) {
            $professionals = User::query()
                ->where(
                    'role',
                    User::ROLE_PROFESSIONAL
                )
                ->where('active', true)
                ->orderBy('name')
                ->get([
                    'id',
                    'name',
                ]);
        }

        return view(
            'appointments.edit',
            compact(
                'appointment',
                'professionals'
            )
        );
    }

    public function update(
        Request $request,
        Appointment $appointment
    ) {
        $this->ensureCanManageAppointment(
            $appointment
        );

        $user = auth()->user();

        $validated = $this->validateAppointment(
            $request,
            true,
            $user
        );

        $professionalId =
            $user->isProfessional()
                ? $user->id
                : (int) $validated['professional_id'];

        $start = Carbon::parse(
            $validated['scheduled_at']
        );

        if (
            $validated['status'] !== 'cancelled'
            &&
            $this->hasConflict(
                $professionalId,
                $start,
                (int) $validated['duration_minutes'],
                $appointment->id
            )
        ) {
            throw ValidationException::withMessages([
                'scheduled_at' =>
                    'Ya existe otra cita que ocupa parte de este horario para el profesional seleccionado.',
            ]);
        }

        $validated['professional_id'] =
            $professionalId;

        /*
         * NO modificamos created_by.
         * Debe seguir indicando quién creó originalmente
         * la cita.
         */
        $appointment->update(
            $validated
        );

        return redirect()
            ->route(
                'appointments.edit',
                $appointment
            )
            ->with(
                'success',
                'Cita actualizada correctamente.'
            );
    }

    private function validateAppointment(
        Request $request,
        bool $editing = false,
        ?User $currentUser = null
    ): array {
        $currentUser ??= auth()->user();

        $rules = [
            'patient_id' => [
                'required',
                'integer',
                'exists:patients,id',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],

            'duration_minutes' => [
                'required',
                'integer',

                Rule::in([
                    15,
                    30,
                    45,
                    60,
                    90,
                    120,
                ]),
            ],

            'reason' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ];

        /*
         * Profesional:
         * professional_id no viene del formulario.
         *
         * Admin / secretaria:
         * debe elegir un profesional activo.
         */
        if (! $currentUser->isProfessional()) {

            $rules['professional_id'] = [
                'required',
                'integer',

                Rule::exists(
                    'users',
                    'id'
                )->where(
                    fn ($query) =>
                        $query
                            ->where(
                                'role',
                                User::ROLE_PROFESSIONAL
                            )
                            ->where(
                                'active',
                                true
                            )
                ),
            ];
        }

        if ($editing) {

            $rules['status'] = [
                'required',

                Rule::in([
                    'scheduled',
                    'confirmed',
                    'completed',
                    'cancelled',
                    'no_show',
                ]),
            ];
        }

        return $request->validate(
            $rules
        );
    }

    private function hasConflict(
        int $professionalId,
        Carbon $start,
        int $durationMinutes,
        ?int $ignoreAppointmentId = null
    ): bool {
        $end = $start
            ->copy()
            ->addMinutes($durationMinutes);

        $possibleStart = $start
            ->copy()
            ->subMinutes(
                self::MAX_DURATION_MINUTES
            );

        $appointments = Appointment::query()
            ->where(
                'professional_id',
                $professionalId
            )
            ->where(
                'status',
                '!=',
                'cancelled'
            )
            ->where(
                'scheduled_at',
                '>=',
                $possibleStart
            )
            ->where(
                'scheduled_at',
                '<',
                $end
            )
            ->when(
                $ignoreAppointmentId,
                fn ($query) =>
                    $query->where(
                        'id',
                        '!=',
                        $ignoreAppointmentId
                    )
            )
            ->get();

        return $appointments->contains(
            function (Appointment $appointment)
                use ($start, $end) {

                $existingStart =
                    $appointment
                        ->scheduled_at
                        ->copy();

                $existingEnd =
                    $existingStart
                        ->copy()
                        ->addMinutes(
                            $appointment
                                ->duration_minutes
                        );

                return
                    $existingStart->lt($end)
                    &&
                    $existingEnd->gt($start);
            }
        );
    }

    /**
     * Admin y secretaria ven todas las agendas.
     * Un profesional solo puede administrar
     * sus propias citas.
     */
    private function ensureCanManageAppointment(
        Appointment $appointment
    ): void {
        $user = auth()->user();

        if (
            $user->isProfessional()
            &&
            $appointment->professional_id !== $user->id
        ) {
            abort(403);
        }
    }

    /**
     * La agenda de un profesional solo muestra
     * sus propias citas.
     *
     * Admin y secretaria ven todas.
     */
    private function appointmentsForCurrentUser(): Builder
    {
        $query = Appointment::query();

        $user = auth()->user();

        if ($user->isProfessional()) {
            $query->where(
                'professional_id',
                $user->id
            );
        }

        return $query;
    }
}