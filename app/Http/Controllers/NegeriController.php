<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\NegeriRepository;

class NegeriController extends Controller
{
    protected $negeri;

    public function __construct(NegeriRepository $negeri){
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
            return $this->negeri->jsGrid($request);
        }

        return view('settings.negeri');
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
        $negeri = $this->negeri->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Negeri has been successfully added.');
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
        $negeri = $this->negeri->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Negeri has been successfully edited.');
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
        $this->negeri->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Negeri has been successfully deleted.');
        }    
    }
}
