// ==============================================================
// Our visitor
// ==============================================================


function generateDonut(url) {
    axios.get(url).then(function (response) {
        var append = [];
        for(var key in response.data) {
            if (response.data.hasOwnProperty(key)) {
                append.push([key, response.data[key]]);
            }
        }
        c3.generate({
            bindto: '#visitor',
            data: {
                columns: append,
                type : 'donut'
            },

            donut: {
                label: {
                    show: false
                },
                title: "App Visitors",
                width: 20
            },

            tooltip: {
                format: {
                    value: function (value, ratio, id) {
                        return value+" ("+(ratio*100).toFixed(1)+"%) ";
                    }
                }
            },

            legend: {
                hide: true
            },

            color: {
                pattern: ['#26c6da', '#1e88e5', '#7460ee', '#ffb22b', '#fc4b6c']
            }
        });
        $('.spinner-chart').hide();
    }).catch(function (reason) {
        console.log(reason);
    });
}


var getCountComplaint = function (url) {
    axios.get(url).then(function (response) {
        $('#total-complaint').html(response.data);
        runCounterNumber('.counter-number-complaint');
    });
};

var getApplicationRating = function (url) {
    axios.get(url).then(function (response) {
        $('#total-rating').html(response.data);
    });
};

var getCountFeedback = function (url) {
    axios.get(url).then(function (response) {
        $('#total-feedback').html(response.data);
        runCounterNumber('.counter-number-feedback');
    });
};

var getCountNews = function (url) {
    axios.get(url).then(function (response) {
        $('#total-news').html(response.data);
        runCounterNumber('.counter-number-news');
    });
};



var deviceCount = function (url) {
    axios.get(url).then(function (response) {

        $('.total-devices').html(response.data.reduce(
            function(sum, current){
                return sum + current;
            }, 0
        ));

        $('.device-count').sparkline(response.data, {
            type: 'bar'
            , width: '100%'
            , height: '70'
            , barWidth: '2'
            , resize: true
            , barSpacing: '6'
            , barColor: 'rgba(255, 255, 255, 0.3)'
        });

        $('.device-count-spinner').hide();
    }).catch(function (reason) {
        console.log(reason);
    });
};

var getChart = function (url) {
    $('.chart-spinner').show();

    axios.get(url).then(function (response) {
        
        $('.total-announcement').text(eval(response.data['announcement'].join("+")));
        $('.total-register').text(eval(response.data['register'].join("+")));
        $('.total-chatbot').text(eval(response.data['chatbot'].join("+")));
        $('.total-news').text(eval(response.data['news'].join("+")));

        runCounterNumber('.counter-number-chart');

        var chart = new Chartist.Line('.campaign', {
            labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
            series: [
                response.data['announcement']
                , response.data['register']
                , response.data['chatbot']
                , response.data['news']
            ]}, {
            low: 0,
            high: response.data['max_value'],
            showArea: true,
            fullWidth: true,
            plugins: [
                Chartist.plugins.tooltip()
            ],
        });

            // Offset x1 a tiny amount so that the straight stroke gets a bounding box
            // Straight lines don't get a bounding box 
            // Last remark on -> http://www.w3.org/TR/SVG11/coords.html#ObjectBoundingBox
            chart.on('draw', function(ctx) {  
              if(ctx.type === 'area') {    
                ctx.element.attr({
                  x1: ctx.x1 + 0.001
                });
            }
        });

        // Create the gradient definition on created event (always after chart re-render)
        chart.on('created', function(ctx) {
            var defs = ctx.svg.elem('defs');
            defs.elem('linearGradient', {
                id: 'gradient',
                x1: 0,
                y1: 1,
                x2: 0,
                y2: 0
            }).elem('stop', {
                offset: 0,
                'stop-color': 'rgba(255, 255, 255, 1)'
            }).parent().elem('stop', {
                offset: 1,
                'stop-color': 'rgba(38, 198, 218, 1)'
            });
        });
        
        runAnimation([chart]);
        $('.chart-spinner').hide();
    });
};
   // ============================================================== 
    // Line Chart
    // ============================================================== 
    
    