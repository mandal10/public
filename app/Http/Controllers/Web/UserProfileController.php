<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserProfileRequest;
use App\Http\Requests\Web\UserProfileRequest as WebUserProfileRequest;
use App\Models\User;
use App\Services\UploadImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    //Bind User Model
    protected $user;

    protected $upload;

    public function __construct(User $user,UploadImage $upload)
    {
        $this->user = $user;
        $this->upload = $upload;
    }
    
    /**
     * @method update user profile (POST)
     * @param
     * @return 
     */
    public function updateUserProfile(WebUserProfileRequest $request)
    {
        try {
            $getUser = User::where('slug', $request->slug)->first();
            
            if (!$getUser) {
                return redirect()->back()->with([
                    'message' => 'User not found',
                    'alert-type' => 'error'
                ], 404);
            }
            $avatr = $getUser->avatr;
            if ($request->hasFile('profile')) {
                if ($avatr && $avatr != '' && Storage::disk('s3')->exists($avatr)) {
                    Storage::disk('s3')->delete($avatr);
                }
                $avatr = $this->upload->uploadToS3('user/profile', $request->file('profile')) ?? '';
            }
            $data = [
                'name'    => $request->name ?? $getUser->name,
                'email'   => $request->email ?? $getUser->email,
                'contact' => $request->contact ?? $getUser->contact,
                'avatr'   => $avatr
            ];
            $updateSuccess = $getUser->update($data);
            $notification = [
                'message' => $updateSuccess ? 'Profile updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
        } catch (\Exception $e) {

            Log::channel('errorLog')->error('Error: ' . $e->getMessage() . ' at line: ' . $e->getLine());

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
            dd($request->all());
        }catch(\Exception $e)
        {
            Log::channel('errorLog')->error('Error: ' . $e->getMessage() . ' at line: ' . $e->getLine());

            return redirect()->back()->with([
                'message' => 'An error occurred: ' . $e->getMessage(),
                'alert-type' => 'error'
            ], 400);
        }
    }

}
