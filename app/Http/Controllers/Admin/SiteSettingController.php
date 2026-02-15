<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit(): ViewContract
    {
        return view('admin.pages.templates.setting', [
            'settings' => SiteSetting::current(),
            'adminUser' => request()->user(),
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $settings = SiteSetting::current();
        $validated = $request->validated();

        $payload = Arr::except($validated, [
            'logo',
            'admin_email',
            'admin_password',
            'admin_password_confirmation',
        ]);

        if ($request->filled('smtp_password') === false) {
            unset($payload['smtp_password']);
        }

        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }

            $payload['logo_path'] = $request->file('logo')->store('site-settings', 'public');
        }

        $settings->fill($payload)->save();

        $adminUser = $request->user();
        $adminUser->email = $validated['admin_email'];

        if ($request->filled('admin_password')) {
            $adminUser->password = Hash::make($validated['admin_password']);
        }

        $adminUser->save();

        return redirect()
            ->route('admin.setting.edit')
            ->with('status', 'Settings updated successfully.');
    }
}
