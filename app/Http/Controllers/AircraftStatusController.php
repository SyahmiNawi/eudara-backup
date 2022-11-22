<?php

namespace App\Http\Controllers;

use App\Models\AircraftStatus;
use App\Models\Repository\AircraftStatusRepository;
use App\Models\Repository\PesawatRepository;
use Illuminate\Http\Request;

class AircraftStatusController extends Controller
{
    protected $status;
    protected $pesawat;

    public function __construct(
        AircraftStatusRepository $status,
        PesawatRepository $pesawat
    ) {
        $this->status = $status;
        $this->pesawat = $pesawat;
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

        return view('aircraft_status.index', compact('pesawats'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('aircraft_status.form', compact('pesawats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $status = new AircraftStatus();
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->description = $request->description;
        if ($request->hasFile('status_image')) {
            $file = $request->file('status_image');

            // create image and store locally
            $imageName = 'status_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $status->url_path = '/images/' . $imageName;
        } else {
            $status->url_path = null;
        }

        $status->save();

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

        return view('aircraft_status.show', compact('data'));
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

        return view('aircraft_status.form', compact('pesawats', 'data'));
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
        $status = $this->status->getQuery()->where('id', $id)->first();
        $status->pesawat_id = $request->pesawat_id;
        $status->status = $request->status;
        $status->description = $request->description;
        if ($request->hasFile('status_image')) {
            $file = $request->file('status_image');

            // create image and store locally
            $imageName = 'status_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $status->url_path = '/images/' . $imageName;
        }

        $status->save();

        return redirect()->action('AircraftStatusController@index')->withMessage('Aircraft Status berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\AircraftStatus  $aircraftStatus
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->status->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Aircraft Status berjaya dipadam.');
        }
    }
}
