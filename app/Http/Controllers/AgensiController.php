<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\AgensiRepository;

class AgensiController extends Controller
{
    protected $agensi;

    public function __construct(AgensiRepository $agensi){
        $this->agensi = $agensi;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->agensi->jsGrid($request);
        }

        return view('settings.agensi');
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
        $agensi = $this->agensi->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Agensi has been successfully added.');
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
        $agensi = $this->agensi->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Agensi has been successfully edited.');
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
        $this->agensi->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Agensi has been successfully deleted.');
        }    
    }
}
