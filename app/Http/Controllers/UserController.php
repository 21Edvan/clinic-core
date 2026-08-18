<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureAdmin();

        $search = trim(
            (string) $request->query('search')
        );

        $users = User::query()
            ->when(
                $search,
                function ($query) use ($search) {
                    $query->where(
                        function ($query) use ($search) {
                            $query
                                ->where(
                                    'name',
                                    'like',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'email',
                                    'like',
                                    "%{$search}%"
                                );
                        }
                    );
                }
            )
            ->orderByDesc('active')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view(
            'users.index',
            compact(
                'users',
                'search'
            )
        );
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('users.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $this->validateUser(
            $request
        );

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'active' => true,
        ]);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Usuario creado correctamente.'
            );
    }

    public function edit(User $user)
    {
        $this->ensureAdmin();

        return view(
            'users.edit',
            compact('user')
        );
    }

    public function update(
        Request $request,
        User $user
    ) {
        $this->ensureAdmin();

        $validated = $this->validateUser(
            $request,
            $user
        );

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        /*
         * El administrador no puede quitarse a sí
         * mismo su rol accidentalmente.
         */
        if ($user->id !== auth()->id()) {
            $data['role'] = $validated['role'];
        }

        if (! empty($validated['password'])) {
            $data['password'] =
                $validated['password'];
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with(
                'success',
                'Usuario actualizado correctamente.'
            );
    }

    public function toggle(User $user)
    {
        $this->ensureAdmin();

        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'user' =>
                    'No puedes desactivar tu propio usuario.',
            ]);
        }

        $user->update([
            'active' => ! $user->active,
        ]);

        return back()->with(
            'success',
            $user->active
                ? 'Usuario activado correctamente.'
                : 'Usuario desactivado correctamente.'
        );
    }

    private function validateUser(
        Request $request,
        ?User $user = null
    ): array {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(
                    'users',
                    'email'
                )->ignore($user?->id),
            ],

            'role' => [
                'required',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_PROFESSIONAL,
                    User::ROLE_ASSISTANT,
                ]),
            ],
        ];

        if ($user) {
            $rules['password'] = [
                'nullable',
                'confirmed',
                Password::defaults(),
            ];
        } else {
            $rules['password'] = [
                'required',
                'confirmed',
                Password::defaults(),
            ];
        }

        return $request->validate($rules);
    }

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->user()?->isAdmin(),
            403
        );
    }
}