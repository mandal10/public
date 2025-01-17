<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserProfileRequest;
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
    public function updateUserProfile(UserProfileRequest $request)
    {
        try{
            $getUser = User::where('slug', $request->slug)->first();        
            if(isset($request->profile)){
                if (Storage::disk('s3')->exists($getUser->avatr))
                {
                    Storage::disk('s3')->delete($getUser->avatr);
                }
                $avatr = $this->upload->uploadToS3('user/profile',$request->file('profile')) ??'';
            }else{
                $avatr = $getUser->avatr ??'';
            }
            $data = [
                'name'  => $request->name ?? null ,
                'email' => $request->email ?? null,
                'contact' => $request->contact ?? null,
                'avatr'   => $avatr
            ];
            $notification = [
                'message'    => "Profile updated successfully",
                'alert-type' => "success"
            ];
            return  $getUser->update($data) ? 
                                             redirect()->back()->with($notification,200) : 
                                              redirect()->back()->with(['message' => "Something went wrong",'alert-type' => 'error'],400) ;
    }
    catch(\Exception $e)
    {
        Log::channel('errorLog')->error('Error: ' . $e->getMessage().'At line:'.$e->getLine());
        return redirect()->back()->withErrors(['error' => 'Something went wrong']);
    }

    }
}
