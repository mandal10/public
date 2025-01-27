<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserProfileRequest;
use App\Http\Requests\Web\UserAddRequest;
use App\Http\Requests\Web\UserProfileRequest as WebUserProfileRequest;
use App\Http\Requests\Web\UserUpdateRequest;
use App\Models\User;
use App\Services\LogServices;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    //Bind User Model
    protected $user;

   // Bind UploadImage service
    protected $upload;

    // controller name
    protected $controller = "UserProfileController";

    // initialize s3
    protected $s3;

    // Bind LogServices
    protected $logServices;

    public function __construct(User $user,UploadImage $upload,LogServices $logServices)
    {
        $this->user        = $user;
        $this->upload      = $upload;
        $this->s3          = Storage::disk('s3');
        $this->logServices = $logServices;
    }
    
    /**
     * @method update user profile (POST)
     * @param
     * @return 
     */
    public function updateUserProfile(WebUserProfileRequest $request)
    {
        try {
            $getUser = $this->user->where('slug', $request->slug)->first();
            if (!$getUser) {
                return redirect()->back()->with([
                    'message' => 'User not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $avtar = $getUser->avtar;
            if ($request->hasFile('profile')) {
                if ($avtar && $avtar != '' && $this->s3->exists($avtar)) {
                    $this->s3->delete($avtar);
                }
                $avtar = $this->upload->uploadToS3('user/profile', $request->file('profile')) ?? '';
            }
            $data = [
                'name'     => $request->name ?? $getUser->name,
                'contact'  => $request->contact ?? $getUser->contact,
                'avtar'    => $avtar,
                'username' => $request->username ?? $getUser->username,
            ];
            $updateSuccess = $getUser->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Profile updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        } catch (\Exception $e) {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
      /**
     * @method change user status (GET)
     * @param
     * @return 
     */
    public function changeUserStatus(Request $request)
    {
        try{
            $slug = $request->userSlug;
            if(isset($slug))
            {
                $user = $this->user->where('slug', $slug)->first();
                if ($user) {
                                $status = $user->status == 0 ? 1 : 0;
                                $user->update(['status' => $status]);
                                return response()->json(['success' => 'Status updated successfully','status' => true],200);
                                } else {
                                    return response()->json(['error' => 'User not found'],404);
                                }
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }
    /**
     * @method store user (POST)
     * @param
     * @return 
     */
    public function storeUser(UserAddRequest $request)
    {
        try{
            if ($request->hasFile('profile')) {
                $avtar = $this->upload->uploadToS3('user/profile', $request->file('profile')) ?? null;
            }
            $data = [
                'username'    => $request->username ?? '',
                'password'    => Hash::make($request->password) ?? Hash::make('123456'),
                'contact'     => $request->contact ?? '',
                'avtar'       => $avtar,
                'role_id'     => $request->role,
                'slug'        => str()->random(6),
                'name'        => $request->name ?? null,
                'email'       => $request->email ?? null,
            ];
            $userCreated = $this->user->create($data);
            $notification = [
                'message' => $userCreated ? 'User created successfully' : 'Something went wrong',
                'alert-type' => $userCreated ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $userCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }

       /**
     * @method update user (POST)
     * @param
     * @return 
     */
    public function updateUser(UserUpdateRequest $request,$slug)
    {
        try{
            $this->logServices->createInfoLog('Info: ' .$request->username ,'MFD_Web'); 
            $getUser = $this->user->where('slug', $slug)->first();
            if (!$getUser) {
                return redirect()->back()->with([
                    'message' => 'User not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $avtar = $getUser->avtar;
            if ($request->hasFile('profile')) {
                if ($avtar && $avtar != '' && $this->s3->exists($avtar)) {
                    $this->s3->delete($avtar);
                }
                $avtar = $this->upload->uploadToS3('user/profile', $request->file('profile')) ?? '';
            }
            $data = [
                'contact'     => $request->contact ?? $getUser->contact,
                'avtar'       => $avtar,
                'username'    => $request->username ?? $getUser->username,
                'password'    => Hash::make($request->password) ?? $getUser->password,
                'role_id'     => $request->role ?? $getUser->role_id,
                'name'        => $request->name ?? $getUser->name,
                'email'       => $request->email ?? $getUser->email,
            ];
            $updateSuccess = $getUser->update($data);
            $notification = [
                'message' => $updateSuccess ? 'User updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'.$e->getLine(). 'In.'.$this->controller,'MFD_Web'); 
            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }

}
