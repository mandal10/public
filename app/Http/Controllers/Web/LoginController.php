<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LoginRequest as WebLoginRequest;
use App\Services\AuthInfo;
use App\Services\LogServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    // Bind admin prefix
    protected $admin = 'admin';

    //bind billing prefix
    protected $billing   = 'billing';

    //authinfo 
    protected $authinfo;

    // controller name
    protected $controller = "LoginController";

    // Bind LogServices
    protected $logServices;

    // creating constructor to initialize some classes
    public function __construct(AuthInfo $authInfo,LogServices $logServices)
    {
        $this->authinfo    = $authInfo;
        $this->logServices = $logServices;
    }
    /**
     * @method POST
     * @param
     * @return 
     */
    public function authenticate(WebLoginRequest $request)
    {
        try {
                $credentials = $request->only('username', 'password');
                if (Auth::attempt($credentials)) {
                    if($this->authinfo->getUserStatus() != 1)
                    {
                        Auth::logout();
                        $request->session()->invalidate();
                        $notification = [
                            'message'    => 'Please Contact to admin',
                            'alert-type' => 'error'
                        ];
                        return redirect()->back()->with($notification,400);
                    }
                    $this->logServices->createInfoLog("User successfully logged In :". $this->authinfo->getUserName(),'MFD_Web'); 
                    $notification = [
                        'message'    => 'Successfully logged in',
                        'alert-type' => 'success'
                    ];
                    return $this->authinfo->getUserRole() == $this->admin ? redirect()->intended($this->admin.'/dashboard')->with($notification,200) :
                          ($this->authinfo->getUserRole() == $this->billing ? redirect()->intended($this->billing.'/dashboard')->with($notification,200) :
                            redirect()->back()->with(
                                [
                                    'message'    => 'Unauthorized access',
                                    'alert-type' => 'error'
                                ],403));
                } else {
                    $notification = [
                        'message'    => 'Invalid credential',
                        'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification,400);
                }
        } catch (\Throwable $e) 
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' authenticate() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method POST
     * @param
     * @return 
     */
    public function logout(Request $request)
    {
        try{
            Auth::logout();
            $request->session()->invalidate();
            $notification = [
                'message'    => 'Successfully logged out',
                'alert-type' => 'success'
            ];
            return redirect('/')->with($notification);
        }
        catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' logout() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
}
