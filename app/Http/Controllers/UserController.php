<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Mail\UserMail;
use App\Models\RoleUser;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\Repository\GredRepository;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\UserRepository;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\JawatanRepository;
use App\Models\Repository\PengkalanRepository;
use App\Http\Requests\UserUpdatePasswordRequest;

class UserController extends Controller
{
    protected $userRepository;
    protected $jawatan;
    protected $role;
    protected $gred;
    protected $negeri;
    protected $pengkalan;

    public function __construct(
        UserRepository $userRepository,
        JawatanRepository $jawatan,
        RoleRepository $role,
        NegeriRepository $negeri,
        GredRepository $gred,
        PengkalanRepository $pengkalan
    )
    {
        $this->userRepository = $userRepository;
        $this->jawatan = $jawatan;
        $this->negeri = $negeri;
        $this->role = $role;
        $this->gred = $gred;
        $this->pengkalan = $pengkalan;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->userRepository->jsGrid($request);
        }

        $jawatans = $this->jawatan->getJsGridCategory();
        $roles = $this->role->getJsGridCategory();
        $greds = $this->gred->getJsGridCategory();
        $negeris = $this->negeri->getJsGridCategory();
        $pengkalans = $this->pengkalan->getJsGridCategory();

        return view('users.v2.index', compact('jawatans', 'roles', 'greds', 'negeris', 'pengkalans'));
    }

    public function currentUser(Request $request)
    {
        $user = $request->user();
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //get the role and pass it to view
        $roles = Role::pluck('display_name', 'id');
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param UserRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        $password = str_random(8);
        $input = $request->all();
        $input['password'] = Hash::make($password);
        $user = $this->userRepository->create($input);

        $input['password'] = $password;
        Mail::send(new UserMail($input));

        $roles = explode(",",$request->roles);
        $user->attachRoles($roles);

        if ($request->wantsJson()) {
            return response()->success('User Created!', $user);
        }

        return redirect()->route('users.index')->withMessage('User has been successfully created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('display_name', 'id');
        $userRole = $user->roles->pluck('id', 'id')->toArray();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UserRequest $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, $id)
    {
        $input = $request->all();
        if ($input['password'] !== md5('secret')) {
            $input['password'] =  Hash::make($request['password']);
        } else {
            unset($input['password']);
            unset($input['password_confirmation']);
        }

        $user = $this->userRepository->update($id, $input);

        \DB::table('role_user')->where('user_id', $user->id)->delete();
        $roles = explode(",",$request->roles);
        $user->attachRoles($roles);

        if ($request->wantsJson()) {
            return response()->success('User Updated!', $user);
        }

        return redirect()->route('users.index')
            ->withMessage('User has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        if ($request->wantsJson()) {
            if ($this->userRepository->delete($id)) {
                return response()->success('Delete Success');
            } else {
                return response()->error('You cannot delete your own account');
            }
        }
    }

    public function editPassword()
    {
        $user = $this->userRepository->find(Auth::user()->id);
        return view('auth.passwords.change', compact('user'));
    }

    public function updatePassword(UserUpdatePasswordRequest $request)
    {
        $current_password = Auth::user()->password;

        if(Hash::check($request->password, $current_password)) {

            $this->userRepository->update(Auth::User()->id, [
                'password' => Hash::make($request->newpassword),
                'active' => true
            ]);

            return redirect()->route('password.edit')->withMessage('Password has been successfully updated');
        } else {
            return redirect()->route('password.edit')->withErrors('Please enter correct current password');
        }
    }
}
