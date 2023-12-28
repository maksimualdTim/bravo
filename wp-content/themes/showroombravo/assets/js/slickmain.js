$(document).ready(function () {
    $(".sliders").slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,

        prevArrow: '<button type="button" class="btn slider-btn slider-prev"><svg xmlns="http://www.w3.org/2000/svg" width="41" height="41" viewBox="0 0 41 41" fill="none">\n' +
            '  <path d="M41 20.5C41 16.4455 39.7977 12.482 37.5451 9.11081C35.2926 5.7396 32.0909 3.11207 28.345 1.56047C24.5991 0.00887537 20.4773 -0.397093 16.5007 0.393903C12.524 1.1849 8.87129 3.13733 6.00431 6.00431C3.13734 8.87128 1.1849 12.524 0.3939 16.5006C-0.397097 20.4773 0.0088706 24.5991 1.56047 28.345C3.11207 32.0909 5.7396 35.2926 9.11081 37.5451C12.482 39.7977 16.4455 41 20.5 41C25.9351 40.9941 31.146 38.8324 34.9892 34.9892C38.8324 31.146 40.9941 25.9351 41 20.5ZM14.6677 22.9156C14.0272 22.2749 13.6674 21.406 13.6674 20.5C13.6674 19.594 14.0272 18.7251 14.6677 18.0844L22.6508 10.1014L25.0664 12.517L17.0833 20.5L25.1313 28.5497L22.7208 30.9652L14.6677 22.9156Z" fill="white"/>\n' +
            '</svg></button>',
        nextArrow: '<button type="button" class="btn slider-btn slider-next"><svg xmlns="http://www.w3.org/2000/svg" width="41" height="41" viewBox="0 0 41 41" fill="none">\n' +
            '  <g clip-path="url(#clip0_591_223)">\n' +
            '    <path d="M0 20.5C0 24.5545 1.2023 28.518 3.45487 31.8892C5.70744 35.2604 8.9091 37.8879 12.655 39.4395C16.4009 40.9911 20.5227 41.3971 24.4994 40.6061C28.476 39.8151 32.1287 37.8627 34.9957 34.9957C37.8627 32.1287 39.8151 28.476 40.6061 24.4994C41.3971 20.5227 40.9911 16.4009 39.4395 12.655C37.8879 8.9091 35.2604 5.70744 31.8892 3.45487C28.518 1.2023 24.5545 0 20.5 0C15.0649 0.00587851 9.85403 2.16758 6.0108 6.0108C2.16758 9.85403 0.00587851 15.0649 0 20.5ZM26.3323 18.0844C26.9728 18.7251 27.3326 19.594 27.3326 20.5C27.3326 21.406 26.9728 22.2749 26.3323 22.9156L18.3492 30.8986L15.9336 28.483L23.9167 20.5L15.8687 12.4503L18.2792 10.0347L26.3323 18.0844Z" fill="white"/>\n' +
            '  </g>\n' +
            '  <defs>\n' +
            '    <clipPath id="clip0_591_223">\n' +
            '      <rect width="41" height="41" fill="white"/>\n' +
            '    </clipPath>\n' +
            '  </defs>\n' +
            '</svg></button>',
        asNavFor: '.sliders-two',

        responsive: [{
            breakpoint: 1051,
            settings: {
                arrows: false,
                slidesToShow: 1,
                slidesToScroll: 1,
            }
        }]
    })

    $(".sliders-two").slick({
        infinite: true,
        centerMode: true,
        centerPadding: '1px',
        lazyLoad: 'ondemand',
        slidesToShow: 6,
        slidesToScroll: 1,
        asNavFor: '.sliders',
        dots: false,
        arrows: false,
        centerMode: true,
        focusOnSelect: true,
        autoplay: true,
        autoplaySpeed: 2000,
        responsive: [
            {
                breakpoint: 769,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '1px',
                    slidesToShow: 5
                }
            },
            {
                breakpoint: 451,
                settings: {
                    arrows: false,
                    centerMode: true,
                    centerPadding: '1px',
                    slidesToShow: 5
                }
            }
        ]
    })
});