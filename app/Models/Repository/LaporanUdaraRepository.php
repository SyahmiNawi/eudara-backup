<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\LaporanUdara;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class LaporanUdaraRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(LaporanUdara $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.agensi',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.negeri',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.pemohon',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'mission_brief.tugas_pesawat.pesawat'
        );

        if ($request->nama_pesawat != '') {
            $query = $query->whereHas('mission_brief.tugas_pesawat.pesawat', function ($query) use ($request) {
                $query->where('nama_pesawat', "LIKE", "%$request->nama_pesawat%");
            });
        }

        if ($request->isy_panggilan != '') {
            $query = $query->whereHas('mission_brief.tugas_pesawat.pesawat', function ($query) use ($request) {
                $query->where('isy_panggilan', "LIKE", "%$request->isy_panggilan%");
            });
        }

        if ($request->tarikh_penugasan != '') {
            $query = $query->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function ($query) use ($request) {
                $query->where('tarikh_penugasan', "LIKE", "%$request->tarikh_penugasan%");
            });
        }

        if ($request->masa_penugasan != '') {
            $query = $query->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function ($query) use ($request) {
                $query->where('masa_penugasan', "LIKE", "%$request->masa_penugasan%");
            });
        }

        if ($request->agensi != '') {
            $query = $query->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.agensi', function ($query) use ($request) {
                $query->where('nama', "LIKE", "%$request->agensi%");
            });
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function jsGrid2($request, $id)
    {
        $query = $this->getQuery()->with(
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.agensi',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.negeri',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.pemohon',
            'mission_brief.tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'mission_brief.tugas_pesawat.pesawat'
        );

        $query = $query->whereHas('mission_brief', function ($query) use ($id) {
            $query->where('mission_brief_id', $id);
        })->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
