<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\Auth\LoginRequest;
// use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use App\Providers\RouteServiceProvider;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(Request $request):RedirectResponse


    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(route('dashboard', absolute: false));


    //  }

    {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
        return back()->withErrors([
            'email' => __('auth.failed'),
        ]);
    }

    $request->session()->regenerate();

    $user = Auth::user();

    if ($user->hasRole('admin')) {

        $users=User::where('name','=', $user->name)->get();

        return redirect()->route('dashboard');
    } elseif ($user->hasRole('lecturer')) {
        $users=User::where('name','=', $user->name)->get();
        return redirect()->route('dashboard');
    } elseif ($user->hasRole('student')) {
        $users=User::where('name','=', $user->name)->get();

        return redirect()->route('dashboard');
    }



//  return $request;
      return redirect()->intended(RouteServiceProvider::HOME);
}



//{
//     $request->validate([
//         'email' => 'required|email',
//         'password' => 'required',
//     ]);

//     if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
//         return back()->withErrors([
//             'email' => __('auth.failed'),
//         ]);
//     }

//     $request->session()->regenerate();

//     $user = Auth::user();

//     // Redirect Based on Role
//     if ($user->hasRole('admin')) {
//         return redirect()->route('admin.dashboard');
//     }
//     elseif ($user->hasRole('student')) {
//         return redirect()->route('student.dashboard');
//     }
//     elseif ($user->hasRole('lecturer')) {
//         return redirect()->route('lecturer.dashboard');
//     }



//     return redirect()->intended('students.index'); // fallback for others
// }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

}
