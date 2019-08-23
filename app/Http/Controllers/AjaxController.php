<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\PenugasanKategoriRepository;

class AjaxController extends Controller
{
    protected $role;
    protected $penugasan_kategori;

    public function __construct( 
        RoleRepository $role,
        PenugasanKategoriRepository $penugasan_kategori
    ) 
    {
        $this->role = $role;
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

    public function addPenumpang()
    {
        return view('form.penumpang');
    }

    public function addKasualti()
    {
        return view('form.kasualti');
    }

    public function addBarang()
    {
        return view('form.barang');
    }

    public function addLokasi()
    {
        return view('form.lokasi');
    }

    public function addPegawai()
    {
        return view('form.pegawai');
    }

    public function addPenugasan()
    {
        $penugasans = $this->penugasan_kategori->with('penugasan')->get();
        return view('form.penugasan', compact('penugasans'));
    }
}
