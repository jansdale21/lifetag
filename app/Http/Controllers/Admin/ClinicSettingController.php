<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClinicSettingController extends Controller
{
    public function edit(): View
    {
        $settings = ClinicSetting::first() ?? new ClinicSetting;

        return view('admin.clinic-settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'clinic_name' => ['required', 'string', 'max:255'],
            'clinic_address' => ['nullable', 'string', 'max:500'],
            'clinic_phone' => ['nullable', 'string', 'max:20'],
            'clinic_email' => ['nullable', 'email', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'doctor_license_number' => ['nullable', 'string', 'max:100'],
            'doctor_ptr_number' => ['nullable', 'string', 'max:100'],
            'doctor_s2_license' => ['nullable', 'string', 'max:100'],
            'doctor_signature' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'remove_signature' => ['nullable', 'in:0,1'],
        ]);

        $settings = ClinicSetting::first();

        // Handle signature removal
        if ($request->input('remove_signature') == '1') {
            if ($settings && $settings->doctor_signature_path) {
                $oldPath = public_path($settings->doctor_signature_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
                $validated['doctor_signature_path'] = null;
            }
        }
        // Handle signature upload
        elseif ($request->hasFile('doctor_signature')) {
            // Delete old signature if exists
            if ($settings && $settings->doctor_signature_path) {
                $oldPath = public_path($settings->doctor_signature_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('doctor_signature');
            $filename = 'doctor_signature_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/signatures'), $filename);
            $validated['doctor_signature_path'] = 'images/signatures/'.$filename;
        }

        // Remove non-database fields from validated
        unset($validated['doctor_signature'], $validated['remove_signature']);

        if ($settings) {
            $settings->update($validated);
        } else {
            ClinicSetting::create($validated);
        }

        return back()->with('success', 'Clinic settings updated successfully');
    }
}
