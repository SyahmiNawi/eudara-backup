<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\PublicationRepository;

class PublicationController extends Controller
{
    protected $publication;
    protected $pesawat;

    public function __construct(
        PublicationRepository $publication,
        PesawatRepository $pesawat
    ) {
        $this->publication = $publication;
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
            return $this->publication->jsGrid($request);
        }

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('publication.index', compact('pesawats'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('publication.form', compact('pesawats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MaintenanceRequest $request)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['created_by'] = $user->id;
        $input['date'] = $input['date'] != null ? Carbon::parse($input['date']) : null;

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $publication =  $this->publication->create($input);

        return redirect()->route('technical_publication.index')->withMessage('Technical Publication berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->publication->getQuery()->with('pesawat')->whereId($id)->first();
        return view('publication.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->publication->find($id);
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('publication.form', compact('data', 'pesawats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function update(MaintenanceRequest $request, $id)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['created_by'] = $user->id;
        $input['date'] = $input['date'] != null ? Carbon::parse($input['date']) : null;

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $publication =  $this->publication->update($id, $input);

        return redirect()->route('technical_publication.index')->withMessage('Technical Publication berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Publication  $publication
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->publication->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Technical Publication berjaya dipadam.');
        }
    }
}
