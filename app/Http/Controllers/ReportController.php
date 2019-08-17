<?php

namespace App\Http\Controllers;

use App\Traits\GenerateCMSReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use GenerateCMSReport;

    protected $userlog;

    public function __construct( RateRepository $rateRepository ) {
        $this->userlog = $rateRepository;
    }

    public function generateReport(Request $request)
    {
        $result = null;
        switch ($request->report_range) {
            case 'all':
                $result = $this->specifyQueryReport($this->{$request->report_name}->getQuery());
                break;
            case 'by_month':
                $month = $request->report_month;
                $year = $request->report_year;
                $result = $this->specifyQueryReport($this->{$request->report_name}->getQuery(), [ 'dmy' => [
                        'month' => [
                            'value' => $month,
                            'field' => 'updated_at'
                        ],
                        'year' => [
                            'value' => $year,
                            'field' => 'updated_at'
                        ]
                    ]
                ]);
                break;
            case 'range_date':
                $result = $this->specifyQueryReport($this->{$request->report_name}->getQuery(), [ 'between' => [
                        'start' => $request->start_date,
                        'end' => $request->end_date,
                        'field' => 'created_at'
                    ]
                ]);
                break;
            default:
                return response()->error(__('cms.report_failed'));
        }

        if ($result) {
            if ($request->report_type == 'pdf') {
                return response()->success(
                    'Report Generated',
                    $this->createMPdf(view($request->report_view, compact('result')), $request->report_name)
                );
            } elseif ($request->report_type == 'excel') {
                return response()->success(
                    'Report Generated',
                    $this->createExcel($this->{$request->report_name}, $result, $request->report_name, $request->report_view)
                );
            }
        }

        return response()->error(__('cms.report_invalid'));
    }
}
