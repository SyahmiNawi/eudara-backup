<?php

namespace App\Http\Controllers;

use App\Models\LandingPoint;
use Illuminate\Http\Request;
use App\Models\AircraftStatus;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LocationRequest;
use App\Models\Repository\PdfRepository;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\DroneLocationRepository;
use App\Models\DroneLocation;
use App\Models\Drones;
use App\Models\Repository\DaerahRepository;
use App\Models\Repository\DronesRepository;

class DroneLocationController extends Controller
{
    protected $negeri;
    protected $drones;
    protected $daerah;
    protected $location;
    protected $pdf;

    public function __construct(
        NegeriRepository $negeri,
        DaerahRepository $daerah,
        PdfRepository $pdf,
        DroneLocationRepository $location,
        DronesRepository $drones
    ) {
        $this->negeri = $negeri;
        $this->daerah = $daerah;
        $this->location = $location;
        $this->pdf = $pdf;
        $this->drones = $drones;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->wantsJson()) {
            return $this->location->jsGrid($request);
        }

        $drones = $this->drones->getJsGridCategory();
        $negeris = $this->negeri->getJsGridCategory();
        $daerahs = $this->daerah->getJsGridCategory();

        return view('drone_location.v2.index', compact('negeris', 'daerahs', 'drones'));
    }

    public function gmap(Request $request)
    {

        if ($request->wantsJson()) {
            return $this->location->getQuery()->with('negeri', 'daerahs', 'drone')->get();
        }

        return view('drone_location.v2.map');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $negeris = $this->negeri->getJsGridCategory();
        $drones = $this->drones->getJsGridCategory();

        return view('drone_location.v2.form', compact('negeris', 'drones'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LocationRequest $request)
    {
        $location = new DroneLocation();
        $location->drone_id = $request->drone_id;
        $location->negeri_id = $request->negeri_id;
        $location->daerah_id = $request->daerah_id;
        $location->latitud = $request->latitud;
        $location->longitud = $request->longitud;
        $location->catatan = $request->catatan;

        $location->created_by = Auth::user()->id;
        $location->save();

        return redirect()->action('DroneLocationController@index')->withMessage('Drone Location berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LandingPoint  $locationPoint
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->location->getQuery()->where('id', $id)->with('negeri', 'daerahs', 'drone')->first();

        if ($request->wantsJson()) {
            return response()->json( $data);
        }


        return view('drone_location.v2.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LandingPoint  $locationPoint
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->location->getQuery()->where('id', $id)->first();
        $negeris = $this->negeri->getJsGridCategory();
        $drones = $this->drones->getJsGridCategory();

        return view('drone_location.v2.form', compact('negeris', 'data', 'drones'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LandingPoint  $locationPoint
     * @return \Illuminate\Http\Response
     */
    public function update(LocationRequest $request, $id)
    {
        $location = $this->location->getQuery()->where('id', $id)->first();
        $location->drone_id = $request->drone_id;
        $location->negeri_id = $request->negeri_id;
        $location->daerah_id = $request->daerah_id;
        $location->catatan = $request->catatan;
        $location->latitud = $request->latitud;
        $location->longitud = $request->longitud;

        $location->updated_by = Auth::user()->id;

        $location->save();

        return redirect()->action('DroneLocationController@index')->withMessage('Drone Location berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LandingPoint  $locationPoint
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->location->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Drone Location berjaya dipadam.');
        }
    }

    public function print(Request $request, $id)
    {
        $data = $this->location->getQuery()->with(
            'negeri',
            'daerahs',
        )->where('id',$id)->first();

        return view('drone_location.print', compact('data', 'id'));
    }
}
