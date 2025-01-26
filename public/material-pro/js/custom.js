
$('.form-need-loading').submit(function (e) {
    startAjaxFormSpinner();
});

function runCounterNumber(className) {
    executeCounter(className, 4000);
}

function executeCounter(className, time) {
    let name = $('.counter-number');
    if (className != null) {
        name = $(className);
    }

    name.each(function () {
        $(this).prop('Counter', 0).animate({
            Counter: $(this).text()
        }, {
            duration: time,
            easing: 'swing',
            step: function (now) {
                $(this).text(Math.ceil(now));
            }
        });
    });
}

function startAjaxFormSpinner() {
    $('.form-need-loading').find('button[type=submit]').addClass('disabled').attr('disabled', true);
    $('.form-need-loading').find('button[type=submit] .fa-spinner').show();
}

function finishAjaxFormSpinner() {
    $('.form-need-loading').find('button[type=submit]').removeClass('disabled').attr('disabled', false);
    $('.form-need-loading').find('button[type=submit] .fa-spinner').hide();
}

function get(name) {
    return localStorage.getItem(name)
}

function jumpTo(url) {
    window.location.href = url;
}

function jumpToTimeOut(url) {
    setTimeout(function () {
        jumpTo(url);
    }, 2000);
}

function syntaxHighlight(json) {
    if (typeof json != 'string') {
        json = JSON.stringify(json, undefined, 2);
    }
    json = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function (match) {
        var cls = 'number';
        if (/^"/.test(match)) {
            if (/:$/.test(match)) {
                cls = 'key';
            } else {
                cls = 'string';
            }
        } else if (/true|false/.test(match)) {
            cls = 'boolean';
        } else if (/null/.test(match)) {
            cls = 'null';
        }
        return '<span class="' + cls + '">' + match + '</span>';
    });
}

function setDeleteTextInModal(text) {
    $('#destroy-modal')
        .find('#body-text')
        .html(text);
}

$('.btn-logout').on('click', function (e) {
    console.log('logout');

    e.preventDefault();
    logout();
});

function logout() {
    axios.post($('body').data('logout'))
        .then(function (response) {
            console.log(response);
            window.location = $('body').data('login')
    })
        .catch(function (error) {
            console.log(error);
    });

    //convert above code to ajax call
    // $.ajaxSetup({
    //     headers: {
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //     }
    // });

    // $.ajax({
    //     url: $('body').data('logout'),
    //     type: 'POST',
    //     success: function (response) {
    //         console.log(response);
    //         // refresh the page
    //     },
    //     error: function (xhr, status, error) {
    //         console.error("Error:", error);
    //     }
    // });
}

$('#sidebar_back_button').on('click', function() {
    var base = window.location.origin;

    var currentURL = window.location.host;
    previousURL = window.frames.top.document.referrer

    var pathArray = previousURL.split( '/' );
    var host = pathArray[2];
    if (currentURL.includes(host)) {
        history.back();
    } else {
        window.location.href = base + '/dashboard';
    }
});
