<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleSwitcherController extends Controller
{
    public function index(Request $request): View
    {
        $request->session()->forget('active_module');

        return view('switcher.index');
    }

    public function enter(Request $request, string $module): RedirectResponse
    {
        $module = strtoupper($module);

        if (! in_array($module, ['TRANSPORT', 'RENTALS'], true)) {
            abort(404);
        }

        if (! $this->userCanAccessModule($request, $module)) {
            return redirect()
                ->route('dashboard')
                ->with('status', 'You do not have access to that module.');
        }

        $request->session()->put('active_module', $module);

        return redirect()->route($module === 'TRANSPORT' ? 'transport.dashboard' : 'rentals.dashboard');
    }

    private function userCanAccessModule(Request $request, string $module): bool
    {
        $user = $request->user();

        if (! $user || ! $user->company) {
            return false;
        }

        $permission = $module === 'TRANSPORT' ? 'transport.view' : 'rentals.view';

        if (! $user->can($permission)) {
            return false;
        }

        return $user->company
            ->modules()
            ->where('module', $module)
            ->where('is_enabled', true)
            ->exists();
    }
}
