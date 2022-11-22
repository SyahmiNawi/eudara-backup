<?php

namespace App\Http\Controllers;

use App\Models\Repository\SchedulerMaintenanceRepository;
use Illuminate\Http\Request;

class SchedulerMaintenanceController extends Controller
{
	protected $scheduler;

    public function __construct(SchedulerMaintenanceRepository $scheduler){
        $this->scheduler = $scheduler;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->scheduler->jsGrid($request);
        }

        return view('settings.scheduler');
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
        $scheduler = $this->scheduler->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Scheduler Maintenance has been successfully added.');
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
        $scheduler = $this->scheduler->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Scheduler Maintenance has been successfully edited.');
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
        $this->scheduler->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Scheduler Maintenance has been successfully deleted.');
        }
    }
}
