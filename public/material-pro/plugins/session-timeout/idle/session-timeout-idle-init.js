var UIIdleTimeout = function() {
    return {
        init: function() {
            var o;
            $("body").append(""),
                $.idleTimeout("#idle-timeout-dialog", ".modal-content button:last", {
                    idleAfter: 1200,
                    keepAliveURL: '/',
                    timeout: 3e4,
                    pollingInterval: 1200,
                    serverResponseEquals: "OK",
                    onTimeout: function() {
                        logout();
                    },
                    onIdle: function() {
                        $("#idle-timeout-dialog").modal("show"), o = $("#idle-timeout-counter"), $("#idle-timeout-dialog-keepalive").on("click", function() {
                            $("#idle-timeout-dialog").modal("hide")
                        })
                    },
                    onCountdown: function(e) {
                        o.html(e)
                    }
                })
        }
    }
}();
jQuery(document).ready(function() {
    UIIdleTimeout.init()
});