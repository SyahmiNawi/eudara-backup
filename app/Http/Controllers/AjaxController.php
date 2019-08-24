<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\PenugasanKategoriRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $penugasan_kategori;
    protected $permohonan;

    public function __construct( 
        RoleRepository $role,
        PermohonanRepository $permohonan,
        PenugasanKategoriRepository $penugasan_kategori
    ) 
    {
        $this->role = $role;
        $this->permohonan = $permohonan;
        $this->penugasan_kategori = $penugasan_kategori;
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
}
