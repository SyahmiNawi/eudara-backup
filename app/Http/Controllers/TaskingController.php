<?php

namespace App\Http\Controllers;

use App\Tasking;
use Carbon\Carbon;
use App\Models\TaskingCrew;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MaintenanceRequest;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\TaskingRepository;

class TaskingController extends Controller
{
    protected $tasking;
    protected $pesawat;

    public function __construct(
        TaskingRepository $tasking,
        PesawatRepository $pesawat
    ) {
        $this->tasking = $tasking;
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
            return $this->tasking->jsGrid($request);
        }

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('tasking.index', compact('pesawats'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('tasking.form', compact('pesawats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MaintenanceRequest $request)
    {
        $input = $request->all();
        $input['etd'] = $input['etd'] != null ? Carbon::parse($input['etd']) : null;
        $tasking =  $this->tasking->create($input);

        if ($request->user_id) {
            foreach ($request->user_id as $key => $value) {
                if($value !== '-') {
                    TaskingCrew::insert([
                        'user_id' => $value,
                        'tasking_id' => $tasking->id
                    ]);
                }
            }
        }

        return redirect()->route('tasking.index')->withMessage('Tasking Schedule berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Tasking  $tasking
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->tasking->getQuery()->where('id', $id)->with('crews.user',
        'pesawat')->first();
        return view('tasking.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Tasking  $tasking
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->tasking->find($id);
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('tasking.form', compact('data', 'pesawats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Tasking  $tasking
     * @return \Illuminate\Http\Response
     */
    public function update(MaintenanceRequest $request, $id)
    {
        $input = $request->all();
        $input['etd'] = $input['etd'] != null ? Carbon::parse($input['etd']) : null;
        $tasking =  $this->tasking->update($id, $input);
        DB::table('tasking_crew')->where('tasking_id', $id)->delete();
        if ($request->user_id) {
            foreach ($request->user_id as $key => $value) {
                if($value !== '-') {
                    TaskingCrew::insert([
                        'user_id' => $value,
                        'tasking_id' => $tasking->id
                    ]);
                }
            }
        }

        return redirect()->route('tasking.index')->withMessage('Tasking Schedule berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Tasking  $tasking
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->tasking->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Tasking Schedule berjaya dipadam.');
        }
    }
}
