let modal_name = '.';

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

    $(modal_name).find('#report_range').on('change', function () {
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

function getDataFromInArray(array) {
    return getFormData(serializeAll(array));
}

function getFormData(form){
    let indexed_array = {};
    $.map(form, function(n, i) {
        let name = n['name'].replace('[]', '');

        if (typeof indexed_array[name] != 'undefined') {
            let same = indexed_array[name];
            if (same instanceof Array) {
                indexed_array[name].push(n['value']);
            } else {
                indexed_array[name] = [same, n['value']];
            }
        } else {
            indexed_array[name] = n['value'];
        }
    });
    return indexed_array;
}

function serializeAll(elem) {
    var values = elem.serializeArray();
    $.map(elem.find('.serialize-input[type=checkbox]'), function (n, i) {
        var objIndex = values.findIndex(function (obj) {
            return obj.name === $(n).attr('id');
        });
        if (objIndex === -1) {
            values.push({'name': $(n).attr('id'), 'value': false});
        } else {
            if (values[objIndex].value !== null || values[objIndex].value !== undefined) {
                values[objIndex].value = $(n).is(':checked');
            }
        }
    });
    $.map(elem.find('.serialize-input[type=radio]'), function (n, i) {
        var objIndex = values.findIndex(function (obj) {
            return obj.name === $(n).attr('id');
        });
        if (objIndex === -1) {
            values.push({'name': $(n).attr('id'), 'value': false});
        } else {
            if (values[objIndex].value !== null || values[objIndex].value !== undefined) {
                values[objIndex].value = $(n).is(':checked');
            }
        }
    });
    return values;
}

// selector, url, repository, view
function reportFormUrl(modal, repository, view) {

    modal_name = modal;

    let url = $(modal).data('form');
    reportDateInit();

    reportSelectSwitcher();

    $(modal_name).find('#report-form').attr('action', url);
    $(modal_name).find('#repository').val(repository);
    $(modal_name).find('#report_view').val(view);

    console.log($(modal_name).find('#report-form').length);


    $(modal_name).find('#report-form').on('submit', function (event) {
        console.log('submit');

        event.preventDefault();
        let promise;

        let data = getDataFromInArray(($(this)));

        promise = axios.post(url, data);
        // console.log(promise);
        // console.log(url);
        // console.log(data);

        if (promise != null) {
            promise.then(function (response) {
                console.log('ssss')
                console.log(response.data)

                notifySuccess(response.data.message);
                finishAjaxFormSpinner();
                window.open(response.data.data, '_blank');
                console.log('triggered');

            }).catch(function (reason) {
                finishAjaxFormSpinner();
                notifyError(reason.response.data);
            })
        }
    });
}
