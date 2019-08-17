
$('.switcher').on('change', function () {
    let switchFor = $(this).data('switch-for');
    let type = null;
    if ($(this).is(':checked')) {
        type = "forward";
    } else {
        type = "backward";
    }

    axios.post("/cms/dashboard/ajax/app/switcher", {
        type: type,
        value: $('#'+switchFor).val(),
        json: $('#'+switchFor).data('json')
    }).then(function (response) {
            $('#'+switchFor).val(response.data)
        }).catch(function (error) {
            notifyError(error.response.data);
    })
});


function getFormData(form){
    console.log(form);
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

function getDataFromInArray(array) {
    return getFormData(serializeAll(array));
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