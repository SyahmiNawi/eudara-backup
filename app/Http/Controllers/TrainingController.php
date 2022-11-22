<?php

namespace App\Http\Controllers;

use App\Training;
use Carbon\Carbon;
use App\Models\TrainingCrew;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MaintenanceRequest;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\TrainingRepository;

class TrainingController extends Controller
{
    protected $training;
    protected $pesawat;

    public function __construct(
        TrainingRepository $training,
        PesawatRepository $pesawat
    ) {
        $this->training = $training;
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
            return $this->training->jsGrid($request);
        }

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('training.index', compact('pesawats'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('training.form', compact('pesawats'));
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
        $training =  $this->training->create($input);

        if ($request->user_id) {
            foreach ($request->user_id as $key => $value) {
                if($value !== '-') {
                    TrainingCrew::insert([
                        'user_id' => $value,
                        'training_id' => $training->id
                    ]);
                }
            }
        }

        return redirect()->route('training.index')->withMessage('Training Schedule berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Training  $training
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->training->getQuery()->where('id', $id)->with('crews.user',
        'pesawat')->first();
        return view('training.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Training  $training
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->training->find($id);
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('training.form', compact('data', 'pesawats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Training  $training
     * @return \Illuminate\Http\Response
     */
    public function update(MaintenanceRequest $request, $id)
    {
        $input = $request->all();
        $input['etd'] = $input['etd'] != null ? Carbon::parse($input['etd']) : null;
        $training =  $this->training->update($id, $input);
        DB::table('training_crew')->where('training_id', $id)->delete();
        if ($request->user_id) {
            foreach ($request->user_id as $key => $value) {
                if($value !== '-') {
                    TrainingCrew::insert([
                        'user_id' => $value,
                        'training_id' => $training->id
                    ]);
                }
            }
        }

        return redirect()->route('training.index')->withMessage('Training Schedule berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Training  $training
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->training->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Training Schedule berjaya dipadam.');
        }
    }
}
