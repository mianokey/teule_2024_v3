(function (jQuery) {
    "use strict";
    jQuery(document).ready(function () {
        jQuery('[data-toggle="popover"]').popover();
        jQuery('[data-toggle="tooltip"]').tooltip();
        $(window).on("scroll", function () {
            if ($(window).scrollTop() > 0) {
                $(".mm-top-navbar").addClass("fixed");
            } else {
                $(".mm-top-navbar").removeClass("fixed");
            }
        });
        $(window).on("scroll", function () {
            if ($(window).scrollTop() > 0) {
                $(".white-bg-menu").addClass("sticky-menu");
            } else {
                $(".white-bg-menu").removeClass("sticky-menu");
            }
        });
        if (typeof $.fn.magnificPopup !== typeof undefined) {
            jQuery(".popup-gallery").magnificPopup({
                delegate: "a.popup-img",
                type: "image",
                tLoading: "Loading image #%curr%...",
                mainClass: "mfp-img-mobile",
                gallery: {
                    enabled: true,
                    navigateByImgClick: true,
                    preload: [0, 1],
                },
                image: {
                    tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
                    titleSrc: function (item) {
                        return (
                            item.el.attr("title") +
                            "<small>by Marsel Van Oosten</small>"
                        );
                    },
                },
            });
            jQuery(".popup-youtube, .popup-vimeo, .popup-gmaps").magnificPopup({
                disableOn: 700,
                type: "iframe",
                mainClass: "mfp-fade",
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false,
            });
        }
        jQuery(document).on("click", ".mm-waves-effect", function (e) {
            jQuery(".ripple").remove();
            let posX = jQuery(this).offset().left,
                posY = jQuery(this).offset().top,
                buttonWidth = jQuery(this).width(),
                buttonHeight = jQuery(this).height();
            jQuery(this).prepend("<span class='ripple'></span>");
            if (buttonWidth >= buttonHeight) {
                buttonHeight = buttonWidth;
            } else {
                buttonWidth = buttonHeight;
            }
            let x = e.pageX - posX - buttonWidth / 2;
            let y = e.pageY - posY - buttonHeight / 2;
            jQuery(".ripple")
                .css({
                    width: buttonWidth,
                    height: buttonHeight,
                    top: y + "px",
                    left: x + "px",
                })
                .addClass("rippleEffect");
        });
        jQuery(document).on("click", ".side-menu > li > a", function () {
            jQuery(".side-menu > li > a").parent().removeClass("active");
            jQuery(this).parent().addClass("active");
        });
        var parents = jQuery("li.active").parents(".submenu.collapse");
        parents.addClass("show");
        parents.parents("li").addClass("active");
        jQuery('li.active > a[aria-expanded="false"]').attr(
            "aria-expanded",
            "true",
        );
        jQuery(document).on("click", ".full-screen", function () {
            let elem = jQuery(this);
            elem.find("i").addClass("d-none");
            elem.find("i").addClass("d-none");
            if (
                !document.fullscreenElement &&
                !document.mozFullScreenElement &&
                !document.webkitFullscreenElement &&
                !document.msFullscreenElement
            ) {
                elem.find(".min").removeClass("d-none");
                if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                } else if (document.documentElement.mozRequestFullScreen) {
                    document.documentElement.mozRequestFullScreen();
                } else if (document.documentElement.webkitRequestFullscreen) {
                    document.documentElement.webkitRequestFullscreen(
                        Element.ALLOW_KEYBOARD_INPUT,
                    );
                } else if (document.documentElement.msRequestFullscreen) {
                    document.documentElement.msRequestFullscreen(
                        Element.ALLOW_KEYBOARD_INPUT,
                    );
                }
            } else {
                elem.find(".max").removeClass("d-none");
                if (document.cancelFullScreen) {
                    document.cancelFullScreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitCancelFullScreen) {
                    document.webkitCancelFullScreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        });
        jQuery("#load").fadeOut();
        jQuery("#loading").delay().fadeOut("");
        if (window.counterUp !== undefined) {
            const counterUp = window.counterUp["default"];
            const $counters = $(".counter");
            $counters.each(function (ignore, counter) {
                var waypoint = new Waypoint({
                    element: $(this),
                    handler: function () {
                        counterUp(counter, { duration: 1000, delay: 10 });
                        this.destroy();
                    },
                    offset: "bottom-in-view",
                });
            });
        }
        jQuery(".mm-progress-bar > span").each(function () {
            let progressBar = jQuery(this);
            let width = jQuery(this).data("percent");
            progressBar.css({ transition: "width 2s" });
            setTimeout(function () {
                progressBar.appear(function () {
                    progressBar.css("width", width + "%");
                });
            }, 100);
        });
        jQuery(".progress-bar-vertical > span").each(function () {
            let progressBar = jQuery(this);
            let height = jQuery(this).data("percent");
            progressBar.css({ transition: "height 2s" });
            setTimeout(function () {
                progressBar.appear(function () {
                    progressBar.css("height", height + "%");
                });
            }, 100);
        });
        jQuery(document).on("click", ".wrapper-menu", function () {
            jQuery(this).toggleClass("open");
        });
        jQuery(document).on("click", ".wrapper-menu", function () {
            jQuery("body").toggleClass("sidebar-main");
        });
        jQuery(".close-toggle").on("click", function () {
            jQuery(".h-collapse.navbar-collapse").collapse("hide");
        });
        jQuery(document).on("click", "ul.mm-email-sender-list li", function () {
            jQuery(this).next().addClass("show");
        });
        jQuery(document).on("click", ".email-app-details li h4", function () {
            jQuery(".email-app-details").removeClass("show");
        });
        jQuery(document).on(
            "click",
            ".chat-head .chat-user-profile",
            function () {
                jQuery(this).parent().next().toggleClass("show");
            },
        );
        jQuery(document).on("click", ".user-profile .close-popup", function () {
            jQuery(this).parent().parent().removeClass("show");
        });
        jQuery(document).on("click", ".chat-search .chat-profile", function () {
            jQuery(this).parent().next().toggleClass("show");
        });
        jQuery(document).on("click", ".user-profile .close-popup", function () {
            jQuery(this).parent().parent().removeClass("show");
        });
        jQuery(document).on("click", "#chat-start", function () {
            jQuery(".chat-data-left").toggleClass("show");
        });
        jQuery(document).on("click", ".close-btn-res", function () {
            jQuery(".chat-data-left").removeClass("show");
        });
        jQuery(document).on("click", ".chat-ui li", function () {
            jQuery(".chat-data-left").removeClass("show");
        });
        jQuery(document).on("click", ".sidebar-toggle", function () {
            jQuery(".chat-data-left").addClass("show");
        });
        jQuery(document).on("click", ".todo-task-list > li > a", function () {
            jQuery(".todo-task-list li").removeClass("active");
            jQuery(".todo-task-list .sub-task").removeClass("show");
            jQuery(this).parent().toggleClass("active");
            jQuery(this).next().toggleClass("show");
        });
        jQuery(document).on(
            "click",
            ".todo-task-list > li li > a",
            function () {
                jQuery(".todo-task-list li li").removeClass("active");
                jQuery(this).parent().toggleClass("active");
            },
        );
        jQuery(document).on("click", ".user-toggle", function () {
            jQuery(this).parent().addClass("show-data");
        });
        jQuery(document).on("click", ".close-data", function () {
            jQuery(".user-toggle").parent().removeClass("show-data");
        });
        jQuery(document).on("click", function (event) {
            var $trigger = jQuery(".user-toggle");
            if (
                $trigger !== event.target &&
                !$trigger.has(event.target).length
            ) {
                jQuery(".user-toggle").parent().removeClass("show-data");
            }
        });
        jQuery(window).scroll(function () {});
        let Scrollbar = window.Scrollbar;
        if (jQuery(".data-scrollbar").length) {
            Scrollbar.init(document.querySelector(".data-scrollbar"), {
                continuousScrolling: false,
            });
        }
        Array.from(jQuery(".board-scrollbar"), function (item, value) {});
        if ($.fn.DataTable) {
            $(".data-table").DataTable();
        }
        window.addEventListener(
            "load",
            function () {
                var forms = document.getElementsByClassName("needs-validation");
                var validation = Array.prototype.filter.call(
                    forms,
                    function (form) {
                        form.addEventListener(
                            "submit",
                            function (event) {
                                if (form.checkValidity() === false) {
                                    event.preventDefault();
                                    event.stopPropagation();
                                }
                                form.classList.add("was-validated");
                            },
                            false,
                        );
                    },
                );
            },
            false,
        );
        jQuery("#my-table tr th").click(function () {
            jQuery("#my-table tr th").children().removeClass("active");
            jQuery(this).children().addClass("active");
            jQuery("#my-table td").each(function () {
                if (jQuery(this).hasClass("active")) {
                    jQuery(this).removeClass("active");
                }
            });
            var col = jQuery(this).index();
            jQuery(
                "#my-table tr td:nth-child(" + parseInt(col + 1) + ")",
            ).addClass("active");
        });
        if (jQuery(".date-input").hasClass("basicFlatpickr")) {
            jQuery(".basicFlatpickr").flatpickr();
            jQuery("#inputTime").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
            });
            jQuery("#inputDatetime").flatpickr({ enableTime: true });
            jQuery("#inputWeek").flatpickr({ weekNumbers: true });
            jQuery("#inline-date").flatpickr({ inline: true });
            jQuery("#inline-date1").flatpickr({ inline: true });
        }
        jQuery(window)
            .on("resize", function () {
                if (jQuery(this).width() <= 1299) {
                    jQuery("#salon-scrollbar").addClass("data-scrollbar");
                } else {
                    jQuery("#salon-scrollbar").removeClass("data-scrollbar");
                }
            })
            .trigger("resize");
        jQuery(".data-scrollbar").each(function () {
            var attr = $(this).attr("data-scroll");
            if (typeof attr !== typeof undefined && attr !== false) {
                let Scrollbar = window.Scrollbar;
                var a = jQuery(this).data("scroll");
                Scrollbar.init(
                    document.querySelector('div[data-scroll= "' + a + '"]'),
                );
            }
        });
        if (jQuery(".data-tables").length) {
            $(".data-tables").DataTable();
        }
        $(".form_gallery-upload").on("change", function () {
            var length = $(this).get(0).files.length;
            var galleryLabel = $(this).attr("data-name");
            if (length > 1) {
                $(galleryLabel).text(length + " files selected");
            } else {
                $(galleryLabel).text($(this)[0].files[0].name);
            }
        });
        $(document).ready(function () {
            $(".form_video-upload input").change(function () {
                $(".form_video-upload p").text(
                    this.files.length + " file(s) selected",
                );
            });
        });
        jQuery(".qty-btn").on("click", function () {
            var id = jQuery(this).attr("id");
            var val = parseInt(jQuery("#quantity").val());
            if (id == "btn-minus") {
                if (val != 0) {
                    jQuery("#quantity").val(val - 1);
                } else {
                    jQuery("#quantity").val(0);
                }
            } else {
                jQuery("#quantity").val(val + 1);
            }
        });
        if ($.fn.select2 !== undefined) {
            $("#single").select2({
                placeholder: "Select a Option",
                allowClear: true,
            });
            $("#multiple").select2({
                placeholder: "Select a Multiple Option",
                allowClear: true,
            });
            $("#multiple2").select2({
                placeholder: "Select a Multiple Option",
                allowClear: true,
            });
        }
        jQuery(window).on("scroll", function (e) {
            var nav = jQuery("#pricing-pills-tab");
            if (nav.length) {
                var contentNav = nav.offset().top - window.outerHeight;
                if (jQuery(window).scrollTop() >= contentNav) {
                    e.preventDefault();
                    jQuery("#pricing-pills-tab li a").removeClass("active");
                    jQuery(
                        "#pricing-pills-tab li a[aria-selected=true]",
                    ).addClass("active");
                }
            }
        });
    });
    const settings = $.extend(
        { type: "sync", start: "inViewport", dashGap: 10, duration: 100 },
        "body",
    );
    $(".svg-icon").each(function () {
        const iconID = $(this).attr("id");
        if (iconID != undefined) {
            const iconVar = iconID.replace("-", "");
            window["mm" + iconVar] = new Vivus(iconID, settings);
        }
    });
    $(document).on("mouseenter", ".svg-icon", function () {
        let iconID = $(this).attr("id");
        if ($(this).find("svg").length > 0) {
            iconID = $(this).find("svg").attr("id");
        }
        if (!iconID) return false;
        var iconVar = iconID.replace("-", "");
        window["mm" + iconVar].reset().play();
    });
    $(document).on("click", '[data-toggel-extra="side-nav"]', function () {
        const pannel = $(this).attr("data-expand-extra");
        $(pannel).addClass("active");
    });
    $(document).on(
        "click",
        '[data-toggel-extra="side-nav-close"]',
        function () {
            const pannel = $(this).attr("data-expand-extra");
            $(pannel).removeClass("active");
        },
    );
    $(document).on("click", '[data-toggel-extra="right-sidenav"]', function () {
        const target = $(this).data("target");
        $(target).addClass("active");
    });
    $(document).on(
        "click",
        '[data-extra-dismiss="right-sidenav"]',
        function () {
            $(this).closest(".right-sidenav").removeClass("active");
        },
    );
    $(document).on("click", '[data-toggle="end-call"]', function () {
        $(this).closest(".tab-pane").removeClass("active").removeClass("show");
        $($(this).attr("data-target")).tab("show");
        $(".chat-action").find('[data-toggle="tab"]').removeClass("active");
    });
    $(document).on("click", '[data-toggle-extra="tab"]', function () {
        const target = $(this).attr("data-target-extra");
        $('[data-toggle-extra="tab-content"]').removeClass("active");
        $(target).addClass("active");
        $(this).parent().find(".active").removeClass("active");
        $(this).addClass("active");
    });
    $("emoji-picker").on("emoji-click", function (e) {
        $(e.target.dataset.targetInput).val(
            $(e.target.dataset.targetInput).val() + e.detail.unicode,
        );
    });
    $(".dropdown-menu").on("click", function (event) {
        event.stopPropagation();
    });
    var board = $(".draggable-item");
    var selector = [];
    if (board.length > 0) {
        for (var i = 0; i < board.length; i++) {
            selector.push(document.querySelector("#draggable-item-" + i));
            selector.push(document.querySelector("#list-draggable-item-" + i));
        }
    }
    dragula(selector).on("drop", function (el) {
        $(el).addClass(" animate__animated animate__rubberBand");
        setTimeout(function () {
            $(el).removeClass(" animate__animated animate__rubberBand");
        }, 1000);
    });
})(jQuery);
