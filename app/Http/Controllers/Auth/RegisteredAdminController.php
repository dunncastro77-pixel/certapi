<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreAdminRequest;
use App\Models\Admin;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredAdminController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $admin = Admin::query()->create($request->validated());

        event(new Registered($admin));

        if (! Auth::guard('web')->check()) {
            Auth::guard('web')->login($admin);
        }

        return redirect()->route('dashboard')->with('status', 'Administrator account created successfully.');
    }
}
