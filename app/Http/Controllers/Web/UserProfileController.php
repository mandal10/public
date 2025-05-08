<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserProfileRequest;
use App\Http\Requests\Web\UserAddRequest;
use App\Http\Requests\Web\UserProfileRequest as WebUserProfileRequest;
use App\Http\Requests\Web\UserUpdateRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuthInfo;
use App\Services\LogServices;
use App\Services\UploadImage;
use App\Trait\StatusTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UserProfileController extends Controller
{
    use StatusTrait;

    # Bind User Model
    protected $user;

    #Bind UploadImage service
    protected $upload;

    # Bind User AuthInfo service
    protected $authinfo;

    # controller name
    protected $controller = "UserProfileController";

    # initialize s3
    protected $s3;

    # Bind User Model
    protected $role;

    # Bind LogServices
    protected $logServices;

    public function __construct(User $user,UploadImage $upload,LogServices $logServices,AuthInfo $authInfo,Role $role)
    {
        $this->user        = $user;
        $this->upload      = $upload;
        $this->s3          = Storage::disk('s3');
        $this->logServices = $logServices;
        $this->authinfo    = $authInfo;
        $this->role        = $role;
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
        } catch (\Exception $e) 
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateUserProfile() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

  /**
     * @method helps to get users list (GET)
     * @param
     * @return 
     */
    public function users(Request $request)
    {
        try{
            $user = $this->user->with('role')->where('role_id','!=',$this->authinfo->getUserRoleId())->select('id','avtar','slug', 'username','contact','role_id','status')->orderBy('id','DESC');
            if ($request->ajax()) {
                $users = DataTables::of($user)
                ->editColumn('avtar', function($row) {
                    if(!empty($row->avtar))
                    {
                        $avatarUrl = $this->imageBaseurl.$row->avtar;
                       return  '<img src="'.$avatarUrl.'" alt="Avatar" onclick="imageEnlarge(this.src)" class="img-fluid" style="width: 40px; height: 40px;border-radius: 50%;cursor:pointer"/>';
                    }else{
                       return '<img src="'. url('/assets/images/user-img.png') .'" onclick="imageEnlarge(this.src)" style="width: 40px; height: 40px;border-radius: 50%;cursor:pointer" alt="Profile Image">';
                    }
                })
                    ->addColumn('status', function($row) {
                     return '<label class="switch_togal">
                                        <input class="switch_togal_input" type="checkbox" '.($row->status ? 'checked' : '').' data-id="'.$row->slug.'"  data-on="Active" data-off="Not Active" data-onstyle="success" data-offstyle="danger" onclick="changeStatus(\''.$row->slug.'\')">
                                        <span class="slider_togal round"></span>
                                    </label>';
                    })
                    ->addColumn ('action',function($row){
                        return '<div class="table_view_icon">
                                    <a title="Edit" href="' . route('user-edit', ['id' => $row->slug]) . '">
                                        <img src="' . url('/assets/images/edit-icon.svg') . '" alt="edit-icon">
                                    </a>
                                </div>
                            ';
                    })
                    ->rawColumns(['status','action','avtar'])
                    ->make(true);
                return $users;
            }
            return view('Admin.User.users')->with(['users' => $user->get()]);
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' users() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
     /**
     * @method helps to get users add page (GET)
     * @param
     * @return 
     */
    public function userAdd()
    {
        try{
            $roleData = $this->role->where('id','!=',$this->authinfo->getUserRoleId())->select('id','name')->get();
            if($roleData)
            {
                return view('Admin.User.user-add')->with(['roles' => $roleData]);
            }else{
                $notification = [
                    'message'    => 'An error occurred. Role not found.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' userAdd() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }
    /**
     * @method helps to get users edit page (GET)
     * @param
     * @return 
     */
    public function userEdit($slug)
    {
        try{
            $roleData = $this->role->where('id','!=',$this->authinfo->getUserRoleId())->select('id','name')->get();
            $user     = $this->user->with('role')->where('slug',$slug)->first();
            if($roleData && $user)
            {
                return view('Admin.User.user-edit')->with(['roles' => $roleData,'user' => $user]);
            }else{
                $notification = [
                    'message'    => 'An error occurred. user not found.',
                    'alert-type' => 'error'
                    ];
                    return redirect()->back()->with($notification);
            }
        }catch(\Throwable $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' userEdit() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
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
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' changeUserStatus() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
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
                'status'      => 1,
                'name'        => $request->name ?? null,
                'email'       => $request->email ?? null,
            ];
            $userCreated = $this->user->create($data);
            $notification = [
                'message' => $userCreated ? 'User created successfully' : 'Something went wrong',
                'alert-type' => $userCreated ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $userCreated ? 200 : 400);
            return to_route('user')->with($notification, $userCreated ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' storeUser() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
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
                'password'    => isset($request->password) ? Hash::make($request->password) :  $getUser->password,
                'role_id'     => $request->role ?? $getUser->role_id,
                'name'        => $request->name ?? $getUser->name,
                'email'       => $request->email ?? $getUser->email,
            ];
            $updateSuccess = $getUser->update($data);
            $notification = [
                'message' => $updateSuccess ? 'User updated successfully' : 'Something went wrong',
                'alert-type' => $updateSuccess ? 'success' : 'error'
            ];
            // return redirect()->back()->with($notification, $updateSuccess ? 200 : 400);
            return to_route('user')->with($notification, $updateSuccess ? 200 : 400);
        }catch(\Exception $e)
        {
            $this->logServices->createErrorLog('Error: ' . $e->getMessage().'At line:'. $e->getLine() . ' In. '. $this->controller .' updateUser() function','MFD_Web');
            $notification = [
                'message'    => 'An error occurred. Please try again later.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }
    }

}
