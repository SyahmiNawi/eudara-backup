<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\PlanningRepository;

class PlanningController extends Controller
{
    protected $planning;

    public function __construct(
        PlanningRepository $planning
    ) {
        $this->planning = $planning;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->planning->jsGrid($request);
        }


        return view('planning.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('planning.form');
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
        $input = $request->all();
        $input['created_by'] = $user->id;

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $planning =  $this->planning->create($input);

        return redirect()->route('technical_planning.index')->withMessage('Technical Planning berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\planning  $planning
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\planning  $planning
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->planning->find($id);
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('planning.form', compact('data', 'pesawats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\planning  $planning
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['created_by'] = $user->id;

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $planning =  $this->planning->update($id, $input);

        return redirect()->route('technical_planning.index')->withMessage('Technical Planning berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\planning  $planning
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->planning->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Technical Planning berjaya dipadam.');
        }
    }
}
