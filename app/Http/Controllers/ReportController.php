<?php

namespace App\Http\Controllers;

use App\Models\DroneStatus;
use App\Models\Repository\AgensiRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Traits\GenerateCMSReport;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\TaskingRepository;
use App\Models\Repository\PlanningRepository;
use App\Models\Repository\TrainingRepository;
use App\Models\Repository\PenugasanRepository;
use App\Models\Repository\MaintenanceRepository;
use App\Models\Repository\PublicationRepository;
use App\Models\Repository\LandingPointRepository;
use App\Models\Repository\AircraftStatusRepository;
use App\Models\Repository\DroneStatusRepository;
use App\Models\Repository\CalendarMaintenanceRepository;
use App\Models\Repository\DaerahRepository;
use App\Models\Repository\DroneLocationRepository;
use App\Models\Repository\GredRepository;
use App\Models\Repository\JawatanRepository;
use App\Models\Repository\PengkalanRepository;
use App\Models\Repository\PenugasanKategoriRepository;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\SchedulerMaintenanceRepository;
use App\Models\Repository\UserRepository;

class ReportController extends Controller
{
    use GenerateCMSReport;

    protected $negeri;
    protected $daerah;
    protected $landing;
    protected $status;
    protected $drone_status;
    protected $drone_location;
    protected $maintenance;
    protected $publication;
    protected $record;
    protected $training;
    protected $tasking;
    protected $penugasan;
    protected $penugasan_kategori;
    protected $jawatan;
    protected $agensi;
    protected $gred;
    protected $pengkalan;
    protected $pesawat;
    protected $scheduler_category;
    protected $calendar_category;
    protected $role;
    protected $user;

    public function __construct(
        NegeriRepository $negeri,
        DaerahRepository $daerah,
        LandingPointRepository $landing,
        AircraftStatusRepository $status,
        DroneStatusRepository $drone_status,
        MaintenanceRepository $maintenance,
        PublicationRepository $publication,
        PlanningRepository $record,
        TrainingRepository $training,
        TaskingRepository $tasking,
        PenugasanRepository $penugasan,
        PenugasanKategoriRepository $penugasan_kategori,
        JawatanRepository $jawatan,
        AgensiRepository $agensi,
        GredRepository $gred,
        PengkalanRepository $pengkalan,
        PesawatRepository $pesawat,
        SchedulerMaintenanceRepository $scheduler_category,
        CalendarMaintenanceRepository $calendar_category,
        RoleRepository $role,
        UserRepository $user,
        DroneLocationRepository $drone_location
    ) {
        $this->negeri = $negeri;
        $this->daerah = $daerah;
        $this->landing = $landing;
        $this->status = $status;
        $this->maintenance = $maintenance;
        $this->publication = $publication;
        $this->record = $record;
        $this->training = $training;
        $this->tasking = $tasking;
        $this->penugasan = $penugasan;
        $this->penugasan_kategori = $penugasan_kategori;
        $this->jawatan = $jawatan;
        $this->agensi = $agensi;
        $this->gred = $gred;
        $this->pengkalan = $pengkalan;
        $this->pesawat = $pesawat;
        $this->scheduler_category = $scheduler_category;
        $this->calendar_category = $calendar_category;
        $this->role = $role;
        $this->user = $user;
        $this->drone_status = $drone_status;
        $this->drone_location = $drone_location;
    }

    public function generateReport(Request $request)
    {
        $field = 'created_at';
        # code...
        $query = null;
        switch ($request->report_range) {
            case 'all':
                $query = $this->specifyQueryReport($this->{$request->repository}->getQuery(), []);
                break;

            case 'range_date':
                $query = $this->specifyQueryReport($this->{$request->repository}->getQuery(), [ 'between' => [
                        'start' => $request->start_date,
                        'end' => $request->end_date,
                        'field' => $field
                    ]
                ]);
                break;
            default:
                return response()->error('Report failed to generate');
        }

        //additional params or etc
        $filename = 'report';
        switch ($request->repository) {
            case 'landing':
                $filename = 'Landing Point';
                $query = $query->with('negeri');
                break;

            case 'status':
                $filename = 'Aircraft Status';
                $query = $query->with('pesawat');
                break;
            case 'drone_status':
                $filename = 'Drone Status';
                $query = $query->with('drone');
                break;
            case 'drone_location':
                $filename = 'Drone Location';
                $query = $query->with('drone', 'negeri', 'daerahs');
                break;
            case 'maintenance':
                $filename = 'Aircraft Maintenance Activity';
                $query = $query->with('pesawat', 'schedule.maintenance');
                break;
            case 'publication':
                $filename = 'Technical Publication';
                $query = $query->with('pesawat');
                break;
            case 'record':
                $filename = 'Technical Record';
                $query = $query->with('pesawat');
                break;
            case 'training':
                $filename = 'Training Schedule';
                $query = $query->with('pesawat', 'crews.user');
                break;
            case 'tasking':
                $filename = 'Tasking Schedule';
                $query = $query->with('pesawat', 'crews.user');
                break;
            case 'penugasan':
                $filename = 'Penugasan';
                $query = $query->with('penugasanKetegori');
                break;
            case 'penugasan_kategori':
                $filename = 'Penugasan Kategori';
                break;
            case 'jawatan':
                $filename = 'Jawatan';
                break;
            case 'agensi':
                $filename = 'Agensi';
                break;
            case 'gred':
                $filename = 'Gred';
                break;
            case 'pengkalan':
                $filename = 'Pengkalan';
                break;
            case 'pesawat':
                $filename = 'Pesawat';
                break;
            case 'negeri':
                $filename = 'Negeri';
                break;
            case 'daerah':
                $query = $query->with('negeri');
                $filename = 'Daerah';
                break;
            case 'scheduler_category':
                $filename = 'Scheduler Maintenance Category';
                $query = $query->with('pesawat');
                break;
            case 'calendar_category':
                $filename = 'Calendar Maintenance Category';
                $query = $query->with('pesawat');
                break;
            case 'role':
                $filename = 'Roles';
                break;
            case 'user':
                $filename = 'Users';
                $query = $query->with('greds','pengkalans','negeris');
                break;
            default:
                return response()->error('Report failed to generate');
        }


        //mapping response for report
        $collection = $query->get();
        // return $collection;
        $result = $this->mapping($collection, $request->repository);
        // return $result;
        // dd( $result);

        // return view($request->report_view, compact('result'));
        if ($result) {

            if ($request->report_type == 'pdf') {
                return response()->success(
                    'Report Generated',
                    $this->createMPdf(view($request->report_view, compact('result', 'filename')), $filename)
                );
            } elseif ($request->report_type == 'excel') {
                return response()->success(
                    'Report Generated',
                    $this->createExcel($result, $request->repository, $request->report_view)
                );
            }
        }
    }

    public function mapping($collection, $repository)
    {
        switch ($repository) {
            case 'landing':
                return $collection->map(function ($data) {
                    // $temp = collect($data)->forget(['negeri', 'category', 'condition', 'surface', 'created_by', 'updated_by', 'id', 'negeri_id', 'default_img', 'url_path']);
                    // $temp->put('negeri',$data->negeri->negeri ?? '-');
                    // $temp->put('category', $data->category == 0 ? 'Extric' : ($data->category == 1 ? 'Open Field' :  ($data->category == 2 ? 'Confine Area' : 'Hill Top')));
                    // $temp->put('condition', $data->category == 0 ? 'Good Condition' : ($data->category == 1 ? 'Under Maintenance' :  'Bad Condition'));
                    // $temp->put('surface', $data->category == 0 ? 'Tanah keras' : ($data->category == 1 ? 'Tanah merah' :  ($data->category == 2 ? 'Berbatu' : 'Rumput')));
                    // return $temp;
                    return collect([
                        'Nama' => $data->nama_lp,
                        'Daerah' => $data->daerah,
                        'Negeri' => $data->negeri->negeri ?? '-',
                        'Latitud' => $data->latitud,
                        'Longitud' => $data->longitud,
                        'Ketinggian' => $data->ketinggian,
                        'Category' => $data->category == 0 ? 'Extric' : ($data->category == 1 ? 'Open Field' :  ($data->category == 2 ? 'Confine Area' : 'Hill Top')),
                        'Condition' => $data->category == 0 ? 'Good Condition' : ($data->category == 1 ? 'Under Maintenance' :  'Bad Condition'),
                        'Surface' => $data->category == 0 ? 'Tanah keras' : ($data->category == 1 ? 'Tanah merah' :  ($data->category == 2 ? 'Berbatu' : 'Rumput')),
                        'Catatan' => $data->catatan,
                        'Gambar' => $data->url_path != '' ? request()->getHttpHost() . $data->url_path : '-',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'status':
                return $collection->map(function ($data) {
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Status' => $data->category == 0 ? 'Serviceable' : ($data->category == 1 ? 'Plan For Maintenance' :  'Unserviceable'),
                        'Description' => $data->description,
                        'Gambar Kerosakkan 1' =>  $data->url_path != '' ? request()->getHttpHost() . $data->url_path : '-',
                        'Gambar Kerosakkan 2' =>  $data->url_path2 != '' ? request()->getHttpHost() . $data->url_path2 : '-',
                        'Gambar Kerosakkan 3' =>  $data->url_path3 != '' ? request()->getHttpHost() . $data->url_path3 : '-',
                        'Gambar Kerosakkan 4' =>  $data->url_path4 != '' ? request()->getHttpHost() . $data->url_path4 : '-',
                        'Gambar Kerosakkan 5' =>  $data->url_path5 != '' ? request()->getHttpHost() . $data->url_path5 : '-',
                        'Gambar Kerosakkan 6' =>  $data->url_path6 != '' ? request()->getHttpHost() . $data->url_path6 : '-',
                        'Gambar Kerosakkan 7' =>  $data->url_path7 != '' ? request()->getHttpHost() . $data->url_path7 : '-',
                        'Gambar Kerosakkan 8' =>  $data->url_path8 != '' ? request()->getHttpHost() . $data->url_path8 : '-',
                        'Gambar Kerosakkan 9' =>  $data->url_path9 != '' ? request()->getHttpHost() . $data->url_path9 : '-',
                        'Gambar Kerosakkan 10' =>  $data->url_path10 != '' ? request()->getHttpHost() . $data->url_path10 : '-',
                        'Gambar Kerosakkan 11' =>  $data->url_path11 != '' ? request()->getHttpHost() . $data->url_path11 : '-',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'drone_status':
                return $collection->map(function ($data) {
                    return collect([
                        'Drone' => $data->drone->name ?? '-',
                        'Status' => $data->category == 0 ? 'Serviceable' : ($data->category == 1 ? 'Plan For Maintenance' :  'Unserviceable'),
                        'Description' => $data->description,
                        'Gambar Kerosakkan 1' =>  $data->url_path != '' ? request()->getHttpHost() . $data->url_path : '-',
                        'Gambar Kerosakkan 2' =>  $data->url_path2 != '' ? request()->getHttpHost() . $data->url_path2 : '-',
                        'Gambar Kerosakkan 3' =>  $data->url_path3 != '' ? request()->getHttpHost() . $data->url_path3 : '-',
                        'Gambar Kerosakkan 4' =>  $data->url_path4 != '' ? request()->getHttpHost() . $data->url_path4 : '-',
                        'Gambar Kerosakkan 5' =>  $data->url_path5 != '' ? request()->getHttpHost() . $data->url_path5 : '-',
                        'Gambar Kerosakkan 6' =>  $data->url_path6 != '' ? request()->getHttpHost() . $data->url_path6 : '-',
                        'Gambar Kerosakkan 7' =>  $data->url_path7 != '' ? request()->getHttpHost() . $data->url_path7 : '-',
                        'Gambar Kerosakkan 8' =>  $data->url_path8 != '' ? request()->getHttpHost() . $data->url_path8 : '-',
                        'Gambar Kerosakkan 9' =>  $data->url_path9 != '' ? request()->getHttpHost() . $data->url_path9 : '-',
                        'Gambar Kerosakkan 10' =>  $data->url_path10 != '' ? request()->getHttpHost() . $data->url_path10 : '-',
                        'Gambar Kerosakkan 11' =>  $data->url_path11 != '' ? request()->getHttpHost() . $data->url_path11 : '-',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'drone_location':
                return $collection->map(function ($data) {
                    return collect([
                        'Drone' => $data->drone->name ?? '-',
                        'Daerah' => $data->daerahs->daerah ?? '-',
                        'Negeri' => $data->negeri->negeri ?? '-',
                        'Latitud' => $data->latitud,
                        'Longitud' => $data->longitud,
                        'Catatan' => $data->catatan,
                    ]);
                });
                break;
            case 'maintenance':
                return $collection->map(function ($data) {
                    $schedule = null;
                    foreach ($data->schedule as $key => $value) {
                       $schedule = $schedule .  ($key === 0 ? '' : ', ')  . $value->maintenance->name;
                    }
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Current Hours' => $data->current_hours,
                        'Work Order' => $data->work_order,
                        'Work Type' => $data->category == 0 ? 'Modification' : ($data->category == 1 ? 'Unscheduled Maintenance Check (UMC)' :  'Scheduled Maintenance Inspection (SMI)'),
                        'Status' => $data->category == 0 ? 'Completed' : ($data->category == 1 ? 'In-Progress' :  'Pending'),
                        'Scheduled Maintenance Inspection (SMI)' => $schedule ?? '-',
                        'description' => $data->description,
                        'Dete In' => $data->date_in,
                        'Date Out' => $data->date_out,
                        'Date Estimated' => $data->date_estimated,
                        'Document' => get_store_file($data->doc_path),
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'publication':
                return $collection->map(function ($data) {
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Name' => $data->name,
                        'Date' => $data->date,
                        'Type' => $data->category == 0 ? 'Maintenance Manual' : ($data->category == 1 ? 'Flight Manual' :  ($data->category == 2 ? 'Service Bulletin' : 'Airworthiness Directive')),
                        'Status' => $data->category == 0 ? 'Mandatory' : ($data->category == 1 ? 'Optional' :  'Not Applicable'),
                        'Description' => $data->description,
                        'Document' =>  get_store_file($data->doc_path),
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'record':
                return $collection->map(function ($data) {
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Name' => $data->name,
                        'Description' => $data->description,
                        'Tools Report' => $data->tools_report,
                        'Part Report' => $data->part_report,
                        'Work Sheet' => $data->work_sheet,
                        'Work Package' => $data->work_package,
                        'Work Order' => $data->work_order,
                        'Document' =>  get_store_file($data->doc_path),
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'training':
                return $collection->map(function ($data) {
                    $crews = null;
                    foreach ($data->crews as $key => $value) {
                       $crews = $crews .  ($key === 0 ? '' : ', ')  . ($value->user->jawatans->kod ?? '') . ' ' . $value->user->nama;
                    }

                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'ETD' => $data->etd,
                        'Duration' => $data->duration,
                        'Route' => $data->route,
                        'Remarks' => $data->remarks,
                        'Crews' => $crews,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'tasking':
                return $collection->map(function ($data) {
                    $crews = null;
                    foreach ($data->crews as $key => $value) {
                       $crews = $crews .  ($key === 0 ? '' : ', ')  . ($value->user->jawatans->kod ?? '') . ' ' . $value->user->nama;
                    }

                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'ETD' => $data->etd,
                        'Duration' => $data->duration,
                        'Route' => $data->route,
                        'Remarks' => $data->remarks,
                        'Crews' => $crews,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'penugasan':
                return $collection->map(function ($data) {
                    return collect([
                        'Kategori' => $data->kategori,
                        'Kod' => $data->kod_penugasan,
                        'Nama' => $data->nama_penugasan,
                        'Active' => $data->active === 1 ? 'True' : 'False',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'penugasan_kategori':
                return $collection->map(function ($data) {
                    return collect([
                        'Kategori' => $data->penugasan_kategori,
                        'Kod' => $data->kod,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'jawatan':
                return $collection->map(function ($data) {
                    return collect([
                        'Kod' => $data->kod,
                        'Nama' => $data->nama,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'agensi':
                return $collection->map(function ($data) {
                    return collect([
                        'Nama' => $data->nama,
                        'Option' => $data->option,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'gred':
                return $collection->map(function ($data) {
                    return collect([
                        'Kod' => $data->kod,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
             case 'pengkalan':
                return $collection->map(function ($data) {
                    return collect([
                        'Nama' => $data->nama,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'pesawat':
                return $collection->map(function ($data) {
                    return collect([
                        'Nama' => $data->nama_pesawat,
                        'Isyarat Panggilan' => $data->isy_panggilan,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'negeri':
                return $collection->map(function ($data) {
                    return collect([
                        'Negeri' => $data->negeri,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'daerah':
                return $collection->map(function ($data) {
                    return collect([
                        'Daerah' => $data->daerah,
                        'Negeri' => $data->negeri->negeri ?? '-',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'scheduler_category':
                return $collection->map(function ($data) {
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Name' => $data->name,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'calendar_category':
                return $collection->map(function ($data) {
                    return collect([
                        'Pesawat' => $data->pesawat->nama_pesawat ?? '-',
                        'Name' => $data->name,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'role':
                return $collection->map(function ($data) {
                    return collect([
                        'Name' => $data->name,
                        'Display Name' => $data->display_name,
                        'Description' => $data->description,
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            case 'user':
                return $collection->map(function ($data) {
                    $roles = null;
                    foreach ($data->roles as $key => $value) {
                       $roles = $roles .  ($key === 0 ? '' : ', ')   . $value->display_name;
                    }

                    return collect([
                        'Nama' => $data->nama,
                        'Nama Panggilan' => $data->nama_panggilan ?? '-',
                        'No Badan' => $data->no_badan ?? '-',
                        'Jawatan' => $data->jawatans->kod ?? '-',
                        'Email' => $data->email ?? '-',
                        'No. KP' => $data->no_kp ?? '-',
                        'No. Telefon' => $data->no_phone ?? '-',
                        'Jantina' => ($data->jantina === 1? 'Lelaki' : $data->jantina === 2) ? 'Perempuan' : '-',
                        'Gred' => $data->gred->kod ?? '-',
                        'Pengkalan' => $data->pengkalans->nama ?? '-',
                        'Negeri' => $data->negeris->negeri ?? '-',
                        'Negeri' => $data->negeris->negeri ?? '-',
                        'Roles' => $roles ?? '-',
                        'Created At' => $data->created_at ?? '-',
                        'Updated At' => $data->updated_at ?? '-'
                    ]);
                });
                break;
            default:
                return response()->error('Report failed to generate');
        }
        # code...
    }
}
