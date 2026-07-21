<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = $user->orders()
            ->with(['items.product'])
            ->latest()
            ->get();
        $latestOrder = $orders->first();

        return view('frontend.pages.account', compact('user', 'orders', 'latestOrder'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [], [
            'current_password' => 'current password',
            'new_password' => 'new password',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()->route('account')
            ->with('success', 'Your password has been changed successfully.')
            ->with('password_updated', true);
    }
}