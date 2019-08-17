<?php

namespace App\Http\Controllers;

use App\Models\Repository\CronRepository;
use Illuminate\Http\Request;

class ConfigurationSystemSchedulerController extends Controller
{
    protected $cron;

    public function __construct(CronRepository $repository)
    {
        $this->cron = $repository;
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->cron->jsgrid($request);
        }

        return view('crons.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return void
     */
    public function create(Request $request)
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return void
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     *
     * @param Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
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
        $cron = $this->cron->updateBySlug($id, $request->all());

        $this->log('Update Cron '.$cron->command_name);

        return response()->success('Update Success');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @param  int $id
     * @return void
     */
    public function destroy(Request $request, $id)
    {
    }

    private function log($message)
    {
        cms_activity($message, 'cron scheduler');
    }
}
