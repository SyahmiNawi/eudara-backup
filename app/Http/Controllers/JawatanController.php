<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\JawatanRepository;

class JawatanController extends Controller
{
	protected $jawatan;

    public function __construct(JawatanRepository $jawatan){
        $this->jawatan = $jawatan;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->jawatan->jsGrid($request);
        }

        return view('settings.jawatan');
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
        $jawatan = $this->jawatan->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Jawatan has been successfully added.');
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
        $jawatan = $this->jawatan->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Jawatan has been successfully edited.');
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
        $this->jawatan->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Jawatan has been successfully deleted.');
        }    
    }
}
