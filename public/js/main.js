var CRUMINA = {};
(function(variable_0) {
    "use strict";
    var variable_1 = variable_0(window),
        variable_2 = variable_0(document),
        variable_3 = variable_0("body"),
        variable_4 = {},
        variable_5 = variable_0("#site-header"),
        variable_6 = variable_0("#site-footer"),
        variable_7 = variable_0(".counter"),
        variable_8 = variable_0(".countdown-timer"),
        variable_9 = variable_0(".skills-item"),
        variable_10 = variable_0("#primary-menu"),
        variable_11 = variable_0("#hellopreloader");
    var variable_12 = variable_0(".cd-overlay-nav"),
        variable_13 = variable_0(".cd-overlay-content"),
        variable_140 = variable_0(".cd-primary-nav"),
        variable_141 = variable_0(".cd-nav-trigger");
    CRUMINA["toggleNav"] = function() {
        if (!variable_141["hasClass"]("close-nav")) {
            variable_141["addClass"]("close-nav");
            variable_12["children"]("span")["velocity"]({
                translateZ: 0,
                scaleX: 1,
                scaleY: 1
            }, 500, "easeInCubic", function() {
                variable_140["addClass"]("fade-in")
            })
        } else {
            variable_141["removeClass"]("close-nav");
            variable_13["children"]("span")["velocity"]({
                translateZ: 0,
                scaleX: 1,
                scaleY: 1
            }, 500, "easeInCubic", function() {
                variable_140["removeClass"]("fade-in");
                variable_12["children"]("span")["velocity"]({
                    translateZ: 0,
                    scaleX: 0,
                    scaleY: 0
                }, 0);
                variable_13["addClass"]("is-hidden")["one"]("webkitTransitionEnd otransitionend oTransitionEnd msTransitionEnd transitionend", function() {
                    variable_13["children"]("span")["velocity"]({
                        translateZ: 0,
                        scaleX: 0,
                        scaleY: 0
                    }, 0, function() {
                        variable_13["removeClass"]("is-hidden")
                    })
                });
                if (variable_0("html")["hasClass"]("no-csstransitions")) {
                    variable_13["children"]("span")["velocity"]({
                        translateZ: 0,
                        scaleX: 0,
                        scaleY: 0
                    }, 0, function() {
                        variable_13["removeClass"]("is-hidden")
                    })
                }
            })
        }
    };
    CRUMINA["layerInit"] = function() {
        var variable_142 = (Math["sqrt"](Math["pow"](variable_0(window)["height"](), 2) + Math["pow"](variable_0(window)["width"](), 2)) * 2);
        variable_12["children"]("span")["velocity"]({
            scaleX: 0,
            scaleY: 0,
            translateZ: 0
        }, 50)["velocity"]({
            height: variable_142 + "px",
            width: variable_142 + "px",
            top: -(variable_142 / 2) + "px",
            left: -(variable_142 / 2) + "px"
        }, 0);
        variable_13["children"]("span")["velocity"]({
            scaleX: 0,
            scaleY: 0,
            translateZ: 0
        }, 50)["velocity"]({
            height: variable_142 + "px",
            width: variable_142 + "px",
            top: -(variable_142 / 2) + "px",
            left: -(variable_142 / 2) + "px"
        }, 0)
    };
    CRUMINA["fixedHeader"] = function() {
        variable_5["headroom"]({
            "\x6F\x66\x66\x73\x65\x74": 210,
            "\x74\x6F\x6C\x65\x72\x61\x6E\x63\x65": 5,
            "\x63\x6C\x61\x73\x73\x65\x73": {
                "\x69\x6E\x69\x74\x69\x61\x6C": "animated",
                "\x70\x69\x6E\x6E\x65\x64": "slideDown",
                "\x75\x6E\x70\x69\x6E\x6E\x65\x64": "slideUp"
            }
        })
    };
    CRUMINA["parallaxFooter"] = function() {
        if (variable_6["length"] && variable_6["hasClass"]("js-fixed-footer")) {
            variable_6["before"]("<div class=\"block-footer-height\"></div>");
            variable_0(".block-footer-height")["matchHeight"]({
                target: variable_6
            })
        }
    };
    CRUMINA["preloader"] = function() {
        variable_1["scrollTop"](0);
        setTimeout(function() {
            variable_11["fadeOut"](800)
        }, 500);
        return false
    };
    CRUMINA["smoothScroll"] = function() {
        if (typeof SmoothScroll === "function") {
            var variable_143 = new SmoothScroll("a[href*=\"#\"]", {
                ignore: "[data-toggle]",
                header: "#site-header",
                offset: 60
            })
        }
    };
    CRUMINA["counters"] = function() {
        if (variable_7["length"]) {
            variable_7["each"](function() {
                jQuery(this)["waypoint"](function() {
                    variable_0(this["element"])["find"]("span")["countTo"]();
                    this["destroy"]()
                }, {
                    offset: "95%"
                })
            })
        }
    };
    CRUMINA["countdown"] = function() {
        if (variable_8["length"]) {
            variable_8["each"](function() {
                var variable_144 = variable_0(this);
                var variable_145 = variable_144["data"]("countdown");
                variable_144["countdown"](variable_145)["on"]("update.countdown", function(variable_146) {
                    variable_144["html"](variable_146["strftime"]("" + "<div class=\"column\"><div class=\"text\">DAY%!d</div><div class=\"timer\">%D</div></div><div class=\"timer\">:</div>" + "<div class=\"column\"><div class=\"text\">HRS</div><div class=\"timer\">%H</div></div><div class=\"timer\">:</div>" + "<div class=\"column\"><div class=\"text\">MIN</div><div class=\"timer\">%M</div></div><div class=\"timer\">:</div>" + "<div class=\"column\"><div class=\"text\">SEC</div><div class=\"timer\">%S</div></div>"))
                })
            })
        }
    };
    CRUMINA["progresBars"] = function() {
        if (variable_9["length"]) {
            variable_9["each"](function() {
                jQuery(this)["waypoint"](function() {
                    variable_0(this["element"])["find"](".count-animate")["countTo"]();
                    variable_0(this["element"])["find"](".skills-item-meter-active")["fadeTo"](300, 1)["addClass"]("skills-animate");
                    this["destroy"]()
                }, {
                    offset: "90%"
                })
            })
        }
    };
    CRUMINA["toggleSearch"] = function() {
        setTimeout(function() {
            variable_0(".search-popup")["toggleClass"]("open")
        }, 300);
        variable_0(".search-full-screen input")["focus"]()
    };
    CRUMINA["mediaPopups"] = function() {
        variable_0(".js-popup-iframe")["magnificPopup"]({
            disableOn: 700,
            type: "iframe",
            mainClass: "mfp-fade",
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });
        variable_0(".js-zoom-image, .link-image")["magnificPopup"]({
            type: "image",
            removalDelay: 500,
            callbacks: {
                beforeOpen: function() {
                    this["st"]["image"]["markup"] = this["st"]["image"]["markup"]["replace"]("mfp-figure", "mfp-figure mfp-with-anim");
                    this["st"]["mainClass"] = "mfp-zoom-in"
                }
            },
            closeOnContentClick: true,
            midClick: true
        })
    };
    CRUMINA["equalHeight"] = function() {
        variable_0(".js-equal-child")["find"](".theme-module")["matchHeight"]({
            property: "min-height"
        })
    };
    CRUMINA["IsotopeSort"] = function() {
        var variable_147 = variable_0(".sorting-container");
        variable_147["each"](function() {
            var variable_148 = variable_0(this);
            var variable_149 = (variable_148["data"]("layout")["length"]) ? variable_148["data"]("layout") : "masonry";
            variable_148["isotope"]({
                itemSelector: ".sorting-item",
                layoutMode: variable_149,
                percentPosition: true
            });
            variable_148["imagesLoaded"]()["progress"](function() {
                variable_148["isotope"]("layout")
            });
            var variable_14a = variable_148["siblings"](".sorting-menu")["find"]("li");
            variable_14a["on"]("click", function() {
                if (variable_0(this)["hasClass"]("active")) {
                    return false
                };
                variable_0(this)["parent"]()["find"](".active")["removeClass"]("active");
                variable_0(this)["addClass"]("active");
                var variable_14b = variable_0(this)["data"]("filter");
                if (typeof variable_14b != "undefined") {
                    variable_148["isotope"]({
                        filter: variable_14b
                    });
                    return false
                }
            })
        })
    };
    CRUMINA["initSwiper"] = function() {
        var variable_14c = 0;
        variable_0(".swiper-container")["each"](function() {
            var variable_14d = variable_0(this);
            var variable_14e = "swiper-unique-id-" + variable_14c;
            var variable_14f = false;
            variable_14d["addClass"]("swiper-" + variable_14e + " initialized")["attr"]("id", variable_14e);
            variable_14d["closest"](".crumina-module")["find"](".swiper-pagination")["addClass"]("pagination-" + variable_14e);
            var variable_00 = (variable_14d["data"]("effect")) ? variable_14d["data"]("effect") : "slide",
                variable_01 = (variable_14d["data"]("crossfade")) ? variable_14d["data"]("crossfade") : true,
                variable_02 = (variable_14d["data"]("loop") == false) ? variable_14d["data"]("loop") : true,
                variable_03 = (variable_14d["data"]("show-items")) ? variable_14d["data"]("show-items") : 1,
                variable_04 = (variable_14d["data"]("scroll-items")) ? variable_14d["data"]("scroll-items") : 1,
                variable_05 = (variable_14d["data"]("direction")) ? variable_14d["data"]("direction") : "horizontal",
                variable_06 = (variable_14d["data"]("mouse-scroll")) ? variable_14d["data"]("mouse-scroll") : false,
                variable_07 = (variable_14d["data"]("autoplay")) ? parseInt(variable_14d["data"]("autoplay"), 10) : 0,
                variable_08 = (variable_14d["hasClass"]("auto-height")) ? true : false,
                variable_09 = (variable_14d["data"]("nospace")) ? variable_14d["data"]("nospace") : false,
                variable_0a = (variable_14d["data"]("centered-slider")) ? variable_14d["data"]("centered-slider") : false,
                variable_0b = (variable_14d["data"]("stretch")) ? variable_14d["data"]("stretch") : 0,
                variable_0c = (variable_14d["data"]("depth")) ? variable_14d["data"]("depth") : 0,
                variable_0d = (variable_03 > 1 && true != variable_09) ? 20 : 0;
            if (variable_03 > 1) {
                variable_14f = {
                    480: {
                        slidesPerView: 1,
                        slidesPerGroup: 1
                    },
                    768: {
                        slidesPerView: 2,
                        slidesPerGroup: 2
                    }
                }
            };
            variable_4["swiper-" + variable_14e] = new Swiper(".swiper-" + variable_14e, {
                pagination: ".pagination-" + variable_14e,
                paginationClickable: true,
                direction: variable_05,
                mousewheelControl: variable_06,
                mousewheelReleaseOnEdges: variable_06,
                slidesPerView: variable_03,
                slidesPerGroup: variable_04,
                spaceBetween: variable_0d,
                keyboardControl: true,
                setWrapperSize: true,
                preloadImages: true,
                updateOnImagesReady: true,
                centeredSlides: variable_0a,
                autoplay: variable_07,
                autoHeight: variable_08,
                loop: variable_02,
                breakpoints: variable_14f,
                effect: variable_00,
                fade: {
                    crossFade: variable_01
                },
                parallax: true,
                onImagesReady: function(variable_0e) {},
                coverflow: {
                    stretch: variable_0b,
                    rotate: 0,
                    depth: variable_0c,
                    modifier: 2,
                    slideShadows: false
                },
                onSlideChangeStart: function(variable_0e) {
                    if (variable_14d["closest"](".crumina-module")["find"](".slider-slides")["length"]) {
                        variable_14d["closest"](".crumina-module")["find"](".slider-slides .slide-active")["removeClass"]("slide-active");
                        var variable_0f = variable_0e["slides"]["eq"](variable_0e["activeIndex"])["attr"]("data-swiper-slide-index");
                        variable_14d["closest"](".crumina-module")["find"](".slider-slides .slides-item")["eq"](variable_0f)["addClass"]("slide-active")
                    }
                }
            });
            variable_14c++
        });
        variable_0(".btn-prev")["on"]("click", function() {
            var variable_10 = variable_0(this)["closest"](".crumina-module-slider")["find"](".swiper-container")["attr"]("id");
            variable_4["swiper-" + variable_10]["slidePrev"]()
        });
        variable_0(".btn-next")["on"]("click", function() {
            var variable_10 = variable_0(this)["closest"](".crumina-module-slider")["find"](".swiper-container")["attr"]("id");
            variable_4["swiper-" + variable_10]["slideNext"]()
        });
        variable_0(".slider-slides .slides-item")["on"]("click", function(variable_11) {
            variable_11["preventDefault"]();
            var variable_10 = variable_0(this)["closest"](".crumina-module-slider")["find"](".swiper-container")["attr"]("id");
            if (variable_0(this)["hasClass"]("slide-active")) {
                return false
            };
            var variable_12 = variable_0(this)["parent"]()["find"](".slides-item")["index"](this);
            variable_4["swiper-" + variable_10]["slideTo"](variable_12 + 1);
            variable_0(this)["parent"]()["find"](".slide-active")["removeClass"]("slide-active");
            variable_0(this)["addClass"]("slide-active");
            return false
        })
    };
    CRUMINA["burgerAnimation"] = function() {
        var variable_13 = 80,
            variable_14 = 320,
            variable_15 = 80,
            variable_16 = 320;

        function variable_17(variable_18) {
            variable_18["draw"]("80% - 240", "80%", 0.3, {
                delay: 0.1,
                callback: function() {
                    variable_19(variable_18)
                }
            })
        }

        function variable_19(variable_18) {
            variable_18["draw"]("100% - 545", "100% - 305", 0.6, {
                easing: ease["ease"]("elastic-out", 1, 0.3)
            })
        }

        function variable_1a(variable_18) {
            variable_18["draw"](variable_15 - 60, variable_16 + 60, 0.1, {
                callback: function() {
                    variable_1b(variable_18)
                }
            })
        }

        function variable_1b(variable_18) {
            variable_18["draw"](variable_15 + 120, variable_16 - 120, 0.3, {
                easing: ease["ease"]("bounce-out", 1, 0.3)
            })
        }

        function variable_1c(variable_18) {
            variable_18["draw"]("90% - 240", "90%", 0.1, {
                easing: ease["ease"]("elastic-in", 1, 0.3),
                callback: function() {
                    variable_1d(variable_18)
                }
            })
        }

        function variable_1d(variable_18) {
            variable_18["draw"]("20% - 240", "20%", 0.3, {
                callback: function() {
                    variable_1e(variable_18)
                }
            })
        }

        function variable_1e(variable_18) {
            variable_18["draw"](variable_13, variable_14, 0.7, {
                easing: ease["ease"]("elastic-out", 1, 0.3)
            })
        }

        function variable_1f(variable_18) {
            variable_18["draw"](variable_15, variable_16, 0.7, {
                delay: 0.1,
                easing: ease["ease"]("elastic-out", 2, 0.4)
            })
        }

        function variable_20(variable_21) {
            variable_21["className"] = "menu-icon-wrapper scaled"
        }

        function variable_22(variable_21) {
            variable_21["className"] = "menu-icon-wrapper"
        }
        var variable_23 = document["getElementById"]("pathD"),
            variable_24 = document["getElementById"]("pathE"),
            variable_25 = document["getElementById"]("pathF"),
            variable_26 = new Segment(variable_23, variable_13, variable_14),
            variable_27 = new Segment(variable_24, variable_15, variable_16),
            variable_28 = new Segment(variable_25, variable_13, variable_14),
            variable_29 = document["getElementById"]("menu-icon-wrapper"),
            variable_2a = document["getElementById"]("menu-icon-trigger"),
            variable_2b = true;
        variable_29["style"]["visibility"] = "visible";
        variable_2a["onclick"] = function() {
            variable_20(variable_29);
            if (variable_2b) {
                variable_17(variable_26);
                variable_1a(variable_27);
                variable_17(variable_28)
            } else {
                variable_1c(variable_26);
                variable_1f(variable_27);
                variable_1c(variable_28)
            };
            variable_2b = !variable_2b;
            setTimeout(function() {
                variable_22(variable_29)
            }, 450)
        }
    };
    variable_1["keydown"](function(variable_2c) {
        if (variable_2c["which"] == 27) {
            variable_3["removeClass"]("overlay-enable");
            variable_0(".search-standard")["removeClass"]("open");
            variable_10["css"]({
                "\x76\x69\x73\x69\x62\x69\x6C\x69\x74\x79": "visible"
            });
            variable_0("#menu-icon-trigger")["css"]({
                "\x6F\x70\x61\x63\x69\x74\x79": "1"
            });
            variable_0(".top-bar")["removeClass"]("open")
        }
    });
    jQuery(".js-open-search-popup > *")["on"]("click", function() {
        CRUMINA["toggleNav"]();
        CRUMINA["toggleSearch"]();
        return false
    });
    jQuery(".overlay_search-close")["on"]("click", function() {
        CRUMINA["toggleNav"]();
        variable_3["removeClass"]("open");
        return false
    });
    jQuery("#top-bar-js")["on"]("click", function() {
        variable_0(".top-bar")["addClass"]("open");
        return false
    });
    jQuery(".js-open-search-standard > *")["on"]("click", function() {
        variable_10["find"](".search-standard")["addClass"]("open");
        variable_10["css"]({
            "\x76\x69\x73\x69\x62\x69\x6C\x69\x74\x79": "hidden"
        });
        variable_0("#menu-icon-trigger")["css"]({
            "\x6F\x70\x61\x63\x69\x74\x79": "0"
        });
        setTimeout(function() {
            variable_10["find"](".search-input")["focus"]()
        }, 100);
        return false
    });
    jQuery(".js-search-close > *")["on"]("click", function() {
        variable_10["find"](".search-standard")["removeClass"]("open");
        variable_10["css"]({
            "\x76\x69\x73\x69\x62\x69\x6C\x69\x74\x79": "visible"
        });
        variable_0("#menu-icon-trigger")["css"]({
            "\x6F\x70\x61\x63\x69\x74\x79": "1"
        });
        return false
    });
    jQuery("#top-bar-close-js")["on"]("click", function() {
        variable_0(".top-bar")["removeClass"]("open");
        return false
    });
    /*
    jQuery(".js-message-popup")["on"]("click", function() {
        CRUMINA["toggleNav"]();
        setTimeout(function() {
            variable_0(".message-popup")["addClass"]("open")
        }, 300);
        return false
    });
    */
    jQuery(".js-popup-close")["on"]("click", function() {
        CRUMINA["toggleNav"]();
        setTimeout(function() {
            variable_0(".search-popup")["removeClass"]("open")
        }, 400);
        setTimeout(function() {
            variable_0(".message-popup")["removeClass"]("open")
        }, 400);
        setTimeout(function() {
            variable_0(".popup-gallery")["removeClass"]("open")
        }, 400);
        return false
    });
    jQuery(".js-popup-clear-input")["on"]("click", function() {
        variable_0(".js-popup-clear-input")["siblings"]("input")["val"]("")["focus"]()
    });
    jQuery(".accordion-heading")["on"]("click", function() {
        jQuery(this)["parents"](".panel-heading")["toggleClass"]("active");
        jQuery(this)["parents"](".accordion-panel")["toggleClass"]("active")
    });
    jQuery(".back-to-top")["on"]("click", function() {
        variable_0("html,body")["animate"]({
            scrollTop: 0
        }, 1200);
        return false
    });
    variable_2["ready"](function() {
        jQuery(function() {
            jQuery(".social__item.main")["hover"](function() {
                jQuery(".social__item.main")["siblings"](".share-product")["addClass"]("open")
            });
            jQuery(".share-product")["mouseleave"](function() {
                jQuery(".share-product")["removeClass"]("open")
            })
        });
        variable_0(".js-pricing-switcher")["on"]("click", function() {
            var variable_2d = variable_0(this)["prev"]()["is"](":checked");
            var variable_2e = variable_0(this)["closest"](".crumina-pricings");
            var variable_2f = variable_2e["find"](".price");
            variable_2f["each"](function() {
                if (variable_2d) {
                    variable_0(this)["text"](variable_0(this)["data"]("annually"))
                } else {
                    variable_0(this)["text"](variable_0(this)["data"]("monthly"))
                }
            })
        });
        if (variable_0("#menu-icon-wrapper")["length"]) {
            CRUMINA["burgerAnimation"]()
        };
        variable_10["crumegamenu"]({
            showSpeed: 300,
            hideSpeed: 200,
            trigger: "hover",
            animation: "drop-up",
            indicatorFirstLevel: "",
            indicatorSecondLevel: ""
        });
        CRUMINA["fixedHeader"]();
        CRUMINA["initSwiper"]();
        CRUMINA["equalHeight"]();
        CRUMINA["mediaPopups"]();
        CRUMINA.IsotopeSort();
        CRUMINA["parallaxFooter"]();
        CRUMINA["smoothScroll"]();
        variable_0("select")["niceSelect"]();
        CRUMINA["preloader"]();
        CRUMINA["layerInit"]();
        CRUMINA["countdown"]();
        CRUMINA["counters"]();
        CRUMINA["progresBars"]()
    });
    variable_0(window)["on"]("resize", function() {
        window["requestAnimationFrame"](CRUMINA["layerInit"])
    })

    $('body').ihavecookies({
        link: "/privacy"
    });
})(jQuery)
