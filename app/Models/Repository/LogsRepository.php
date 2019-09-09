<?php


namespace App\Models\Repository;

use Carbon\Carbon;
use App\Models\PermohonanLog;
use Illuminate\Support\Facades\Auth;

class LogsRepository extends BaseRepository
{
    public function __construct(PermohonanLog $model)
    {
        parent::__construct($model);
    }
}
