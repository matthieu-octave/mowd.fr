/*!
* Start Bootstrap - Agency v6.0.5 (https://startbootstrap.com/theme/agency)
* Copyright 2013-2021 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-agency/blob/master/LICENSE)
*/

/*
https://github.com/peachananr/simple-text-rotator
*/
! function (e) {
	var t = {
		animation: "dissolve",
		separator: ",",
		speed: 2e3
	};
	e.fx.step.textShadowBlur = function (t) {
		e(t.elem).prop("textShadowBlur", t.now).css({
			textShadow: "0 0 " + Math.floor(t.now) + "px black"
		})
	};
	e.fn.textrotator = function (n) {
		var r = e.extend({}, t, n);
		return this.each(function () {
			var t = e(this);
			var n = [];
			e.each(t.text().split(r.separator), function (e, t) {
				n.push(t)
			});
			t.text(n[0]);
			var i = function () {
				switch (r.animation) {
					case "dissolve":
						t.animate({
							textShadowBlur: 20,
							opacity: 0
						}, 500, function () {
							s = e.inArray(t.text(), n);
							if (s + 1 == n.length) s = -1;
							t.text(n[s + 1]).animate({
								textShadowBlur: 0,
								opacity: 1
							}, 500)
						});
						break;
					case "flip":
						if (t.find(".back").length > 0) {
							t.html(t.find(".back").html())
						}
						var i = t.text();
						var s = e.inArray(i, n);
						if (s + 1 == n.length) s = -1;
						t.html("");
						e("<span class='front'>" + i + "</span>").appendTo(t);
						e("<span class='back'>" + n[s + 1] + "</span>").appendTo(t);
						t.wrapInner("<span class='rotating' />").find(".rotating").hide().addClass("flip").show().css({
							"-webkit-transform": " rotateY(-180deg)",
							"-moz-transform": " rotateY(-180deg)",
							"-o-transform": " rotateY(-180deg)",
							transform: " rotateY(-180deg)"
						});
						break;
					case "flipUp":
						if (t.find(".back").length > 0) {
							t.html(t.find(".back").html())
						}
						var i = t.text();
						var s = e.inArray(i, n);
						if (s + 1 == n.length) s = -1;
						t.html("");
						e("<span class='front'>" + i + "</span>").appendTo(t);
						e("<span class='back'>" + n[s + 1] + "</span>").appendTo(t);
						t.wrapInner("<span class='rotating' />").find(".rotating").hide().addClass("flip up").show().css({
							"-webkit-transform": " rotateX(-180deg)",
							"-moz-transform": " rotateX(-180deg)",
							"-o-transform": " rotateX(-180deg)",
							transform: " rotateX(-180deg)"
						});
						break;
					case "flipCube":
						if (t.find(".back").length > 0) {
							t.html(t.find(".back").html())
						}
						var i = t.text();
						var s = e.inArray(i, n);
						if (s + 1 == n.length) s = -1;
						t.html("");
						e("<span class='front'>" + i + "</span>").appendTo(t);
						e("<span class='back'>" + n[s + 1] + "</span>").appendTo(t);
						t.wrapInner("<span class='rotating' />").find(".rotating").hide().addClass("flip cube").show().css({
							"-webkit-transform": " rotateY(180deg)",
							"-moz-transform": " rotateY(180deg)",
							"-o-transform": " rotateY(180deg)",
							transform: " rotateY(180deg)"
						});
						break;
					case "flipCubeUp":
						if (t.find(".back").length > 0) {
							t.html(t.find(".back").html())
						}
						var i = t.text();
						var s = e.inArray(i, n);
						if (s + 1 == n.length) s = -1;
						t.html("");
						e("<span class='front'>" + i + "</span>").appendTo(t);
						e("<span class='back'>" + n[s + 1] + "</span>").appendTo(t);
						t.wrapInner("<span class='rotating' />").find(".rotating").hide().addClass("flip cube up").show().css({
							"-webkit-transform": " rotateX(180deg)",
							"-moz-transform": " rotateX(180deg)",
							"-o-transform": " rotateX(180deg)",
							transform: " rotateX(180deg)"
						});
						break;
					case "spin":
						if (t.find(".rotating").length > 0) {
							t.html(t.find(".rotating").html())
						}
						s = e.inArray(t.text(), n);
						if (s + 1 == n.length) s = -1;
						t.wrapInner("<span class='rotating spin' />").find(".rotating").hide().text(n[s + 1]).show().css({
							"-webkit-transform": " rotate(0) scale(1)",
							"-moz-transform": "rotate(0) scale(1)",
							"-o-transform": "rotate(0) scale(1)",
							transform: "rotate(0) scale(1)"
						});
						break;
					case "fade":
						t.fadeOut(r.speed, function () {
							s = e.inArray(t.text(), n);
							if (s + 1 == n.length) s = -1;
							t.text(n[s + 1]).fadeIn(r.speed)
						});
						break
				}
			};
			setInterval(i, r.speed)
		})
	}
}(window.jQuery);

/***************************************/

(function ($) {
    "use strict"; // Start of use strict

    // Smooth scrolling using anime.js
    $('a.js-scroll-trigger[href*="#"]:not([href="#"])').on('click', function () {
        if (
            location.pathname.replace(/^\//, "") ==
            this.pathname.replace(/^\//, "") &&
            location.hostname == this.hostname
        ) {
            var target = $(this.hash);
            target = target.length ?
                target :
                $("[name=" + this.hash.slice(1) + "]");
            if (target.length) {
                anime({
                    targets: 'html, body',
                    scrollTop: target.offset().top - 72,
                    duration: 1000,
                    easing: 'easeInOutExpo'
                });
                return false;
            }
        }
    });

    // Closes responsive menu when a scroll trigger link is clicked
    $(".js-scroll-trigger").on('click', function () {
        $(".navbar-collapse").collapse("hide");
    });

    // Activate scrollspy to add active class to navbar items on scroll
    $("body").scrollspy({
        target: "#mainNav",
        offset: 74,
    });
})(jQuery); // End of use strict

    // Collapse Navbar
    var navbarCollapse = function () {
        if ($("#mainNav").offset().top > 100) {
            $("#mainNav").addClass("navbar-shrink");
            if ($(window).width() >= 992) {
                $("#logo").attr("src", "img/logo_ext_noir.svg");
            }
        } else {
            $("#mainNav").removeClass("navbar-shrink");
            if ($(window).width() >= 992) {
                $("#logo").attr("src", "img/logo_ext_blanc.svg");
            }
        }
    };
    // Collapse now if page is not at top
    navbarCollapse();
    // Collapse the navbar when page is scrolled
    $(window).on('scroll', navbarCollapse);

	// Back to top button
	$(window).scroll(function() {
		if ($(this).scrollTop() > 100) {
		$('.back-to-top').fadeIn('slow');
		} else {
		$('.back-to-top').fadeOut('slow');
		}
	});

	$('.back-to-top').click(function() {
		$('html, body').animate({
		scrollTop: 0
		}, 1500, 'easeInOutExpo');
		return false;
	});

    $(window).on('load', () => {
        if ($(window).width() <= 992) {
            $("#logo").attr("src", "img/logo_ext_noir.svg");
        }

        $(".rotate").textrotator({
            animation: "dissolve",
            separator: ",",
            speed: 2500 // How many milliseconds until the next word show.
          });
    });


