<?php

namespace App\Http\Controllers;

use App\Models\Repository\DaerahRepository;
use App\Models\Repository\NegeriRepository;
use Illuminate\Http\Request;

class DaerahController extends Controller
{
    protected $daerah;
    protected $negeri;

    public function __construct(DaerahRepository $daerah, NegeriRepository $negeri){
        $this->daerah = $daerah;
        $this->negeri = $negeri;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->daerah->jsGrid($request);
        }

        $negeris = $this->negeri->getJsGridCategory();

        return view('settings.v2.daerah', compact('negeris'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $daerah = $this->daerah->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Daerah has been successfully added.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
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
        $daerah = $this->daerah->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Daerah has been successfully edited.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->daerah->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Daerah has been successfully deleted.');
        }
    }
}
