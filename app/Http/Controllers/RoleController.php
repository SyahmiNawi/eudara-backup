<?php 

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Repository\RoleRepository;

class RoleController extends Controller
{
    protected $role;
    public function __construct(RoleRepository $repository)
    {
        $this->role = $repository;
        // $this->middleware('permission:role');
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
            return $this->role->jsGrid($request);
        }

        return view('roles.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return void
     */
    public function create(Request $request)
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $permission = [];
        $arrays = $request->all();

        foreach ($arrays as $key => $ar) {
            if (str_contains($key, "role")) {
                if ($ar != false) {
                    $id = explode('_', $key);
                    $permission[] = $id[1];
                }
            }
        }

        if ($request->wantsJson()) {
            $input = $request->all();
            if($input['supervisor_id'] == 'null')
            {
                $input['supervisor_id'] = null;
            }
            $input['name'] = str_replace(' ', '_' , strtolower($request->name));
            $role = $this->role->create($input);

            if ($role) {
                foreach ($permission as $value) {
                    $role->attachPermission($value);
                }

                return response()->success("Store Success", $role);
            } else {
                return response()->error("Role Store Failed");
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param  int $id
     * @return void
     */
    public function show(Request $request, $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Request $request
     * @param  int $id
     * @return void
     */
    public function edit(Request $request, $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $permission = [];
        $arrays = $request->all();

        foreach ($arrays as $key => $ar) {
            if (str_contains($key, "role")) {
                if ($ar != false) {
                    $id_role = explode('_', $key);
                    $permission[] = $id_role[1];
                }
            }
        }

        if ($request->wantsJson()) {
            $input = $request->all();
            if($input['supervisor_id'] == 'null')
            {
                $input['supervisor_id'] = null;
            }
            $input['name'] = str_replace(' ', '_' , strtolower($request->name));
            $role = $this->role->update($id, $input);

            \DB::table("permission_role")->where("permission_role.role_id", $id)->delete();
            
            foreach ($permission as $value) {
                $role->attachPermission($value);
            }

            return response()->success('Update Success', $role);
        }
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
            $this->role->delete($id);
            return response()->success('Delete Success');
        }
    }
}