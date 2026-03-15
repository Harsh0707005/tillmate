<?php



namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Cache;
use DB;
use App\Models\User;


class LoginController extends Controller

{



    use AuthenticatesUsers;



    protected $redirectTo = null;

    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function __construct()

    {

        $this->middleware('guest')->except('logout');

    }

    public function showLoginForm()
    {
        //getting theme
        if(isset($_COOKIE['theme']))
            $theme = $_COOKIE['theme'];
        else
            $theme = 'light';
        //get general setting value
        $general_setting =  Cache::remember('general_setting', 60*60*24*365, function () {
            return DB::table('general_settings')->latest()->first();
        });

        $numberOfUserAccount = \App\Models\User::where('is_active', true)->count();
        return view('backend.auth.login', compact('theme', 'general_setting', 'numberOfUserAccount'));
    }

    public function login(Request $request)
    {
        ///////////////////////
        if (!env('USER_VERIFIED') && $request->has('demo_db_name')) {
            session(['database' => $request->query('demo_db_name')]);
        }
        ///////////////////////

        $input = $request->all();

        $this->validate($request, [
            'name' => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if(auth()->attempt(array($fieldType => $input['name'], 'password' => $input['password'])))
        {
            setcookie('login_now', 1, time() + (86400 * 1), "/");
            
            $user = auth()->user();
            
            // Only show onboarding to new users who haven't completed or skipped it
            // If onboarding_completed is true, they've either completed it or skipped it - never show again
            if ($user->onboarding_completed == false || $user->onboarding_completed === null) {
                return redirect()->route('onboarding.welcome');
            }
            
            // Check if user is a cashier (role_id = 4) with sales-add permission, redirect to POS
            if($user->role_id == 4) {
                $role = \Spatie\Permission\Models\Role::find($user->role_id);
                if($role && $role->hasPermissionTo('sales-add')) {
                    return redirect('/pos');
                }
            }
            
            //return redirect('/dashboard');
            return redirect()->intended('/dashboard');
        }
        else {
            // Check if user exists with this email and might be a Google login account
            $errorMessage = __('db.Username And Password Are Wrong.');
            
            // If login was attempted with an email, check if user exists
            if ($fieldType === 'email') {
                $user = User::where('email', $input['name'])
                    ->where('is_active', true)
                    ->where('is_deleted', false)
                    ->first();
                
                if ($user) {
                    // User exists with this email - suggest Google login as alternative
                    // Note: This message appears when password login fails and user exists
                    // It helps users who signed up with Google to use the correct login method
                    $errorMessage = 'If you signed up with Google, please use the "Sign in with Google" button to log in. Otherwise, please check your password and try again.';
                }
            }
            
            return redirect()->route('login')->with('error', $errorMessage);
        }
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // Replace with your desired URL
    }
}
