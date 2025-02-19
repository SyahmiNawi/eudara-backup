<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Repository\UserRepository;

class ProfilController extends Controller
{
	protected $user;

    public function __construct(UserRepository $user)
    {
        $this->user = $user;
    }

    function index()
    {
    	$user = User::whereId(\Auth::user()->id)->with('greds', 'jawatans', 'pengkalans', 'negeris')->first();

    	return view('users.v2.profil', compact('user'));
    	return $user;
    }

    function password()
    {
    	return view('users.v2.password');
    }

    public function upload(Request $request)
    {
        // dd($request->profile_image);
        $request->validate([
            'profile_image' => 'required', // Allow only images up to 2MB
        ]);


        $user = \Auth::user();

        // Delete old image if it exists
        if ($user->profile_image) {
            \Storage::delete('public/' . $user->profile_image);
        }

        // Store new image
        $path = $request->file('profile_image')->store('profile_images', 'public');

        // Update user record
        $user->profile_path = '/' . $path;
        $user->save();

        return back()->with('success', 'Profile image updated successfully!');
    }

    function updatePassword(Request $request)
    {
    	$current_password = \Auth::user()->password;
    	if(Hash::check($request->password, $current_password)) {
    		if($request->new_password == $request->comfirm_password)
    		{
	            $this->user->update(\Auth::User()->id, [
	                'password' => Hash::make($request->new_password),
	            ]);

            	return redirect()->route('profil.password')->withMessage('Kata Laluan Dikemaskini.');
    		} else {
    			return redirect()->route('profil.password')->withErrors('Kata Laluan baru tidak sama.');
    		}

        } else {
            return redirect()->route('profil.password')->withErrors('Kata Laluan asal tidak sah.');
        }
    }
}
