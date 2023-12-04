<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\AircraftStatus;
use App\Models\Traits\JsGridTrait;
use Illuminate\Support\Facades\Auth;

class AircraftStatusRepository extends BaseRepository
{
    use JsGridTrait;

    public function __construct(AircraftStatus $model)
    {
        parent::__construct($model);
    }

    public function jsGrid($request)
    {
        $query = $this->getQuery();

        if ($request->pesawat_id) {
            $query = $query->where('pesawat_id', $request->pesawat_id);
        }

        if ($request->status != null) {
            $query = $query->where('status', $request->status);
        }

        if ($request->description) {
            $query = $query->where('description', "LIKE", "%$request->description%");
        }

        $query = $query->orderBy('status', 'desc')->orderBy('created_at', 'desc')->paginate($request->pageSize, ['*'], 'page', $request->pageIndex);

        return $this->getData($query);
    }

    public function imageList()
    {
        return [
            [
                'column' => 'url_path',
                'name' => 'status_image',
            ],
            [
                'column' => 'url_path1',
                'name' => 'status_image1',
            ],
            [
                'column' => 'url_path2',
                'name' => 'status_image2',
            ],
            [
                'column' => 'url_path3',
                'name' => 'status_image3',
            ],
            [
                'column' => 'url_path4',
                'name' => 'status_image4',
            ],
            [
                'column' => 'url_path5',
                'name' => 'status_image5',
            ],
            [
                'column' => 'url_path6',
                'name' => 'status_image6',
            ],
            [
                'column' => 'url_path7',
                'name' => 'status_image7',
            ],
            [
                'column' => 'url_path8',
                'name' => 'status_image8',
            ],
            [
                'column' => 'url_path9',
                'name' => 'status_image9',
            ],
            [
                'column' => 'url_path10',
                'name' => 'status_image10',
            ],
            [
                'column' => 'url_path11',
                'name' => 'status_image11',
            ],
        ];
    }
}
