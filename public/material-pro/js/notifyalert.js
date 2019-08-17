toastr.options = {
    "closeButton": true,
    "debug": true,
    "newestOnTop": true,
    "progressBar": false,
    "positionClass": "toast-top-right",
    "preventDuplicates": true,
    "onclick": null,
    "showDuration": "300",
    "hideDuration": "1000",
    "timeOut": "5000",
    "extendedTimeOut": "1000",
    "showEasing": "swing",
    "hideEasing": "linear",
    "showMethod": "fadeIn",
    "hideMethod": "fadeOut"
};

function notifyError(message) {
    if (typeof(message)) {
        if (Array.isArray(message.reference) && message.reference.length > 0) {
            message.reference.forEach(function (item) {
                if (item !== null && item !== undefined && item !== '') {
                    toastr["error"](item);
                }
            })
        } else {
            if (message.message !== null && message.message !== undefined && message.message !== '') {
                toastr["error"](message.message);
            } else {
                toastr["error"](message);
            }
        }
    } else {
        if (message !== null && message !== undefined && message !== '') {
            toastr["error"](message);
        }
    }
}

function notifySuccess(message) {
    if (message !== null && message !== undefined && message !== '') {
        toastr["success"](message);
    }
}

function notifyWarning(message) {
    if (message !== null && message !== undefined && message !== '') {
        toastr["warning"](message);
    }
}

function notifyLoading(message, timeout) {
    if (message !== null && message !== undefined && message !== '') {
        toastr.info(message, null, {
           timeOut: timeout
        });
    }
}

function clearToast() {
    toastr.clear();
}
