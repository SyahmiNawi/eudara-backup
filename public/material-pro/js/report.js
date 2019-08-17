let modal_name = '#';

function reportDateInit() {
    $(modal_name).find('.date-format input').bootstrapMaterialDatePicker({
        format: 'DD-MM-YYYY',
        time: false
    });

    $(modal_name).find('#start_date').bootstrapMaterialDatePicker({weekStart: 0}).on('change', function (e, date) {
        $(modal_name).find('#end_date').bootstrapMaterialDatePicker('setMinDate', date);
    });
}

function reportSelectSwitcher() {
    $(modal_name).find('#report_range').change(function () {
        let self = this;
        $(this).find('option').each(function() {
            if (self.value === this.value) {
                $('#'+this.value).show();
            } else {
                $('#'+this.value).hide();
            }
        });
    })
}

$('#print_this').on('click', function () {
    $(modal_name).modal('show');
});

// selector, url, repository, view
function reportFormUrl(modal, name, view) {

    modal_name = modal;

    let url = $(modal).data('form');

    reportDateInit();
    reportSelectSwitcher();

    $(modal_name).find('#report-form').attr('action', url);
    $(modal_name).find('#report_name').val(name);
    $(modal_name).find('#report_view').val(view);

    $(modal_name).find('#report-form').submit(function (event) {
        event.preventDefault();
        let promise;
        let data = getDataFromInArray(($(this)));
        promise = axios.post(url, data);
        if (promise != null) {
            promise.then(function (response) {
                console.log(response.data)

                notifySuccess(response.data.message);
                finishAjaxFormSpinner();
                window.open(response.data.data, '_blank');
            }).catch(function (reason) {
                finishAjaxFormSpinner();
                notifyError(reason.response.data);
            })
        }
    });
}