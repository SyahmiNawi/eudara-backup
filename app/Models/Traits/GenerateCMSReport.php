<?php
/**
 * Created by PhpStorm.
 * User: hafiq
 * Date: 24/03/2018
 * Time: 12:31 AM
 */

namespace App\Models\Traits;

use Mpdf\Mpdf;
use Carbon\Carbon;
use Mpdf\MpdfException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Rap2hpoutre\FastExcel\Facades\FastExcel;

trait GenerateCMSReport
{
    /**
     * @param Builder $builder
     * @param array $fields
     * @param bool $first
     * @return Builder|Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection|null|object
     */
    public function specifyQueryReport(Builder $builder, $fields = [])
    {
        if (count($fields)) {
            foreach ($fields as $key => $field) {
                if ($key == 'between') {
                    $column = isset($field['field']) ? $field['field'] : 'created_at';
                    $field['start'] = Carbon::createFromFormat('d-m-Y', $field['start'])->toDateString()." 00:00:00";
                    $field['end'] = Carbon::createFromFormat('d-m-Y', $field['end'])->toDateString()." 23:59:59";

                    $builder = $builder->whereBetween($column, [$field['start'], $field['end']]);
                } else {
                    $builder = $builder->where($key, $field);
                }
            }
        }

        return $builder;
    }

    public function createMPdf($views, $filename)
    {
        try {

            $pdf = new Mpdf(['tempDir' => base_path('/storage/temp/'), 'format' => 'A4-L', 'orientation' => 'L']);
            $pdf->writeHtml($views);
            $filename = "$filename-".date('dmYhis').".pdf";
            $report_path = get_full_storage_path($filename, 'report');
            $pdf->output($report_path, 'F');
            return Storage::disk('report')->url($filename);
        } catch (MpdfException $e) {
            return false;
        }
    }

    public function createExcel($result, $filename)
    {
        try {
            $filename = "$filename-".date('dmYhis').".xlsx";
            $report_path = get_full_storage_path($filename, 'report');
            (FastExcel::data($result)->export($report_path));
            return Storage::disk('report')->url($filename);
        } catch (MpdfException $e) {
            return false;
        }
    }
}
