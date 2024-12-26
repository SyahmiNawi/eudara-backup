<div class="modal fade reportModal" id="reportModal" tabindex="-1" aria-labelledby="reportModal" data-bs-keyboard="false"
    aria-hidden="true">
    <!-- Scrollable modal -->
    <div class="modal-dialog modal-dialog-centered" id="report-modal" data-form="{{ route('report.generate') }}">
        <form id="report-form" action="" class="form-need-loading" method="POST" >
            {{ csrf_field() }}
            <input type="hidden" name="repository" id="repository" />
            <input type="hidden" name="report_view" id="report_view" />
            <div class="modal-content" style="min-width: 500px">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel2">Generate Report by Created At
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label for="report_range" class="form-label">Report Date Range</label>
                            <select class="form-select" name="report_range" title="" id="report_range">
                                <option value="all">All</option>
                                <option value="range_date">By Date Range</option>
                            </select>
                        </div>
                        <br/>
                        <div id="range_date" style="display: none" class="row col-sm-12 tw-mt-3">
                            <div class="col-md-6">
                                <div class="form-group
                                    ">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="text" id="start_date" class="form-control serialize-input"
                                        name="start_date" placeholder="Start Date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group
                                    ">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="text" id="end_date" class="form-control serialize-input" name="end_date"
                                        placeholder="End Date">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="report_type" class="form-label">Report Type</label>
                            <select class="form-select" name="report_type" title="" id="report_type">
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>
            </div>
        </form>

    </div>
</div>

