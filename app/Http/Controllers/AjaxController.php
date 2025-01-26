<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\PartItem;
use Carbon\Carbon;
use App\Models\TaskingCrew;
use Illuminate\Http\Request;
use App\Models\ReadinessAircraft;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\UserRepository;
use App\Models\Repository\BriefRepository;
use App\Models\Repository\CalendarMaintenanceRepository;
use App\Models\Repository\DaerahRepository;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\MaintenanceRepository;
use App\Models\Repository\MaklumbalasRepository;
use App\Models\Repository\LaporanDaratRepository;
use App\Models\Repository\LaporanUdaraRepository;
use App\Models\Repository\KategoriPenggunaRepository;
use App\Models\Repository\PenugasanPesawatRepository;
use App\Models\Repository\PenugasanKategoriRepository;
use App\Models\Repository\SchedulerMaintenanceRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $udara;
    protected $daerah;
    protected $user;
    protected $penugasan_kategori;
    protected $penugasan_pesawat;
    protected $permohonan;
    protected $pesawat;
    protected $kategori;
    protected $mission_brief;
    protected $maklumbalas;
    protected $darat;
    protected $maintenance;
    protected $scheduler;
    protected $calendar;

    public function __construct(
        DaerahRepository $daerah,
        RoleRepository $role,
        UserRepository $user,
        PermohonanRepository $permohonan,
        PenugasanKategoriRepository $penugasan_kategori,
        PenugasanPesawatRepository $penugasan_pesawat,
        PesawatRepository $pesawat,
        KategoriPenggunaRepository $kategori,
        MaklumbalasRepository $maklumbalas,
        BriefRepository $mission_brief,
        LaporanDaratRepository $darat,
        LaporanUdaraRepository $udara,
        MaintenanceRepository $maintenance,
        SchedulerMaintenanceRepository $scheduler,
        CalendarMaintenanceRepository $calendar
    ) {
        $this->daerah = $daerah;
        $this->role = $role;
        $this->user = $user;
        $this->darat = $darat;
        $this->udara = $udara;
        $this->pesawat = $pesawat;
        $this->kategori = $kategori;
        $this->maklumbalas = $maklumbalas;
        $this->mission_brief = $mission_brief;
        $this->permohonan = $permohonan;
        $this->penugasan_kategori = $penugasan_kategori;
        $this->penugasan_pesawat = $penugasan_pesawat;
        $this->maintenance = $maintenance;
        $this->scheduler = $scheduler;
        $this->calendar = $calendar;
    }

    public function getRoleList()
    {
        return response()->json($this->role->getRole());
    }

    public function getCurrentRole($id)
    {
        return response()->json($this->role->getCurrentRole($id));
    }

    public function getPermissionList()
    {
        return response()->json($this->role->getPermission());
    }
    public function getCurrentPermissionList($id)
    {
        return response()->json($this->role->getCurrentPermission($id));
    }

    public function convertCronToString(Request $request)
    {
        try {
            return response()->json([
                'status' => true,
                'value' => CronDecryptor::fromCronString($request->cron)->asNaturalLanguage()
            ], 200);
        } catch (\Exception $e) {
            return response()->error($e);
        }
    }

    public function addPenumpang(Request $request)
    {
        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('penumpang')->first();
            $html = '';
            foreach ($permohonan->penumpang as $key => $data) {
                $html .= (string)View::make('form.v2.penumpang', compact('data'));
            }
            return $html;
        }
        return view('form.v2.penumpang');
    }

    public function addPart(Request $request)
    {
        if ($request->id != 0) {
            $maintenance = $this->maintenance->getQuery()->where('id', $request->id)->with('part')->first();
            $html = '';
            foreach ($maintenance->part as $key => $data) {
                $html .= (string)View::make('form.v2.part', compact('data'));
            }
            return $html;
        }
        return view('form.v2.part');
    }

    public function addDate(Request $request)
    {
        if ($request->id != 0) {
            $maintenance = $this->maintenance->getQuery()->where('id', $request->id)->with(['date_estimate'=> function ($query) {
                $query->orderBy('id', 'desc');
            }])->first();
            $html = '';
            foreach ($maintenance->date_estimate as $key => $data) {
                //skip first row
                if($key > 0) {
                    $html .= (string)View::make('form.date_estimated', compact('data'));
                }
            }
            return $html;
        }
        return view('form.date_estimated');
    }

    public function addKasualti(Request $request)
    {
        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('kasualti')->first();
            $html = '';
            foreach ($permohonan->kasualti as $key => $data) {
                $html .= (string)View::make('form.v2.kasualti', compact('data'));
            }
            return $html;
        }
        return view('form.v2.kasualti');
    }

    public function addBarang(Request $request)
    {
        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('barang')->first();
            $html = '';
            foreach ($permohonan->barang as $key => $data) {
                $html .= (string)View::make('form.v2.barang', compact('data'));
            }
            return $html;
        }
        return view('form.v2.barang');
    }

    public function addLokasi(Request $request)
    {
        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('lokasi')->first();
            $html = '';
            foreach ($permohonan->lokasi as $key => $data) {
                $html .= (string)View::make('form.v2.lokasi', compact('data'));
            }
            return $html;
        }
        return view('form.v2.lokasi');
    }

    public function addPegawai(Request $request)
    {
        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('pegawai')->first();
            $html = '';
            foreach ($permohonan->pegawai as $key => $data) {
                $html .= (string)View::make('form.v2.pegawai', compact('data'));
            }
            return $html;
        }
        return view('form.v2.pegawai');
    }

    public function addPenugasan(Request $request)
    {
        $penugasans = $this->penugasan_kategori->with(['penugasan' => function ($query) {
            $query->where('active', 1);
        }])->get();

        if ($request->id != 0) {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('penugasan')->first();
            $dts = [];
            foreach ($permohonan->penugasan as $key => $value) {
                $dts[] = $value->pivot->penugasan_id;
            }

            return view('form.penugasan', compact('penugasans', 'dts'));
            // $html = '';
            // foreach($permohonan->pegawai as $key => $data) {
            //     $html .= (string)View::make('form.pegawai', compact('data'));
            // }
            // return $html;
        }


        return view('form.penugasan', compact('penugasans'));
    }

    public function addPesawat(Request $request)
    {
        $pesawats = $this->pesawat->all();
        // $users = $this->user->getQuery()->orderBy('nama', 'asc')->get();
        $users = $this->user->getQuery()->withRole('pilot')->get();

        if ($request->id != 0) {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('pesawat.pesawat')->first();
            $html = '';
            foreach ($penugasan_pesawat->pesawat as $key => $data) {
                $html .= (string)View::make('form.v2.tugas_pesawat', compact('pesawats', 'users', 'data'));
            }
            return $html;
        }
        return view('form.v2.tugas_pesawat', compact('pesawats', 'users'));
    }

    public function addReadiness(Request $request)
    {
        $pesawats = $this->pesawat->getJsGridCategory();
        $pegawais = $this->user->getQuery()->get();

        if ($request->id != 0) {
            $readiness = ReadinessAircraft::where('readiness_id', $request->id)->get();
            $html = '';
            foreach ($readiness as $key => $data) {
                $html .= (string)View::make('form.v2.readiness', compact('pesawats', 'pegawais', 'data'));
            }
            return $html;
        }
        return view('form.v2.readiness', compact('pesawats', 'pegawais'));
    }

    public function getschedulerList(Request $request)
    {
        $schedulers = $this->scheduler->getQuery()->where('pesawat_id', $request->pesawat_id)->get();

        if ($request->id != 0) {
            $data = $this->maintenance->getQuery()->with('schedule')->whereId($request->id)->first();
            // $data = Maintenance::where('id', $request->id)->with('schedule.maintenance')->first();
            $html = '';
            $html .= (string)View::make('form.scheduler', compact('schedulers', 'data'));
            return $html;
        }
        return view('form.scheduler', compact('schedulers'));

    }

    public function getCalenderList(Request $request)
    {
        $calendars = $this->calendar->getQuery()->where('pesawat_id', $request->pesawat_id)->get();

        if ($request->id != 0) {
            $data = $this->maintenance->getQuery()->with('calendar')->whereId($request->id)->first();
            $html = '';
            $html .= (string)View::make('form.calendar', compact('calendars', 'data'));
            return $html;
        }
        return view('form.calendar', compact('calendars'));

    }


    public function addCrews(Request $request)
    {
        $pegawais = $this->user->getQuery()->get();

        if ($request->id != 0) {
            $tasking = TaskingCrew::where('tasking_id', $request->id)->get();
            $html = '';
            foreach ($tasking as $key => $data) {
                $html .= (string)View::make('form.v2.crew', compact('pegawais', 'data'));
            }
            return $html;
        }
        return view('form.v2.crew', compact('pegawais'));
    }

    public function addDeparture(Request $request)
    {
        if ($request->id != 0) {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('departure_arrival')->first();
            $html = '';
            foreach ($penugasan_pesawat->departure_arrival as $key => $data) {
                $html .= (string)View::make('form.v2.departure_arrival', compact('data'));
            }
            return $html;
        }
        return view('form.v2.departure_arrival');
    }

    public function addCatatan(Request $request)
    {
        if ($request->id != 0) {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('catatan')->first();
            $html = '';
            foreach ($penugasan_pesawat->catatan as $key => $data) {
                $html .= (string)View::make('form.v2.catatan', compact('data'));
            }
            return $html;
        }
        return view('form.v2.catatan');
    }

    public function addMangsa(Request $request)
    {
        if ($request->id != 0) {
            $laporan = $this->darat->getQuery()->where('id', $request->id)->with('mangsa')->first();
            $html = '';
            foreach ($laporan->mangsa as $key => $data) {
                $html .= (string)View::make('form.v2.mangsa', compact('data'));
            }
            return $html;
        }
        return view('form.v2.mangsa');
    }

    public function AddDarat(Request $request)
    {
        if ($request->id != 0) {
            $laporan = $this->darat->getQuery()->where('id', $request->id)->with('pegawai')->first();
            $html = '';
            foreach ($laporan->pegawai as $key => $data) {
                $html .= (string)View::make('form.v2.pegawai_darat', compact('data'));
            }
            return $html;
        }
        return view('form.v2.pegawai_darat');
    }

    public function AddJentera(Request $request)
    {
        if ($request->id != 0) {
            $laporan = $this->darat->getQuery()->where('id', $request->id)->with('jentera')->first();
            $html = '';
            foreach ($laporan->jentera as $key => $data) {
                $html .= (string)View::make('form.v2.jentera', compact('data'));
            }
            return $html;
        }
        return view('form.v2.jentera');
    }

    public function AddPeralatan(Request $request)
    {
        if ($request->id != 0) {
            $laporan = $this->darat->getQuery()->where('id', $request->id)->with('peralatan')->first();
            $html = '';
            foreach ($laporan->peralatan as $key => $data) {
                $html .= (string)View::make('form.peralatan', compact('data'));
            }
            return $html;
        }
        return view('form.v2.peralatan');
    }

    public function AddFlight(Request $request)
    {
        if ($request->id != 0) {
            $laporan = $this->udara->getQuery()->where('id', $request->id)->with('flight')->first();
            $html = '';
            foreach ($laporan->flight as $key => $data) {
                $html .= (string)View::make('form.flight_detail', compact('data'));
            }
            return $html;
        }
        return view('form.v2.flight_detail');
    }

    public function addCrew(Request $request)
    {
        $kategoris = $this->role->getQuery()->whereIn('id', [16, 17, 18, 19])->get();

        if ($request->id != 0) {
            $role_array = [];
            foreach ($kategoris as $key => $value) {
                array_push($role_array, $value->name);
            }

            $mission_brief = $this->mission_brief->getQuery()->where('id', $request->id)->with('crew.user.roles')->first();
            $html = '';

            foreach ($mission_brief->crew as $key => $data) {
                $user_role = '';
                foreach ($data->user->roles as $key => $role) {
                    if (in_array($role->name, $role_array)) $user_role = $role->name;
                }

                $user_list = $this->user->getQuery()->withRole($user_role)->with('jawatans')->get();
                $html .= (string)View::make('form.v2.anak_kapal', compact('kategoris', 'data', 'user_list', 'user_role'));
            }
            return $html;
        }
        return view('form.v2.anak_kapal', compact('kategoris'));
    }

    public function getUserCat(Request $request)
    {
        $users = $this->user->getQuery()->withRole($request->kategori)->with('jawatans')->get();
        return $users;
    }

    public function getDaerah(Request $request, $id)
    {
        $users = $this->daerah->getQuery()->where('negeri_id', $id)->get();
        return $users;
    }

    public function getSupervisorList()
    {
        return $this->role->all();
    }


    public function getChart(Request $request)
    {
        $data['pekerjaan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tahap_pekerjaan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('tahap_pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['responden'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('responden as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['jantina'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('jantina as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['umur'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('umur as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['bangsa'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('bangsa as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tempat_tinggal'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('tempat_tinggal as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['jenis_tugasan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('jenis_tugasan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tahap_pekerjaan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('tahap_pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['ketepatan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('ketepatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['taklimat'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('taklimat as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['hospitaliti'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('hospitaliti as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['kepantasan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('kepantasan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['keberanian'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('keberanian as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['peralatan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('peralatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['keselamatan'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('keselamatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tempat_bertugas'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('tempat_bertugas as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['gred'] = $this->maklumbalas->getQuery()->where('permohonan_id', $request->route('id'))->select('gred as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        return $data;
    }

    public function getChartFull(Request $request)
    {
        $data['pekerjaan'] = $this->maklumbalas->getQuery()->select('pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tahap_pekerjaan'] = $this->maklumbalas->getQuery()->select('tahap_pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['responden'] = $this->maklumbalas->getQuery()->select('responden as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['jantina'] = $this->maklumbalas->getQuery()->select('jantina as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['umur'] = $this->maklumbalas->getQuery()->select('umur as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['bangsa'] = $this->maklumbalas->getQuery()->select('bangsa as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tempat_tinggal'] = $this->maklumbalas->getQuery()->select('tempat_tinggal as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['jenis_tugasan'] = $this->maklumbalas->getQuery()->select('jenis_tugasan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tahap_pekerjaan'] = $this->maklumbalas->getQuery()->select('tahap_pekerjaan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['ketepatan'] = $this->maklumbalas->getQuery()->select('ketepatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['taklimat'] = $this->maklumbalas->getQuery()->select('taklimat as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['hospitaliti'] = $this->maklumbalas->getQuery()->select('hospitaliti as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['kepantasan'] = $this->maklumbalas->getQuery()->select('kepantasan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['keberanian'] = $this->maklumbalas->getQuery()->select('keberanian as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['peralatan'] = $this->maklumbalas->getQuery()->select('peralatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['keselamatan'] = $this->maklumbalas->getQuery()->select('keselamatan as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['tempat_bertugas'] = $this->maklumbalas->getQuery()->select('tempat_bertugas as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        $data['gred'] = $this->maklumbalas->getQuery()->select('gred as name', DB::raw('count(*) as y'))
            ->groupBy('name')
            ->get();

        return $data;
    }

    public function isPartInExisted(Request $request)
    {
        $in = PartItem::where('part_in', $request->part_in)->first();
        return $in;
    }


    public function isPartOutExisted(Request $request)
    {
        $out = PartItem::where('part_out', $request->part_out)->first();
        return $out;
    }
}
