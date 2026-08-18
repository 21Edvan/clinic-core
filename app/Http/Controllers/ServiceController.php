<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $services = Service::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact(
            'services',
            'search'
        ));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateService($request);

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Tratamiento registrado correctamente.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('Service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $this->validateService(
            $request,
            $service
        );

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Tratamiento actualizado correctamente.');
    }

    public function toggle(Service $service)
    {
        $service->update([
            'active' => ! $service->active,
        ]);

        return redirect()
            ->route('services.index')
            ->with(
                'success',
                $service->active
                    ? 'Tratamiento activado correctamente.'
                    : 'Tratamiento desactivado correctamente.'
            );
    }

    private function validateService(
        Request $request,
        ?Service $service = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('services', 'name')
                    ->ignore($service?->id),
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'default_price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],
        ]);
    }
}