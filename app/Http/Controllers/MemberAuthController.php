<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Http;

class MemberAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('members.auth.login');
    }

    public function login_bk(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('member')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_active' => 1
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->route('members.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::guard('member')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'is_active' => 1,
        ], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();

        try {
            $cmsResponse = Http::acceptJson()
                ->timeout(10)
                ->post(
                    rtrim(config('services.cms.api_url'), '/') . '/member/login',
                    [
                        'email' => $credentials['email'],
                        'password' => $credentials['password'],
                    ]
                );

            $cmsToken = $cmsResponse->successful()
                ? $cmsResponse->json('token')
                : null;

            if (!$cmsToken) {
                Auth::guard('member')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Unable to connect your account to the voting service. Please contact the administrator.',
                ]);
            }

            $request->session()->put('cms_member_token', $cmsToken);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            report($e);

            Auth::guard('member')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'The voting service is currently unavailable. Please try again later.',
            ]);
        }

        return redirect()->route('members.dashboard');
    }


    public function logout(Request $request)
    {
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.index');
    }

    public function showCredentialsForm()
    {
        $account = auth('member')->user();
        return view('members.auth.credentials', compact('account'));
    }

    public function updateCredentials(Request $request)
    {
        $account = auth('member')->user();

        $rules = [
            'current_password' => ['required', 'current_password:member'],
            'email' => ['required', 'email', 'unique:'.$account->getConnectionName().'.members_accounts,email,'.$account->id],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }

        $validated = $request->validate($rules);

        $account->email = $validated['email'];
        if (!empty($validated['password'])) {
            $account->password = Hash::make($validated['password']);
        }
        $account->save();

        return redirect()->route('members.account')->with('success', 'Account credentials updated successfully.');
    }
}
