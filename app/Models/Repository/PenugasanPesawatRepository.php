<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\PenugasanPesawat;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class PenugasanPesawatRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(PenugasanPesawat $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery()->with(
            'permohonan.penugasan', 
            'permohonan.agensi', 
            'permohonan.negeri', 
            'permohonan.pemohon', 
            'permohonan.lokasi',
            'pesawat.pegawai'
        );

        if ($request->pilot) {
            $query = $query->whereHas('pesawat.pegawai', function ($query) use ($request) {
                $query->where('nama', "LIKE", "%$request->pilot%");
            });
        }

        $query = $query->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }
}
