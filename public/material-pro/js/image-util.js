function gcd(a, b) {
    if (b == 0)
        return a;
    return gcd(b , a % b);
}
function ratio(x, y) {
    let c = gcd(x, y);
    return (x/c)+":"+(y/c)
}

function initMagnificPopup(selector) {
    $(selector).magnificPopup({
        delegate: 'a',
        type: 'image',
        closeOnContentClick: false,
        closeBtnInside: false,
        mainClass: 'mfp-with-zoom mfp-img-mobile',
        image: {
            verticalFit: true,
            titleSrc: function(item) {
                return '<a class="image-source-link" href="'+item.el.attr('href')+'" target="_blank">Click to Open</a>';
            }
        },
        gallery: {
            enabled: true
        },
        zoom: {
            enabled: true,
            duration: 300,
            opener: function(element) {
                return element.find('img');
            }
        }
    });
}