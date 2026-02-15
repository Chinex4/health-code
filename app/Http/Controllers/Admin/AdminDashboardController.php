<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\View;

class AdminDashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.index');
    }

    public function home(): ViewContract
    {
        return view('admin.pages.templates.index-2');
    }

    public function show(string $page): ViewContract|RedirectResponse
    {
        if (!preg_match('/^[a-z0-9-]+$/i', $page)) {
            abort(404);
        }

        $page = strtolower($page);

        if (in_array($page, ['index', 'dashboard'], true)) {
            return redirect()->route('admin.index');
        }

        if ($page === 'setting') {
            return redirect()->route('admin.setting.edit');
        }

        if ($page === 'terms-conditions') {
            return redirect()->route('admin.policy.terms.edit');
        }

        if ($page === 'faqs') {
            return redirect()->route('admin.policy.faqs.edit');
        }

        if ($page === 'privacy-policy') {
            return redirect()->route('admin.policy.privacy.edit');
        }

        $removedPages = [
            'home-2',
            'home-3',
            'home-4',
            'store-setting',
            'attributes-list',
            'add-attributes',
        ];

        if (in_array($page, $removedPages, true)) {
            abort(404);
        }

        $view = 'admin.pages.templates.' . $page;

        if (!View::exists($view)) {
            abort(404);
        }

        return view($view);
    }
}
