
// JavaScript Document
 
! function(t) {
    var e = {
        mode: "horizontal",
        slideSelector: "",
        infiniteLoop: !0,
        hideControlOnEnd: !1,
        speed: 500,
        easing: null,
        slideMargin: 0,
        startSlide: 0,
        randomStart: !1,
        captions: !1,
        ticker: !1,
        tickerHover: !1,
        adaptiveHeight: !1,
        adaptiveHeightSpeed: 500,
        video: !1,
        useCSS: !0,
        preloadImages: "visible",
        responsive: !0,
        slideZIndex: 50,
        wrapperClass: "bx-wrapper",
        touchEnabled: !0,
        swipeThreshold: 50,
        oneToOneTouch: !0,
        preventDefaultSwipeX: !0,
        preventDefaultSwipeY: !1,
        ariaLive: !0,
        ariaHidden: !0,
        keyboardEnabled: !1,
        pager: !0,
        pagerType: "full",
        pagerShortSeparator: " / ",
        pagerSelector: null,
        buildPager: null,
        pagerCustom: null,
        controls: !0,
        nextText: "Next",
        prevText: "Prev",
        nextSelector: null,
        prevSelector: null,
        autoControls: !1,
        startText: "Start",
        stopText: "Stop",
        autoControlsCombine: !1,
        autoControlsSelector: null,
        auto: !1,
        pause: 4e3,
        autoStart: !0,
        autoDirection: "next",
        stopAutoOnClick: !1,
        autoHover: !1,
        autoDelay: 0,
        autoSlideForOnePage: !1,
        minSlides: 1,
        maxSlides: 1,
        moveSlides: 0,
        slideWidth: 0,
        shrinkItems: !1,
        onSliderLoad: function() {
            return !0
        },
        onSlideBefore: function() {
            return !0
        },
        onSlideAfter: function() {
            return !0
        },
        onSlideNext: function() {
            return !0
        },
        onSlidePrev: function() {
            return !0
        },
        onSliderResize: function() {
            return !0
        }
    };
    t.fn.bxSlider = function(n) {
        if (0 === this.length) return this;
        if (this.length > 1) return this.each(function() {
            t(this).bxSlider(n)
        }), this;
        var s = {},
            o = this,
            r = t(window).width(),
            a = t(window).height();
        if (!t(o).data("bxSlider")) {
            var l = function() {
                    t(o).data("bxSlider") || (s.settings = t.extend({}, e, n), s.settings.slideWidth = parseInt(s.settings.slideWidth), s.children = o.children(s.settings.slideSelector), s.children.length < s.settings.minSlides && (s.settings.minSlides = s.children.length), s.children.length < s.settings.maxSlides && (s.settings.maxSlides = s.children.length), s.settings.randomStart && (s.settings.startSlide = Math.floor(Math.random() * s.children.length)), s.active = {
                        index: s.settings.startSlide
                    }, s.carousel = s.settings.minSlides > 1 || s.settings.maxSlides > 1, s.carousel && (s.settings.preloadImages = "all"), s.minThreshold = s.settings.minSlides * s.settings.slideWidth + (s.settings.minSlides - 1) * s.settings.slideMargin, s.maxThreshold = s.settings.maxSlides * s.settings.slideWidth + (s.settings.maxSlides - 1) * s.settings.slideMargin, s.working = !1, s.controls = {}, s.interval = null, s.animProp = "vertical" === s.settings.mode ? "top" : "left", s.usingCSS = s.settings.useCSS && "fade" !== s.settings.mode && function() {
                        for (var t = document.createElement("div"), e = ["WebkitPerspective", "MozPerspective", "OPerspective", "msPerspective"], i = 0; i < e.length; i++)
                            if (void 0 !== t.style[e[i]]) return s.cssPrefix = e[i].replace("Perspective", "").toLowerCase(), s.animProp = "-" + s.cssPrefix + "-transform", !0;
                        return !1
                    }(), "vertical" === s.settings.mode && (s.settings.maxSlides = s.settings.minSlides), o.data("origStyle", o.attr("style")), o.children(s.settings.slideSelector).each(function() {
                        t(this).data("origStyle", t(this).attr("style"))
                    }), d())
                },
                d = function() {
                    var e = s.children.eq(s.settings.startSlide);
                    o.wrap('<div class="' + s.settings.wrapperClass + '"><div class="bx-viewport"></div></div>'), s.viewport = o.parent(), s.settings.ariaLive && !s.settings.ticker && s.viewport.attr("aria-live", "polite"), s.loader = t('<div class="bx-loading" />'), s.viewport.prepend(s.loader), o.css({
                        width: "horizontal" === s.settings.mode ? 1e3 * s.children.length + 215 + "%" : "auto",
                        position: "relative"
                    }), s.usingCSS && s.settings.easing ? o.css("-" + s.cssPrefix + "-transition-timing-function", s.settings.easing) : s.settings.easing || (s.settings.easing = "swing"), s.viewport.css({
                        width: "100%",
                        overflow: "hidden",
                        position: "relative"
                    }), s.viewport.parent().css({
                        maxWidth: u()
                    }), s.children.css({
                        float: "horizontal" === s.settings.mode ? "left" : "none",
                        listStyle: "none",
                        position: "relative"
                    }), s.children.css("width", h()), "horizontal" === s.settings.mode && s.settings.slideMargin > 0 && s.children.css("marginRight", s.settings.slideMargin), "vertical" === s.settings.mode && s.settings.slideMargin > 0 && s.children.css("marginBottom", s.settings.slideMargin), "fade" === s.settings.mode && (s.children.css({
                        position: "absolute",
                        zIndex: 0,
                        display: "none"
                    }), s.children.eq(s.settings.startSlide).css({
                        zIndex: s.settings.slideZIndex,
                        display: "block"
                    })), s.controls.el = t('<div class="bx-controls" />'), s.settings.captions && P(), s.active.last = s.settings.startSlide === f() - 1, s.settings.video && o.fitVids(), ("all" === s.settings.preloadImages || s.settings.ticker) && (e = s.children), s.settings.ticker ? s.settings.pager = !1 : (s.settings.controls && C(), s.settings.auto && s.settings.autoControls && T(), s.settings.pager && w(), (s.settings.controls || s.settings.autoControls || s.settings.pager) && s.viewport.after(s.controls.el)), c(e, g)
                },
                c = function(e, i) {
                    var n = e.find('img:not([src=""]), iframe').length,
                        s = 0;
                    return 0 === n ? void i() : void e.find('img:not([src=""]), iframe').each(function() {
                        t(this).one("load error", function() {
                            ++s === n && i()
                        }).each(function() {
                            this.complete && t(this).trigger("load")
                        })
                    })
                },
                g = function() {
                    if (s.settings.infiniteLoop && "fade" !== s.settings.mode && !s.settings.ticker) {
                        var e = "vertical" === s.settings.mode ? s.settings.minSlides : s.settings.maxSlides,
                            i = s.children.slice(0, e).clone(!0).addClass("bx-clone"),
                            n = s.children.slice(-e).clone(!0).addClass("bx-clone");
                        s.settings.ariaHidden && (i.attr("aria-hidden", !0), n.attr("aria-hidden", !0)), o.append(i).prepend(n)
                    }
                    s.loader.remove(), m(), "vertical" === s.settings.mode && (s.settings.adaptiveHeight = !0), s.viewport.height(p()), o.redrawSlider(), s.settings.onSliderLoad.call(o, s.active.index), s.initialized = !0, s.settings.responsive && t(window).bind("resize", Z), s.settings.auto && s.settings.autoStart && (f() > 1 || s.settings.autoSlideForOnePage) && H(), s.settings.ticker && W(), s.settings.pager && I(s.settings.startSlide), s.settings.controls && D(), s.settings.touchEnabled && !s.settings.ticker && N(), s.settings.keyboardEnabled && !s.settings.ticker && t(document).keydown(F)
                },
                p = function() {
                    var e = 0,
                        n = t();
                    if ("vertical" === s.settings.mode || s.settings.adaptiveHeight)
                        if (s.carousel) {
                            var o = 1 === s.settings.moveSlides ? s.active.index : s.active.index * x();
                            for (n = s.children.eq(o), i = 1; i <= s.settings.maxSlides - 1; i++) n = o + i >= s.children.length ? n.add(s.children.eq(i - 1)) : n.add(s.children.eq(o + i))
                        } else n = s.children.eq(s.active.index);
                    else n = s.children;
                    return "vertical" === s.settings.mode ? (n.each(function(i) {
                        e += t(this).outerHeight()
                    }), s.settings.slideMargin > 0 && (e += s.settings.slideMargin * (s.settings.minSlides - 1))) : e = Math.max.apply(Math, n.map(function() {
                        return t(this).outerHeight(!1)
                    }).get()), "border-box" === s.viewport.css("box-sizing") ? e += parseFloat(s.viewport.css("padding-top")) + parseFloat(s.viewport.css("padding-bottom")) + parseFloat(s.viewport.css("border-top-width")) + parseFloat(s.viewport.css("border-bottom-width")) : "padding-box" === s.viewport.css("box-sizing") && (e += parseFloat(s.viewport.css("padding-top")) + parseFloat(s.viewport.css("padding-bottom"))), e
                },
                u = function() {
                    var t = "100%";
                    return s.settings.slideWidth > 0 && (t = "horizontal" === s.settings.mode ? s.settings.maxSlides * s.settings.slideWidth + (s.settings.maxSlides - 1) * s.settings.slideMargin : s.settings.slideWidth), t
                },
                h = function() {
                    var t = s.settings.slideWidth,
                        e = s.viewport.width();
                    if (0 === s.settings.slideWidth || s.settings.slideWidth > e && !s.carousel || "vertical" === s.settings.mode) t = e;
                    else if (s.settings.maxSlides > 1 && "horizontal" === s.settings.mode) {
                        if (e > s.maxThreshold) return t;
                        e < s.minThreshold ? t = (e - s.settings.slideMargin * (s.settings.minSlides - 1)) / s.settings.minSlides : s.settings.shrinkItems && (t = Math.floor((e + s.settings.slideMargin) / Math.ceil((e + s.settings.slideMargin) / (t + s.settings.slideMargin)) - s.settings.slideMargin))
                    }
                    return t
                },
                v = function() {
                    var t = 1,
                        e = null;
                    return "horizontal" === s.settings.mode && s.settings.slideWidth > 0 ? s.viewport.width() < s.minThreshold ? t = s.settings.minSlides : s.viewport.width() > s.maxThreshold ? t = s.settings.maxSlides : (e = s.children.first().width() + s.settings.slideMargin, t = Math.floor((s.viewport.width() + s.settings.slideMargin) / e)) : "vertical" === s.settings.mode && (t = s.settings.minSlides), t
                },
                f = function() {
                    var t = 0,
                        e = 0,
                        i = 0;
                    if (s.settings.moveSlides > 0)
                        if (s.settings.infiniteLoop) t = Math.ceil(s.children.length / x());
                        else
                            for (; e < s.children.length;) ++t, e = i + v(), i += s.settings.moveSlides <= v() ? s.settings.moveSlides : v();
                    else t = Math.ceil(s.children.length / v());
                    return t
                },
                x = function() {
                    return s.settings.moveSlides > 0 && s.settings.moveSlides <= v() ? s.settings.moveSlides : v()
                },
                m = function() {
                    var t, e, i;
                    s.children.length > s.settings.maxSlides && s.active.last && !s.settings.infiniteLoop ? "horizontal" === s.settings.mode ? (e = s.children.last(), t = e.position(), S(-(t.left - (s.viewport.width() - e.outerWidth())), "reset", 0)) : "vertical" === s.settings.mode && (i = s.children.length - s.settings.minSlides, t = s.children.eq(i).position(), S(-t.top, "reset", 0)) : (t = s.children.eq(s.active.index * x()).position(), s.active.index === f() - 1 && (s.active.last = !0), void 0 !== t && ("horizontal" === s.settings.mode ? S(-t.left, "reset", 0) : "vertical" === s.settings.mode && S(-t.top, "reset", 0)))
                },
                S = function(e, i, n, r) {
                    var a, l;
                    s.usingCSS ? (l = "vertical" === s.settings.mode ? "translate3d(0, " + e + "px, 0)" : "translate3d(" + e + "px, 0, 0)", o.css("-" + s.cssPrefix + "-transition-duration", n / 1e3 + "s"), "slide" === i ? (o.css(s.animProp, l), 0 !== n ? o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd", function(e) {
                        t(e.target).is(o) && (o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"), q())
                    }) : q()) : "reset" === i ? o.css(s.animProp, l) : "ticker" === i && (o.css("-" + s.cssPrefix + "-transition-timing-function", "linear"), o.css(s.animProp, l), 0 !== n ? o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd", function(e) {
                        t(e.target).is(o) && (o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"), S(r.resetValue, "reset", 0), L())
                    }) : (S(r.resetValue, "reset", 0), L()))) : (a = {}, a[s.animProp] = e, "slide" === i ? o.animate(a, n, s.settings.easing, function() {
                        q()
                    }) : "reset" === i ? o.css(s.animProp, e) : "ticker" === i && o.animate(a, n, "linear", function() {
                        S(r.resetValue, "reset", 0), L()
                    }))
                },
                b = function() {
                    for (var e = "", i = "", n = f(), o = 0; o < n; o++) i = "", s.settings.buildPager && t.isFunction(s.settings.buildPager) || s.settings.pagerCustom ? (i = s.settings.buildPager(o), s.pagerEl.addClass("bx-custom-pager")) : (i = o + 1, s.pagerEl.addClass("bx-default-pager")), e += '<div class="bx-pager-item"><a href="" data-slide-index="' + o + '" class="bx-pager-link">' + i + "</a></div>";
                    s.pagerEl.html(e)
                },
                w = function() {
                    s.settings.pagerCustom ? s.pagerEl = t(s.settings.pagerCustom) : (s.pagerEl = t('<div class="bx-pager" />'), s.settings.pagerSelector ? t(s.settings.pagerSelector).html(s.pagerEl) : s.controls.el.addClass("bx-has-pager").append(s.pagerEl), b()), s.pagerEl.on("click touchend", "a", z)
                },
                C = function() {
                    s.controls.next = t('<a class="bx-next" href="">' + s.settings.nextText + "</a>"), s.controls.prev = t('<a class="bx-prev" href="">' + s.settings.prevText + "</a>"), s.controls.next.bind("click touchend", E), s.controls.prev.bind("click touchend", k), s.settings.nextSelector && t(s.settings.nextSelector).append(s.controls.next), s.settings.prevSelector && t(s.settings.prevSelector).append(s.controls.prev), s.settings.nextSelector || s.settings.prevSelector || (s.controls.directionEl = t('<div class="bx-controls-direction" />'), s.controls.directionEl.append(s.controls.prev).append(s.controls.next), s.controls.el.addClass("bx-has-controls-direction").append(s.controls.directionEl))
                },
                T = function() {
                    s.controls.start = t('<div class="bx-controls-auto-item"><a class="bx-start" href="">' + s.settings.startText + "</a></div>"), s.controls.stop = t('<div class="bx-controls-auto-item"><a class="bx-stop" href="">' + s.settings.stopText + "</a></div>"), s.controls.autoEl = t('<div class="bx-controls-auto" />'), s.controls.autoEl.on("click", ".bx-start", M), s.controls.autoEl.on("click", ".bx-stop", y), s.settings.autoControlsCombine ? s.controls.autoEl.append(s.controls.start) : s.controls.autoEl.append(s.controls.start).append(s.controls.stop), s.settings.autoControlsSelector ? t(s.settings.autoControlsSelector).html(s.controls.autoEl) : s.controls.el.addClass("bx-has-controls-auto").append(s.controls.autoEl), A(s.settings.autoStart ? "stop" : "start")
                },
                P = function() {
                    s.children.each(function(e) {
                        var i = t(this).find("img:first").attr("title");
                        void 0 !== i && ("" + i).length && t(this).append('<div class="bx-caption"><span>' + i + "</span></div>")
                    })
                },
                E = function(t) {
                    t.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), o.goToNextSlide())
                },
                k = function(t) {
                    t.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), o.goToPrevSlide())
                },
                M = function(t) {
                    o.startAuto(), t.preventDefault()
                },
                y = function(t) {
                    o.stopAuto(), t.preventDefault()
                },
                z = function(e) {
                    var i, n;
                    e.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), i = t(e.currentTarget), void 0 !== i.attr("data-slide-index") && (n = parseInt(i.attr("data-slide-index")), n !== s.active.index && o.goToSlide(n)))
                },
                I = function(e) {
                    var i = s.children.length;
                    return "short" === s.settings.pagerType ? (s.settings.maxSlides > 1 && (i = Math.ceil(s.children.length / s.settings.maxSlides)), void s.pagerEl.html(e + 1 + s.settings.pagerShortSeparator + i)) : (s.pagerEl.find("a").removeClass("active"), void s.pagerEl.each(function(i, n) {
                        t(n).find("a").eq(e).addClass("active")
                    }))
                },
                q = function() {
                    if (s.settings.infiniteLoop) {
                        var t = "";
                        0 === s.active.index ? t = s.children.eq(0).position() : s.active.index === f() - 1 && s.carousel ? t = s.children.eq((f() - 1) * x()).position() : s.active.index === s.children.length - 1 && (t = s.children.eq(s.children.length - 1).position()), t && ("horizontal" === s.settings.mode ? S(-t.left, "reset", 0) : "vertical" === s.settings.mode && S(-t.top, "reset", 0))
                    }
                    s.working = !1, s.settings.onSlideAfter.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index)
                },
                A = function(t) {
                    s.settings.autoControlsCombine ? s.controls.autoEl.html(s.controls[t]) : (s.controls.autoEl.find("a").removeClass("active"), s.controls.autoEl.find("a:not(.bx-" + t + ")").addClass("active"))
                },
                D = function() {
                    1 === f() ? (s.controls.prev.addClass("disabled"), s.controls.next.addClass("disabled")) : !s.settings.infiniteLoop && s.settings.hideControlOnEnd && (0 === s.active.index ? (s.controls.prev.addClass("disabled"), s.controls.next.removeClass("disabled")) : s.active.index === f() - 1 ? (s.controls.next.addClass("disabled"), s.controls.prev.removeClass("disabled")) : (s.controls.prev.removeClass("disabled"), s.controls.next.removeClass("disabled")))
                },
                H = function() {
                    if (s.settings.autoDelay > 0) {
                        setTimeout(o.startAuto, s.settings.autoDelay)
                    } else o.startAuto(), t(window).focus(function() {
                        o.startAuto()
                    }).blur(function() {
                        o.stopAuto()
                    });
                    s.settings.autoHover && o.hover(function() {
                        s.interval && (o.stopAuto(!0), s.autoPaused = !0)
                    }, function() {
                        s.autoPaused && (o.startAuto(!0), s.autoPaused = null)
                    })
                },
                W = function() {
                    var e, i, n, r, a, l, d, c, g = 0;
                    "next" === s.settings.autoDirection ? o.append(s.children.clone().addClass("bx-clone")) : (o.prepend(s.children.clone().addClass("bx-clone")), e = s.children.first().position(), g = "horizontal" === s.settings.mode ? -e.left : -e.top), S(g, "reset", 0), s.settings.pager = !1, s.settings.controls = !1, s.settings.autoControls = !1, s.settings.tickerHover && (s.usingCSS ? (r = "horizontal" === s.settings.mode ? 4 : 5, s.viewport.hover(function() {
                        i = o.css("-" + s.cssPrefix + "-transform"), n = parseFloat(i.split(",")[r]), S(n, "reset", 0)
                    }, function() {
                        c = 0, s.children.each(function(e) {
                            c += "horizontal" === s.settings.mode ? t(this).outerWidth(!0) : t(this).outerHeight(!0)
                        }), a = s.settings.speed / c, l = "horizontal" === s.settings.mode ? "left" : "top", d = a * (c - Math.abs(parseInt(n))), L(d)
                    })) : s.viewport.hover(function() {
                        o.stop()
                    }, function() {
                        c = 0, s.children.each(function(e) {
                            c += "horizontal" === s.settings.mode ? t(this).outerWidth(!0) : t(this).outerHeight(!0)
                        }), a = s.settings.speed / c, l = "horizontal" === s.settings.mode ? "left" : "top", d = a * (c - Math.abs(parseInt(o.css(l)))), L(d)
                    })), L()
                },
                L = function(t) {
                    var e, i, n, r = t ? t : s.settings.speed,
                        a = {
                            left: 0,
                            top: 0
                        },
                        l = {
                            left: 0,
                            top: 0
                        };
                    "next" === s.settings.autoDirection ? a = o.find(".bx-clone").first().position() : l = s.children.first().position(), e = "horizontal" === s.settings.mode ? -a.left : -a.top, i = "horizontal" === s.settings.mode ? -l.left : -l.top, n = {
                        resetValue: i
                    }, S(e, "ticker", r, n)
                },
                O = function(e) {
                    var i = t(window),
                        n = {
                            top: i.scrollTop(),
                            left: i.scrollLeft()
                        },
                        s = e.offset();
                    return n.right = n.left + i.width(), n.bottom = n.top + i.height(), s.right = s.left + e.outerWidth(), s.bottom = s.top + e.outerHeight(), !(n.right < s.left || n.left > s.right || n.bottom < s.top || n.top > s.bottom)
                },
                F = function(t) {
                    var e = document.activeElement.tagName.toLowerCase(),
                        i = "input|textarea",
                        n = new RegExp(e, ["i"]),
                        s = n.exec(i);
                    if (null == s && O(o)) {
                        if (39 === t.keyCode) return E(t), !1;
                        if (37 === t.keyCode) return k(t), !1
                    }
                },
                N = function() {
                    s.touch = {
                        start: {
                            x: 0,
                            y: 0
                        },
                        end: {
                            x: 0,
                            y: 0
                        }
                    }, s.viewport.bind("touchstart MSPointerDown pointerdown", X), s.viewport.on("click", ".bxslider a", function(t) {
                        s.viewport.hasClass("click-disabled") && (t.preventDefault(), s.viewport.removeClass("click-disabled"))
                    })
                },
                X = function(t) {
                    if (s.controls.el.addClass("disabled"), s.working) t.preventDefault(), s.controls.el.removeClass("disabled");
                    else {
                        s.touch.originalPos = o.position();
                        var e = t.originalEvent,
                            i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e];
                        s.touch.start.x = i[0].pageX, s.touch.start.y = i[0].pageY, s.viewport.get(0).setPointerCapture && (s.pointerId = e.pointerId, s.viewport.get(0).setPointerCapture(s.pointerId)), s.viewport.bind("touchmove MSPointerMove pointermove", V), s.viewport.bind("touchend MSPointerUp pointerup", R), s.viewport.bind("MSPointerCancel pointercancel", Y)
                    }
                },
                Y = function(t) {
                    S(s.touch.originalPos.left, "reset", 0), s.controls.el.removeClass("disabled"), s.viewport.unbind("MSPointerCancel pointercancel", Y), s.viewport.unbind("touchmove MSPointerMove pointermove", V), s.viewport.unbind("touchend MSPointerUp pointerup", R), s.viewport.get(0).releasePointerCapture && s.viewport.get(0).releasePointerCapture(s.pointerId)
                },
                V = function(t) {
                    var e = t.originalEvent,
                        i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e],
                        n = Math.abs(i[0].pageX - s.touch.start.x),
                        o = Math.abs(i[0].pageY - s.touch.start.y),
                        r = 0,
                        a = 0;
                    3 * n > o && s.settings.preventDefaultSwipeX ? t.preventDefault() : 3 * o > n && s.settings.preventDefaultSwipeY && t.preventDefault(), "fade" !== s.settings.mode && s.settings.oneToOneTouch && ("horizontal" === s.settings.mode ? (a = i[0].pageX - s.touch.start.x, r = s.touch.originalPos.left + a) : (a = i[0].pageY - s.touch.start.y, r = s.touch.originalPos.top + a), S(r, "reset", 0))
                },
                R = function(t) {
                    s.viewport.unbind("touchmove MSPointerMove pointermove", V), s.controls.el.removeClass("disabled");
                    var e = t.originalEvent,
                        i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e],
                        n = 0,
                        r = 0;
                    s.touch.end.x = i[0].pageX, s.touch.end.y = i[0].pageY, "fade" === s.settings.mode ? (r = Math.abs(s.touch.start.x - s.touch.end.x), r >= s.settings.swipeThreshold && (s.touch.start.x > s.touch.end.x ? o.goToNextSlide() : o.goToPrevSlide(), o.stopAuto())) : ("horizontal" === s.settings.mode ? (r = s.touch.end.x - s.touch.start.x, n = s.touch.originalPos.left) : (r = s.touch.end.y - s.touch.start.y, n = s.touch.originalPos.top), !s.settings.infiniteLoop && (0 === s.active.index && r > 0 || s.active.last && r < 0) ? S(n, "reset", 200) : Math.abs(r) >= s.settings.swipeThreshold ? (r < 0 ? o.goToNextSlide() : o.goToPrevSlide(), o.stopAuto()) : S(n, "reset", 200)), s.viewport.unbind("touchend MSPointerUp pointerup", R), s.viewport.get(0).releasePointerCapture && s.viewport.get(0).releasePointerCapture(s.pointerId)
                },
                Z = function(e) {
                    if (s.initialized)
                        if (s.working) window.setTimeout(Z, 10);
                        else {
                            var i = t(window).width(),
                                n = t(window).height();
                            r === i && a === n || (r = i, a = n, o.redrawSlider(), s.settings.onSliderResize.call(o, s.active.index))
                        }
                },
                B = function(t) {
                    var e = v();
                    s.settings.ariaHidden && !s.settings.ticker && (s.children.attr("aria-hidden", "true"), s.children.slice(t, t + e).attr("aria-hidden", "false"))
                },
                U = function(t) {
                    return t < 0 ? s.settings.infiniteLoop ? f() - 1 : s.active.index : t >= f() ? s.settings.infiniteLoop ? 0 : s.active.index : t
                };
            return o.goToSlide = function(e, i) {
                var n, r, a, l, d = !0,
                    c = 0,
                    g = {
                        left: 0,
                        top: 0
                    },
                    u = null;
                if (s.oldIndex = s.active.index, s.active.index = U(e), !s.working && s.active.index !== s.oldIndex) {
                    if (s.working = !0, d = s.settings.onSlideBefore.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index), "undefined" != typeof d && !d) return s.active.index = s.oldIndex, void(s.working = !1);
                    "next" === i ? s.settings.onSlideNext.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index) || (d = !1) : "prev" === i && (s.settings.onSlidePrev.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index) || (d = !1)), s.active.last = s.active.index >= f() - 1, (s.settings.pager || s.settings.pagerCustom) && I(s.active.index), s.settings.controls && D(), "fade" === s.settings.mode ? (s.settings.adaptiveHeight && s.viewport.height() !== p() && s.viewport.animate({
                        height: p()
                    }, s.settings.adaptiveHeightSpeed), s.children.filter(":visible").fadeOut(s.settings.speed).css({
                        zIndex: 0
                    }), s.children.eq(s.active.index).css("zIndex", s.settings.slideZIndex + 1).fadeIn(s.settings.speed, function() {
                        t(this).css("zIndex", s.settings.slideZIndex), q()
                    })) : (s.settings.adaptiveHeight && s.viewport.height() !== p() && s.viewport.animate({
                        height: p()
                    }, s.settings.adaptiveHeightSpeed), !s.settings.infiniteLoop && s.carousel && s.active.last ? "horizontal" === s.settings.mode ? (u = s.children.eq(s.children.length - 1), g = u.position(), c = s.viewport.width() - u.outerWidth()) : (n = s.children.length - s.settings.minSlides, g = s.children.eq(n).position()) : s.carousel && s.active.last && "prev" === i ? (r = 1 === s.settings.moveSlides ? s.settings.maxSlides - x() : (f() - 1) * x() - (s.children.length - s.settings.maxSlides), u = o.children(".bx-clone").eq(r), g = u.position()) : "next" === i && 0 === s.active.index ? (g = o.find("> .bx-clone").eq(s.settings.maxSlides).position(), s.active.last = !1) : e >= 0 && (l = e * parseInt(x()), g = s.children.eq(l).position()), "undefined" != typeof g ? (a = "horizontal" === s.settings.mode ? -(g.left - c) : -g.top, S(a, "slide", s.settings.speed)) : s.working = !1), s.settings.ariaHidden && B(s.active.index * x())
                }
            }, o.goToNextSlide = function() {
                if (s.settings.infiniteLoop || !s.active.last) {
                    var t = parseInt(s.active.index) + 1;
                    o.goToSlide(t, "next")
                }
            }, o.goToPrevSlide = function() {
                if (s.settings.infiniteLoop || 0 !== s.active.index) {
                    var t = parseInt(s.active.index) - 1;
                    o.goToSlide(t, "prev")
                }
            }, o.startAuto = function(t) {
                s.interval || (s.interval = setInterval(function() {
                    "next" === s.settings.autoDirection ? o.goToNextSlide() : o.goToPrevSlide()
                }, s.settings.pause), s.settings.autoControls && t !== !0 && A("stop"))
            }, o.stopAuto = function(t) {
                s.interval && (clearInterval(s.interval), s.interval = null, s.settings.autoControls && t !== !0 && A("start"))
            }, o.getCurrentSlide = function() {
                return s.active.index
            }, o.getCurrentSlideElement = function() {
                return s.children.eq(s.active.index)
            }, o.getSlideElement = function(t) {
                return s.children.eq(t)
            }, o.getSlideCount = function() {
                return s.children.length
            }, o.isWorking = function() {
                return s.working
            }, o.redrawSlider = function() {
                s.children.add(o.find(".bx-clone")).outerWidth(h()), s.viewport.css("height", p()), s.settings.ticker || m(), s.active.last && (s.active.index = f() - 1), s.active.index >= f() && (s.active.last = !0), s.settings.pager && !s.settings.pagerCustom && (b(), I(s.active.index)), s.settings.ariaHidden && B(s.active.index * x())
            }, o.destroySlider = function() {
                s.initialized && (s.initialized = !1, t(".bx-clone", this).remove(), s.children.each(function() {
                    void 0 !== t(this).data("origStyle") ? t(this).attr("style", t(this).data("origStyle")) : t(this).removeAttr("style")
                }), void 0 !== t(this).data("origStyle") ? this.attr("style", t(this).data("origStyle")) : t(this).removeAttr("style"), t(this).unwrap().unwrap(), s.controls.el && s.controls.el.remove(), s.controls.next && s.controls.next.remove(), s.controls.prev && s.controls.prev.remove(), s.pagerEl && s.settings.controls && !s.settings.pagerCustom && s.pagerEl.remove(), t(".bx-caption", this).remove(), s.controls.autoEl && s.controls.autoEl.remove(), clearInterval(s.interval), s.settings.responsive && t(window).unbind("resize", Z), s.settings.keyboardEnabled && t(document).unbind("keydown", F), t(this).removeData("bxSlider"))
            }, o.reloadSlider = function(e) {
                void 0 !== e && (n = e), o.destroySlider(), l(), t(o).data("bxSlider", this)
            }, l(), t(o).data("bxSlider", this), this
        }
    }
}(jQuery);

// JavaScript Document

function setCookie(a, b, c) {
    "use strict";
    ("" == c || null == c || void 0 == c || "undefined" == c) && (c = 365);
    var d = new Date;
    d.setDate(d.getDate() + c), document.cookie = a + "=" + escape(b) + (null === c ? "" : "; expires=" + d.toUTCString()) + ";path=/"
}

function getCookie(a) {
    "use strict";
    var b, c, d, e = document.cookie.split(";");
    for (b = 0; b < e.length; b++) if (c = e[b].substr(0, e[b].indexOf("=")), d = e[b].substr(e[b].indexOf("=") + 1), c = c.replace(/^\s+|\s+$/g, ""), c === a) return unescape(d)
}

function deleteCookie(a) {
    "use strict";
    getCookie(a) && (document.cookie = a + "=;path=/;Max-Age=-99999999;expires=Thu, 01 Jan 1970 00:00:01 GMT")
}

function numberFormat(a, b, c, d) {
    "use strict";
    a = (a + "").replace(/[^0-9+\-Ee.]/g, "");
    var e = isFinite(+a) ? +a : 0, f = isFinite(+b) ? Math.abs(b) : 0, g = "undefined" === typeof d ? "," : d,
        h = "undefined" === typeof c ? "." : c, i = "", j = function (a, b) {
            var c = Math.pow(10, b);
            return "" + Math.round(a * c) / c
        };
    return i = (f ? j(e, f) : "" + Math.round(e)).split("."), i[0].length > 3 && (i[0] = i[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, g)), (i[1] || "").length < f && (i[1] = i[1] || "", i[1] += new Array(f - i[1].length + 1).join("0")), i.join(h)
}

function calculatePrice() {
    "use strict";
    var a = 0, b = 0, c = $("#price").val();
    if ($("#color").length > 0) {
        var d = $("#color").attr("rel");
        b = d > 0 ? d : 0
    }
    $("input.types").length > 0 && $("input.types").each(function () {
        var b = $(this).attr("rel");
        a += b > 0 ? b : 0
    });
    var e = numberFormat(parseFloat(c) + parseFloat(b) + parseFloat(a), 2, ".", "");
    if ($("#promo").length > 0) {
        var f = $("#promo").length > 0 ? $("#promo").val() : 0,
            g = numberFormat(parseFloat(f) + parseFloat(b) + parseFloat(a), 2, ".", ""), h = e - g,
            i = parseInt(h / (e / 100));
        $("#p1").html(g + " \u043b\u0432."), $("#p2").html("<p></p>" + e + " \u043b\u0432."), $("#p3").html("\u041e\u0442\u0441\u0442\u044a\u043f\u043a\u0430: <strong>" + i + "%</strong><br />\u0421\u043f\u0435\u0441\u0442\u044f\u0432\u0430\u0442\u0435: <strong>".numberFormat(parseFloat(h), 2, ".", "") + " \u043b\u0432.</strong>")
    } else $("#p1").html(e + " \u043b\u0432.")
}

function sendSearch() {
    var a = $("#stext").val(), b = $("#scategory").val();
    if ($("#stext").removeClass("error"), "" !== a && null !== a && void 0 !== a && "undefined" !== a && a.length > 2) {
        var c = encodeURIComponent(a), d = siteDir + "tarsene/" + c + "/";
        setCookie("search", c), "" !== b && null !== b && void 0 !== b && "undefined" !== b && 0 !== b && "0" !== b ? (setCookie("scategory", b), d += b + "/") : deleteCookie("scategory"), fbq("track", "Search"), window.location.href = d.replace(/%20/g, "-_-")
    } else $("#stext").addClass("error")
}

function sendNewsletter() {
    "use strict";
    var a = !1, b = $("#newsletter").val();
    "" === b && null === b && void 0 === b && "undefined" === b ? (a = !0, $("#newsletter").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#newsletter").addClass("error")) : $("#newsletter").removeClass("error"), a ? $("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(sendIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/newsletter.php", type: "POST", data: {mail: b}, success: function (a) {
            "success" === a ? ($("#newsletter").val(""), $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043f\u0435\u0448\u043d\u043e \u0437\u0430\u043f\u0438\u0441\u0432\u0430\u043d\u0435 \u0437\u0430 \u0435-\u0431\u044e\u043b\u0435\u0442\u0438\u043d!")) : $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("duplicate" === a ? errorIcon + "\u0412\u0435\u0447\u0435 \u0441\u0442\u0435 \u0437\u0430\u043f\u0438\u0441\u0430\u043d \u0437\u0430 \u0435-\u0431\u044e\u043b\u0435\u0442\u0438\u043d!" : errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }, error: function () {
            $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendContactSend() {
    var a = !1, b = $("#theme").val(), c = $("#subject").val(), d = $("#other").val(), e = $("#name").val(),
        h = ($("#company").val(), $("#phone").val(), $("#email").val()),
        m = ($("#state").val(), $("#city").val(), $("#zip").val(), $("#address").val(), $("#text").val());
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#theme").parent(".slct").addClass("error")) : $("#theme").parent(".slct").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c || 0 === c || "0" === c ? (a = !0, $("#subject").parent(".slct").addClass("error")) : $("#subject").parent(".slct").removeClass("error"), "other" === c && ("" === d || null === d || void 0 === d || "undefined" === d || 0 === d || "0" === d ? (a = !0, $("#other").addClass("error")) : $("#other").removeClass("error")), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#email").addClass("error")) : h.indexOf("@") < 1 || h.lastIndexOf(".") < h.indexOf("@") + 2 || h.lastIndexOf(".") + 2 >= h.length ? (a = !0, $("#email").addClass("error")) : $("#email").removeClass("error"), "" === m || null === m || void 0 === m || "undefined" === m ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#scode").css("color", "#c30027")) : $("#scode").css("color", "#222222"), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $("#contactform").submit())
}

function sendWarranty() {
    var a = !1, b = $("input[name=reason]:checked").val(), c = $("#name").val(), d = $("#company").val(),
        e = $("#phone").val(), f = $("#mail").val(), g = $("#date").val(), h = $("#number").val(), i = $("#item").val(),
        j = $("#codenumber").val(), k = $("#text").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#reason").css("color", "#c30027")) : $("#reason").css("color", "#111111"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#mail").addClass("error")) : f.indexOf("@") < 1 || f.lastIndexOf(".") < f.indexOf("@") + 2 || f.lastIndexOf(".") + 2 >= f.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === g || null === g || void 0 === g || "undefined" === g ? (a = !0, $("#date").addClass("error")) : $("#date").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#number").addClass("error")) : $("#number").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#item").addClass("error")) : $("#item").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#codenumber").addClass("error")) : $("#codenumber").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#captcha").css("color", "#c30027")) : $("#captcha").css("color", "#222222"), a ? $("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/guaranty.php",
        type: "POST",
        data: {reason: b, name: c, company: d, phone: e, mail: f, date: g, number: h, item: i, code: j, text: k},
        success: function (a) {
            $("#result").removeClass("error").removeClass("loading").removeClass("success"), "success" === a ? ($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""), $("#accept").prop("checked", !1), $("#result").addClass("success").html(successIcon + "\u0417\u0430\u044f\u0432\u043a\u0430\u0442\u0430 \u0437\u0430 \u0432\u0440\u044a\u0449\u0430\u043d\u0435 \u043d\u0430 \u0437\u0430\u043a\u0443\u043f\u0435\u043d\u0438\u044f \u043f\u0440\u043e\u0434\u0443\u043a\u0442 \u0435 \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!")) : $("result").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendLogin() {
    var a = !1, b = $("#user").val(), c = $("#pass").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#user").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#user").addClass("error")) : $("#user").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#pass").addClass("error")) : $("#pass").removeClass("error"), a ? $("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/log.php",
        type: "POST",
        data: {type: "Login", mail: b, pass: c},
        success: function (a) {
            "success" === a ? window.location.reload(!0) : $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendPassword() {
    "use strict";
    var a = $("#email").val();
    "" === a || null === a || void 0 === a || "undefined" === a ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u0432\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044f\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!")) : a.indexOf("@") < 1 || a.lastIndexOf(".") < a.indexOf("@") + 2 || a.lastIndexOf(".") + 2 >= a.length ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u043a\u043e\u0440\u0435\u043a\u0442\u0435\u043d e-mail \u0430\u0434\u0440\u0435\u0441!")) : ($("#email").removeClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/password.php", type: "POST", data: {mail: a}, success: function (a) {
            "success" === a ? ($("#email").val(""), $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u041f\u0430\u0440\u043e\u043b\u0430\u0442\u0430 \u0412\u0438 \u0435 \u0441\u043c\u0435\u043d\u0435\u043d\u0430 \u0438 \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!")) : $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }, error: function () {
            $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendRegistration() {
    if ($("#registration").is(":hidden")) $("#registration").animate({height: "toggle"}), $(this).html("\u0421\u044a\u0437\u0434\u0430\u0439 \u0430\u043a\u0430\u0443\u043d\u0442"); else {
        var a = !1, b = $("#name").val(), c = $("#mail").val(), d = $("#phone").val(), e = $("#password").val(),
            f = $("#again").val();
        "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#mail").addClass("error")) : c.indexOf("@") < 1 || c.lastIndexOf(".") < c.indexOf("@") + 2 || c.lastIndexOf(".") + 2 >= c.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#password").addClass("error")) : $("#password").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#again").addClass("error")) : $("#again").removeClass("error"), e.length > 0 && f.length > 0 && (e !== f ? (a = !0, $("#password").addClass("error"), $("#again").addClass("error")) : ($("#password").removeClass("error"), $("#again").removeClass("error"))), a ? $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
            url: siteDir + "Functions/Requests/registration.php",
            type: "POST",
            data: {name: b, mail: c, phone: d, password: e, newsletter: $("#subscrib").is(":checked") ? "add" : ""},
            success: function (a) {
                "success" === a ? (fbq("track", "CompleteRegistration", {
                    value: 0,
                    currency: "EUR",
                    content_name: "Signup",
                    status: "complete"
                }), window.location.reload(!0)) : $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered" === a ? errorIcon + "\u0412\u0435\u0447\u0435 \u0438\u043c\u0430\u0442\u0435 \u0441\u044a\u0437\u0434\u0430\u0434\u0435\u043d \u043f\u0440\u043e\u0444\u0438\u043b \u0432 \u043d\u0430\u0448\u0438\u044f \u0441\u0430\u0439\u0442!" : errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
            },
            error: function () {
                $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
            }
        }))
    }
}

function sendAddres() {
    "use strict";
    var a, b, c = !1, d = $("#operation").val(), e = $("input[name=type]:checked").val(), f = $("#state").val(),
        g = $("#city").val(), h = $("#zip").val(), i = $("#address").val();
    "" === e || null === e || void 0 === e || "undefined" === e ? (c = !0, $("#type").css("color", "#c30027")) : $("#type").css("color", "#666666"), $("#company").is(":visible") && (a = $("#company").val(), "" === a || null === a || void 0 === a || "undefined" === a ? (c = !0, $("#company").addClass("error")) : $("#company").removeClass("error")), $("#vat").is(":visible") && (b = $("#vat").val(), "" === b || null === b || void 0 === b || "undefined" === b ? (c = !0, $("#vat").addClass("error")) : $("#vat").removeClass("error")), "" === f || null === f || void 0 === f || "undefined" === f || "0" === f || 0 === f ? (c = !0, $("#state").parent().addClass("error")) : $("#state").parent().removeClass("error"), "" === g || null === g || void 0 === g || "undefined" === g ? (c = !0, $("#city").addClass("error")) : $("#city").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (c = !0, $("#zip").addClass("error")) : $("#zip").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (c = !0, $("#address").addClass("error")) : $("#address").removeClass("error"), c ? $("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/addres.php",
        type: "POST",
        data: {operation: d, type: e, company: a, vat: b, state: f, city: g, zip: h, address: i},
        success: function (a) {
            "success" === a ? window.location.reload(!0) : $("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendEdit() {
    "use strict";
    var a = !1, b = $("#name").val(), c = $("#surname").val(), d = $("#mail").val(), e = $("#phone").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#mail").addClass("error")) : d.indexOf("@") < 1 || d.lastIndexOf(".") < d.indexOf("@") + 2 || d.lastIndexOf(".") + 2 >= d.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), a ? $("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/edit.php",
        type: "POST",
        data: {name: b, surname: c, mail: d, phone: e},
        success: function (a) {
            "success" === a ? $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0412\u0430\u0448\u0438\u0442\u0435 \u0434\u0430\u043d\u043d\u0438 \u0441\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e \u0440\u0435\u0434\u0430\u043a\u0442\u0438\u0440\u0430\u043d\u0438!") : $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("registered" === a ? errorIcon + "\u0412\u044a\u0432\u0435\u0434\u0435\u043d\u0438\u044f\u0442 e-mail \u0441\u0435 \u0438\u0437\u043f\u043e\u043b\u0437\u0432\u0430 \u043e\u0442 \u0434\u0440\u0443\u0433 \u043f\u043e\u0442\u0440\u0435\u0431\u0438\u0442\u0435\u043b!" : errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendChange() {
    "use strict";
    var a = !1, b = $("#oldpass").val(), c = $("#newpass").val(), d = $("#againpass").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#oldpass").addClass("error")) : $("#oldpass").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c || c !== d ? (a = !0, $("#newpass").addClass("error")) : $("#newpass").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d || c !== d ? (a = !0, $("#againpass").addClass("error")) : $("#againpass").removeClass("error"), a ? $("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/change.php", type: "POST", data: {old: b, "new": c}, success: function (a) {
            "success" === a ? ($("#oldpass, #newpass, #againpass").removeClass("error").val(""), $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u041f\u0430\u0440\u043e\u043b\u0430\u0442\u0430 \u0437\u0430 \u0434\u043e\u0441\u0442\u044a\u043f \u0435 \u043f\u0440\u043e\u043c\u0435\u043d\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!")) : $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("old" === a ? errorIcon + "\u0413\u0440\u0435\u0448\u043d\u0430, \u0441\u0442\u0430\u0440\u0430\u0442\u0430 \u043f\u0430\u0440\u043e\u043b\u0430!" : errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }, error: function () {
            $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendNews() {
    "use strict";
    if ($("#news1").is(":checked") && $("#news2").is(":checked") && $("#news3").is(":checked")) var a = 1; else if ($("#news1").is(":checked") && $("#news2").is(":checked")) var a = 2; else if ($("#news1").is(":checked") && $("#news3").is(":checked")) var a = 3; else if ($("#news2").is(":checked") && $("#news3").is(":checked")) var a = 4; else if ($("#news1").is(":checked")) var a = 5; else if ($("#news2").is(":checked")) var a = 6; else if ($("#news3").is(":checked")) var a = 7; else var a = 0;
    $("#newsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/subscribe.php",
        type: "POST",
        data: {value: a},
        success: function (a) {
            "success" === a ? $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043f\u0435\u0448\u043d\u043e \u0440\u0435\u0434\u0430\u043a\u0442\u0438\u0440\u0430\u043d\u0435!") : $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    })
}

function sendTell() {
    "use strict";
    var a = !1, b = $("#tellname").val(), c = $("#tellmail").val(), d = $("#tellsend").attr("rel");
    "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#tellmail").addClass("error")) : c.indexOf("@") < 1 || c.lastIndexOf(".") < c.indexOf("@") + 2 || c.lastIndexOf(".") + 2 >= c.length ? (a = !0, $("#tellmail").addClass("error")) : $("#tellmail").removeClass("error"), $("#tellaccept").is(":checked") ? $("#tellaccept").parent().removeClass("error") : (a = !0, $("#tellaccept").parent().addClass("error")), a ? $("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/tell.php",
        type: "POST",
        data: {item: d, name: b, mail: c},
        success: function (a) {
            "success" === a ? ($("#tellname, #tellmail").val(""), $("#tellaccept").prop("checked", !1), $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043f\u0435\u0448\u043d\u043e \u0437\u0430\u043f\u0438\u0441\u0432\u0430\u043d\u0435 \u0437\u0430 \u0443\u0432\u0435\u0434\u043e\u043c\u043b\u0435\u043d\u0438\u0435!")) : $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function sendSms() {
    "use strict";
    var a = !1, b = $("#call").attr("dir"), c = $("#person").val(), d = $("#sms").val(), e = Array();
    $("#color").length > 0 && e.push($("#color").val()), $("input.types").length > 0 && $("input.types").each(function () {
        e.push($(this).val())
    }), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#person").addClass("error")) : $("#person").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#sms").addClass("error")) : $("#sms").removeClass("error"), a ? $("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/phone.php",
        type: "POST",
        data: {id: b, person: c, number: d, options: JSON.stringify(e)},
        success: function (a) {
            "success" === a ? ($("#person,#sms").val(""), fbq("track", "Purchase", {
                content_ids: [b],
                content_type: "product",
                value: $("#price").val(),
                currency: "BGN"
            }), $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("success").html(successIcon + "\u041f\u0440\u0438\u0435\u0442\u0430, \u043e\u0447\u0430\u043a\u0432\u0430\u0439\u0442\u0435 \u0441\u0432\u044a\u0440\u0437\u0432\u0430\u043d\u0435 \u043e\u0442 \u043e\u043f\u0435\u0440\u0430\u0442\u043e\u0440!")) : $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    })), $.fancybox.update()
}

function sendItemSend() {
    var a = !1, b = $("#itemsend").attr("rel"), c = $("#persone").val(), d = $("#mail").val(), e = $("#phone").val(),
        f = $("#text").val();
    "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#persone").addClass("error")) : $("#persone").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#mail").addClass("error")) : d.indexOf("@") < 1 || d.lastIndexOf(".") < d.indexOf("@") + 2 || d.lastIndexOf(".") + 2 >= d.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#scode").css("color", "#a90e13")) : $("#scode").css("color", "#222222"), a ? $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/item.php",
        type: "POST",
        data: {item: b, name: c, mail: d, phone: e, text: f},
        success: function (a) {
            "success" === a ? ($("#persone, #mail, #phone, #text").val(""), $("#accept").prop("checked", !1), $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435\u0442\u043e \u0435 \u0443\u0441\u043f\u0435\u0448\u043d\u043e \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u043e!")) : $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function setStars(a) {
    for (i = 0; i <= 5; i++) i <= a ? $("#s" + i).removeClass("null").addClass("full") : $("#s" + i).removeClass("full").addClass("null")
}

function sendReview() {
    var a = !1, b = $("#reviewsend").attr("rel"), c = $("#reating").val(), d = $("#review").val();
    "" === c || null === c || void 0 === c || "undefined" === c || 0 === c || "0" === c ? (a = !0, $("#startxt").css("color", "#a90e13")) : $("#startxt").css("color", "#999999"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#review").addClass("error")) : $("#review").removeClass("error"), a ? $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "Functions/Requests/review.php",
        type: "POST",
        data: {item: b, vote: c, text: d},
        success: function (a) {
            "success" === a ? window.location.reload(!0) : $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        error: function () {
            $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        }
    }))
}

function calculateTotal() {
    var a = $("#fprice").val(), b = $("#fpayment").val(), c = $("#fdelivery").val(), d = $("#fdiscount").val();
    ("" == b || null == b || void 0 == b || "undefined" == b) && (b = 0), ("" == c || null == c || void 0 == c || "undefined" == c) && (c = 0), ("" == d || null == d || void 0 == d || "undefined" == d) && (d = 0), $("#vprice").html(numberFormat((parseFloat(a) + parseFloat(b) - parseFloat(d)) / 100 * 20, 2, ".", "") + " \u043b\u0432."), $("#total").html(numberFormat(parseFloat(a) + parseFloat(c) + parseFloat(b) - parseFloat(d), 2, ".", "") + " \u043b\u0432.")
}

function sendOrder() {
    "use strict";
    var a = !1, b = $("input[name=payment]:checked").val(), c = $("#name").val(), d = $("#surname").val(),
        e = $("#mail").val(), f = $("#phone").val(), g = $("#shipping").val(), h = $("#dstate").val(),
        i = $("#dcity").val(), j = $("#dzip").val(), k = $("#daddress").val(), l = $("#officename").val();
    if ($("input[name=delivery]").length > 0) {
        var m = $("input[name=delivery]:checked").val();
        "" === m || null === m || void 0 === m || "undefined" === m ? (a = !0, $(".ship").addClass("error"), $("#dtxtresult").css("color", "#c30027")) : ($(".ship").removeClass("error"), $("#dtxtresult").css("color", "#000000"))
    }
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $(".pay").addClass("error"), $("#ptxtresult").css("color", "#c30027")) : ($(".pay").removeClass("error"), $("#ptxtresult").css("color", "#000000")), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#surname").addClass("error")) : $("#surname").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#mail").addClass("error")) : e.indexOf("@") < 1 || e.lastIndexOf(".") < e.indexOf("@") + 2 || e.lastIndexOf(".") + 2 >= e.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), $("#shippinaddress").is(":visible") ? ($("#shippingtxt").css("color", "#000000"), $("input[name=shipping]:checked").length > 0 ? ($(".sadr").removeClass("error"), "add" == $("input[name=shipping]:checked").val() && ("" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#dstate").parent(".slct").addClass("error")) : $("#dstate").parent(".slct").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#dcity").addClass("error")) : $("#dcity").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#dzip").addClass("error")) : $("#dzip").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#daddress").addClass("error")) : $("#daddress").removeClass("error"))) : 0 == $("input[type=radio][name=shipping]").length && "add" == g ? ($(".sadr").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#dstate").parent(".slct").addClass("error")) : $("#dstate").parent(".slct").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#dcity").addClass("error")) : $("#dcity").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#dzip").addClass("error")) : $("#dzip").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#daddress").addClass("error")) : $("#daddress").removeClass("error")) : (a = !0, $(".sadr").addClass("error"), $("#shippingtxt").css("color", "#c30027"))) : $("#shippinoffice").is(":visible") && ("" === l || null === l || void 0 === l || "undefined" === l ? (a = !0, $(".sadr").addClass("error"), $("#shippingtxt").css("color", "#c30027")) : ($(".sadr").removeClass("error"), $("#shippingtxt").css("color", "#000000")));
    var n = $("input[name=confirm]:checked").val();
    "" === n || null === n || void 0 === n || "undefined" === n ? (a = !0, $(".cmf").addClass("error"), $("#confirmtxt").css("color", "#c30027")) : ($(".cmf").removeClass("error"), $("#confirmtxt").css("color", "#000000")), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), a ? $("#oresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#oresult").removeClass("error").removeClass("success").removeClass("loading"), $("#purchase").attr("action", siteDir + selectPage + "/" + b + "/").submit())
}

function gtag() {
    dataLayer.push(arguments)
}

var checkCode = !0, sendRequest = !0, actualWidth, selectPage, loadIcon, sendIcon, errorIcon, successIcon, cartIcon,
    wrongIcon,
    siteDir = document.location.protocol + "//" + self.location.hostname + (location.port ? ":" + location.port + "/" : "/");
document.addEventListener("DOMContentLoaded", function () {
    "use strict";
    actualWidth = screen.width, selectPage = document.getElementById("page").value, loadIcon = '<img src="' + siteDir + 'Images/Icons/load.gif" width="16px" height="16px" alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />', sendIcon = '<img src="' + siteDir + 'Images/Icons/send.gif" width="16px" height="16px" alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />', errorIcon = '<img src="' + siteDir + 'Images/Icons/error.png" width="18px" height="16px" alt="\u0413\u0440\u0435\u0448\u043a\u0430: " />', successIcon = '<img src="' + siteDir + 'Images/Icons/success.png" width="18px" height="16px" alt="\u0423\u0441\u043f\u0435\u0445: " />', cartIcon = '<img src="' + siteDir + 'Images/Icons/loader.gif" width="32px" height="32px" alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />', wrongIcon = '<img src="' + siteDir + 'Images/Icons/wrong.png" width="32px" height="32px" alt="\u0413\u0440\u0435\u0448\u043a\u0430!" />'
}), $(window).bind("load", function () {
    "use strict";
    if (selectPage = $("#page").val(), actualWidth = $(window).width(), actualWidth > 1280 && (actualWidth = 1280), "accept" !== getCookie("coockiebanner") ? $("#coockiebanner").animate({opacity: 1}, 1e3) : $("#coockiebanner").remove(), $(document).on("click", "a.boxclose", function () {
        $("#coockiebanner").animate({opacity: 0}, 800, function () {
            setCookie("coockiebanner", "accept")
        }).remove()
    }), $(".lazy").length > 0 && $(".lazy"), $("#newsletterpopup").length > 0) {
        var a = $("#newsletterpopup").val();
        swal("success" == a ? {
            title: "\u041f\u043e\u0437\u0434\u0440\u0430\u0432\u043b\u0435\u043d\u0438\u044f!",
            text: "O\u0442\u043f\u0438\u0441\u0430\u0445\u0442\u0435 \u0441\u0435 \u0443\u0441\u043f\u0435\u0448\u043d\u043e \u043e\u0442 \u0435-\u0431\u044e\u043b\u0435\u0442\u0438\u043d.",
            type: a,
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
        } : {
            title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
            text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
            type: a,
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
        })
    }
    if ($("a.close").length > 0 && $(document).on("click", "a.close", function () {
        var a = $(this).attr("rel");
        $("#message" + a).animate({height: "toggle", opacity: 0}, "slow", function () {
            setCookie("message" + a, "close", 1), $(this).remove()
        })
    }), $(document).on("click", "#mtype", function () {
        $(this).hasClass("open") ? ($(this).removeClass("open"), $("section.types a").not(".active,.menu").css("display", "none")) : ($(this).addClass("open"), $("section.types a").css("display", "block"))
    }), $(document).on("click", "a.show", function () {
        $("#menu").animate({height: "toggle"})
    }), actualWidth <= 650 && $(document).click(function (a) {
        var b = $(a.target);
        !b.closest("#cart").length && $("#cart").is(":visible") && $("#cart").slideUp("toggle")
    }), $(document).on("click", "a.cart", function () {
        $("#cart").is(":hidden") ? $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
            sendRequest && (sendRequest = !1, $.ajax({
                url: siteDir + "Functions/Requests/bag.php",
                type: "POST",
                data: {option: "Show", page: selectPage},
                success: function (a) {
                    var b = a.split("|||", 2);
                    $("#cart").slideUp("toggle", function () {
                        $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                    }), checkCode = !0, sendRequest = !0
                },
                error: function () {
                    $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                }
            }))
        }) : $("#cart").slideUp("toggle")
    }), $(document).on("click", "a.minus", function () {
        var a = 0, b = $(this).attr("dir"), c = $(this).attr("rel"), d = $("#item" + b + "-" + c).val();
        d > 0 && (a = parseFloat(d) - parseFloat(1)), $("#item" + b + "-" + c).val(parseInt(a)), $("#cart").slideUp("toggle", function () {
            $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {id: b, qty: a, types: c, option: "Update", page: selectPage},
                    success: function (a) {
                        var b = a.split("|||", 2);
                        $("#cart").slideUp("toggle", function () {
                            $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                        }), checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        })
    }), $(document).on("keyup", "input.qty", function () {
        var a = $(this).attr("id").split("-"), b = a[0].replace("item", ""), c = a[1], d = $(this).val(),
            e = d > 0 ? parseFloat(d) : 0;
        $("#cart").slideUp("toggle", function () {
            $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {id: b, qty: e, types: c, option: "Update", page: selectPage},
                    success: function (a) {
                        var b = a.split("|||", 2);
                        $("#cart").slideUp("toggle", function () {
                            $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                        }), checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        })
    }), $(document).on("click", "a.plus", function () {
        var a = $(this).attr("dir"), b = $(this).attr("rel"), c = $("#item" + a + "-" + b).val(),
            d = parseFloat(c) + parseFloat(1);
        $("#item" + a + "-" + b).val(parseInt(d)), $("#cart").slideUp("toggle", function () {
            $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {id: a, qty: d, types: b, option: "Update", page: selectPage},
                    success: function (a) {
                        var b = a.split("|||", 2);
                        $("#cart").slideUp("toggle", function () {
                            $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                        }), checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        })
    }), $(document).on("click", "a.del", function () {
        var a = $(this).attr("dir"), b = $(this).attr("rel");
        $("#cart").slideUp("toggle", function () {
            $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {id: a, types: b, option: "Delete", page: selectPage},
                    success: function (a) {
                        if ("error" === a) $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"); else {
                            var b = a.split("|||", 2);
                            $("#cart").slideUp("toggle", function () {
                                $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                            })
                        }
                        checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        })
    }), $("div.search").length > 0 && ($(document).on("click", "#sfind", sendSearch), $("#stext").keypress(function (a) {
        13 == a.which && sendSearch()
    }), $("#stext").bind("keyup", function () {
        var b = $(this).val(), c = $("#scategory").val();
        b.length > 2 ? ($("#livesearh").html(loadIcon + "\u0422\u044a\u0440\u0441\u0435\u043d\u0435 ..."), $.ajax({
            url: siteDir + "Functions/Requests/livesearh.php",
            type: "POST",
            data: {search: encodeURIComponent(b), category: c},
            success: function (a) {
                "error" === a ? $("#livesearh").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!") : ($("#livesearh").html(a), fbq("track", "Search"))
            },
            error: function () {
                $("#livesearh").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
            }
        })) : $("#livesearh").html(""), "" == b || null == b || void 0 == b || "undefined" == b ? deleteCookie("search") : setCookie("search", encodeURIComponent(b)), "" == c || null == c || void 0 == c || "undefined" == c || 0 == c || "0" == c ? deleteCookie("scategory") : setCookie("scategory", c)
    })), $("nav").length > 0 && actualWidth > 800 && $("nav").scrollToFixed(), $("#brand").length > 0 && $(document).on("change", "#brand", function () {
        $(this).prop("disabled", "disabled");
        var a = $(this).val();
        $.ajax({
            url: siteDir + "Functions/Requests/models.php", type: "POST", data: {id: a}, success: function (a) {
                if ($("#brand").prop("disabled", !1), $("#model").empty().append('<option value="0">\u041c\u043e\u0434\u0435\u043b</option>').prop("disabled", !0), $("#year").empty().append('<option value="0">\u0413\u043e\u0434\u0438\u043d\u0430</option>').prop("disabled", !0), a.length > 0 && "error" !== a) {
                    var b = $.parseJSON(a);
                    $.each(b, function (a, b) {
                        $("#model").append($("<option />", {value: a, text: b[0]}).attr("data-url", b[1]))
                    }), $("#model").prop("disabled", !1)
                }
            }, error: function () {
                swal("\u0413\u0440\u0435\u0448\u043a\u0430!", "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!", "error")
            }
        })
    }), $("#model").length > 0 && $(document).on("change", "#model", function () {
        $(this).prop("disabled", "disabled");
        var a = $(this).val(), b = $("#brand").val();
        $.ajax({
            url: siteDir + "Functions/Requests/years.php",
            type: "POST",
            data: {brand: b, model: a},
            success: function (a) {
                if ($("#model").prop("disabled", !1), $("#year").empty().append('<option value="0">\u0413\u043e\u0434\u0438\u043d\u0430</option>').prop("disabled", !0), a.length > 0 && "error" !== a) {
                    var b = $.parseJSON(a);
                    $.each(b, function (a, b) {
                        $("#year").append($("<option />", {value: a, text: b[0]}).attr("data-url", b[1]))
                    }), $("#year").prop("disabled", !1)
                }
            },
            error: function () {
                swal("\u0413\u0440\u0435\u0448\u043a\u0430!", "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!", "error")
            }
        })
    }), $("#bsend").length > 0 && $(document).on("click", "#bsend", function () {
        var a = $("#brand option:selected").attr("data-url");
        if ("" === a || null === a || void 0 === a || "undefined" === a || 0 === a || "0" === a) return void swal("\u0413\u0440\u0435\u0448\u043a\u0430!", "\u041c\u043e\u043b\u044f, \u043f\u043e\u0441\u043e\u0447\u0435\u0442\u0435 \u043c\u0430\u0440\u043a\u0430!", "error");
        var b = $("#model option:selected").attr("data-url"), c = $("#year option:selected").attr("data-url"),
            d = siteDir + "savmestimost/" + a + "/";
        "" !== b && null !== b && void 0 !== b && "undefined" !== b && 0 !== b && "0" !== b && (d += b + "/"), "" !== c && null !== c && void 0 !== c && "undefined" !== c && 0 !== c && "0" !== c && (d += c + "/"), window.location.href = d
    }), $("#slider").length > 0 && setTimeout(function () {
        $("#slider").bxSlider({
            auto: !0,
            pager: !0,
            touchEnabled: !0,
            controls: !1,
            adaptiveHeightSpeed: !0,
            onSlideBefore: function (a) {
                var d = a.find(".lazy");
                d.attr("src", d.attr("data-src"))
            }
        })
    }, 1e3), $(".tabs").length > 0) {
        var b = $(".content").length > 0 ? $(".content:first").attr("data-id") : "";
        b.length > 0 ? $("#lastab").length > 0 ? actualWidth > 800 && $("#tabtn" + b).addClass("select") : $("#tabtn" + b).addClass("select") : $("#lastab").length > 0 ? actualWidth > 800 && $(".tabs a:first").addClass("select") : $(".tabs a:first").addClass("select"), $("#lastab").length > 0 ? actualWidth > 800 && $(".content:first").show() : $(".content:first").show(), $(".tabs a").click(function () {
            return $(".tabs a").removeClass("select"), $(".content").hide(), $(this).addClass("select"), $($(this).attr("href")).fadeIn(), !1
        })
    }
    if ($("#ads").length > 0 && $("#ads").bxSlider({
        auto: !0,
        pager: !1,
        controls: !0,
        touchEnabled: !0,
        minSlides: actualWidth < 650 ? 1 : 2,
        maxSlides: 2,
        moveSlides: 1,
        slideMargin: 0,
        slideWidth: 640,
        nextSelector: "#nads",
        prevSelector: "#pads",
        nextText: "\u0421\u043b\u0435\u0434\u0432\u0430\u0449",
        prevText: "\u041f\u0440\u0435\u0434\u0438\u0448\u0435\u043d",
        onSlideBefore: function (a) {
            var d = a.find(".lazy");
            d.attr("src", d.attr("data-src"))
        }
    }), window.navigator.userAgent.toLowerCase().indexOf("chrome") > 0 && $("body").on("mousedown", ".bx-viewport a", function () {
        $(this).attr("href") && "#" != $(this).attr("href") && (window.location.href = $(this).attr("href"))
    }), $("ul.category").length > 0 && $("ul.category").each(function () {
        $("#category" + $(this).attr("dir")).bxSlider({
            pager: !0,
            controls: !0,
            minSlides: 1,
            maxSlides: 3,
            moveSlides: 1,
            slideWidth: 255,
            touchEnabled: !0,
            prevSelector: "#cprev" + $(this).attr("dir"),
            nextSelector: "#cnext" + $(this).attr("dir"),
            prevText: "<p>\u041f\u0440\u0435\u0434\u0438\u0448\u0435\u043d</p>",
            nextText: "<p>\u0421\u043b\u0435\u0434\u0432\u0430\u0449</p>",
            pagerSelector: "#cpager" + $(this).attr("dir"),
            infiniteLoop: !1,
            onSlideBefore: function (a) {
                var d = a.find(".lazy");
                d.attr("src", d.attr("data-src"))
            }
        })
    }), $("ul.new").length > 0) {
        var c = actualWidth < 600 ? actualWidth / 2 : (actualWidth / 2 - 8) / 2;
        $("ul.new").bxSlider({
            pager: !1,
            controls: !0,
            minSlides: 1,
            maxSlides: 2,
            touchEnabled: !0,
            moveSlides: c < 250 ? 1 : 2,
            slideWidth: c,
            prevSelector: "#nprev",
            nextSelector: "#nnext",
            prevText: "\u2039",
            nextText: "\u203a",
            onSlideBefore: function (a) {
                var d = a.find(".lazy");
                d.attr("src", d.attr("data-src"))
            }
        })
    }
    if ($("ul.similar").length > 0) {
        var c = actualWidth / 4;
        $("ul.similar").bxSlider({
            pager: !1,
            controls: !0,
            minSlides: 1,
            maxSlides: 4,
            moveSlides: 1,
            touchEnabled: !0,
            moveSlides: c < 250 ? 1 : 2,
            slideWidth: c,
            prevSelector: "#sprev",
            nextSelector: "#snext",
            prevText: "\u2039",
            nextText: "\u203a",
            onSlideBefore: function (a) {
                var d = a.find(".lazy");
                d.attr("src", d.attr("data-src"))
            }
        })
    }
    if ($("ul.promo").length > 0 && $("ul.promo").bxSlider({
        pager: !1,
        controls: !0,
        prevSelector: "#pprev",
        nextSelector: "#pnext",
        touchEnabled: !0,
        prevText: "\u2039",
        nextText: "\u203a",
        onSlideBefore: function (a) {
            var d = a.find(".lazy");
            d.attr("src", d.attr("data-src"))
        }
    }), $("#logos").length > 0 && $("#logos").bxSlider({
        pager: !1,
        controls: !0,
        infiniteLoop: !1,
        minSlides: 1,
        maxSlides: 7,
        moveSlides: 1,
        slideMargin: 0,
        slideWidth: 170,
        nextSelector: "#nlogo",
        prevSelector: "#plogo",
        touchEnabled: !0,
        nextText: "<p>\u0421\u043b\u0435\u0434\u0432\u0430\u0449 \u043f\u043e\u0438\u0437\u0432\u043e\u0434\u0438\u0442\u0435\u043b</p>",
        prevText: "<p>\u041f\u0440\u0435\u0434\u0438\u0448\u0435\u043d \u043f\u0440\u043e\u0437\u0438\u0432\u043e\u0434\u0438\u0442\u0435\u043b</p>",
        onSlideBefore: function (a) {
            var d = a.find(".lazy");
            d.attr("src", d.attr("data-src"))
        }
    }), $("#alphabet").length > 0 && $("#alphabet").bxSlider({
        adaptiveHeight: !0,
        infiniteLoop: !1,
        pager: !0,
        controls: !1,
        minSlides: 1,
        maxSlides: 8,
        moveSlides: 2,
        slideMargin: 0,
        slideWidth: 160,
        touchEnabled: !0,
        pagerSelector: "#calphabet"
    }), $("#newsletter").length > 0 && ($("#newsletter").keypress(function (a) {
        13 === a.which && sendNewsletter()
    }), $(document).on("click", "#nsend", sendNewsletter)), $("#theme").length > 0 && $(document).on("change", "#theme", function () {
        var a = $(this).val();
        if ($(".slct").removeClass("hide"), 1 == a) var b = {
            0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
            1: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            2: "\u041f\u0440\u043e\u043c\u043e\u0446\u0438\u043e\u043d\u0430\u043b\u043d\u0438 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438",
            3: "\u041d\u043e\u0432\u0438 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438",
            4: "\u041f\u043e\u0440\u044a\u0447\u0432\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            other: "\u0414\u0440\u0443\u0433\u043e"
        }; else if (2 == a) var b = {
            0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
            1: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
            2: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u0434\u043e\u0441\u0442\u0430\u0432\u043a\u0430",
            3: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c \u0441 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
            4: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c \u0441 \u0434\u043e\u0441\u0442\u0430\u0432\u043a\u0430",
            other: "\u0414\u0440\u0443\u0433\u043e"
        }; else if (3 == a) var b = {
            0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
            1: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c\u0438 \u0441 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
            2: "\u0417\u0430\u043a\u0440\u0438\u0432\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0444\u0438\u043b",
            3: "\u041e\u0442\u043a\u0440\u0430\u0434\u043d\u0430\u0442 \u043f\u0440\u043e\u0444\u0438\u043b",
            4: "\u041f\u043e\u043c\u043e\u0449 \u0437\u0430 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
            other: "\u0414\u0440\u0443\u0433\u043e"
        }; else if (4 == a) var b = {
            0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
            1: "\u041f\u043e\u0432\u0440\u0435\u0434\u0435\u043d \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            2: "\u041e\u0431\u044a\u0440\u043a\u0430\u043d \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            3: "\u0417\u0430\u043c\u044f\u043d\u0430 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            4: "\u0412\u0440\u044a\u0449\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
            other: "\u0414\u0440\u0443\u0433\u043e"
        }; else if (5 == a) var b = {
            0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
            1: "\u0421 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438\u0442\u0435",
            2: "\u0421 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
            3: "\u0421 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
            4: "\u0421\u044a\u0441 \u0441\u0430\u0439\u0442\u0430",
            other: "\u0414\u0440\u0443\u0433\u043e"
        }; else $("#subject").parent(".slct").addClass("hide"), $("#other").addClass("hide");
        $.each(b, function (a, b) {
            $("#subject").append("<option value=" + a + ">" + b + "</option>")
        })
    }), $("#subject").length > 0 && $(document).on("change", "#subject", function () {
        "other" === $(this).val() ? $("#other").removeClass("hide") : $("#other").addClass("hide")
    }), $("#csend").length > 0 && ($(document).on("click", "#csend", sendContactSend), $("#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address").keypress(function (a) {
        13 == a.which && sendContactSend()
    })), $("a.question").length > 0 && $(document).on("click", "a.question", function () {
        $(this).hasClass("active") ? $(this).removeClass("active").next().slideUp("normal") : $(this).addClass("active").next().slideDown("normal")
    }), $("#gsend").length > 0 && ($(document).on("click", "#gsend", sendWarranty), $("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").keypress(function (a) {
        13 == a.which && sendWarranty()
    })), $("#lsend").length > 0 && ($(document).on("click", "#lsend", sendLogin), $("#user, #pass").keypress(function (a) {
        13 == a.which && sendLogin()
    })), $("a.forgot").length > 0 && $(document).on("click", "a.forgot", function () {
        $("#forgot").is(":hidden") && ($("#forgot").animate({height: "toggle"}), $("a.forgot").animate({opacity: 0}))
    }), $("#psend").length > 0 && ($(document).on("click", "#psend", sendPassword), $("#email").keypress(function (a) {
        13 == a.which && sendPassword()
    })), $("div.sigin a.button").length > 0 && ($(document).on("click", "div.sigin a.button", sendRegistration), $("#name, #mail, #phone, #password, #again").keypress(function (a) {
        13 == a.which && sendRegistration()
    })), $("#logout").length > 0 && $(document).on("click", "#logout", function () {
        $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.ajax({
            url: siteDir + "Functions/Requests/log.php",
            type: "POST",
            data: {type: "Logout"},
            success: function (a) {
                "success" === a ? window.location.reload(!0) : $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
            },
            error: function () {
                $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
            }
        })
    }), $("#print").length > 0 && $(document).on("click", "#print", function () {
        window.print()
    }), $("#addresend").length > 0 && ($("input[name=type]").change(function () {
        1 == $("input[name=type]:checked").val() ? $("#company, #vat").show() : $("#company, #vat").hide()
    }), $(document).on("click", "#addresend", function () {
        $("#addresadd").is(":hidden") ? $("#addresadd").animate({height: "toggle"}) : sendAddres()
    })), $("a.remove").length > 0 && $(document).on("click", "a.remove", function () {
        var a = $(this).attr("rev"), b = $(this).attr("rel");
        swal({
            title: "\u0421\u0438\u0433\u0443\u0440\u043d\u0438 \u043b\u0438 \u0441\u0442\u0435?",
            text: "\u041d\u044f\u043c\u0430 \u0434\u0430 \u043c\u043e\u0436\u0435 \u0434\u0430 \u0433\u043e \u0432\u044a\u0437\u0442\u0430\u043d\u043e\u0432\u0438\u0442\u0435 \u0441\u043b\u0435\u0434 \u0438\u0437\u0442\u0440\u0438\u0432\u0430\u043d\u0435\u0442\u043e!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#2bae21",
            confirmButtonText: "\u0414\u0430, \u0441\u0438\u0433\u0443\u0440\u0435\u043d \u0441\u044a\u043c!",
            cancelButtonText: "\u041d\u0435, \u0441\u0433\u0440\u0435\u0448\u0438\u0445!",
            closeOnConfirm: !1
        }, function () {
            $.ajax({
                url: siteDir + "Functions/Requests/addres.php",
                type: "POST",
                data: {operation: "delete", id: a, type: b},
                success: function (a) {
                    "success" == a ? window.location.reload(!0) : swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                },
                error: function () {
                    swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                }
            })
        })
    }), $("#edit").length > 0 && ($(document).on("click", "#edit", sendEdit), $("#name, #surname, #mail, #phone").keypress(function (a) {
        13 === a.which && sendEdit()
    })), $("#change").length > 0 && ($(document).on("click", "#change", sendChange), $("#oldpass, #newpass, #againpass").keypress(function (a) {
        13 === a.which && sendChange()
    })), $("#news").length > 0 && $(document).on("click", "#news", sendNews), $("a.shows").length > 0 && $(document).on("click", "a.shows", function () {
        "null" == $(this).attr("dir") ? deleteCookie("shows") : setCookie("shows", encodeURIComponent($(this).attr("dir"))), window.location.reload(!0)
    }), $("a.types").length > 0 && $(document).on("click", "a.types", function () {
        "null" == $(this).attr("dir") ? deleteCookie("types") : setCookie("types", encodeURIComponent($(this).attr("dir"))), window.location.reload(!0)
    }), $("#order").length > 0 && $(document).on("change", "#order", function () {
        var a = $(this).val();
        0 == a ? deleteCookie("order") : setCookie("order", a), window.location.reload(!0)
    }), $("#addgarage").length > 0) {
        var d = $("#addgarage").val(), e = $("#addgarage").attr("data-name"), f = $("#addgarage").attr("data-mid"),
            g = $("#addgarage").attr("data-mname"), h = $("#addgarage").attr("data-id"),
            i = $("#addgarage").attr("data-yname");
        swal({
            title: "\u0418\u043c\u0430\u0442\u0435 \u043d\u043e\u0432 \u0430\u0432\u0442\u043e\u043c\u043e\u0431\u0438\u043b?",
            text: "\u0414\u0430 \u0434\u043e\u0431\u0430\u0432\u0438\u043c \u043b\u0438 " + e + " " + g + " " + i + " \u0432\u044a\u0432 \u0432\u0430\u0448\u0438\u044f \u0433\u0430\u0440\u0430\u0436.",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#30942B",
            confirmButtonText: "\u0414\u0430",
            cancelButtonText: "\u041d\u0435",
            closeOnConfirm: !0
        }).then(function (a) {
            a.value && $.ajax({
                url: siteDir + "Functions/Requests/garage.php",
                type: "POST",
                data: {brand: d, model: f, year: h},
                success: function (a) {
                    "success" == a ? $("#item" + b).remove() : swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                },
                error: function () {
                    swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                }
            })
        })
    }
    if ($("a.item big").length > 0 && $(document).on("click", "a.item big", function () {
        var a = $(this).attr("id");
        return $.ajax({
            url: siteDir + "Functions/Requests/remove.php", type: "POST", data: {id: a}, success: function (b) {
                "success" == b ? $("#item" + a).remove() : swal({
                    title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                    text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                    type: "error",
                    showCancelButton: !1,
                    showConfirmButton: !1,
                    allowOutsideClick: !0
                })
            }, error: function () {
                swal({
                    title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                    text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                    type: "error",
                    showCancelButton: !1,
                    showConfirmButton: !1,
                    allowOutsideClick: !0
                })
            }
        }), !1
    }), $("a.delete").length > 0 && $(document).on("click", "a.delete", function () {
        var a = $(this).attr("rev");
        swal({
            title: "\u0421\u0438\u0433\u0443\u0440\u043d\u0438 \u043b\u0438 \u0441\u0442\u0435?",
            text: "\u041d\u044f\u043c\u0430 \u0434\u0430 \u043c\u043e\u0436\u0435 \u0434\u0430 \u0433\u043e \u0432\u044a\u0437\u0442\u0430\u043d\u043e\u0432\u0438\u0442\u0435 \u0441\u043b\u0435\u0434 \u0438\u0437\u0442\u0440\u0438\u0432\u0430\u043d\u0435\u0442\u043e!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonColor: "#2bae21",
            confirmButtonText: "\u0414\u0430, \u0441\u0438\u0433\u0443\u0440\u0435\u043d \u0441\u044a\u043c!",
            cancelButtonText: "\u041d\u0435, \u0441\u0433\u0440\u0435\u0448\u0438\u0445!",
            closeOnConfirm: !1
        }, function () {
            $.ajax({
                url: siteDir + "Functions/Requests/delete.php", type: "POST", data: {id: a}, success: function (a) {
                    "success" == a ? window.location.reload(!0) : swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                }, error: function () {
                    swal({
                        title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                        text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                        type: "error",
                        showCancelButton: !1,
                        showConfirmButton: !1,
                        allowOutsideClick: !0
                    })
                }
            })
        })
    }), $("#more").length > 0 && $(document).on("click", "#more", function () {
        $("#all").animate({height: "toggle"}, 400, function () {
            $("#more").html($(this).is(":visible") ? "\u0441\u043a\u0440\u0438\u0439" : "\u0432\u0438\u0436")
        })
    }), $("a.filters").length > 0 && $(document).on("click", "a.filters", function () {
        $("#filters").animate({height: "toggle"})
    }), $(".height").length > 0 && $(".height").each(function () {
        var a = $(this), b = $(this).height(), c = "#" + $(this).attr("data-button"), d = $(this).attr("data-height"),
            e = "" == d || null == d || void 0 == d || "undefined" == d || 0 == d || "0" == d ? 250 : d;
        b > e ? ($(this).addClass("cut"), $(c).css("display", "block")) : ($(this).removeClass("cut"), $(c).css("display", "none")), $(document).on("click", c, function () {
            b > e && (a.removeClass("cut"), $(c).css("display", "none"))
        })
    }), $("#filters").length > 0 && $("a.color").length > 0 && $(document).on("click", "a.color", function () {
        var a = getCookie("color"), b = [];
        if (a) {
            var c = a ? JSON.parse(a) : null;
            $.isArray(c) && (b = c)
        }
        var d = encodeURIComponent($(this).attr("rel"));
        -1 != $.inArray(d, b) ? b.splice(b.indexOf(d), 1) : b.push(encodeURIComponent($(this).attr("rel"))), setCookie("color", JSON.stringify(b)), window.location.reload(!0)
    }),
    // Filters submit
    /*$("#filters").length > 0 && $("input[type=checkbox]").length > 0 && $("input[type=checkbox]").click(function () {
        var a = getCookie(this.name), b = [];
        if (a) {
            var c = a ? JSON.parse(a) : null;
            $.isArray(c) && (b = c)
        }
        if (this.checked) b.push(this.value); else for (var d = 0; d < b.length; d++) b[d] === this.value && b.splice(d, 1);
        setCookie(this.name, JSON.stringify(b)), window.location.reload(!0)
    }),*/
    ($("#fprice").length > 0 || $("#tprice").length > 0) && ($(document).on("click", "#go", function () {
        $("#fprice").val() <= 0 ? deleteCookie("fprice") : setCookie("fprice", encodeURIComponent($("#fprice").val())), $("#tprice").val() <= 0 ? deleteCookie("tprice") : setCookie("tprice", encodeURIComponent($("#tprice").val())), window.location.reload(!0)
    }), $("#fprice").keypress(function (a) {
        13 == a.which && ($("#fprice").val() <= 0 ? deleteCookie("fprice") : setCookie("fprice", encodeURIComponent($("#fprice").val())), window.location.reload(!0))
    }), $("#tprice").keypress(function (a) {
        13 == a.which && ($("#tprice").val() <= 0 ? deleteCookie("tprice") : setCookie("tprice", encodeURIComponent($("#tprice").val())), window.location.reload(!0))
    })), $("#clean").length > 0 && $(document).on("click", "#clean", function () {
        for (var a = $(this).attr("data-cookies").split(","), b = 0; b < a.length; b++) deleteCookie(a[b]);
        window.location.reload(!0)
    }), $("#content").length > 0 && $(document).on("click", "#scount", function () {
        $("#content").animate({height: "toggle"})
    }), $("#images").length > 0 && $("#images").bxSlider({
        pager: !0,
        controls: !1,
        infiniteLoop: !1,
        touchEnabled: !0,
        pagerCustom: "#thumbs",
        onSlideBefore: function (a) {
            var d = a.find(".lazy");
            d.attr("src", d.attr("data-src"))
        }
    }), $("#theight").length > 0) {
        var j = $("#theight").height();
        j > 660 ? ($("#theight").addClass("cut"), $("a.all").css("display", "block")) : ($("#theight").removeClass("cut"), $("a.all").css("display", "none")), $(document).on("click", "a.all", function () {
            j > 660 && ($("#theight").removeClass("cut"), $("a.all").css("display", "none"))
        })
    }
    if ($("a.reviews").length > 0 && $(document).on("click", "a.reviews", function () {
        $("html, body").animate({scrollTop: $("#details").offset().top - 100}, "slow", function () {
            $(".tabs a").removeClass("select"), $(".content").hide(), $("#tabtn5").addClass("select"), $("#tab5").fadeIn()
        })
    }), $("#color").length > 0 && $(document).on("click", "div.color a", function () {
        $("#color").val($(this).attr("dir")).attr("rel", $(this).attr("rev") > 0 ? $(this).attr("rev") : 0), $("#setcolor").html($(this).attr("rel")), $("div.color a").removeClass("active"), $(this).addClass("active"), calculatePrice()
    }), $("input.types").length > 0 && $("input.types").each(function () {
        var a = $(this);
        $(document).on("change", a.attr("data-id"), function () {
            var b = $("option:selected", this).attr("rel");
            a.val($(this).val()).attr("data-price", b > 0 ? b : 0), calculatePrice()
        })
    }), $("#tellsend").length > 0 && ($(document).on("click", "#tellsend", sendTell), $("#tellname,#tellmail").keypress(function (a) {
        13 == a.which && sendTell()
    })), $("#call").length > 0 && ($(document).on("click", "#call", function () {
        var a = !1;
        if ($("#color").length > 0) {
            var b = $("#color").val();
            "" == b || null == b || void 0 == b || "undefined" == b || 0 == b || "0" == b ? (a = !0, $("#cresult").css("color", "#c30027")) : $("#cresult").css("color", "#000000")
        }
        $("input.types").length > 0 && $("input.types").each(function () {
            var b = "#name" + $(this).attr("data-id").replace("#", ""), c = $(this).val();
            "" == c || null == c || void 0 == c || "undefined" == c || 0 == c || "0" == c ? (a = !0, $(b).css("color", "#c30027")) : $(b).css("color", "#000000")
        }), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043e\u0442\u0441\u0442\u0440\u0430\u043d\u0435\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."), $.fancybox.open({
            src: '<div class="sms"><div class="title">\u0411\u044a\u0440\u0437\u0430 \u043f\u043e\u0440\u044a\u0447\u043a\u0430</div>\u0412\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u0412\u0430\u0448\u0438\u044f \u0442\u0435\u043b\u0435\u0444\u043e\u043d, \u043a\u043b\u0438\u043a\u043d\u0435\u0442\u0435 \u0432\u044a\u0440\u0445\u0443 \u0431\u0443\u0442\u043e\u043d\u0430 \u041f\u043e\u0440\u044a\u0447\u0430\u0439 \u0438 \u043d\u0438\u0435 \u0449\u0435 \u0412\u0438 \u0441\u0435 \u043e\u0431\u0430\u0434\u0438\u043c!<br /><input type="text" id="person" placeholder="\u0412\u0430\u0448\u0435\u0442\u043e \u0438\u043c\u0435" /><input type="text" id="sms" placeholder="\u0422\u0435\u043b\u0435\u0444\u043e\u043d \u0437\u0430 \u0432\u0440\u044a\u0437\u043a\u0430" /><small id="smsresult"></small><a id="now" class="btn">\u041f\u043e\u0440\u044a\u0447\u0430\u0439</a></div>',
            type: "html",
            opts: {
                afterLoad: function () {
                    $("#result").removeClass("error").removeClass("loading").removeClass("success").html("")
                }
            }
        })), $("#sms").keypress(function (a) {
            13 === a.which && sendSms()
        })
    }), $(document).on("click", "#now", sendSms)), $("a.item .buy").length > 0 && $(document).on("click", "a.item .buy", function () {
        var a = Array(), b = $(this).data("id"), d = ($(this).data("name"), $(this).data("price"));
        return $("html,body").animate({scrollTop: 0}, "slow", function () {
            $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {option: "New", id: b, types: JSON.stringify(a)},
                    success: function (a) {
                        var c = a.split("|||", 2);
                        $("#cart").slideUp("toggle", function () {
                            $(this).html(c[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (c[1] > 0 ? "<p>" + c[1] + "</p>" : ""))
                        }), gtag("event", "add_to_cart", {
                            value: parseFloat(d) + parseFloat(itemColorPrice) + parseFloat(itemTypePrice),
                            items: [{id: b, google_business_vertical: "custom"}]
                        }), fbq("track", "AddToCart", {
                            content_ids: [b],
                            content_type: "product",
                            value: parseFloat(d) + parseFloat(itemColorPrice) + parseFloat(itemTypePrice),
                            currency: "BGN"
                        }), checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        }), !1
    }), $("#buy").length > 0 && $(document).on("click", "#buy", function () {
        var a = !1, b = 0, c = 0, d = Array(), e = $(this).attr("dir"),
            g = ($(this).attr("data-name"), $("#promo").length > 0 ? $("#promo").val() : $("#price").val());
        if ($("#color").length > 0) {
            var h = $("#color").val();
            c = $("#color").attr("rel"), "" == h || null == h || void 0 == h || "undefined" == h || 0 == h || "0" == h ? (a = !0, $("#cresult").css("color", "#c30027")) : (d.push(h), $("#cresult").css("color", "#000000"))
        }
        $("input.types").length > 0 && $("input.types").each(function () {
            var c = "#name" + $(this).attr("data-id").replace("#", ""), e = $(this).val();
            b += $("option:selected", this).attr("rel"), "" == e || null == e || void 0 == e || "undefined" == e || 0 == e || "0" == e ? (a = !0, $(c).css("color", "#c30027")) : (d.push(e), $(c).css("color", "#000000"))
        }), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u043e\u0442\u0441\u0442\u0440\u0430\u043d\u0435\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").html(""), $("html,body").animate({scrollTop: 0}, "slow", function () {
            $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                sendRequest && (sendRequest = !1, $.ajax({
                    url: siteDir + "Functions/Requests/bag.php",
                    type: "POST",
                    data: {option: "New", id: e, types: JSON.stringify(d)},
                    success: function (a) {
                        var d = a.split("|||", 2);
                        $("#cart").slideUp("toggle", function () {
                            $(this).html(d[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (d[1] > 0 ? "<p>" + d[1] + "</p>" : ""))
                        }), gtag("event", "add_to_cart", {
                            value: parseFloat(g) + parseFloat(c) + parseFloat(b),
                            items: [{id: e, google_business_vertical: "custom"}]
                        }), fbq("track", "AddToCart", {
                            content_ids: [e],
                            content_type: "product",
                            value: parseFloat(g) + parseFloat(c) + parseFloat(b),
                            currency: "BGN"
                        }), checkCode = !0, sendRequest = !0
                    },
                    error: function () {
                        $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                    }
                }))
            })
        }))
    }), $("a.like").length > 0 && $(document).on("click", "a.like", function () {
        var a = $(this).attr("rev"), b = $(this).attr("data-name");
        $(this).removeClass("yes").removeClass("no").html(loadIcon), $.ajax({
            url: siteDir + "Functions/Requests/like.php", type: "POST", data: {id: a}, success: function (c) {
                "no" == c || "yes" == c ? "yes" == c ? ($("a.like").removeClass("yes").removeClass("no").addClass(c).html("<em></em>\u041f\u0440\u043e\u0434\u0443\u043a\u0442\u044a\u0442 \u0435 \u0445\u0430\u0440\u0435\u0441\u0430\u043d"), fbq("track", "AddToWishlist", {
                    content_name: b,
                    content_ids: [a],
                    content_type: "product"
                })) : $("a.like").removeClass("yes").removeClass("no").addClass(c).html("<em></em>\u0425\u0430\u0440\u0435\u0441\u0430\u0439 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0430") : swal({
                    title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                    text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                    type: "error",
                    showCancelButton: !1,
                    showConfirmButton: !1,
                    allowOutsideClick: !0
                })
            }, error: function () {
                swal({
                    title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
                    text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
                    type: "error",
                    showCancelButton: !1,
                    showConfirmButton: !1,
                    allowOutsideClick: !0
                })
            }
        })
    }), $('[data-fancybox="share"]').length > 0 && $('[data-fancybox="share"]').fancybox({
        toolbar: !0,
        smallBtn: !1,
        buttons: ["close"],
        hash: !1
    }), $("#itemsend").length > 0 && ($(document).on("click", "#itemsend", sendItemSend), $("#persone,#mail,#phone,#text").keypress(function (a) {
        13 == a.which && sendItemSend()
    })), $("#reviewsend").length > 0 && ($("div.add em").hover(function () {
        setStars($(this).attr("dir"))
    }, function () {
        setStars($("#reating").val())
    }), $(document).on("click", "div.add em", function () {
        var a = $(this).attr("dir"), b = $(this).attr("title");
        setStars(a), $("#reating").val(a), $("#startxt").html(b)
    }), $(document).on("click", "#reviewsend", sendReview), $("#review").keypress(function (a) {
        13 == a.which && sendReview()
    })), $("#cart").length > 0 && $(document).on("keyup", "#code", function () {
        var a = $(this).val();
        a.length >= 5 && 1 == checkCode && (checkCode = !1, $(this).prop("disabled", !0), $("#coderesult").addClass("loading").html(loadIcon + "\u041f\u0440\u043e\u0432\u0435\u0440\u043a\u0430 \u043d\u0430 \u043a\u043e\u0434\u0430 ..."), $.ajax({
            url: siteDir + "Functions/Requests/code.php", type: "POST", data: {code: a}, success: function (a) {
                checkCode = !0, $("#coderesult").removeClass("error").removeClass("success").removeClass("loading"), "error" == a ? ($("#code").prop("disabled", !1), $("#coderesult").addClass("error").html(errorIcon + "\u041a\u043e\u0434\u044a\u0442 \u043d\u0435 \u0441\u044a\u0449\u0435\u0441\u0442\u0432\u0443\u0432\u0430!")) : "used" == a ? ($("#code").prop("disabled", !1).val(""), $("#coderesult").addClass("error").html(errorIcon + "\u041a\u043e\u0434\u044a\u0442 \u0432\u0435\u0447\u0435 \u0435 \u0438\u0437\u043f\u043e\u0437\u043b\u0432\u0430\u043d!")) : "time" == a ? ($("#code").prop("disabled", !1).val(""), $("#coderesult").addClass("error").html(errorIcon + "\u0418\u0437\u0442\u0435\u043a\u044a\u043b \u043a\u043e\u0434!")) : $("#cart").slideUp("toggle", function () {
                    $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
                        sendRequest && (sendRequest = !1, $.ajax({
                            url: siteDir + "Functions/Requests/bag.php",
                            type: "POST",
                            data: {option: "Show", page: selectPage},
                            success: function (a) {
                                var b = a.split("|||", 2);
                                $("#cart").slideUp("toggle", function () {
                                    $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""))
                                }), checkCode = !0, sendRequest = !0
                            },
                            error: function () {
                                $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041f\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043f\u0430\u0437\u0430\u0440\u0441\u043a\u0430\u0442\u0430 \u0441\u0438 \u043a\u043e\u043b\u0438\u0447\u043a\u0430 \u043e\u0442\u043d\u043e\u0432\u043e.</span>").slideDown("toggle"), sendRequest = !0
                            }
                        }))
                    })
                })
            }, error: function () {
                checkCode = !0, $("#code").prop("disabled", !1).val(""), $("#coderesult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041c\u043e\u043b\u044f, \u0432\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u0442\u0435\u043a\u0441\u0442 \u0432 \u043f\u043e\u043b\u0435\u0442\u043e!")
            }
        }))
    }), $("input[name=delivery]").length > 0 && $("input[name=delivery]").change(function () {
        var c = ($(this).attr("dir"), $(this).attr("lang"), $(this).attr("data-price"));
        $("#fdelivery").val(c), $("#dprice").html("<strong>\u0414\u043e\u0441\u0442\u0430\u0432\u043a\u0430</strong>" + numberFormat(parseFloat(c), 2, ".", "") + " \u043b\u0432."), calculateTotal(), $("#shippinaddress, #shippinoffice").removeClass("show").hide(), 1 == $(this).attr("dir") ? $("#shippinoffice").show() : ($("#shippinaddress").show(), $("input[name=shipping]").length < 2 && $("#shippinaddress").children(".shipping").show())
    }), $("input[name=shipping]").length > 0 && $("input[name=shipping]").change(function () {
        "add" === $("input[name=shipping]:checked").val() && $("div.shipping").is(":hidden") ? $("div.shipping").animate({height: "toggle"}) : $("div.shipping").is(":visible") && $("div.shipping").animate({height: "toggle"})
    }), $("#office").length > 0 && ($("#office").select2({
        placeholder: "\u041c\u043e\u043b\u044f \u043f\u043e\u0441\u043e\u0447\u0435\u0442\u0435 \u0438\u043c\u0435\u0442\u043e \u043d\u0430 \u043e\u0444\u0438\u0441\u0430 \u0437\u0430 \u0434\u043e\u0441\u0442\u0430\u0432\u043a\u0430",
        minimumInputLength: 3,
        ajax: {
            url: siteDir + "Functions/Requests/offices.php", dataType: "json", delay: 250, data: function (a) {
                var b = $("input[name=delivery]:checked").attr("lang");
                return {search: a.term, type: b}
            }, processResults: function (a) {
                return {
                    results: $.map(a, function (a) {
                        var b = "";
                        return "" !== a.zip && null !== a.zip && void 0 !== a.zip && "undefined" !== a.zip && (b += a.zip + ", "), "" !== a.type && null !== a.type && void 0 !== a.type && "undefined" !== a.type && (b += a.type + " "), b += a.name, "" !== a.address && null !== a.address && void 0 !== a.address && "undefined" !== a.address && (b += ", " + a.address), "" !== a.municipality && null !== a.municipality && void 0 !== a.municipality && "undefined" !== a.municipality && (b += ", " + a.municipality), "" !== a.region && null !== a.region && void 0 !== a.region && "undefined" !== a.region && (b += ", " + a.region), {
                            id: a.id,
                            text: b
                        }
                    })
                }
            }
        },
        language: {
            inputTooShort: function () {
                return "\u0412\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u043f\u043e\u0432\u0435\u0447\u0435 \u0441\u0438\u043c\u0432\u043e\u043b\u0438"
            }, inputTooLong: function () {
                return "\u041f\u0440\u0435\u043a\u0430\u043b\u0435\u043d\u043e \u0434\u044a\u043b\u044a\u0433 \u043a\u0440\u0438\u0442\u0435\u0440\u0438 \u043d\u0430 \u0442\u044a\u0440\u0441\u0435\u043d\u0435"
            }, errorLoading: function () {
                return "\u0413\u0440\u0435\u0448\u043a\u0430 \u0441\u044a\u0441 \u0437\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435\u0442\u043e \u043d\u0430 \u0440\u0435\u0437\u0443\u043b\u0442\u0430\u0442\u0438\u0442\u0435"
            }, loadingMore: function () {
                return "\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 \u043d\u0430 \u043e\u0449\u0435 \u0440\u0435\u0437\u0443\u043b\u0442\u0430\u0442\u0438"
            }, noResults: function () {
                return "\u041d\u044f\u043c\u0430 \u043e\u0442\u043a\u0440\u0438\u0442\u0438 \u0440\u0435\u0437\u0443\u043b\u0442\u0430\u0442\u0438"
            }, searching: function () {
                return "\u0422\u044a\u0440\u0441\u0435\u043d\u0435..."
            }, maximumSelected: function () {
                return "\u0413\u0440\u0435\u0448\u043a\u0430 \u0441\u044a\u0441 \u0437\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435\u0442\u043e \u043d\u0430 \u0440\u0435\u0437\u0443\u043b\u0442\u0430\u0442\u0438\u0442\u0435"
            }
        }
    }), $("#office").on("change", function () {
        $("#officename").val($("#office option[value='" + $("#office").select2("val") + "']").text())
    })), $("input[name=billing]").length > 0 && $("input[name=billing]").change(function () {
        "add" === $("input[name=billing]:checked").val() && $("div.billing").is(":hidden") ? $("div.billing").animate({height: "toggle"}) : $("div.billing").is(":visible") && $("div.billing").animate({height: "toggle"})
    }), $("#ordered").length > 0 && ($(document).on("click", "#ordered", sendOrder), $("#name, #surname, #mail, #phone, #icompany #ivat, #istate, #icity, #izip, #iaddress, #dstate, #dcity, #dzip, #daddress").keypress(function (a) {
        13 === a.which && sendOrder()
    })), $("#ppform").length > 0 && $("#ppform").submit(), $("#timer").length > 0) var k = new Date("Nov 20, 2020 0:0:0").getTime(),
        l = setInterval(function () {
            var a = (new Date).getTime(), b = k - a, c = Math.floor(b / 864e5), d = Math.floor(b % 864e5 / 36e5),
                e = Math.floor(b % 36e5 / 6e4), f = Math.floor(b % 6e4 / 1e3);
            document.getElementById("timer").innerHTML = "<strong>" + c + "</strong>" + (1 == c ? " \u0434\u0435\u043d " : " \u0434\u0435\u043d\u0430 ") + "<strong>" + d + "</strong>" + (1 == d ? " \u0447\u0430\u0441 " : " \u0447\u0430\u0441\u0430 ") + "<strong>" + e + "</strong>" + (1 == e ? " \u043c\u0438\u043d\u0443\u0442\u0430 " : " \u043c\u0438\u043d\u0443\u0442\u0438 ") + "<strong>" + f + "</strong>" + (1 == f ? " \u0441\u0435\u043a\u0443\u043d\u0434\u0430" : " \u0441\u0435\u043a\u0443\u043d\u0434\u0438"), b < 0 && (clearInterval(l), window.location.reload(!0))
        }, 1e3);
    actualWidth < 801 && ($(window).scroll(function () {
        $("html").scrollTop() > 50 || $("body").scrollTop() > 50 || $(window).scrollTop() > 50 ? $("#callus").show() : $("#callus").hide()
    }), $("a.smenu").length > 0 && $("a.smenu").removeAttr("href")), $(document).on("click", "a.smenu", function () {
        var a = $(this).parent();
        $(this).children("span").children("p").html(a.children("aside").is(":visible") ? "+" : "-"), a.children("aside").animate({height: "toggle"})
    }), $(".clever-link").length > 0 && $(".clever-link").click(function () {
        return window.open($(this).data("link"), "_self"), !1
    }), $(".social-link").length > 0 && $(".social-link").click(function () {
        return window.open($(this).data("link"), "_blank"), !1
    })
}), window.dataLayer = window.dataLayer || [], gtag("js", new Date), gtag("config", "UA-23386526-23"), !function (a, b, c, d, e, f, g) {
    a.fbq || (e = a.fbq = function () {
        e.callMethod ? e.callMethod.apply(e, arguments) : e.queue.push(arguments)
    }, a._fbq || (a._fbq = e), e.push = e, e.loaded = !0, e.version = "2.0", e.queue = [], f = b.createElement(c), f.async = !0, f.src = d, g = b.getElementsByTagName(c)[0], g.parentNode.insertBefore(f, g))
}(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js"), fbq("init", "872783643158228"), fbq("track", "PageView");