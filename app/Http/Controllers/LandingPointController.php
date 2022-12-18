<?php

namespace App\Http\Controllers;

use App\Models\LandingPoint;
use Illuminate\Http\Request;
use App\Models\AircraftStatus;
use App\Http\Requests\LandingRequest;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\LandingPointRepository;
use App\Models\LandingPoint as ModelsLandingPoint;

class LandingPointController extends Controller
{
    protected $negeri;
    protected $landing;

    public function __construct(
        NegeriRepository $negeri,
        LandingPointRepository $landing
    ) {
        $this->negeri = $negeri;
        $this->landing = $landing;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if ($request->wantsJson()) {
            return $this->landing->jsGrid($request);
        }

        $negeris = $this->negeri->getJsGridCategory();

        return view('landing_points.index', compact('negeris'));
    }

    public function gmap(Request $request)
    {

        if ($request->wantsJson()) {
            return $this->landing->getQuery()->get();
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $negeris = $this->negeri->getJsGridCategory();

        return view('landing_points.form', compact('negeris'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LandingRequest $request)
    {
        $landing = new ModelsLandingPoint();
        $landing->nama_lp = $request->nama_lp;
        $landing->daerah = $request->daerah;
        $landing->negeri_id = $request->negeri_id;
        $landing->latitud = $request->latitud;
        $landing->longitud = $request->longitud;
        $landing->ketinggian = $request->ketinggian;
        $landing->condition = $request->condition;
        $landing->category = $request->category;
        $landing->surface = $request->surface;
        $landing->saiz = $request->saiz;
        $landing->catatan = $request->catatan;
        if ($request->hasFile('landing_image')) {
            $file = $request->file('landing_image');

            // create image and store locally
            $imageName = 'landing_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $landing->url_path = '/images/' . $imageName;
        } else {
            $landing->url_path = null;
        }

        $landing->save();

        return redirect()->action('LandingPointController@index')->withMessage('Landing Point berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LandingPoint  $landingPoint
     * @return \Illuminate\Http\Response
     */
    public function show(LandingPoint $landingPoint, $id)
    {
        $data = $this->landing->getQuery()->where('id', $id)->with('negeri')->first();

        return view('landing_points.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LandingPoint  $landingPoint
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->landing->getQuery()->where('id', $id)->first();
        $negeris = $this->negeri->getJsGridCategory();

        return view('landing_points.form', compact('negeris', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LandingPoint  $landingPoint
     * @return \Illuminate\Http\Response
     */
    public function update(LandingRequest $request, $id)
    {
        $landing = $this->landing->getQuery()->where('id', $id)->first();
        $landing->nama_lp = $request->nama_lp;
        $landing->daerah = $request->daerah;
        $landing->negeri_id = $request->negeri_id;
        $landing->latitud = $request->latitud;
        $landing->longitud = $request->longitud;
        $landing->condition = $request->condition;
        $landing->category = $request->category;
        $landing->surface = $request->surface;
        $landing->ketinggian = $request->ketinggian;
        $landing->saiz = $request->saiz;
        $landing->catatan = $request->catatan;
        if ($request->hasFile('landing_image')) {
            $file = $request->file('landing_image');

            // create image and store locally
            $imageName = 'landing_image_' . time() . '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/images/';
            $file->move($path, $imageName);

            // save to table
            $landing->url_path = '/images/' . $imageName;
        }

        $landing->save();

        return redirect()->action('LandingPointController@index')->withMessage('Landing Point berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LandingPoint  $landingPoint
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->landing->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Landing Point berjaya dipadam.');
        }
    }
}
