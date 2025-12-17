<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SsoController extends Controller
{
    /**
     * Redirect the user to the SSO provider's authorize endpoint.
     */
    public function redirect()
    {
        $authorize = config('services.sso.authorize_url');
        $clientId = config('services.sso.client_id');
        $redirect = config('services.sso.redirect');

        if (! $authorize || ! $clientId || ! $redirect) {
            abort(404);
        }

        $state = bin2hex(random_bytes(16));
        session(['sso_state' => $state]);

        $url = $authorize
            . (str_contains($authorize, '?') ? '&' : '?')
            . http_build_query([
                'response_type' => 'code',
                'client_id' => $clientId,
                'redirect_uri' => $redirect,
                'state' => $state,
            ]);

        return redirect()->away($url);
    }

    /**
     * Handle callback from SSO provider.
     *
     * NOTE: This is a minimal example — in real usage you should exchange the
     * authorization code for a token, fetch the user profile securely, verify
     * the token and state, and then log or create the user.
     */
    public function callback(Request $request)
    {
        $state = $request->query('state');
        $code = $request->query('code');

        // In production we verify the state to prevent CSRF. In local
        // development we allow a manual callback that includes an `email`
        // parameter for easier testing.
        if (! app()->environment('local')) {
            if (! $state || session('sso_state') !== $state) {
                abort(403, 'Invalid SSO state');
            }
        }

        if (! $code) {
            abort(400, 'Missing SSO code');
        }

        // For this demo we expect the provider to include an email query
        // parameter (most providers return a code which you would exchange
        // server-side for user info). If your provider doesn't do this, you
        // should implement a token exchange here.
        $email = $request->query('email');

        if (! $email) {
            abort(400, 'SSO provider did not return an email');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => explode('@', $email)[0]]
        );

        Auth::login($user);

        return redirect()->intended(route('dashboard'));
    }
}
