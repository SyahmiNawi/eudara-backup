<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\UserRepository;
use App\Models\Repository\BriefRepository;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\KategoriPenggunaRepository;
use App\Models\Repository\PenugasanPesawatRepository;
use App\Models\Repository\PenugasanKategoriRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $user;
    protected $penugasan_kategori;
    protected $penugasan_pesawat;
    protected $permohonan;
    protected $pesawat;
    protected $kategori;
    protected $mission_brief;

    public function __construct( 
        RoleRepository $role,
        UserRepository $user,
        PermohonanRepository $permohonan,
        PenugasanKategoriRepository $penugasan_kategori,
        PenugasanPesawatRepository $penugasan_pesawat,
        PesawatRepository $pesawat,
        KategoriPenggunaRepository $kategori,
        BriefRepository $mission_brief
    ) 
    {
        $this->role = $role;
        $this->user = $user;
        $this->pesawat = $pesawat;
        $this->kategori = $kategori;
        $this->mission_brief = $mission_brief;
        $this->permohonan = $permohonan;
        $this->penugasan_kategori = $penugasan_kategori;
        $this->penugasan_pesawat = $penugasan_pesawat;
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
        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('penumpang')->first();
            $html = '';
            foreach($permohonan->penumpang as $key => $data) {
                $html .= (string)View::make('form.penumpang', compact('data'));
            }
            return $html;
        }
        return view('form.penumpang');
    }

    public function addKasualti(Request $request)
    {
        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('kasualti')->first();
            $html = '';
            foreach($permohonan->kasualti as $key => $data) {
                $html .= (string)View::make('form.kasualti', compact('data'));
            }
            return $html;
        }
        return view('form.kasualti');
    }

    public function addBarang(Request $request)
    {
        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('barang')->first();
            $html = '';
            foreach($permohonan->barang as $key => $data) {
                $html .= (string)View::make('form.barang', compact('data'));
            }
            return $html;
        }
        return view('form.barang');
    }

    public function addLokasi(Request $request)
    {
        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('lokasi')->first();
            $html = '';
            foreach($permohonan->lokasi as $key => $data) {
                $html .= (string)View::make('form.lokasi', compact('data'));
            }
            return $html;
        }
        return view('form.lokasi');
    }

    public function addPegawai(Request $request)
    {
        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('pegawai')->first();
            $html = '';
            foreach($permohonan->pegawai as $key => $data) {
                $html .= (string)View::make('form.pegawai', compact('data'));
            }
            return $html;
        }
        return view('form.pegawai');
    }

    public function addPenugasan(Request $request)
    {
        $penugasans = $this->penugasan_kategori->with('penugasan')->get();

        if($request->id != 0)
        {
            $permohonan = $this->permohonan->getQuery()->where('id', $request->id)->with('penugasan')->first();
            $dts = [];
            foreach ($permohonan->penugasan as $key => $value) {
                $dts[] = $value->pivot->penugasan_id;
            }

            return view('form.penugasan', compact('penugasans','dts'));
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

        if($request->id != 0)
        {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('pesawat.pesawat')->first();
            $html = '';
            foreach($penugasan_pesawat->pesawat as $key => $data) {
                $html .= (string)View::make('form.tugas_pesawat', compact('pesawats', 'users', 'data'));
            }
            return $html;
        }
        return view('form.tugas_pesawat', compact('pesawats', 'users'));
    }

    public function addDeparture(Request $request)
    {
        if($request->id != 0)
        {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('departure_arrival')->first();
            $html = '';
            foreach($penugasan_pesawat->departure_arrival as $key => $data) {
                $html .= (string)View::make('form.departure_arrival', compact('data'));
            }
            return $html;
        }
        return view('form.departure_arrival');
    }

    public function addCatatan(Request $request)
    {
        if($request->id != 0)
        {
            $penugasan_pesawat = $this->penugasan_pesawat->getQuery()->where('id', $request->id)->with('catatan')->first();
            $html = '';
            foreach($penugasan_pesawat->catatan as $key => $data) {
                $html .= (string)View::make('form.catatan', compact('data'));
            }
            return $html;
        }
        return view('form.catatan');
    }

    public function addCrew(Request $request)
    {
        $kategoris = $this->role->all();
        // $kategoris = $this->role->getQuery()->whereIn('id',[16,17,18])->get();
        if($request->id != 0)
        {
            $mission_brief = $this->mission_brief->getQuery()->where('id', $request->id)->with('crew.user.roles')->first();
            $html = '';
            foreach($mission_brief->crew as $key => $data) {
                $user_list = $this->user->getQuery()->withRole($data->user->roles[0]->name)->with('jawatans')->get();
                $html .= (string)View::make('form.anak_kapal', compact('kategoris', 'data', 'user_list'));
            }
            return $html;
        }
        return view('form.anak_kapal', compact('kategoris'));
    }

     public function getUserCat(Request $request)
    {
        $users = $this->user->getQuery()->withRole($request->kategori)->with('jawatans')->get();
        return $users;
    }

    public function getSupervisorList()
    {
        return $this->role->all();
    }
}
