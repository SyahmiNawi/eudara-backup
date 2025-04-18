<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\TestEmail;
use App\Models\Pengkalan;
use App\Jobs\TestEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\BriefRepository;

class TestController extends Controller
{
    protected $data;
    protected $role;
    public function __construct(RoleRepository $role,BriefRepository $data)
    {
        $this->data = $data;
        $this->role = $role;
    }

    public function index()
    {

        // $pengkalan = Pengkalan::where('id',1)->first();
        // return $pengkalan;
        // $kpgou = User::withRole('ketua_pgou')->get();
        // return $kpgou;
        // $user = Auth::user();
        // // dd($user->hasRole('superadmin'));
        // $mission_brief = $this->data->getQuery()->where('id', 20)->with('crew.user.roles')->first();
        // $kategoris = $this->role->getQuery()->whereIn('id',[16,17,18,19])->get();

        // $role_array = [];
        // foreach ($kategoris as $key => $value) {
        //     array_push($role_array,$value->name);
        // }

        // foreach($mission_brief->crew as $key => $crew) {
        //     $user_role = '';
        //     foreach($crew->user->roles as $key => $role){
        //         if(in_array($role->name, $role_array)) $user_role = $role->name;
        //     }
        //     return $user_role;
        // }

        // return $kategoris;
        // return $mission_brief;

        // $user = Auth::user();
        // $data = [];
        // $mission_brief = BriefRepository::getQuery()->where('id', 23)->with('crew.user.roles')->first();
        // return $mission_brief;
        // foreach ($user->roles as $key => $value) {
        //     array_push($data,$value->name);
        // }
        // if(in_array("superadminx", $data)) return 'found pgou';
        // else return 'not found';

        // return $data;

    	return view('tester.index');
    }

    public function send(Request $request)
    {
    	Mail::queue(new TestEmail($request->email, $request->content));

    	return redirect()->route('test.index')->withMessage('Email Sent');
    }
}
