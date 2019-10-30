<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\Brief;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class BriefRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(Brief $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan', 
            'tugas_pesawat.penugasan_pesawat.permohonan.agensi', 
            'tugas_pesawat.penugasan_pesawat.permohonan.negeri', 
            'tugas_pesawat.penugasan_pesawat.permohonan.pemohon', 
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi', 
            'tugas_pesawat.pesawat'
        )->where('new', 1);

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function jsGrid2($request, $id)
    {
        $query = $this->getQuery()->with(
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan', 
            'tugas_pesawat.penugasan_pesawat.permohonan.agensi', 
            'tugas_pesawat.penugasan_pesawat.permohonan.negeri', 
            'tugas_pesawat.penugasan_pesawat.permohonan.pemohon', 
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi', 
            'tugas_pesawat.pesawat'
        )->where('new', 1);

        $query = $query->whereHas('tugas_pesawat', function ($query) use ($id) {
            $query->where('penugasan_pesawat_id', $id);
        })->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
