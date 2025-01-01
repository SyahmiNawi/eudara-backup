<?php

namespace App\Http\Controllers;

use App\Models\LandingPoint;
use Illuminate\Http\Request;
use App\Models\AircraftStatus;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LandingRequest;
use App\Models\Repository\PdfRepository;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\LandingPointRepository;
use App\Models\LandingPoint as ModelsLandingPoint;
use App\Models\Repository\DaerahRepository;

class LandingPointController extends Controller
{
    protected $negeri;
    protected $daerah;
    protected $landing;
    protected $pdf;

    public function __construct(
        NegeriRepository $negeri,
        DaerahRepository $daerah,
        PdfRepository $pdf,
        LandingPointRepository $landing
    ) {
        $this->negeri = $negeri;
        $this->daerah = $daerah;
        $this->landing = $landing;
        $this->pdf = $pdf;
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
        $daerahs = $this->daerah->getJsGridCategory();

        return view('landing_points.v2.index', compact('negeris', 'daerahs'));
    }

    public function gmap(Request $request)
    {

        if ($request->wantsJson()) {
            return $this->landing->getQuery()->get();
        }

        return view('landing_points.v2.map');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $negeris = $this->negeri->getJsGridCategory();

        return view('landing_points.v2.form', compact('negeris'));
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
        $landing->daerah_id = $request->daerah_id;
        $landing->latitud = $request->latitud;
        $landing->longitud = $request->longitud;
        $landing->ketinggian = $request->ketinggian;
        $landing->condition = $request->condition;
        $landing->category = $request->category;
        $landing->surface = $request->surface;
        $landing->saiz = $request->saiz;
        $landing->catatan = $request->catatan;
        $landing->cardinal_lat = $request->cardinal_lat;
        $landing->degree_lat = $request->degree_lat;
        $landing->minute_lat = $request->minute_lat;
        $landing->second_lat = $request->second_lat;
        $landing->cardinal_long = $request->cardinal_long;
        $landing->degree_long = $request->degree_long;
        $landing->minute_long = $request->minute_long;
        $landing->second_long = $request->second_long;
        $landing->latitud = ConvertDMSToDD($request->degree_lat, $request->minute_lat, $request->second_lat, $request->cardinal_lat);
        $landing->longitud = ConvertDMSToDD($request->degree_long, $request->minute_long, $request->second_long, $request->cardinal_long );

        $landing->created_by = Auth::user()->id;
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
    public function show(Request $request, $id)
    {
        $data = $this->landing->getQuery()->where('id', $id)->with('negeri', 'daerahs')->first();

        if ($request->wantsJson()) {
            return response()->json( $data);
        }


        return view('landing_points.v2.show', compact('data'));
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

        return view('landing_points.v2.form', compact('negeris', 'data'));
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
        $landing->daerah_id = $request->daerah_id;
        $landing->condition = $request->condition;
        $landing->category = $request->category;
        $landing->surface = $request->surface;
        $landing->ketinggian = $request->ketinggian;
        $landing->saiz = $request->saiz;
        $landing->catatan = $request->catatan;
        $landing->cardinal_lat = $request->cardinal_lat;
        $landing->degree_lat = $request->degree_lat;
        $landing->minute_lat = $request->minute_lat;
        $landing->second_lat = $request->second_lat;
        $landing->cardinal_long = $request->cardinal_long;
        $landing->degree_long = $request->degree_long;
        $landing->minute_long = $request->minute_long;
        $landing->second_long = $request->second_long;
        $landing->latitud = ConvertDMSToDD($request->degree_lat, $request->minute_lat, $request->second_lat, $request->cardinal_lat);
        $landing->longitud = ConvertDMSToDD($request->degree_long, $request->minute_long, $request->second_long, $request->cardinal_long );

        $landing->updated_by = Auth::user()->id;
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

    public function pdf(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->pdf->jsGrid($request);
        }

        return view('landing_points.pdf.v2.index');
    }

    public function pdfcreate(Request $request)
    {
        return view('landing_points.pdf.v2.form');
    }

    public function pdfstore(Request $request)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['created_by'] = $user->id;

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $pdf =  $this->pdf->create($input);

        return redirect()->route('landing.pdf.index')->withMessage('Document LP berjaya dicipta.');
    }

    public function pdfdestroy(Request $request, $id)
    {
        $this->pdf->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Document LP berjaya dipadam.');
        }
    }

    public function print(Request $request, $id)
    {
        $data = $this->landing->getQuery()->with(
            'negeri',
            'daerahs',
        )->where('id',$id)->first();

        return view('landing_points.print', compact('data', 'id'));
    }
}
