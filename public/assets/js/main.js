/*  ---------------------------------------------------
    Template Name: Manup
    Description: Manup Event HTML Template
    Author: Colorlib
    Author URI: http://colorlib.com
    Version: 1.0
    Created: Colorlib
---------------------------------------------------------  */

'use strict';

(function ($) {

    /*------------------
        Preloader
    --------------------*/
    $(window).on('load', function () {
        $(".loader").fadeOut();
        $("#preloder").delay(200).fadeOut("slow");
    });

    /*------------------
        Background Set
    --------------------*/
    $('.set-bg').each(function () {
        var bg = $(this).data('setbg');
        $(this).css('background-image', 'url(' + bg + ')');
    });

    /*------------------
		Navigation
	--------------------*/
    $(".mobile-menu").slicknav({
        prependTo: '#mobile-menu-wrap',
        allowParentLinks: true
    });

    /*------------------------
		Partner Slider
    ----------------------- */
    $(".partner-logo").owlCarousel({
        items: 6,
        dots: false,
        autoplay: true,
        loop: true,
        smartSpeed: 1200,
        margin: 116,
        responsive: {
            320: {
                items: 2,
            },
            480: {
                items: 3,
            },
            768: {
                items: 4,
            },
            992: {
                items: 5,
            },
            1200: {
                items: 6
            }
        }
    });

    /*------------------------
		Testimonial Slider
    ----------------------- */
    $(".testimonial-slider").owlCarousel({
        items: 2,
        dots: false,
        autoplay: false,
        loop: true,
        smartSpeed: 1200,
        nav: true,
        navText: ["<span class='fa fa-angle-left'></span>", "<span class='fa fa-angle-right'></span>"],
        responsive: {
            320: {
                items: 1,
            },
            768: {
                items: 2
            }
        }
    });

    /*------------------
        Magnific Popup
    --------------------*/
    $('.video-popup').magnificPopup({
        type: 'iframe'
    });

    /*------------------
        Flash messages
    --------------------*/
    $(document).on('click', '.iit-flash-close', function () {
        $(this).closest('.iit-flash').fadeOut(250, function () {
            $(this).remove();
        });
    });

    setTimeout(function () {
        $('.iit-flash-success').fadeOut(400);
    }, 6000);

    /*------------------
        CountDown
    --------------------*/
    var $countdown = $("#countdown");

    if ($countdown.length) {
        // La date cible est fournie par le contrôleur (prochain événement).
        var timerdate = $countdown.data('countdown');

        if (!timerdate) {
            // Repli : premier jour du mois prochain.
            var today = new Date();
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var yyyy = today.getFullYear();

            if (mm == 12) {
                mm = '01';
                yyyy = yyyy + 1;
            } else {
                mm = parseInt(mm) + 1;
                mm = String(mm).padStart(2, '0');
            }

            timerdate = yyyy + '/' + mm + '/' + dd;
        }

        $countdown.countdown(timerdate, function (event) {
            $(this).html(
                event.strftime(
                    "<div class='cd-item'><span>%D</span> <p>Jours</p> </div>" +
                    "<div class='cd-item'><span>%H</span> <p>Heures</p> </div>" +
                    "<div class='cd-item'><span>%M</span> <p>Minutes</p> </div>" +
                    "<div class='cd-item'><span>%S</span> <p>Secondes</p> </div>"
                )
            );
        });
    }

    /*------------------
        Smooth scroll
    --------------------*/
    $('a[href*="#"]:not([href="#"])').on('click', function () {
        if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && location.hostname === this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');

            if (target.length) {
                $('html, body').animate({ scrollTop: target.offset().top - 70 }, 500);
                return false;
            }
        }
    });

})(jQuery);