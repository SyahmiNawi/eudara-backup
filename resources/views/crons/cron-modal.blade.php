<div id="cron-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form novalidate id="user-form" action="" data-form="" class="form-need-loading" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Cron Detail</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="row p-t-20">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Cron Description</label>
                                <div class="controls">
                                    <input type="text" id="description" class="form-control serialize-input" name="description"  title="" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Command Name (* Change this will affect the cron unless you know what youre doing)</label>
                                <div class="controls">
                                    <input type="text" id="command_name" class="form-control serialize-input" name="command_name"  title="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group ">
                                <div class="switch">
                                    <label>
                                        <input id="active" type="checkbox" checked name="active" class="serialize-input"><span class="lever"></span>Enable Cron
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <label>Time Interval</label>
                                <div class="controls">
                                    Execute On : <b id="cron_string"></b>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Hours</label>
                                <div class="controls">
                                    <select class="form-control custom-select cron_hour" id="cron_hour" name="cron_hour" required multiple title="">
                                        <option value="*" class="only_one">Every Hours</option>
                                        <option value="*/2" class="only_one">Every 2 Hours</option>
                                        <option value="*/6" class="only_one">Every 6 Hours</option>
                                        <option value="*/12" class="only_one">Every 12 Hours</option>
                                        @php
                                            for ($index = 0 ; $index < 24 ; $index++){
                                                if ($index == 0)
                                                    $time = "12 AM";
                                                else if ($index < 12)
                                                    $time = $index." AM";
                                                elseif ($index ==  12)
                                                    $time = "12 PM";
                                                else
                                                    $time = ($index-12)." PM";

                                                if (isset($cron) && $cron->cron_array['hour'] == $index)
                                                    echo "<option title='Hours: $index' value='$index' selected>$time</option>";
                                                else
                                                    echo "<option title='Hours: $index' value='$index'>$time</option>";
                                            }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Minutes</label>
                                <div class="controls">
                                    <select class="form-control custom-select cron_minute" id="cron_minute" name="cron_minute" required multiple title="">
                                        <option value="*"  class="only_one">Every Minutes</option>
                                        <option value="*/5" class="only_one">Every 5 Minutes</option>
                                        <option value="*/10" class="only_one">Every 10 Minutes</option>
                                        <option value="*/15" class="only_one">Every 15 Minutes</option>
                                        <option value="*/30" class="only_one">Every 30 Minutes</option>
                                        @php
                                            for ($index = 0 ; $index < 60 ; $index++){
                                                $first = sprintf("%02d", $index);
                                                if (isset($cron) && $cron->cron_array['minute'] == $first)
                                                    echo "<option title='Minutes: $first' value='$index' selected>$first</option>";
                                                else
                                                    echo "<option title='Minutes: $first' value='$index'>$first</option>";
                                            }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Day</label>
                                <div class="controls">
                                    <select class="form-control custom-select cron_day" id="cron_day" name="cron_day" required multiple title="">
                                        <option value="*" class="only_one">Every Days</option>
                                        <option value="*/2" class="only_one">Every 2 Days</option>
                                        <option value="*/5" class="only_one">Every 5 Days</option>
                                        <option value="*/10" class="only_one">Every 10 Days</option>
                                        <option value="*/15" class="only_one">Every Half Month</option>
                                        @php
                                            for ($index = 1 ; $index <= 31 ; $index++){
                                                if (isset($cron) && $cron->cron_array['day'] == $index)
                                                    echo "<option title='Day: $index' value='$index' selected>$index</option>";
                                                else
                                                    echo "<option title='Day: $index' value='$index' >$index</option>";
                                            }
                                        @endphp
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Month</label>
                                <div class="controls">
                                    <select class="form-control custom-select cron_month" id="cron_month" name="cron_month" required multiple title="">
                                        <option value="*"  class="only_one">Every Month</option>
                                        <option value="*/2" class="only_one">Every 2 Month</option>
                                        <option value="*/4" class="only_one">Every 4 Month</option>
                                        <option value="*/6" class="only_one">Every Half Year</option>
                                        @php
                                            for ($index = 1 ; $index <= 12 ; $index++){
                                                if (isset($cron) && $cron->cron_array['month'] == $index)
                                                    echo "<option title='Month: $index' value='$index' selected>$index</option>";
                                                else
                                                    echo "<option title='Month: $index' value='$index' >$index</option>";
                                            }
                                        @endphp

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Weekday</label>
                                <div class="controls">
                                    <select class="form-control custom-select cron_dow" id="cron_dow" name="cron_dow" required multiple title="">
                                        <option value="*" class="only_one">Every Weekdays</option>
                                        <option value="1,2,3,4,5" class="only_one">Monday - Friday</option>
                                        <option value="0,6" class="only_one">Weekends</option>

                                        <option value="1" title="Weekday: Monday">Monday</option>
                                        <option value="2" title="Weekday: Tuesday">Tuesday</option>
                                        <option value="3" title="Weekday: Wednesday">Wednesday</option>
                                        <option value="4" title="Weekday: Thursday">Thursday</option>
                                        <option value="5" title="Weekday: Friday">Friday</option>
                                        <option value="6" title="Weekday: Saturday">Saturday</option>
                                        <option value="0" title="Weekday: Sunday">Sunday</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-dismiss="modal">Close</a>
                    <button type="submit" class="btn btn-success">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>