<div id="report-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-form="{{ route('report.generate') }}">
    <div class="modal-dialog modal-lg">
        <form id="report-form" action="" class="form-need-loading" method="POST">
            {{ csrf_field() }}
            <input type="hidden" name="report_name" id="report_name"/>
            <input type="hidden" name="report_view" id="report_view"/>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Generate Report</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="row p-t-20">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Report Date Range</label>
                                <select class="form-control serialize-input" name="report_range" title="" id="report_range">
                                    <option value="all">All</option>
                                    <option value="by_month">By Month</option>
                                    <option value="range_date">By Date Range</option>
                                </select>
                            </div>
                        </div>
                        <div id="by_month" style="display: none" class="row col-sm-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Month</label>
                                    <select class="form-control serialize-input" name="report_month" title="" id="report_month">
                                        @foreach(config('month.month') as $key => $month)
                                            <option value="{{$key}}">{{$month}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Year</label>
                                    <select class="form-control serialize-input" name="report_year" title="" id="report_year">
                                        @for($year = date('Y'); $year < date('Y') + 10; $year++)
                                            <option value="{{$year}}">{{$year}}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div id="range_date" style="display: none" class="row col-sm-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <div class="controls date-format">
                                        <input type="text" id="start_date" class="form-control serialize-input" name="start_date" placeholder="Start Date">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <div class="controls date-format">
                                        <input type="text" id="end_date" class="form-control serialize-input" name="end_date" placeholder="End Date">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Report Type</label>
                                <select class="form-control serialize-input" name="report_type" title="" id="report_type">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-dismiss="modal">Close</a>
                    <button type="submit" class="btn btn-success">Generate <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>