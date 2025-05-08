<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Pegawai;
use App\Models\Kasualti;
use App\Models\Pengkalan;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use App\Jobs\LaporanEmailJob;
use App\Models\PermohonanLog;
use Illuminate\Support\Carbon;
use App\Jobs\PermohonanEmailJob;
use App\Models\PemohonanPenugasan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PermohonanRequest;
use App\Models\Repository\LogsRepository;
use App\Models\Repository\UserRepository;
use App\Models\Repository\AgensiRepository;
use App\Models\Repository\NegeriRepository;
use App\Models\Repository\PenugasanRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\PenugasanKategoriRepository;

class PermohonanController extends Controller
{
    protected $agensi;
    protected $user;
    protected $logs;
    protected $negeri;
    protected $permohonan;
    protected $penugasan_kategori;
    protected $penugasan;

    public function __construct(
        AgensiRepository $agensi,
        UserRepository $user,
        LogsRepository $logs,
        NegeriRepository $negeri,
        PermohonanRepository $permohonan,
        PenugasanKategoriRepository $penugasan_kategori,
        PenugasanRepository $penugasan
    ) {
        $this->agensi = $agensi;
        $this->user = $user;
        $this->logs = $logs;
        $this->negeri = $negeri;
        $this->permohonan = $permohonan;
        $this->penugasan_kategori = $penugasan_kategori;
        $this->penugasan = $penugasan;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $agensis = $this->agensi->getJsGridCategory();
        if ($request->wantsJson()) {
            return $this->permohonan->jsGrid($request);
        }

        return view('permohonan.v2.index', compact('agensis'));
    }

    public function logs($id)
    {
        $permohonan = $this->permohonan->find($id);
        $logs = $this->logs->getQuery()->where('permohonan_id', $id)->with('user.jawatans')->orderBy('created_at', 'asc')->get();

        return view('laporan.log', compact('permohonan', 'logs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $agensis = $this->agensi->getSelectionField();
        $negeris = $this->negeri->getSelectionField();

        return view('permohonan.v2.form', compact('agensis', 'negeris'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PermohonanRequest $request)
    {
        //checking if penugasan C & D need 3 days to apply
        $penugasan = $this->penugasan->getQuery()->where('id', $request->penugasan[0])->first()->kategori_id;
        if ($penugasan == 3 || $penugasan == 4) {
            $permohonan_date = Carbon::createFromTimeString($request->tarikh_penugasan . ' ' . $request->masa_penugasan);
            $now = Carbon::now();
            if ($now->diffInDays($permohonan_date) < 3) {
                return redirect()->back()->withInput()->withMessage('Penugasan C atau D hanya boleh dilakukan 3 hari sebelum tarikh penerbangan');;
            }
        }

        $user = Auth::user();
        $input = $request->all();
        $input['pemohon_id'] = $user->id;
        $input['tarikh_penugasan'] = Carbon::parse($input['tarikh_penugasan'])->format('Y-m-d');
        $input['tarikh_rujukan'] = $input['tarikh_rujukan'] != null ? Carbon::parse($input['tarikh_penugasan'])->format('Y-m-d') : null;
        $input['masa_penugasan'] = Carbon::parse($input['masa_penugasan'])->format('H:i');

        // return $request->all();

        if ($request->has('file_rujukan') && $request->file('file_rujukan') != null && $request->file('file_rujukan') != '') {
            $filePath = store_file($request->file('file_rujukan'));
            $input['file_rujukan'] = $filePath;
        }

        if ($input['penglibatan_agensi'] == '0') {
            $input['penglibatan_agensi'] = null;
        }

        $permohonan = $this->permohonan->create($input);

        if ($request->jenis_barang) {
            foreach ($request->jenis_barang as $key => $value) {
                Barang::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'jenis' => $request->jenis_barang[$key] ?? '-',
                        'berat' => $request->berat_barang[$key] ?? 0
                    ]
                );
            }
        }

        if ($request->nama_penumpang) {
            foreach ($request->nama_penumpang as $key => $value) {
                Penumpang::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_penumpang[$key],
                        'no_kp' => $request->no_kp_penumpang[$key],
                        'bangsa' => $request->bangsa_penumpang[$key],
                        'jantina' => $request->jantina_penumpang[$key],
                        'berat' => $request->berat_penumpang[$key]  ?? 0,
                    ]
                );
            }
        }

        if ($request->nama_kasualti) {
            foreach ($request->nama_kasualti as $key => $value) {
                Kasualti::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_kasualti[$key],
                        'no_kp' => $request->no_kp_kasualti[$key],
                        'bangsa' => $request->bangsa_kasualti[$key],
                        'jantina' => $request->jantina_kasualti[$key],
                        'keadaan' => $request->keadaan_kasualti[$key],
                        'berat' => $request->berat_kasualti[$key]  ?? 0,
                    ]
                );
            }
        }

        if ($request->tempat_pendaratan) {
            foreach ($request->tempat_pendaratan as $key => $value) {
                Lokasi::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'cardinal_lat' => $request->cardinal_lat[$key],
                        'degree_lat' => $request->degree_lat[$key],
                        'minute_lat' => $request->minute_lat[$key],
                        'second_lat' => $request->second_lat[$key],
                        'cardinal_long' => $request->cardinal_long[$key],
                        'degree_long' => $request->degree_long[$key],
                        'minute_long' => $request->minute_long[$key],
                        'second_long' => $request->second_long[$key],
                        'lokasi' => $request->tempat_pendaratan[$key],
                    ]
                );
            }
        }

        if ($request->nama_pegawai) {
            foreach ($request->nama_pegawai as $key => $value) {
                Pegawai::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_pegawai[$key],
                        'jawatan' => $request->jawatan_pegawai[$key],
                        'no_phone' => $request->phone_pegawai[$key],
                    ]
                );
            }
        }

        if ($request->penugasan) {
            foreach ($request->penugasan as $key => $value) {
                PemohonanPenugasan::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'penugasan_id' => $value,
                    ]
                );
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $permohonan->id,
            'pengguna_id' => $user->id,
            'message' => 'Permohonan dicipta oleh '
        ]);

        $data = [];
        foreach ($user->roles as $key => $value) {
            array_push($data, $value->name);
        }

        if (in_array("pgo", $data)) {
            $timbalan = User::withRole('timbalan')->where('negeri_id', $user->negeri_id)->get();
            $pengarah = User::withRole('pengarah')->where('negeri_id', $user->negeri_id)->get();
            $ppon = User::withRole('ppon')->where('negeri_id', $user->negeri_id)->get();

            foreach ($timbalan as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
            foreach ($pengarah as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
            foreach ($ppon as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
        }

        if (in_array("ppo", $data)) {
            $ketua_ppo = User::withRole('ketua_ppo')->get();
            $pegawai_ppo = User::withRole('pegawai_ppo')->get();
            foreach ($ketua_ppo as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
            foreach ($pegawai_ppo as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
        }

        if ((in_array("pgou", $data)) || (in_array("bahagian_udara", $data))) {
            $pujbpm = User::withRole('pujbpm')->get();
            $ketua_cawangan = User::withRole('ketua_cawangan')->get();
            foreach ($pujbpm as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
            foreach ($ketua_cawangan as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Sokongan</b>.');
            }
        }

        $pgou = User::withRole('pgou')->get();
        $kpgou = User::withRole('ketua_pgou')->get();
        foreach ($pgou as $key => $value) {
            PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar.');
        }
        foreach ($kpgou as $key => $value) {
            PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar.');
        }

        PermohonanEmailJob::dispatch($permohonan, $user, 'Permohonan anda telah dihantar.');

        return redirect()->route('permohonan.index')->withMessage('Permohonan berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $permohonan = $this->permohonan->getQuery()->with(
            'agensi',
            'negeri',
            'penumpang',
            'penugasan',
            'kasualti',
            'barang',
            'lokasi',
            'pegawai',
            'pemohon',
            'penglibatan',
            'penugasan_pesawat.pesawat.brief.laporan_udara',
            'laporan_darat'
        )->where('id', $id)->first();

        //check laporan udara dan khas udara sudah disisi atau belum untuk papar butang selesai
        //____________________________________________________________________________________
        $laporan_udara_array[] = null;
        $laporan_udara = null;
        if (isset($permohonan->penugasan_pesawat)) {
            foreach ($permohonan->penugasan_pesawat->pesawat as $key => $pesawat) {
                if (isset($pesawat->brief) && isset($pesawat->brief->laporan_udara)) {
                    $laporan_udara_array[$key] = true;
                } else {
                    $laporan_udara_array[$key] = false;
                }
            }
        }

        if (in_array(null, $laporan_udara_array)) {
            $laporan_udara = false;
        } else {
            if (in_array(false, $laporan_udara_array)) {
                $laporan_udara = false;
            } else {
                $laporan_udara = true;
            }
        }

        $laporan_khas = null;
        if (isset($permohonan->penugasan_pesawat) && $permohonan->penugasan_pesawat->laporan_darat == 1) {
            if (isset($permohonan->laporan_darat)) {
                $laporan_khas = true;
            } else {
                $laporan_khas = false;
            }
        }

        $show_selesai = false;

        if ($laporan_khas === null) {
            $show_selesai = $laporan_udara;
        } else {
            if ($laporan_udara && $laporan_khas && !$permohonan->status == 8) $show_selesai = true;
            else $show_selesai = false;
        }

        //____________________________________________________________________________________
        $pengkalan = Pengkalan::all();

        $logs = $this->logs->getQuery()->where('permohonan_id', $permohonan->id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

        return view('permohonan.v2.view', compact('permohonan', 'logs', 'pengkalan', 'show_selesai'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $permohonan = $this->permohonan->find($id);

        $agensis = $this->agensi->getSelectionField();
        $negeris = $this->negeri->getSelectionField();
        return view('permohonan.v2.form', compact('agensis', 'negeris', 'permohonan'));
        return $permohonan;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PermohonanRequest $request, $id)
    {
        $input = $request->all();

        if ($request->has('file_rujukan') && $request->file('file_rujukan') != null && $request->file('file_rujukan') != '') {
            $filePath = store_file($request->file('file_rujukan'));
            $input['file_rujukan'] = $filePath;
        }

        if ($input['penglibatan_agensi'] == '0') {
            $input['penglibatan_agensi'] = null;
        }

        $input['tarikh_penugasan'] = Carbon::parse($input['tarikh_penugasan'])->format('Y-m-d');
        $input['tarikh_rujukan'] = $input['tarikh_rujukan'] != null ? Carbon::parse($input['tarikh_penugasan'])->format('Y-m-d') : null;
        $input['masa_penugasan'] = Carbon::parse($input['masa_penugasan'])->format('H:i');

        $permohonan = $this->permohonan->update($id, $input);

        if ($request->jenis_barang) {
            DB::table('barang')->where('permohonan_id', $id)->delete();
            foreach ($request->jenis_barang as $key => $value) {
                Barang::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'jenis' => $request->jenis_barang[$key] ?? '-',
                        'berat' => $request->berat_barang[$key] ?? 0
                    ]
                );
            }
        }

        if ($request->nama_penumpang) {
            DB::table('penumpang')->where('permohonan_id', $id)->delete();
            foreach ($request->nama_penumpang as $key => $value) {
                Penumpang::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_penumpang[$key],
                        'no_kp' => $request->no_kp_penumpang[$key],
                        'bangsa' => $request->bangsa_penumpang[$key],
                        'jantina' => $request->jantina_penumpang[$key],
                        'berat' => $request->berat_penumpang[$key] ?? 0,
                    ]
                );
            }
        }

        if ($request->nama_kasualti) {
            DB::table('kasualti')->where('permohonan_id', $id)->delete();
            foreach ($request->nama_kasualti as $key => $value) {
                Kasualti::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_kasualti[$key],
                        'no_kp' => $request->no_kp_kasualti[$key],
                        'bangsa' => $request->bangsa_kasualti[$key],
                        'jantina' => $request->jantina_kasualti[$key],
                        'keadaan' => $request->keadaan_kasualti[$key],
                        'berat' => $request->berat_kasualti[$key] ?? 0,
                    ]
                );
            }
        }

        if ($request->tempat_pendaratan) {
            DB::table('lokasi')->where('permohonan_id', $id)->delete();
            foreach ($request->tempat_pendaratan as $key => $value) {
                Lokasi::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'cardinal_lat' => $request->cardinal_lat[$key],
                        'degree_lat' => $request->degree_lat[$key],
                        'minute_lat' => $request->minute_lat[$key],
                        'second_lat' => $request->second_lat[$key],
                        'cardinal_long' => $request->cardinal_long[$key],
                        'degree_long' => $request->degree_long[$key],
                        'minute_long' => $request->minute_long[$key],
                        'second_long' => $request->second_long[$key],
                        'lokasi' => $request->tempat_pendaratan[$key],
                    ]
                );
            }
        }

        if ($request->nama_pegawai) {
            DB::table('pegawai')->where('permohonan_id', $id)->delete();
            foreach ($request->nama_pegawai as $key => $value) {
                Pegawai::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'nama' => $request->nama_pegawai[$key],
                        'jawatan' => $request->jawatan_pegawai[$key],
                        'no_phone' => $request->phone_pegawai[$key],
                    ]
                );
            }
        }

        if ($request->penugasan) {
            DB::table('permohonan_penugasan')->where('permohonan_id', $id)->delete();
            foreach ($request->penugasan as $key => $value) {
                PemohonanPenugasan::create(
                    [
                        'permohonan_id' => $permohonan->id,
                        'penugasan_id' => $value,
                    ]
                );
            }
        }

        $pendaftaran = $permohonan->no_permohonan;

        $pgou = User::withRole('pgou')->get();
        // $kpgou = User::withRole('ketua_pgou')->get();
        foreach ($pgou as $key => $value) {
            PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan ' . $pendaftaran . ' telah dipinda/dikemaskini.');
        }
        // foreach ($kpgou as $key => $value) {
        //     PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan '. $pendaftaran .' telah dipinda/dikemaskini.');
        // }

        $user = $this->user->find($permohonan->pemohon_id);

        PermohonanEmailJob::dispatch($permohonan, $user, 'Permohonan ' . $pendaftaran . ' anda telah dipinda/dikemaskini.');

        PermohonanLog::create([
            'permohonan_id' => $permohonan->id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan dikemaskini oleh '
        ]);

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function sokong($id)
    {
        $permohonan = $this->permohonan->update($id, [
            'status' => 1,
            'sokong_pegawai_id' => Auth::user()->id
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan disokong oleh '
        ]);

        $this->sendEmail($permohonan, 'disokong.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan disokong.');
    }

    public function tidak_sokong(Request $request, $id)
    {
        $permohonan = $this->permohonan->update($id, [
            'status' => 5,
            'ulasan' => $request->ulasan_tidaksokong ? 'Permohonan Tidak Sokong: ' . $request->ulasan_tidaksokong : null,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan tidak disokong oleh '
        ]);

        $this->sendEmail($permohonan, 'tidak disokong.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan tidak disokong.');
    }

    public function peraku(Request $request, $id)
    {
        $permohonan = $this->permohonan->update($id, [
            'status' => 2,
            'tindakan_pengkalan' => $request->tindakan_pengkalan ?? null,
            'ulasan' => $request->ulasan ? 'Permohonan Diperaku: ' . $request->ulasan : null,
            'peraku_pegawai_id' => Auth::user()->id
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan diperaku oleh '
        ]);

        $this->sendEmail($permohonan, 'diperaku.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan diperaku.');
    }

    public function tidak_peraku(Request $request, $id)
    {
        $permohonan = $this->permohonan->update($id, [
            'status' => 6,
            'ulasan' => $request->ulasan_tidakperaku ? 'Permohonan Tidak Peraku: ' . $request->ulasan_tidakperaku : null,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan tidak diperaku oleh '
        ]);

        $this->sendEmail($permohonan, 'tidak diperaku.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan tidak diperaku.');
    }

    public function lulus($id)
    {
        $mohon = $this->permohonan->getQuery()->where('id', $id)->with('penugasan')->first();

        if ($mohon->penugasan[0]->kategori_id == 3 || $mohon->penugasan[0]->kategori_id == 4) {
            if ($mohon->status == 2) {
                $permohonan = $this->permohonan->update($id, [
                    'status' => 3,
                    'lulus_pegawai_id' => Auth::user()->id
                ]);

                PermohonanLog::create([
                    'permohonan_id' => $id,
                    'pengguna_id' => Auth::user()->id,
                    'message' => 'Permohonan dilulus oleh '
                ]);

                $this->sendEmail($permohonan, 'dilulus.');

                return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan lulus, semakan TKP (O) diperlukan.');
            } elseif ($mohon->status == 3) {
                $permohonan = $this->permohonan->update($id, [
                    'status' => 4,
                    'lulus_pegawai_id' => Auth::user()->id
                ]);

                PermohonanLog::create([
                    'permohonan_id' => $id,
                    'pengguna_id' => Auth::user()->id,
                    'message' => 'Permohonan dilulus oleh '
                ]);
            }
        } else {
            $permohonan = $this->permohonan->update($id, [
                'status' => 4,
                'lulus_pegawai_id' => Auth::user()->id
            ]);

            PermohonanLog::create([
                'permohonan_id' => $id,
                'pengguna_id' => Auth::user()->id,
                'message' => 'Permohonan dilulus oleh '
            ]);
        }

        $this->sendEmail($permohonan, 'dilulus.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan lulus.');
    }

    public function tidak_lulus(Request $request, $id)
    {
        $permohonan = $this->permohonan->update($id, [
            'status' => 7,
            'ulasan' => $request->ulasan_tidaklulus ? 'Permohonan Tidak Lulus: ' . $request->ulasan_tidaklulus : null,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan tidak dilulus oleh '
        ]);

        $this->sendEmail($permohonan, 'tidak disokong.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan tidak dilulus.');
    }

    public function batal(Request $request, $id)
    {

        $permohonan = $this->permohonan->update($id, [
            'status' => 9,
            'ulasan' => $request->ulasan_batal ? 'Permohonan Dibatal: ' . $request->ulasan_batal : null,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan dibatal oleh '
        ]);

        $this->sendEmail($permohonan, 'dibatalkan.');

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan dibatalkan.');
    }

    public function selesai($id)
    {

        $permohonan = $this->permohonan->update($id, [
            'status' => 8,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Permohonan selesai oleh '
        ]);

        $this->sendEmail($permohonan, 'selesai.');

        //send email untuk Laporan Pasukan Khas Udara udara

        return redirect()->route('permohonan.show', ['id' => $id])->withMessage('Permohonan selesai.');
    }

    public function sendEmail($permohonan, $message)
    {
        $pendaftaran = $permohonan->no_permohonan;



        $pgou = User::withRole('pgou')->get();
        $kpgou = User::withRole('ketua_pgou')->get();
        $tkp = User::withRole('tkp')->get();
        $pbu = User::withRole('pbu')->get();

        //disable status check pgou nanti bila live
        foreach ($pgou as $key => $value) {
            PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan ' . $pendaftaran . ' ' . $message);
        }

        if ($permohonan->status == 1 || $permohonan->status == 4) {
            foreach ($kpgou as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan ' . $pendaftaran . ' ' . $message);
            }
        }

        if ($permohonan->status == 3) {
            foreach ($tkp as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan ' . $pendaftaran . ' ' . $message);
            }
        }

        if ($permohonan->status == 2) {
            foreach ($pbu as $key => $value) {
                PermohonanEmailJob::dispatch($permohonan, $value, 'Permohonan ' . $pendaftaran . ' ' . $message);
            }
        }

        //selesai
        if ($permohonan->status == 8) {
            // $mohon = $this->permohonan->getQuery()->where('id', $permohonan->id)->with('penugasan_pesawat.pesawat.pegawai', 'penugasan_pesawat.pesawat.brief' )->first();

            // foreach ($mohon->penugasan_pesawat->pesawat as $pesawat) {
            //     LaporanEmailJob::dispatch($mohon, $pesawat->pegawai, 'Permohonan '. $pendaftaran .' ' .$message, $pesawat->brief->id, 1);
            // }

            // if($mohon->penugasan_pesawat->laporan_darat == 1)
            // {
            //     $penyelia = User::withRole('penyelia_paskub')->get();

            //     foreach ($penyelia as $key => $value) {
            //         LaporanEmailJob::dispatch($mohon, $value, 'Permohonan '. $pendaftaran .' ' .$message, $mohon->id, 2);
            //     }
            // }
        }

        $user = $this->user->find($permohonan->pemohon_id);

        PermohonanEmailJob::dispatch($permohonan, $user, 'Permohonan ' . $pendaftaran . ' ' . $message);
    }

    function print($id)
    {
        $permohonan = $this->permohonan->getQuery()->with(
            'penumpang',
            'kasualti',
            'pegawai',
            'penyokong',
            'pelulus',
            'peraku',
            'lokasi',
            'barang',
            'agensi',
            'negeri'
        )->where('id', $id)->first();
        return view('permohonan.print2', compact('permohonan'));
    }
}
