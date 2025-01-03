<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Maintenance;
use App\Models\PartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\MaintenanceRequest;
use App\Models\Repository\PesawatRepository;
use App\Models\Maintenance as ModelsMaintenance;
use App\Models\MaintenanceCalendar;
use App\Models\MaintenanceDateEstimate;
use App\Models\MaintenanceScheduler;
use App\Models\Repository\MaintenanceRepository;
use App\Models\Repository\SchedulerMaintenanceRepository;

class MaintenanceController extends Controller
{
    protected $maintenance;
    protected $pesawat;
    protected $scheduler;

    public function __construct(
        MaintenanceRepository $maintenance,
        PesawatRepository $pesawat,
        SchedulerMaintenanceRepository $scheduler
    ) {
        $this->maintenance = $maintenance;
        $this->pesawat = $pesawat;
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
            return $this->maintenance->jsGrid($request);
        }

        $pesawats = $this->pesawat->getJsGridCategory();

        return view('maintenance.v2.index', compact('pesawats'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pesawats = $this->pesawat->getJsGridCategory();
        $schedulers = $this->scheduler->getJsGridCategory();
        return view('maintenance.v2.form', compact('pesawats','schedulers'));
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
        $input['status'] = 1;
        if(isset($input['date_in'])) $input['date_in'] = Carbon::parse($input['date_in']);
        if(isset($input['date_out'])) $input['date_out'] = Carbon::parse($input['date_out']);
        if(isset($input['date_estimated'])) $input['date_estimated'] = Carbon::parse($input['date_estimated']);

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $maintenance =  $this->maintenance->create($input);

        if ($request->part_in) {
            foreach ($request->part_in as $key => $value) {
                PartItem::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'part_in' => $request->part_in[$key] ?? '-',
                        'part_out' => $request->part_out[$key] ?? '-',
                        'serial_in' => $request->serial_in[$key] ?? '-',
                        'serial_out' => $request->serial_out[$key] ?? '-',
                        'quantity_in' => $request->quantity_in[$key] ?? 0,
                        'quantity_out' => $request->quantity_out[$key] ?? 0,
                        'description_in' => $request->description_in[$key] ?? '-',
                        'description_out' => $request->description_out[$key] ?? '-',
                        'part_number_in' => $request->part_number_in[$key] ?? '-',
                        'part_number_out' => $request->part_number_out[$key] ?? '-'
                    ]
                );
            }
        }

        if($request->schedule) {
            foreach ($request->schedule as $key => $value) {
                MaintenanceScheduler::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'scheduler_maintenance_id' => $request->schedule[$key]
                    ]
                );
            }
        }

        if($request->date_estimate) {
                MaintenanceDateEstimate::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'date_estimated' => Carbon::parse($request->date_estimate)
                    ]
                );
        }

        if($request->calendar) {
            foreach ($request->calendar as $key => $value) {
                MaintenanceCalendar::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'calendar_maintenance_id' => $request->calendar[$key]
                    ]
                );
            }
        }

        return redirect()->route('aircraft_maintenance.index')->withMessage('Aircraft Maintenance Activity berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Maintenance  $maintenance
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->maintenance->getQuery()->with(['pesawat','schedule.maintenance','calendar.maintenance', 'part', 'date_estimate'=> function ($query) {
            $query->orderBy('id', 'desc');
        }])->whereId($id)->first();
        // return $data;
        return view('maintenance.v2.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Maintenance  $maintenance
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->maintenance->getQuery()->with(['schedule','date_estimate'=> function ($query) {
            $query->orderBy('id', 'desc');
        }])->whereId($id)->first();

        $pesawats = $this->pesawat->getJsGridCategory();
        $schedulers = $this->scheduler->getJsGridCategory();

        return view('maintenance.v2.form', compact('pesawats', 'data', 'schedulers'));
    }

    public function editAmo(Request $request, $id)
    {
        $data = $this->maintenance->getQuery()->with('schedule')->whereId($id)->first();

        $pesawats = $this->pesawat->getJsGridCategory();
        $schedulers = $this->scheduler->getJsGridCategory();

        return view('maintenance.v2.form_amo', compact('pesawats', 'data', 'schedulers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Maintenance  $maintenance
     * @return \Illuminate\Http\Response
     */
    public function update(MaintenanceRequest $request, $id)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['updated_by'] = $user->id;
        if(isset($input['date_in'])) $input['date_in'] = Carbon::parse($input['date_in']);
        if(isset($input['date_out'])) $input['date_out'] = Carbon::parse($input['date_out']);
        if(isset($input['date_estimated'])) $input['date_estimated'] = Carbon::parse($input['date_estimated']);

        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $maintenance = $this->maintenance->update($id, $input);

        if ($request->part_in) {
            DB::table('part_items')->where('maintenance_id', $id)->delete();
            foreach ($request->part_in as $key => $value) {
                PartItem::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'part_in' => $request->part_in[$key] ?? '-',
                        'part_out' => $request->part_out[$key] ?? '-',
                        'serial_in' => $request->serial_in[$key] ?? '-',
                        'serial_out' => $request->serial_out[$key] ?? '-',
                        'quantity_in' => $request->quantity_in[$key] ?? 0,
                        'quantity_out' => $request->quantity_out[$key] ?? 0,
                        'description_in' => $request->description_in[$key] ?? '-',
                        'description_out' => $request->description_out[$key] ?? '-',
                        'part_number_in' => $request->part_number_in[$key] ?? '-',
                        'part_number_out' => $request->part_number_out[$key] ?? '-',
                        'unit' => $request->unit[$key] ?? '-'
                    ]
                );
            }
        }


        if($request->schedule) {
            DB::table('maintenance_scheduler')->where('maintenance_id', $id)->delete();
            DB::table('maintenance_calendar')->where('maintenance_id', $id)->delete();
            foreach ($request->schedule as $key => $value) {
                MaintenanceScheduler::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'scheduler_maintenance_id' => $request->schedule[$key]
                    ]
                );
            }
        }

        if($request->calendar) {
            DB::table('maintenance_scheduler')->where('maintenance_id', $id)->delete();
            DB::table('maintenance_calendar')->where('maintenance_id', $id)->delete();
            foreach ($request->calendar as $key => $value) {
                MaintenanceCalendar::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'calendar_maintenance_id' => $request->calendar[$key]
                    ]
                );
            }
        }

        // dd($request->date_in);
        if($request->date_estimate) {
            MaintenanceDateEstimate::create(
                [
                    'maintenance_id' => $maintenance->id,
                    'date_estimated' => Carbon::parse($request->date_estimate)
                ]
            );
        }

        return redirect()->route('aircraft_maintenance.index')->withMessage('Aircraft Maintenance Activity berjaya dikemaskini.');
    }

    public function updateAmo(Request $request, $id)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['updated_by'] = $user->id;
        if(isset($input['date_in'])) $input['date_in'] = Carbon::parse($input['date_in']);
        if(isset($input['date_estimated'])) $input['date_estimated'] = Carbon::parse($input['date_estimated']);
        if(isset($input['date_out'])) {
            $input['date_out'] = Carbon::parse($input['date_out']);
            $input['status'] = 0;
        }


        if ($request->has('file_rujukan')) {
            $filePath = store_file($request->file('file_rujukan'));
            $input['doc_path'] = $filePath;
        }

        $maintenance = $this->maintenance->update($id, $input);

        if ($request->part_in) {
            DB::table('part_items')->where('maintenance_id', $id)->delete();
            foreach ($request->part_in as $key => $value) {
                PartItem::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'part_in' => $request->part_in[$key] ?? '-',
                        'part_out' => $request->part_out[$key] ?? '-',
                        'serial_in' => $request->serial_in[$key] ?? '-',
                        'serial_out' => $request->serial_out[$key] ?? '-',
                        'quantity_in' => $request->quantity_in[$key] ?? 0,
                        'quantity_out' => $request->quantity_out[$key] ?? 0,
                        'description_in' => $request->description_in[$key] ?? '-',
                        'description_out' => $request->description_out[$key] ?? '-',
                        'part_number_in' => $request->part_number_in[$key] ?? '-',
                        'part_number_out' => $request->part_number_out[$key] ?? '-',
                        'unit' => $request->unit[$key] ?? '-'
                    ]
                );
            }
        }


        if($request->schedule) {
            DB::table('maintenance_scheduler')->where('maintenance_id', $id)->delete();
            foreach ($request->schedule as $key => $value) {
                MaintenanceScheduler::create(
                    [
                        'maintenance_id' => $maintenance->id,
                        'scheduler_maintenance_id' => $request->schedule[$key]
                    ]
                );
            }
        }

        return redirect()->route('aircraft_maintenance.index')->withMessage('Aircraft Maintenance Activity berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Maintenance  $maintenance
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->maintenance->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Aircraft Maintenance Activity berjaya dipadam.');
        }
    }
}
