<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Trait\StatusTrait;
use App\Services\LogServices;
use App\Services\ApiMaskedServices;
use App\Models\User;
use App\Services\UploadImage;
use App\Http\Requests\Api\UpdateProfileRequest;

class LoginController extends Controller
{
    use StatusTrait;
    
    #Bind the user model
    protected $user;

    #Bind the log services
    protected $logServices;
    
    #Bind the ApiMaskedServices 
    protected $apiMaskedServices;

    /**
     * @method
     * @param
     * @return
     */
    public function __construct(LogServices $logServices,ApiMaskedServices $apiMaskedServices,User $user,UploadImage $uploadImage)
    {
        $this->user               = $user;
        $this->logServices        = $logServices;
        $this->uploadImage        = $uploadImage;
        $this->apiMaskedServices  = $apiMaskedServices;
    }

    /**
     * @method Login 
     * @param email, password
     * @return 
     */
    public function login(Request $request)
    {
        try{
            if(Auth::attempt(['username' => $request->username, 'password' => $request->password])){ 
                if(Auth::user()->status == 1){
                    $user = Auth::user(); 
                    $token =  $user->createToken($this->appname)->accessToken; 
                    $data['name']  =  $user->name;
                    $data['role']  =  $user->getRole->name; 
                    $this->logServices->createInfoLog("User login successfully.-".$user->name); 
                    return response()->json([
                                                'status_code'  => $this->success_code,
                                                'status'       => $this->success,
                                                'message'      => 'User Login Successfully',
                                                'token'        => $token,
                                                'data'         => $data
                                            ],$this->success_code);
                }else{
                    $this->logServices->createErrorLog("User is blocked"); 
                    return response()->json([
                                                'status_code'  => $this->error_code,
                                                'status'       => $this->error,
                                                'message'      => 'User is blocked', 
                                            ],$this->error_code);
                }
                
    
            }else{ 
                $this->logServices->createErrorLog("Enter valid credential."); 
                return response()->json([
                                            'status_code'  => $this->error_code,
                                            'status'       => $this->error,
                                            'message'      => 'Enter valid credential', 
                                         ],$this->error_code);
    
            } 
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Login Function".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
        
    }

    /**
     * @method Get user Details
     * @param
     * @return response with user details
     */
    public function getUserProfile(Request $request)
    {
        try{

            $userDetails = [
                                'name'    => $this->apiMaskedServices->userName() ??'',
                                'email'   => $this->apiMaskedServices->userEmail() ??'',
                                'contact' => $this->apiMaskedServices->userContact() ??'',
                                'avtar'   => $this->imageBaseurl.$this->apiMaskedServices->userAvtar() ??'',
                           ];
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Details Fetched Successfully',
                                        'data'         => $userDetails, 
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Get user Detail Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

    /**
     * @method Get user Details
     * @param
     * @return response with user details
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try{

            $userDetails = [
                                'name'    => $request->name ??'',
                                'contact' => $request->contact ??'',
                                'avtar'   => ($request->hasFile('avtar')) ? $this->uploadImage->uploadToS3('Profile',$request->avtar) : $this->apiMaskedServices->userAvtar() ??'',
                           ];
            $this->user->whereId($this->apiMaskedServices->userId())->update($userDetails);
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      => 'Profile Updated Successfully',
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Update user profile function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }

   
    /**
     * @method Logout authenticate user
     * @param 
     * @return response
     */
    public function logout(Request $request)
    {
        try{
            $user = Auth::guard('api')->user();
            $user->token()->revoke();
            $this->logServices->createInfoLog("Logout user"); 
            return response()->json([
                                        'status_code'  => $this->success_code,
                                        'status'       => $this->success,
                                        'message'      =>'Logout successfully.'
                                    ],$this->success_code);
        }catch(\Exception $e){
            $this->logServices->createErrorLog("Logout Function -".$e->getMessage()); 
            return response()->json([
                                        'status_code'  => $this->error_code,
                                        'status'       => $this->error,
                                        'message'      => 'Something went wrong', 
                                    ],$this->error_code);
        }
    }
}
