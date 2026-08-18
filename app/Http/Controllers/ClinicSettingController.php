<?php

namespace App\Http\Controllers;

use App\Models\ClinicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClinicSettingController extends Controller
{
    public function edit()
    {
        $clinic = ClinicSetting::query()->firstOrCreate(
            [],
            [
                'name' => 'Clinic Core',
                'professional_label' => 'Profesional',
                'professionals_label' => 'Profesionales',
                'service_label' => 'Servicio',
                'services_label' => 'Servicios',
                'currency' => 'HNL',
                'timezone' => 'America/Tegucigalpa',
            ]
        );

        return view(
            'settings.clinic',
            compact('clinic')
        );
    }

    public function update(Request $request)
    {
        $clinic = ClinicSetting::query()->firstOrCreate(
            [],
            [
                'name' => 'Clinic Core',
            ]
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'short_name' => [
                'nullable',
                'string',
                'max:80',
            ],

            'specialty' => [
                'nullable',
                'string',
                'max:120',
            ],

            'professional_label' => [
                'required',
                'string',
                'max:80',
            ],

            'professionals_label' => [
                'required',
                'string',
                'max:80',
            ],

            'service_label' => [
                'required',
                'string',
                'max:80',
            ],

            'services_label' => [
                'required',
                'string',
                'max:80',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'whatsapp' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'currency' => [
                'required',
                'string',
                'max:10',
            ],

            'timezone' => [
                'required',
                'string',
                'max:80',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'favicon' => [
                'nullable',
                'file',
                'mimes:png,jpg,jpeg,webp,ico',
                'max:1024',
            ],
        ]);

        $data = collect($validated)
            ->except([
                'logo',
                'favicon',
            ])
            ->all();

        if ($request->hasFile('logo')) {
            if ($clinic->logo_path) {
                Storage::disk('public')
                    ->delete($clinic->logo_path);
            }

            $data['logo_path'] = $request
                ->file('logo')
                ->store('clinic', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($clinic->favicon_path) {
                Storage::disk('public')
                    ->delete($clinic->favicon_path);
            }

            $data['favicon_path'] = $request
                ->file('favicon')
                ->store('clinic', 'public');
        }

        $clinic->update($data);

        return back()->with(
            'success',
            'Configuración actualizada correctamente.'
        );
    }
}