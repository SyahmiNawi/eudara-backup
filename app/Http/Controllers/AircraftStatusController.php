<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AircraftStatus;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\AircraftStatusRepository;
use App\Models\Repository\AircraftStatusHistoryRepository;

class AircraftStatusController extends Controller
{
    protected $status;
    protected $pesawat;
    protected $history;

    public function __construct(
        AircraftStatusRepository $status,
        AircraftStatusHistoryRepository $history,
        PesawatRepository $pesawat
    ) {
        $this->status = $status;
        $this->pesawat = $pesawat;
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

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.v2.index', compact('pesawats'));
    }

    public function indexHistory(Request $request, $id)
    {
        $request->request->add(['aircraft_status_id' => $id]);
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
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.v2.form', compact('pesawats'));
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
        $status = new AircraftStatus();
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->created_by = $user->id;
        $status->description = $request->description;

        $hour = $request->hour ?? 0;
        $min = $request->min ?? 0;
        $total = ($hour * 60) + $min;
        $percentage = 0;
        if($total > 0) {
            $percentage = ($total/720) * 100;
        }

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


        $status->hour = $hour;
        $status->min = $min;
        $status->percentage = $percentage;

        $status->save();

        $input = $status->toArray();
        $input['aircraft_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('AircraftStatusController@index')->withMessage('Aircraft Status berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->with('pesawat')->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.v2.show', compact('data', 'pesawats'));
    }

    public function showHistory(Request $request, $id)
    {
        $data = $this->history->getQuery()->where('id', $id)->with('updatedBy', 'pesawat')->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.v2.show_history', compact('data', 'pesawats'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->status->getQuery()->where('id', $id)->first();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.v2.form', compact('pesawats', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $status = $this->status->getQuery()->where('id', $id)->first();
        $status->updated_by = $user->id;
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->description = $request->description;

        $hour = $request->hour ?? 0;
        $min = $request->min ?? 0;
        $total = ($hour * 60) + $min;
        $percentage = 0;
        if($total > 0) {
            $percentage = ($total/720) * 100;
        }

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

        $status->hour = $hour;
        $status->min = $min;
        $status->percentage = $percentage;
        $status->save();

        $input = $status->toArray();
        $input['aircraft_status_id'] = $status->id;
        $history = $this->history->create($input);

        return redirect()->action('AircraftStatusController@index')->withMessage('Aircraft Status berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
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
            return response()->success('Aircraft Status berjaya dipadam.');
        }
    }
}
