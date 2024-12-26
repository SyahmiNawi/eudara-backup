<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DroneStatus;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\DronesRepository;
use App\Models\Repository\DroneStatusRepository;
use App\Models\Repository\DroneStatusHistoryRepository;

class DroneStatusController extends Controller
{
    protected $status;
    protected $drone;
    protected $history;

    public function __construct(
        DroneStatusRepository $status,
        DroneStatusHistoryRepository $history,
        DronesRepository $drone
    ) {
        $this->status = $status;
        $this->drone = $drone;
        $this->history = $history;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->status->jsGrid($request);
        }

        $drones = $this->drone->getJsGridCategory();

        return view('drone_status.v2.index', compact('drones'));
    }

    public function indexHistory(Request $request, $id)
    {
        $request->request->add(['drone_status_id' => $id]);
        if ($request->wantsJson()) {
            return $this->history->jsGrid($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $drones = $this->drone->getJsGridCategory();

        return view('drone_status.v2.form', compact('drones'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $status = new DroneStatus();
        $status->drone_id = $request->drone_id;
        $status->status = $request->status;
        $status->created_by = $user->id;
        $status->description = $request->description;

        foreach ($this->status->imageList() as $key => $value) {
            if ($request->hasFile($value['name'])) {
                $file = $request->file($value['name']);

                // create image and store locally
                $imageName = $value['name'] . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = public_path() . '/images/';
                $file->move($path, $imageName);

                // save to table
                $status->{$value['column']} = '/images/' . $imageName;
            } else {
                $status->{$value['column']} = null;
            }

        };

        $status->save();

        $input = $status->toArray();
        $input['drone_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('DroneStatusController@index')->withMessage('Drone Status berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\DroneStatus  $droneStatus
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->with('drone')->first();
        $drones = $this->drone->getJsGridCategory();

        return view('drone_status.v2.show', compact('data', 'drones'));
    }

    public function showHistory(Request $request, $id)
    {
        $data = $this->history->getQuery()->where('id', $id)->with('updatedBy', 'drone')->first();
        $drones = $this->drone->getJsGridCategory();

        return view('drone_status.v2.show_history', compact('data', 'drones'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DroneStatus  $droneStatus
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->first();
        $drones = $this->drone->getJsGridCategory();

        return view('drone_status.v2.form', compact('drones', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DroneStatus  $droneStatus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $status = $this->status->getQuery()->where('id', $id)->first();
        $status->updated_by = $user->id;
        $status->drone_id = $request->drone_id;
        $status->status = $request->status;
        $status->description = $request->description;

        foreach ($this->status->imageList() as $key => $value) {
            if ($request->hasFile($value['name'])) {
                $file = $request->file($value['name']);

                // create image and store locally
                $imageName = $value['name'] . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = public_path() . '/images/';
                $file->move($path, $imageName);

                // save to table
                $status->{$value['column']} = '/images/' . $imageName;
            }

        };

        $status->save();

        $input = $status->toArray();
        $input['drone_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('DroneStatusController@index')->withMessage('Drone Status berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DroneStatus  $droneStatus
     * @return \Illuminate\Http\Response
     */

    public function deleteImage(Request $request)
    {
        $status = $this->status->getQuery()->where('id', $request->id)->first();
        $name = 'url_path'.$request->image;
        $image_path = public_path().'/'.$status->$name;
        // unlink($image_path);
        $status->$name = '';
        $status->save();

        return $status;
    }

    public function destroy(Request $request, $id)
    {
        $this->status->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Drone Status berjaya dipadam.');
        }
    }
}
