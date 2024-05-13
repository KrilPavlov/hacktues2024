<<<<<<< HEAD
/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!****************************************!*\
  !*** ./resources/assets/js/sliders.js ***!
  \****************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : String(i); }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
$(document).ready(function () {
  // Sliders 
  !function (t) {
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
      onSliderLoad: function onSliderLoad() {
        return !0;
      },
      onSlideBefore: function onSlideBefore() {
        return !0;
      },
      onSlideAfter: function onSlideAfter() {
        return !0;
      },
      onSlideNext: function onSlideNext() {
        return !0;
      },
      onSlidePrev: function onSlidePrev() {
        return !0;
      },
      onSliderResize: function onSliderResize() {
        return !0;
      }
    };
    t.fn.bxSlider = function (n) {
      if (0 === this.length) return this;
      if (this.length > 1) return this.each(function () {
        t(this).bxSlider(n);
      }), this;
      var s = {},
        o = this,
        r = t(window).width(),
        a = t(window).height();
      if (!t(o).data("bxSlider")) {
        var l = function l() {
            t(o).data("bxSlider") || (s.settings = t.extend({}, e, n), s.settings.slideWidth = parseInt(s.settings.slideWidth), s.children = o.children(s.settings.slideSelector), s.children.length < s.settings.minSlides && (s.settings.minSlides = s.children.length), s.children.length < s.settings.maxSlides && (s.settings.maxSlides = s.children.length), s.settings.randomStart && (s.settings.startSlide = Math.floor(Math.random() * s.children.length)), s.active = {
              index: s.settings.startSlide
            }, s.carousel = s.settings.minSlides > 1 || s.settings.maxSlides > 1, s.carousel && (s.settings.preloadImages = "all"), s.minThreshold = s.settings.minSlides * s.settings.slideWidth + (s.settings.minSlides - 1) * s.settings.slideMargin, s.maxThreshold = s.settings.maxSlides * s.settings.slideWidth + (s.settings.maxSlides - 1) * s.settings.slideMargin, s.working = !1, s.controls = {}, s.interval = null, s.animProp = "vertical" === s.settings.mode ? "top" : "left", s.usingCSS = s.settings.useCSS && "fade" !== s.settings.mode && function () {
              for (var t = document.createElement("div"), e = ["WebkitPerspective", "MozPerspective", "OPerspective", "msPerspective"], i = 0; i < e.length; i++) if (void 0 !== t.style[e[i]]) return s.cssPrefix = e[i].replace("Perspective", "").toLowerCase(), s.animProp = "-" + s.cssPrefix + "-transform", !0;
              return !1;
            }(), "vertical" === s.settings.mode && (s.settings.maxSlides = s.settings.minSlides), o.data("origStyle", o.attr("style")), o.children(s.settings.slideSelector).each(function () {
              t(this).data("origStyle", t(this).attr("style"));
            }), d());
          },
          d = function d() {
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
              "float": "horizontal" === s.settings.mode ? "left" : "none",
              listStyle: "none",
              position: "relative"
            }), s.children.css("width", h()), "horizontal" === s.settings.mode && s.settings.slideMargin > 0 && s.children.css("marginRight", s.settings.slideMargin), "vertical" === s.settings.mode && s.settings.slideMargin > 0 && s.children.css("marginBottom", s.settings.slideMargin), "fade" === s.settings.mode && (s.children.css({
              position: "absolute",
              zIndex: 0,
              display: "none"
            }), s.children.eq(s.settings.startSlide).css({
              zIndex: s.settings.slideZIndex,
              display: "block"
            })), s.controls.el = t('<div class="bx-controls" />'), s.settings.captions && P(), s.active.last = s.settings.startSlide === f() - 1, s.settings.video && o.fitVids(), ("all" === s.settings.preloadImages || s.settings.ticker) && (e = s.children), s.settings.ticker ? s.settings.pager = !1 : (s.settings.controls && C(), s.settings.auto && s.settings.autoControls && T(), s.settings.pager && w(), (s.settings.controls || s.settings.autoControls || s.settings.pager) && s.viewport.after(s.controls.el)), c(e, g);
          },
          c = function c(e, i) {
            var n = e.find('img:not([src=""]), iframe').length,
              s = 0;
            return 0 === n ? void i() : void e.find('img:not([src=""]), iframe').each(function () {
              t(this).one("load error", function () {
                ++s === n && i();
              }).each(function () {
                this.complete && t(this).trigger("load");
              });
            });
          },
          g = function g() {
            if (s.settings.infiniteLoop && "fade" !== s.settings.mode && !s.settings.ticker) {
              var e = "vertical" === s.settings.mode ? s.settings.minSlides : s.settings.maxSlides,
                i = s.children.slice(0, e).clone(!0).addClass("bx-clone"),
                n = s.children.slice(-e).clone(!0).addClass("bx-clone");
              s.settings.ariaHidden && (i.attr("aria-hidden", !0), n.attr("aria-hidden", !0)), o.append(i).prepend(n);
            }
            s.loader.remove(), m(), "vertical" === s.settings.mode && (s.settings.adaptiveHeight = !0), s.viewport.height(p()), o.redrawSlider(), s.settings.onSliderLoad.call(o, s.active.index), s.initialized = !0, s.settings.responsive && t(window).bind("resize", Z), s.settings.auto && s.settings.autoStart && (f() > 1 || s.settings.autoSlideForOnePage) && H(), s.settings.ticker && W(), s.settings.pager && I(s.settings.startSlide), s.settings.controls && D(), s.settings.touchEnabled && !s.settings.ticker && N(), s.settings.keyboardEnabled && !s.settings.ticker && t(document).keydown(F);
          },
          p = function p() {
            var e = 0,
              n = t();
            if ("vertical" === s.settings.mode || s.settings.adaptiveHeight) {
              if (s.carousel) {
                var o = 1 === s.settings.moveSlides ? s.active.index : s.active.index * x();
                for (n = s.children.eq(o), i = 1; i <= s.settings.maxSlides - 1; i++) n = o + i >= s.children.length ? n.add(s.children.eq(i - 1)) : n.add(s.children.eq(o + i));
              } else n = s.children.eq(s.active.index);
            } else n = s.children;
            return "vertical" === s.settings.mode ? (n.each(function (i) {
              e += t(this).outerHeight();
            }), s.settings.slideMargin > 0 && (e += s.settings.slideMargin * (s.settings.minSlides - 1))) : e = Math.max.apply(Math, n.map(function () {
              return t(this).outerHeight(!1);
            }).get()), "border-box" === s.viewport.css("box-sizing") ? e += parseFloat(s.viewport.css("padding-top")) + parseFloat(s.viewport.css("padding-bottom")) + parseFloat(s.viewport.css("border-top-width")) + parseFloat(s.viewport.css("border-bottom-width")) : "padding-box" === s.viewport.css("box-sizing") && (e += parseFloat(s.viewport.css("padding-top")) + parseFloat(s.viewport.css("padding-bottom"))), e;
          },
          u = function u() {
            var t = "100%";
            return s.settings.slideWidth > 0 && (t = "horizontal" === s.settings.mode ? s.settings.maxSlides * s.settings.slideWidth + (s.settings.maxSlides - 1) * s.settings.slideMargin : s.settings.slideWidth), t;
          },
          h = function h() {
            var t = s.settings.slideWidth,
              e = s.viewport.width();
            if (0 === s.settings.slideWidth || s.settings.slideWidth > e && !s.carousel || "vertical" === s.settings.mode) t = e;else if (s.settings.maxSlides > 1 && "horizontal" === s.settings.mode) {
              if (e > s.maxThreshold) return t;
              e < s.minThreshold ? t = (e - s.settings.slideMargin * (s.settings.minSlides - 1)) / s.settings.minSlides : s.settings.shrinkItems && (t = Math.floor((e + s.settings.slideMargin) / Math.ceil((e + s.settings.slideMargin) / (t + s.settings.slideMargin)) - s.settings.slideMargin));
            }
            return t;
          },
          v = function v() {
            var t = 1,
              e = null;
            return "horizontal" === s.settings.mode && s.settings.slideWidth > 0 ? s.viewport.width() < s.minThreshold ? t = s.settings.minSlides : s.viewport.width() > s.maxThreshold ? t = s.settings.maxSlides : (e = s.children.first().width() + s.settings.slideMargin, t = Math.floor((s.viewport.width() + s.settings.slideMargin) / e)) : "vertical" === s.settings.mode && (t = s.settings.minSlides), t;
          },
          f = function f() {
            var t = 0,
              e = 0,
              i = 0;
            if (s.settings.moveSlides > 0) {
              if (s.settings.infiniteLoop) t = Math.ceil(s.children.length / x());else for (; e < s.children.length;) ++t, e = i + v(), i += s.settings.moveSlides <= v() ? s.settings.moveSlides : v();
            } else t = Math.ceil(s.children.length / v());
            return t;
          },
          x = function x() {
            return s.settings.moveSlides > 0 && s.settings.moveSlides <= v() ? s.settings.moveSlides : v();
          },
          m = function m() {
            var t, e, i;
            s.children.length > s.settings.maxSlides && s.active.last && !s.settings.infiniteLoop ? "horizontal" === s.settings.mode ? (e = s.children.last(), t = e.position(), S(-(t.left - (s.viewport.width() - e.outerWidth())), "reset", 0)) : "vertical" === s.settings.mode && (i = s.children.length - s.settings.minSlides, t = s.children.eq(i).position(), S(-t.top, "reset", 0)) : (t = s.children.eq(s.active.index * x()).position(), s.active.index === f() - 1 && (s.active.last = !0), void 0 !== t && ("horizontal" === s.settings.mode ? S(-t.left, "reset", 0) : "vertical" === s.settings.mode && S(-t.top, "reset", 0)));
          },
          S = function S(e, i, n, r) {
            var a, l;
            s.usingCSS ? (l = "vertical" === s.settings.mode ? "translate3d(0, " + e + "px, 0)" : "translate3d(" + e + "px, 0, 0)", o.css("-" + s.cssPrefix + "-transition-duration", n / 1e3 + "s"), "slide" === i ? (o.css(s.animProp, l), 0 !== n ? o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd", function (e) {
              t(e.target).is(o) && (o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"), q());
            }) : q()) : "reset" === i ? o.css(s.animProp, l) : "ticker" === i && (o.css("-" + s.cssPrefix + "-transition-timing-function", "linear"), o.css(s.animProp, l), 0 !== n ? o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd", function (e) {
              t(e.target).is(o) && (o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"), S(r.resetValue, "reset", 0), L());
            }) : (S(r.resetValue, "reset", 0), L()))) : (a = {}, a[s.animProp] = e, "slide" === i ? o.animate(a, n, s.settings.easing, function () {
              q();
            }) : "reset" === i ? o.css(s.animProp, e) : "ticker" === i && o.animate(a, n, "linear", function () {
              S(r.resetValue, "reset", 0), L();
            }));
          },
          b = function b() {
            for (var e = "", i = "", n = f(), o = 0; o < n; o++) i = "", s.settings.buildPager && t.isFunction(s.settings.buildPager) || s.settings.pagerCustom ? (i = s.settings.buildPager(o), s.pagerEl.addClass("bx-custom-pager")) : (i = o + 1, s.pagerEl.addClass("bx-default-pager")), e += '<div class="bx-pager-item"><a href="" data-slide-index="' + o + '" class="bx-pager-link">' + i + "</a></div>";
            s.pagerEl.html(e);
          },
          w = function w() {
            s.settings.pagerCustom ? s.pagerEl = t(s.settings.pagerCustom) : (s.pagerEl = t('<div class="bx-pager" />'), s.settings.pagerSelector ? t(s.settings.pagerSelector).html(s.pagerEl) : s.controls.el.addClass("bx-has-pager").append(s.pagerEl), b()), s.pagerEl.on("click touchend", "a", z);
          },
          C = function C() {
            s.controls.next = t('<a class="bx-next" href="">' + s.settings.nextText + "</a>"), s.controls.prev = t('<a class="bx-prev" href="">' + s.settings.prevText + "</a>"), s.controls.next.bind("click touchend", E), s.controls.prev.bind("click touchend", k), s.settings.nextSelector && t(s.settings.nextSelector).append(s.controls.next), s.settings.prevSelector && t(s.settings.prevSelector).append(s.controls.prev), s.settings.nextSelector || s.settings.prevSelector || (s.controls.directionEl = t('<div class="bx-controls-direction" />'), s.controls.directionEl.append(s.controls.prev).append(s.controls.next), s.controls.el.addClass("bx-has-controls-direction").append(s.controls.directionEl));
          },
          T = function T() {
            s.controls.start = t('<div class="bx-controls-auto-item"><a class="bx-start" href="">' + s.settings.startText + "</a></div>"), s.controls.stop = t('<div class="bx-controls-auto-item"><a class="bx-stop" href="">' + s.settings.stopText + "</a></div>"), s.controls.autoEl = t('<div class="bx-controls-auto" />'), s.controls.autoEl.on("click", ".bx-start", M), s.controls.autoEl.on("click", ".bx-stop", y), s.settings.autoControlsCombine ? s.controls.autoEl.append(s.controls.start) : s.controls.autoEl.append(s.controls.start).append(s.controls.stop), s.settings.autoControlsSelector ? t(s.settings.autoControlsSelector).html(s.controls.autoEl) : s.controls.el.addClass("bx-has-controls-auto").append(s.controls.autoEl), A(s.settings.autoStart ? "stop" : "start");
          },
          P = function P() {
            s.children.each(function (e) {
              var i = t(this).find("img:first").attr("title");
              void 0 !== i && ("" + i).length && t(this).append('<div class="bx-caption"><span>' + i + "</span></div>");
            });
          },
          E = function E(t) {
            t.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), o.goToNextSlide());
          },
          k = function k(t) {
            t.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), o.goToPrevSlide());
          },
          M = function M(t) {
            o.startAuto(), t.preventDefault();
          },
          y = function y(t) {
            o.stopAuto(), t.preventDefault();
          },
          z = function z(e) {
            var i, n;
            e.preventDefault(), s.controls.el.hasClass("disabled") || (s.settings.auto && s.settings.stopAutoOnClick && o.stopAuto(), i = t(e.currentTarget), void 0 !== i.attr("data-slide-index") && (n = parseInt(i.attr("data-slide-index")), n !== s.active.index && o.goToSlide(n)));
          },
          I = function I(e) {
            var i = s.children.length;
            return "short" === s.settings.pagerType ? (s.settings.maxSlides > 1 && (i = Math.ceil(s.children.length / s.settings.maxSlides)), void s.pagerEl.html(e + 1 + s.settings.pagerShortSeparator + i)) : (s.pagerEl.find("a").removeClass("active"), void s.pagerEl.each(function (i, n) {
              t(n).find("a").eq(e).addClass("active");
            }));
          },
          q = function q() {
            if (s.settings.infiniteLoop) {
              var t = "";
              0 === s.active.index ? t = s.children.eq(0).position() : s.active.index === f() - 1 && s.carousel ? t = s.children.eq((f() - 1) * x()).position() : s.active.index === s.children.length - 1 && (t = s.children.eq(s.children.length - 1).position()), t && ("horizontal" === s.settings.mode ? S(-t.left, "reset", 0) : "vertical" === s.settings.mode && S(-t.top, "reset", 0));
            }
            s.working = !1, s.settings.onSlideAfter.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index);
          },
          A = function A(t) {
            s.settings.autoControlsCombine ? s.controls.autoEl.html(s.controls[t]) : (s.controls.autoEl.find("a").removeClass("active"), s.controls.autoEl.find("a:not(.bx-" + t + ")").addClass("active"));
          },
          D = function D() {
            1 === f() ? (s.controls.prev.addClass("disabled"), s.controls.next.addClass("disabled")) : !s.settings.infiniteLoop && s.settings.hideControlOnEnd && (0 === s.active.index ? (s.controls.prev.addClass("disabled"), s.controls.next.removeClass("disabled")) : s.active.index === f() - 1 ? (s.controls.next.addClass("disabled"), s.controls.prev.removeClass("disabled")) : (s.controls.prev.removeClass("disabled"), s.controls.next.removeClass("disabled")));
          },
          H = function H() {
            if (s.settings.autoDelay > 0) {
              setTimeout(o.startAuto, s.settings.autoDelay);
            } else o.startAuto(), t(window).focus(function () {
              o.startAuto();
            }).blur(function () {
              o.stopAuto();
            });
            s.settings.autoHover && o.hover(function () {
              s.interval && (o.stopAuto(!0), s.autoPaused = !0);
            }, function () {
              s.autoPaused && (o.startAuto(!0), s.autoPaused = null);
            });
          },
          W = function W() {
            var e,
              i,
              n,
              r,
              a,
              l,
              d,
              c,
              g = 0;
            "next" === s.settings.autoDirection ? o.append(s.children.clone().addClass("bx-clone")) : (o.prepend(s.children.clone().addClass("bx-clone")), e = s.children.first().position(), g = "horizontal" === s.settings.mode ? -e.left : -e.top), S(g, "reset", 0), s.settings.pager = !1, s.settings.controls = !1, s.settings.autoControls = !1, s.settings.tickerHover && (s.usingCSS ? (r = "horizontal" === s.settings.mode ? 4 : 5, s.viewport.hover(function () {
              i = o.css("-" + s.cssPrefix + "-transform"), n = parseFloat(i.split(",")[r]), S(n, "reset", 0);
            }, function () {
              c = 0, s.children.each(function (e) {
                c += "horizontal" === s.settings.mode ? t(this).outerWidth(!0) : t(this).outerHeight(!0);
              }), a = s.settings.speed / c, l = "horizontal" === s.settings.mode ? "left" : "top", d = a * (c - Math.abs(parseInt(n))), L(d);
            })) : s.viewport.hover(function () {
              o.stop();
            }, function () {
              c = 0, s.children.each(function (e) {
                c += "horizontal" === s.settings.mode ? t(this).outerWidth(!0) : t(this).outerHeight(!0);
              }), a = s.settings.speed / c, l = "horizontal" === s.settings.mode ? "left" : "top", d = a * (c - Math.abs(parseInt(o.css(l)))), L(d);
            })), L();
          },
          L = function L(t) {
            var e,
              i,
              n,
              r = t ? t : s.settings.speed,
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
            }, S(e, "ticker", r, n);
          },
          O = function O(e) {
            var i = t(window),
              n = {
                top: i.scrollTop(),
                left: i.scrollLeft()
              },
              s = e.offset();
            return n.right = n.left + i.width(), n.bottom = n.top + i.height(), s.right = s.left + e.outerWidth(), s.bottom = s.top + e.outerHeight(), !(n.right < s.left || n.left > s.right || n.bottom < s.top || n.top > s.bottom);
          },
          F = function F(t) {
            var e = document.activeElement.tagName.toLowerCase(),
              i = "input|textarea",
              n = new RegExp(e, ["i"]),
              s = n.exec(i);
            if (null == s && O(o)) {
              if (39 === t.keyCode) return E(t), !1;
              if (37 === t.keyCode) return k(t), !1;
            }
          },
          N = function N() {
            s.touch = {
              start: {
                x: 0,
                y: 0
              },
              end: {
                x: 0,
                y: 0
              }
            }, s.viewport.bind("touchstart MSPointerDown pointerdown", X), s.viewport.on("click", ".bxslider a", function (t) {
              s.viewport.hasClass("click-disabled") && (t.preventDefault(), s.viewport.removeClass("click-disabled"));
            });
          },
          X = function X(t) {
            if (s.controls.el.addClass("disabled"), s.working) t.preventDefault(), s.controls.el.removeClass("disabled");else {
              s.touch.originalPos = o.position();
              var e = t.originalEvent,
                i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e];
              s.touch.start.x = i[0].pageX, s.touch.start.y = i[0].pageY, s.viewport.get(0).setPointerCapture && (s.pointerId = e.pointerId, s.viewport.get(0).setPointerCapture(s.pointerId)), s.viewport.bind("touchmove MSPointerMove pointermove", V), s.viewport.bind("touchend MSPointerUp pointerup", R), s.viewport.bind("MSPointerCancel pointercancel", Y);
            }
          },
          Y = function Y(t) {
            S(s.touch.originalPos.left, "reset", 0), s.controls.el.removeClass("disabled"), s.viewport.unbind("MSPointerCancel pointercancel", Y), s.viewport.unbind("touchmove MSPointerMove pointermove", V), s.viewport.unbind("touchend MSPointerUp pointerup", R), s.viewport.get(0).releasePointerCapture && s.viewport.get(0).releasePointerCapture(s.pointerId);
          },
          V = function V(t) {
            var e = t.originalEvent,
              i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e],
              n = Math.abs(i[0].pageX - s.touch.start.x),
              o = Math.abs(i[0].pageY - s.touch.start.y),
              r = 0,
              a = 0;
            3 * n > o && s.settings.preventDefaultSwipeX ? t.preventDefault() : 3 * o > n && s.settings.preventDefaultSwipeY && t.preventDefault(), "fade" !== s.settings.mode && s.settings.oneToOneTouch && ("horizontal" === s.settings.mode ? (a = i[0].pageX - s.touch.start.x, r = s.touch.originalPos.left + a) : (a = i[0].pageY - s.touch.start.y, r = s.touch.originalPos.top + a), S(r, "reset", 0));
          },
          R = function R(t) {
            s.viewport.unbind("touchmove MSPointerMove pointermove", V), s.controls.el.removeClass("disabled");
            var e = t.originalEvent,
              i = "undefined" != typeof e.changedTouches ? e.changedTouches : [e],
              n = 0,
              r = 0;
            s.touch.end.x = i[0].pageX, s.touch.end.y = i[0].pageY, "fade" === s.settings.mode ? (r = Math.abs(s.touch.start.x - s.touch.end.x), r >= s.settings.swipeThreshold && (s.touch.start.x > s.touch.end.x ? o.goToNextSlide() : o.goToPrevSlide(), o.stopAuto())) : ("horizontal" === s.settings.mode ? (r = s.touch.end.x - s.touch.start.x, n = s.touch.originalPos.left) : (r = s.touch.end.y - s.touch.start.y, n = s.touch.originalPos.top), !s.settings.infiniteLoop && (0 === s.active.index && r > 0 || s.active.last && r < 0) ? S(n, "reset", 200) : Math.abs(r) >= s.settings.swipeThreshold ? (r < 0 ? o.goToNextSlide() : o.goToPrevSlide(), o.stopAuto()) : S(n, "reset", 200)), s.viewport.unbind("touchend MSPointerUp pointerup", R), s.viewport.get(0).releasePointerCapture && s.viewport.get(0).releasePointerCapture(s.pointerId);
          },
          Z = function Z(e) {
            if (s.initialized) if (s.working) window.setTimeout(Z, 10);else {
              var i = t(window).width(),
                n = t(window).height();
              r === i && a === n || (r = i, a = n, o.redrawSlider(), s.settings.onSliderResize.call(o, s.active.index));
            }
          },
          B = function B(t) {
            var e = v();
            s.settings.ariaHidden && !s.settings.ticker && (s.children.attr("aria-hidden", "true"), s.children.slice(t, t + e).attr("aria-hidden", "false"));
          },
          U = function U(t) {
            return t < 0 ? s.settings.infiniteLoop ? f() - 1 : s.active.index : t >= f() ? s.settings.infiniteLoop ? 0 : s.active.index : t;
          };
        return o.goToSlide = function (e, i) {
          var n,
            r,
            a,
            l,
            d = !0,
            c = 0,
            g = {
              left: 0,
              top: 0
            },
            u = null;
          if (s.oldIndex = s.active.index, s.active.index = U(e), !s.working && s.active.index !== s.oldIndex) {
            if (s.working = !0, d = s.settings.onSlideBefore.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index), "undefined" != typeof d && !d) return s.active.index = s.oldIndex, void (s.working = !1);
            "next" === i ? s.settings.onSlideNext.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index) || (d = !1) : "prev" === i && (s.settings.onSlidePrev.call(o, s.children.eq(s.active.index), s.oldIndex, s.active.index) || (d = !1)), s.active.last = s.active.index >= f() - 1, (s.settings.pager || s.settings.pagerCustom) && I(s.active.index), s.settings.controls && D(), "fade" === s.settings.mode ? (s.settings.adaptiveHeight && s.viewport.height() !== p() && s.viewport.animate({
              height: p()
            }, s.settings.adaptiveHeightSpeed), s.children.filter(":visible").fadeOut(s.settings.speed).css({
              zIndex: 0
            }), s.children.eq(s.active.index).css("zIndex", s.settings.slideZIndex + 1).fadeIn(s.settings.speed, function () {
              t(this).css("zIndex", s.settings.slideZIndex), q();
            })) : (s.settings.adaptiveHeight && s.viewport.height() !== p() && s.viewport.animate({
              height: p()
            }, s.settings.adaptiveHeightSpeed), !s.settings.infiniteLoop && s.carousel && s.active.last ? "horizontal" === s.settings.mode ? (u = s.children.eq(s.children.length - 1), g = u.position(), c = s.viewport.width() - u.outerWidth()) : (n = s.children.length - s.settings.minSlides, g = s.children.eq(n).position()) : s.carousel && s.active.last && "prev" === i ? (r = 1 === s.settings.moveSlides ? s.settings.maxSlides - x() : (f() - 1) * x() - (s.children.length - s.settings.maxSlides), u = o.children(".bx-clone").eq(r), g = u.position()) : "next" === i && 0 === s.active.index ? (g = o.find("> .bx-clone").eq(s.settings.maxSlides).position(), s.active.last = !1) : e >= 0 && (l = e * parseInt(x()), g = s.children.eq(l).position()), "undefined" != typeof g ? (a = "horizontal" === s.settings.mode ? -(g.left - c) : -g.top, S(a, "slide", s.settings.speed)) : s.working = !1), s.settings.ariaHidden && B(s.active.index * x());
          }
        }, o.goToNextSlide = function () {
          if (s.settings.infiniteLoop || !s.active.last) {
            var t = parseInt(s.active.index) + 1;
            o.goToSlide(t, "next");
          }
        }, o.goToPrevSlide = function () {
          if (s.settings.infiniteLoop || 0 !== s.active.index) {
            var t = parseInt(s.active.index) - 1;
            o.goToSlide(t, "prev");
          }
        }, o.startAuto = function (t) {
          s.interval || (s.interval = setInterval(function () {
            "next" === s.settings.autoDirection ? o.goToNextSlide() : o.goToPrevSlide();
          }, s.settings.pause), s.settings.autoControls && t !== !0 && A("stop"));
        }, o.stopAuto = function (t) {
          s.interval && (clearInterval(s.interval), s.interval = null, s.settings.autoControls && t !== !0 && A("start"));
        }, o.getCurrentSlide = function () {
          return s.active.index;
        }, o.getCurrentSlideElement = function () {
          return s.children.eq(s.active.index);
        }, o.getSlideElement = function (t) {
          return s.children.eq(t);
        }, o.getSlideCount = function () {
          return s.children.length;
        }, o.isWorking = function () {
          return s.working;
        }, o.redrawSlider = function () {
          s.children.add(o.find(".bx-clone")).outerWidth(h()), s.viewport.css("height", p()), s.settings.ticker || m(), s.active.last && (s.active.index = f() - 1), s.active.index >= f() && (s.active.last = !0), s.settings.pager && !s.settings.pagerCustom && (b(), I(s.active.index)), s.settings.ariaHidden && B(s.active.index * x());
        }, o.destroySlider = function () {
          s.initialized && (s.initialized = !1, t(".bx-clone", this).remove(), s.children.each(function () {
            void 0 !== t(this).data("origStyle") ? t(this).attr("style", t(this).data("origStyle")) : t(this).removeAttr("style");
          }), void 0 !== t(this).data("origStyle") ? this.attr("style", t(this).data("origStyle")) : t(this).removeAttr("style"), t(this).unwrap().unwrap(), s.controls.el && s.controls.el.remove(), s.controls.next && s.controls.next.remove(), s.controls.prev && s.controls.prev.remove(), s.pagerEl && s.settings.controls && !s.settings.pagerCustom && s.pagerEl.remove(), t(".bx-caption", this).remove(), s.controls.autoEl && s.controls.autoEl.remove(), clearInterval(s.interval), s.settings.responsive && t(window).unbind("resize", Z), s.settings.keyboardEnabled && t(document).unbind("keydown", F), t(this).removeData("bxSlider"));
        }, o.reloadSlider = function (e) {
          void 0 !== e && (n = e), o.destroySlider(), l(), t(o).data("bxSlider", this);
        }, l(), t(o).data("bxSlider", this), this;
      }
    };
  }(jQuery);
  window.navigator.userAgent.toLowerCase().indexOf("chrome") > 0 && $("body").on("mousedown", ".bx-viewport a", function () {
    $(this).attr("href") && "#" != $(this).attr("href") && (window.location.href = $(this).attr("href"));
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
      prevText: "<p>\u041F\u0440\u0435\u0434\u0438\u0448\u0435\u043D</p>",
      nextText: "<p>\u0421\u043B\u0435\u0434\u0432\u0430\u0449</p>",
      pagerSelector: "#cpager" + $(this).attr("dir"),
      infiniteLoop: !1,
      onSlideBefore: function onSlideBefore(a) {
        var d = a.find(".lazy");
        d.attr("src", d.attr("data-src"));
      }
    });
  });
  $("ul.new").bxSlider(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty({
    pager: !1,
    controls: !0,
    minSlides: 2,
    maxSlides: 2,
    slideWidth: 400,
    moveSlides: 1,
    touchEnabled: !0
  }, "moveSlides", c < 250 ? 1 : 2), "slideWidth", c), "prevSelector", "#nprev"), "nextSelector", "#nnext"), "prevText", "\u2039"), "nextText", "\u203A"), "onSlideBefore", function onSlideBefore(a) {
    var d = a.find(".lazy");
    d.attr("src", d.attr("data-src"));
  }));
  if ($("ul.similar").length > 0) {
    var c = actualWidth / 4;
    $("ul.similar").bxSlider(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty(_defineProperty({
      pager: !1,
      controls: !0,
      minSlides: 1,
      maxSlides: 4,
      moveSlides: 1,
      touchEnabled: !0
    }, "moveSlides", c < 250 ? 1 : 2), "slideWidth", c), "prevSelector", "#sprev"), "nextSelector", "#snext"), "prevText", "\u2039"), "nextText", "\u203A"), "onSlideBefore", function onSlideBefore(a) {
      var d = a.find(".lazy");
      d.attr("src", d.attr("data-src"));
    }));
  }
  $("#images").length > 0 && $("#images").bxSlider({
    pager: !0,
    controls: !1,
    infiniteLoop: !1,
    touchEnabled: !0,
    pagerCustom: "#thumbs",
    onSlideBefore: function onSlideBefore(a) {
      var d = a.find(".lazy");
      d.attr("src", d.attr("data-src"));
    }
  });
  if ($("ul.promo").length > 0) {
    $("ul.promo").bxSlider({
      pager: !1,
      controls: !0,
      prevSelector: "#pprev",
      nextSelector: "#pnext",
      touchEnabled: !0,
      prevText: "\u2039",
      nextText: "\u203A",
      onSlideBefore: function onSlideBefore(a) {
        var d = a.find(".lazy");
        d.attr("src", d.attr("data-src"));
      }
    });
  }
  $("#filters").length > 0 && $("input[type=checkbox]:not(.smart-filter)").length > 0 && $("input[type=checkbox]:not(.smart-filter)").click(function () {
    var a = getCookie(this.name),
      b = [];
    if (a) {
      var c = a ? JSON.parse(a) : null;
      $.isArray(c) && (b = c);
    }
    if (this.checked) b.push(this.value);else for (var d = 0; d < b.length; d++) b[d] === this.value && b.splice(d, 1);
    setCookie(this.name, JSON.stringify(b)), window.location.reload(!0);
  });
  $("#filters").length > 0 && $("input[type=checkbox].smart-filter").length > 0 && $("input[type=checkbox].smart-filter").click(function () {
    window.location.href = $(this).data('brand');
  });
  function initializeEruda() {
    eruda.init();
    eruda.show(); // Show by default because extension button was just clicked
    document.getElementById('mobile-devtools-loader').remove(); // Remove loading spinner now that eruda is visible
  }
  if (window.eruda) {
    if (!eruda._isInit) {
      initializeEruda();
    } else {
      var devTools = eruda._$el[0].querySelector('.eruda-dev-tools');
      if (devTools.offsetHeight > 0) eruda.hide();else eruda.show();
    }
  } else {
    var readyStateCheckInterval = setInterval(function () {
      if (window.eruda) {
        clearInterval(readyStateCheckInterval);
        initializeEruda();
      }
    }, 40);
  }
});
/******/ })()
;
=======
(()=>{function t(t,e,i){return e in t?Object.defineProperty(t,e,{value:i,enumerable:!0,configurable:!0,writable:!0}):t[e]=i,t}$(document).ready((function(){var e,n,s;if(n=jQuery,s={mode:"horizontal",slideSelector:"",infiniteLoop:!0,hideControlOnEnd:!1,speed:500,easing:null,slideMargin:0,startSlide:0,randomStart:!1,captions:!1,ticker:!1,tickerHover:!1,adaptiveHeight:!1,adaptiveHeightSpeed:500,video:!1,useCSS:!0,preloadImages:"visible",responsive:!0,slideZIndex:50,wrapperClass:"bx-wrapper",touchEnabled:!0,swipeThreshold:50,oneToOneTouch:!0,preventDefaultSwipeX:!0,preventDefaultSwipeY:!1,ariaLive:!0,ariaHidden:!0,keyboardEnabled:!1,pager:!0,pagerType:"full",pagerShortSeparator:" / ",pagerSelector:null,buildPager:null,pagerCustom:null,controls:!0,nextText:"Next",prevText:"Prev",nextSelector:null,prevSelector:null,autoControls:!1,startText:"Start",stopText:"Stop",autoControlsCombine:!1,autoControlsSelector:null,auto:!1,pause:4e3,autoStart:!0,autoDirection:"next",stopAutoOnClick:!1,autoHover:!1,autoDelay:0,autoSlideForOnePage:!1,minSlides:1,maxSlides:1,moveSlides:0,slideWidth:0,shrinkItems:!1,onSliderLoad:function(){return!0},onSlideBefore:function(){return!0},onSlideAfter:function(){return!0},onSlideNext:function(){return!0},onSlidePrev:function(){return!0},onSliderResize:function(){return!0}},n.fn.bxSlider=function(t){if(0===this.length)return this;if(this.length>1)return this.each((function(){n(this).bxSlider(t)})),this;var e={},o=this,r=n(window).width(),a=n(window).height();if(!n(o).data("bxSlider")){var l=function(){n(o).data("bxSlider")||(e.settings=n.extend({},s,t),e.settings.slideWidth=parseInt(e.settings.slideWidth),e.children=o.children(e.settings.slideSelector),e.children.length<e.settings.minSlides&&(e.settings.minSlides=e.children.length),e.children.length<e.settings.maxSlides&&(e.settings.maxSlides=e.children.length),e.settings.randomStart&&(e.settings.startSlide=Math.floor(Math.random()*e.children.length)),e.active={index:e.settings.startSlide},e.carousel=e.settings.minSlides>1||e.settings.maxSlides>1,e.carousel&&(e.settings.preloadImages="all"),e.minThreshold=e.settings.minSlides*e.settings.slideWidth+(e.settings.minSlides-1)*e.settings.slideMargin,e.maxThreshold=e.settings.maxSlides*e.settings.slideWidth+(e.settings.maxSlides-1)*e.settings.slideMargin,e.working=!1,e.controls={},e.interval=null,e.animProp="vertical"===e.settings.mode?"top":"left",e.usingCSS=e.settings.useCSS&&"fade"!==e.settings.mode&&function(){for(var t=document.createElement("div"),i=["WebkitPerspective","MozPerspective","OPerspective","msPerspective"],n=0;n<i.length;n++)if(void 0!==t.style[i[n]])return e.cssPrefix=i[n].replace("Perspective","").toLowerCase(),e.animProp="-"+e.cssPrefix+"-transform",!0;return!1}(),"vertical"===e.settings.mode&&(e.settings.maxSlides=e.settings.minSlides),o.data("origStyle",o.attr("style")),o.children(e.settings.slideSelector).each((function(){n(this).data("origStyle",n(this).attr("style"))})),d())},d=function(){var t=e.children.eq(e.settings.startSlide);o.wrap('<div class="'+e.settings.wrapperClass+'"><div class="bx-viewport"></div></div>'),e.viewport=o.parent(),e.settings.ariaLive&&!e.settings.ticker&&e.viewport.attr("aria-live","polite"),e.loader=n('<div class="bx-loading" />'),e.viewport.prepend(e.loader),o.css({width:"horizontal"===e.settings.mode?1e3*e.children.length+215+"%":"auto",position:"relative"}),e.usingCSS&&e.settings.easing?o.css("-"+e.cssPrefix+"-transition-timing-function",e.settings.easing):e.settings.easing||(e.settings.easing="swing"),e.viewport.css({width:"100%",overflow:"hidden",position:"relative"}),e.viewport.parent().css({maxWidth:u()}),e.children.css({float:"horizontal"===e.settings.mode?"left":"none",listStyle:"none",position:"relative"}),e.children.css("width",h()),"horizontal"===e.settings.mode&&e.settings.slideMargin>0&&e.children.css("marginRight",e.settings.slideMargin),"vertical"===e.settings.mode&&e.settings.slideMargin>0&&e.children.css("marginBottom",e.settings.slideMargin),"fade"===e.settings.mode&&(e.children.css({position:"absolute",zIndex:0,display:"none"}),e.children.eq(e.settings.startSlide).css({zIndex:e.settings.slideZIndex,display:"block"})),e.controls.el=n('<div class="bx-controls" />'),e.settings.captions&&k(),e.active.last=e.settings.startSlide===f()-1,e.settings.video&&o.fitVids(),("all"===e.settings.preloadImages||e.settings.ticker)&&(t=e.children),e.settings.ticker?e.settings.pager=!1:(e.settings.controls&&C(),e.settings.auto&&e.settings.autoControls&&T(),e.settings.pager&&w(),(e.settings.controls||e.settings.autoControls||e.settings.pager)&&e.viewport.after(e.controls.el)),c(t,g)},c=function(t,e){var i=t.find('img:not([src=""]), iframe').length,s=0;return 0===i?void e():void t.find('img:not([src=""]), iframe').each((function(){n(this).one("load error",(function(){++s===i&&e()})).each((function(){this.complete&&n(this).trigger("load")}))}))},g=function(){if(e.settings.infiniteLoop&&"fade"!==e.settings.mode&&!e.settings.ticker){var t="vertical"===e.settings.mode?e.settings.minSlides:e.settings.maxSlides,i=e.children.slice(0,t).clone(!0).addClass("bx-clone"),s=e.children.slice(-t).clone(!0).addClass("bx-clone");e.settings.ariaHidden&&(i.attr("aria-hidden",!0),s.attr("aria-hidden",!0)),o.append(i).prepend(s)}e.loader.remove(),m(),"vertical"===e.settings.mode&&(e.settings.adaptiveHeight=!0),e.viewport.height(p()),o.redrawSlider(),e.settings.onSliderLoad.call(o,e.active.index),e.initialized=!0,e.settings.responsive&&n(window).bind("resize",V),e.settings.auto&&e.settings.autoStart&&(f()>1||e.settings.autoSlideForOnePage)&&A(),e.settings.ticker&&H(),e.settings.pager&&I(e.settings.startSlide),e.settings.controls&&q(),e.settings.touchEnabled&&!e.settings.ticker&&N(),e.settings.keyboardEnabled&&!e.settings.ticker&&n(document).keydown(O)},p=function(){var t=0,s=n();if("vertical"===e.settings.mode||e.settings.adaptiveHeight)if(e.carousel){var o=1===e.settings.moveSlides?e.active.index:e.active.index*x();for(s=e.children.eq(o),i=1;i<=e.settings.maxSlides-1;i++)s=o+i>=e.children.length?s.add(e.children.eq(i-1)):s.add(e.children.eq(o+i))}else s=e.children.eq(e.active.index);else s=e.children;return"vertical"===e.settings.mode?(s.each((function(e){t+=n(this).outerHeight()})),e.settings.slideMargin>0&&(t+=e.settings.slideMargin*(e.settings.minSlides-1))):t=Math.max.apply(Math,s.map((function(){return n(this).outerHeight(!1)})).get()),"border-box"===e.viewport.css("box-sizing")?t+=parseFloat(e.viewport.css("padding-top"))+parseFloat(e.viewport.css("padding-bottom"))+parseFloat(e.viewport.css("border-top-width"))+parseFloat(e.viewport.css("border-bottom-width")):"padding-box"===e.viewport.css("box-sizing")&&(t+=parseFloat(e.viewport.css("padding-top"))+parseFloat(e.viewport.css("padding-bottom"))),t},u=function(){var t="100%";return e.settings.slideWidth>0&&(t="horizontal"===e.settings.mode?e.settings.maxSlides*e.settings.slideWidth+(e.settings.maxSlides-1)*e.settings.slideMargin:e.settings.slideWidth),t},h=function(){var t=e.settings.slideWidth,i=e.viewport.width();if(0===e.settings.slideWidth||e.settings.slideWidth>i&&!e.carousel||"vertical"===e.settings.mode)t=i;else if(e.settings.maxSlides>1&&"horizontal"===e.settings.mode){if(i>e.maxThreshold)return t;i<e.minThreshold?t=(i-e.settings.slideMargin*(e.settings.minSlides-1))/e.settings.minSlides:e.settings.shrinkItems&&(t=Math.floor((i+e.settings.slideMargin)/Math.ceil((i+e.settings.slideMargin)/(t+e.settings.slideMargin))-e.settings.slideMargin))}return t},v=function(){var t=1,i=null;return"horizontal"===e.settings.mode&&e.settings.slideWidth>0?e.viewport.width()<e.minThreshold?t=e.settings.minSlides:e.viewport.width()>e.maxThreshold?t=e.settings.maxSlides:(i=e.children.first().width()+e.settings.slideMargin,t=Math.floor((e.viewport.width()+e.settings.slideMargin)/i)):"vertical"===e.settings.mode&&(t=e.settings.minSlides),t},f=function(){var t=0,i=0,n=0;if(e.settings.moveSlides>0)if(e.settings.infiniteLoop)t=Math.ceil(e.children.length/x());else for(;i<e.children.length;)++t,i=n+v(),n+=e.settings.moveSlides<=v()?e.settings.moveSlides:v();else t=Math.ceil(e.children.length/v());return t},x=function(){return e.settings.moveSlides>0&&e.settings.moveSlides<=v()?e.settings.moveSlides:v()},m=function(){var t,i,n;e.children.length>e.settings.maxSlides&&e.active.last&&!e.settings.infiniteLoop?"horizontal"===e.settings.mode?(t=(i=e.children.last()).position(),S(-(t.left-(e.viewport.width()-i.outerWidth())),"reset",0)):"vertical"===e.settings.mode&&(n=e.children.length-e.settings.minSlides,t=e.children.eq(n).position(),S(-t.top,"reset",0)):(t=e.children.eq(e.active.index*x()).position(),e.active.index===f()-1&&(e.active.last=!0),void 0!==t&&("horizontal"===e.settings.mode?S(-t.left,"reset",0):"vertical"===e.settings.mode&&S(-t.top,"reset",0)))},S=function t(i,s,r,a){var l,d;e.usingCSS?(d="vertical"===e.settings.mode?"translate3d(0, "+i+"px, 0)":"translate3d("+i+"px, 0, 0)",o.css("-"+e.cssPrefix+"-transition-duration",r/1e3+"s"),"slide"===s?(o.css(e.animProp,d),0!==r?o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd",(function(t){n(t.target).is(o)&&(o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"),$())})):$()):"reset"===s?o.css(e.animProp,d):"ticker"===s&&(o.css("-"+e.cssPrefix+"-transition-timing-function","linear"),o.css(e.animProp,d),0!==r?o.bind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd",(function(e){n(e.target).is(o)&&(o.unbind("transitionend webkitTransitionEnd oTransitionEnd MSTransitionEnd"),t(a.resetValue,"reset",0),L())})):(t(a.resetValue,"reset",0),L()))):((l={})[e.animProp]=i,"slide"===s?o.animate(l,r,e.settings.easing,(function(){$()})):"reset"===s?o.css(e.animProp,i):"ticker"===s&&o.animate(l,r,"linear",(function(){t(a.resetValue,"reset",0),L()})))},b=function(){for(var t="",i="",s=f(),o=0;o<s;o++)i="",e.settings.buildPager&&n.isFunction(e.settings.buildPager)||e.settings.pagerCustom?(i=e.settings.buildPager(o),e.pagerEl.addClass("bx-custom-pager")):(i=o+1,e.pagerEl.addClass("bx-default-pager")),t+='<div class="bx-pager-item"><a href="" data-slide-index="'+o+'" class="bx-pager-link">'+i+"</a></div>";e.pagerEl.html(t)},w=function(){e.settings.pagerCustom?e.pagerEl=n(e.settings.pagerCustom):(e.pagerEl=n('<div class="bx-pager" />'),e.settings.pagerSelector?n(e.settings.pagerSelector).html(e.pagerEl):e.controls.el.addClass("bx-has-pager").append(e.pagerEl),b()),e.pagerEl.on("click touchend","a",z)},C=function(){e.controls.next=n('<a class="bx-next" href="">'+e.settings.nextText+"</a>"),e.controls.prev=n('<a class="bx-prev" href="">'+e.settings.prevText+"</a>"),e.controls.next.bind("click touchend",E),e.controls.prev.bind("click touchend",y),e.settings.nextSelector&&n(e.settings.nextSelector).append(e.controls.next),e.settings.prevSelector&&n(e.settings.prevSelector).append(e.controls.prev),e.settings.nextSelector||e.settings.prevSelector||(e.controls.directionEl=n('<div class="bx-controls-direction" />'),e.controls.directionEl.append(e.controls.prev).append(e.controls.next),e.controls.el.addClass("bx-has-controls-direction").append(e.controls.directionEl))},T=function(){e.controls.start=n('<div class="bx-controls-auto-item"><a class="bx-start" href="">'+e.settings.startText+"</a></div>"),e.controls.stop=n('<div class="bx-controls-auto-item"><a class="bx-stop" href="">'+e.settings.stopText+"</a></div>"),e.controls.autoEl=n('<div class="bx-controls-auto" />'),e.controls.autoEl.on("click",".bx-start",P),e.controls.autoEl.on("click",".bx-stop",M),e.settings.autoControlsCombine?e.controls.autoEl.append(e.controls.start):e.controls.autoEl.append(e.controls.start).append(e.controls.stop),e.settings.autoControlsSelector?n(e.settings.autoControlsSelector).html(e.controls.autoEl):e.controls.el.addClass("bx-has-controls-auto").append(e.controls.autoEl),W(e.settings.autoStart?"stop":"start")},k=function(){e.children.each((function(t){var e=n(this).find("img:first").attr("title");void 0!==e&&(""+e).length&&n(this).append('<div class="bx-caption"><span>'+e+"</span></div>")}))},E=function(t){t.preventDefault(),e.controls.el.hasClass("disabled")||(e.settings.auto&&e.settings.stopAutoOnClick&&o.stopAuto(),o.goToNextSlide())},y=function(t){t.preventDefault(),e.controls.el.hasClass("disabled")||(e.settings.auto&&e.settings.stopAutoOnClick&&o.stopAuto(),o.goToPrevSlide())},P=function(t){o.startAuto(),t.preventDefault()},M=function(t){o.stopAuto(),t.preventDefault()},z=function(t){var i,s;t.preventDefault(),e.controls.el.hasClass("disabled")||(e.settings.auto&&e.settings.stopAutoOnClick&&o.stopAuto(),void 0!==(i=n(t.currentTarget)).attr("data-slide-index")&&(s=parseInt(i.attr("data-slide-index")))!==e.active.index&&o.goToSlide(s))},I=function(t){var i=e.children.length;return"short"===e.settings.pagerType?(e.settings.maxSlides>1&&(i=Math.ceil(e.children.length/e.settings.maxSlides)),void e.pagerEl.html(t+1+e.settings.pagerShortSeparator+i)):(e.pagerEl.find("a").removeClass("active"),void e.pagerEl.each((function(e,i){n(i).find("a").eq(t).addClass("active")})))},$=function(){if(e.settings.infiniteLoop){var t="";0===e.active.index?t=e.children.eq(0).position():e.active.index===f()-1&&e.carousel?t=e.children.eq((f()-1)*x()).position():e.active.index===e.children.length-1&&(t=e.children.eq(e.children.length-1).position()),t&&("horizontal"===e.settings.mode?S(-t.left,"reset",0):"vertical"===e.settings.mode&&S(-t.top,"reset",0))}e.working=!1,e.settings.onSlideAfter.call(o,e.children.eq(e.active.index),e.oldIndex,e.active.index)},W=function(t){e.settings.autoControlsCombine?e.controls.autoEl.html(e.controls[t]):(e.controls.autoEl.find("a").removeClass("active"),e.controls.autoEl.find("a:not(.bx-"+t+")").addClass("active"))},q=function(){1===f()?(e.controls.prev.addClass("disabled"),e.controls.next.addClass("disabled")):!e.settings.infiniteLoop&&e.settings.hideControlOnEnd&&(0===e.active.index?(e.controls.prev.addClass("disabled"),e.controls.next.removeClass("disabled")):e.active.index===f()-1?(e.controls.next.addClass("disabled"),e.controls.prev.removeClass("disabled")):(e.controls.prev.removeClass("disabled"),e.controls.next.removeClass("disabled")))},A=function(){e.settings.autoDelay>0?setTimeout(o.startAuto,e.settings.autoDelay):(o.startAuto(),n(window).focus((function(){o.startAuto()})).blur((function(){o.stopAuto()}))),e.settings.autoHover&&o.hover((function(){e.interval&&(o.stopAuto(!0),e.autoPaused=!0)}),(function(){e.autoPaused&&(o.startAuto(!0),e.autoPaused=null)}))},H=function(){var t,i,s,r,a,l,d,c,g=0;"next"===e.settings.autoDirection?o.append(e.children.clone().addClass("bx-clone")):(o.prepend(e.children.clone().addClass("bx-clone")),t=e.children.first().position(),g="horizontal"===e.settings.mode?-t.left:-t.top),S(g,"reset",0),e.settings.pager=!1,e.settings.controls=!1,e.settings.autoControls=!1,e.settings.tickerHover&&(e.usingCSS?(r="horizontal"===e.settings.mode?4:5,e.viewport.hover((function(){i=o.css("-"+e.cssPrefix+"-transform"),s=parseFloat(i.split(",")[r]),S(s,"reset",0)}),(function(){c=0,e.children.each((function(t){c+="horizontal"===e.settings.mode?n(this).outerWidth(!0):n(this).outerHeight(!0)})),a=e.settings.speed/c,l="horizontal"===e.settings.mode?"left":"top",d=a*(c-Math.abs(parseInt(s))),L(d)}))):e.viewport.hover((function(){o.stop()}),(function(){c=0,e.children.each((function(t){c+="horizontal"===e.settings.mode?n(this).outerWidth(!0):n(this).outerHeight(!0)})),a=e.settings.speed/c,l="horizontal"===e.settings.mode?"left":"top",d=a*(c-Math.abs(parseInt(o.css(l)))),L(d)}))),L()},L=function(t){var i,n,s=t||e.settings.speed,r={left:0,top:0},a={left:0,top:0};"next"===e.settings.autoDirection?r=o.find(".bx-clone").first().position():a=e.children.first().position(),i="horizontal"===e.settings.mode?-r.left:-r.top,n="horizontal"===e.settings.mode?-a.left:-a.top,S(i,"ticker",s,{resetValue:n})},D=function(t){var e=n(window),i={top:e.scrollTop(),left:e.scrollLeft()},s=t.offset();return i.right=i.left+e.width(),i.bottom=i.top+e.height(),s.right=s.left+t.outerWidth(),s.bottom=s.top+t.outerHeight(),!(i.right<s.left||i.left>s.right||i.bottom<s.top||i.top>s.bottom)},O=function(t){var e=document.activeElement.tagName.toLowerCase();if(null==new RegExp(e,["i"]).exec("input|textarea")&&D(o)){if(39===t.keyCode)return E(t),!1;if(37===t.keyCode)return y(t),!1}},N=function(){e.touch={start:{x:0,y:0},end:{x:0,y:0}},e.viewport.bind("touchstart MSPointerDown pointerdown",F),e.viewport.on("click",".bxslider a",(function(t){e.viewport.hasClass("click-disabled")&&(t.preventDefault(),e.viewport.removeClass("click-disabled"))}))},F=function(t){if(e.controls.el.addClass("disabled"),e.working)t.preventDefault(),e.controls.el.removeClass("disabled");else{e.touch.originalPos=o.position();var i=t.originalEvent,n=void 0!==i.changedTouches?i.changedTouches:[i];e.touch.start.x=n[0].pageX,e.touch.start.y=n[0].pageY,e.viewport.get(0).setPointerCapture&&(e.pointerId=i.pointerId,e.viewport.get(0).setPointerCapture(e.pointerId)),e.viewport.bind("touchmove MSPointerMove pointermove",X),e.viewport.bind("touchend MSPointerUp pointerup",Y),e.viewport.bind("MSPointerCancel pointercancel",B)}},B=function t(i){S(e.touch.originalPos.left,"reset",0),e.controls.el.removeClass("disabled"),e.viewport.unbind("MSPointerCancel pointercancel",t),e.viewport.unbind("touchmove MSPointerMove pointermove",X),e.viewport.unbind("touchend MSPointerUp pointerup",Y),e.viewport.get(0).releasePointerCapture&&e.viewport.get(0).releasePointerCapture(e.pointerId)},X=function(t){var i=t.originalEvent,n=void 0!==i.changedTouches?i.changedTouches:[i],s=Math.abs(n[0].pageX-e.touch.start.x),o=Math.abs(n[0].pageY-e.touch.start.y),r=0,a=0;(3*s>o&&e.settings.preventDefaultSwipeX||3*o>s&&e.settings.preventDefaultSwipeY)&&t.preventDefault(),"fade"!==e.settings.mode&&e.settings.oneToOneTouch&&("horizontal"===e.settings.mode?(a=n[0].pageX-e.touch.start.x,r=e.touch.originalPos.left+a):(a=n[0].pageY-e.touch.start.y,r=e.touch.originalPos.top+a),S(r,"reset",0))},Y=function t(i){e.viewport.unbind("touchmove MSPointerMove pointermove",X),e.controls.el.removeClass("disabled");var n=i.originalEvent,s=void 0!==n.changedTouches?n.changedTouches:[n],r=0,a=0;e.touch.end.x=s[0].pageX,e.touch.end.y=s[0].pageY,"fade"===e.settings.mode?(a=Math.abs(e.touch.start.x-e.touch.end.x))>=e.settings.swipeThreshold&&(e.touch.start.x>e.touch.end.x?o.goToNextSlide():o.goToPrevSlide(),o.stopAuto()):("horizontal"===e.settings.mode?(a=e.touch.end.x-e.touch.start.x,r=e.touch.originalPos.left):(a=e.touch.end.y-e.touch.start.y,r=e.touch.originalPos.top),!e.settings.infiniteLoop&&(0===e.active.index&&a>0||e.active.last&&a<0)?S(r,"reset",200):Math.abs(a)>=e.settings.swipeThreshold?(a<0?o.goToNextSlide():o.goToPrevSlide(),o.stopAuto()):S(r,"reset",200)),e.viewport.unbind("touchend MSPointerUp pointerup",t),e.viewport.get(0).releasePointerCapture&&e.viewport.get(0).releasePointerCapture(e.pointerId)},V=function t(i){if(e.initialized)if(e.working)window.setTimeout(t,10);else{var s=n(window).width(),l=n(window).height();r===s&&a===l||(r=s,a=l,o.redrawSlider(),e.settings.onSliderResize.call(o,e.active.index))}},R=function(t){var i=v();e.settings.ariaHidden&&!e.settings.ticker&&(e.children.attr("aria-hidden","true"),e.children.slice(t,t+i).attr("aria-hidden","false"))};return o.goToSlide=function(t,i){var s,r,a,l,d=!0,c=0,g={left:0,top:0},u=null;if(e.oldIndex=e.active.index,e.active.index=function(t){return t<0?e.settings.infiniteLoop?f()-1:e.active.index:t>=f()?e.settings.infiniteLoop?0:e.active.index:t}(t),!e.working&&e.active.index!==e.oldIndex){if(e.working=!0,void 0!==(d=e.settings.onSlideBefore.call(o,e.children.eq(e.active.index),e.oldIndex,e.active.index))&&!d)return e.active.index=e.oldIndex,void(e.working=!1);"next"===i?e.settings.onSlideNext.call(o,e.children.eq(e.active.index),e.oldIndex,e.active.index)||(d=!1):"prev"===i&&(e.settings.onSlidePrev.call(o,e.children.eq(e.active.index),e.oldIndex,e.active.index)||(d=!1)),e.active.last=e.active.index>=f()-1,(e.settings.pager||e.settings.pagerCustom)&&I(e.active.index),e.settings.controls&&q(),"fade"===e.settings.mode?(e.settings.adaptiveHeight&&e.viewport.height()!==p()&&e.viewport.animate({height:p()},e.settings.adaptiveHeightSpeed),e.children.filter(":visible").fadeOut(e.settings.speed).css({zIndex:0}),e.children.eq(e.active.index).css("zIndex",e.settings.slideZIndex+1).fadeIn(e.settings.speed,(function(){n(this).css("zIndex",e.settings.slideZIndex),$()}))):(e.settings.adaptiveHeight&&e.viewport.height()!==p()&&e.viewport.animate({height:p()},e.settings.adaptiveHeightSpeed),!e.settings.infiniteLoop&&e.carousel&&e.active.last?"horizontal"===e.settings.mode?(g=(u=e.children.eq(e.children.length-1)).position(),c=e.viewport.width()-u.outerWidth()):(s=e.children.length-e.settings.minSlides,g=e.children.eq(s).position()):e.carousel&&e.active.last&&"prev"===i?(r=1===e.settings.moveSlides?e.settings.maxSlides-x():(f()-1)*x()-(e.children.length-e.settings.maxSlides),g=(u=o.children(".bx-clone").eq(r)).position()):"next"===i&&0===e.active.index?(g=o.find("> .bx-clone").eq(e.settings.maxSlides).position(),e.active.last=!1):t>=0&&(l=t*parseInt(x()),g=e.children.eq(l).position()),void 0!==g?(a="horizontal"===e.settings.mode?-(g.left-c):-g.top,S(a,"slide",e.settings.speed)):e.working=!1),e.settings.ariaHidden&&R(e.active.index*x())}},o.goToNextSlide=function(){if(e.settings.infiniteLoop||!e.active.last){var t=parseInt(e.active.index)+1;o.goToSlide(t,"next")}},o.goToPrevSlide=function(){if(e.settings.infiniteLoop||0!==e.active.index){var t=parseInt(e.active.index)-1;o.goToSlide(t,"prev")}},o.startAuto=function(t){e.interval||(e.interval=setInterval((function(){"next"===e.settings.autoDirection?o.goToNextSlide():o.goToPrevSlide()}),e.settings.pause),e.settings.autoControls&&!0!==t&&W("stop"))},o.stopAuto=function(t){e.interval&&(clearInterval(e.interval),e.interval=null,e.settings.autoControls&&!0!==t&&W("start"))},o.getCurrentSlide=function(){return e.active.index},o.getCurrentSlideElement=function(){return e.children.eq(e.active.index)},o.getSlideElement=function(t){return e.children.eq(t)},o.getSlideCount=function(){return e.children.length},o.isWorking=function(){return e.working},o.redrawSlider=function(){e.children.add(o.find(".bx-clone")).outerWidth(h()),e.viewport.css("height",p()),e.settings.ticker||m(),e.active.last&&(e.active.index=f()-1),e.active.index>=f()&&(e.active.last=!0),e.settings.pager&&!e.settings.pagerCustom&&(b(),I(e.active.index)),e.settings.ariaHidden&&R(e.active.index*x())},o.destroySlider=function(){e.initialized&&(e.initialized=!1,n(".bx-clone",this).remove(),e.children.each((function(){void 0!==n(this).data("origStyle")?n(this).attr("style",n(this).data("origStyle")):n(this).removeAttr("style")})),void 0!==n(this).data("origStyle")?this.attr("style",n(this).data("origStyle")):n(this).removeAttr("style"),n(this).unwrap().unwrap(),e.controls.el&&e.controls.el.remove(),e.controls.next&&e.controls.next.remove(),e.controls.prev&&e.controls.prev.remove(),e.pagerEl&&e.settings.controls&&!e.settings.pagerCustom&&e.pagerEl.remove(),n(".bx-caption",this).remove(),e.controls.autoEl&&e.controls.autoEl.remove(),clearInterval(e.interval),e.settings.responsive&&n(window).unbind("resize",V),e.settings.keyboardEnabled&&n(document).unbind("keydown",O),n(this).removeData("bxSlider"))},o.reloadSlider=function(e){void 0!==e&&(t=e),o.destroySlider(),l(),n(o).data("bxSlider",this)},l(),n(o).data("bxSlider",this),this}},window.navigator.userAgent.toLowerCase().indexOf("chrome")>0&&$("body").on("mousedown",".bx-viewport a",(function(){$(this).attr("href")&&"#"!=$(this).attr("href")&&(window.location.href=$(this).attr("href"))})),$("ul.category").length>0&&$("ul.category").each((function(){$("#category"+$(this).attr("dir")).bxSlider({pager:!0,controls:!0,minSlides:1,maxSlides:3,moveSlides:1,slideWidth:255,touchEnabled:!0,prevSelector:"#cprev"+$(this).attr("dir"),nextSelector:"#cnext"+$(this).attr("dir"),prevText:"<p>Предишен</p>",nextText:"<p>Следващ</p>",pagerSelector:"#cpager"+$(this).attr("dir"),infiniteLoop:!1,onSlideBefore:function(t){var e=t.find(".lazy");e.attr("src",e.attr("data-src"))}})})),$("ul.new").bxSlider((t(e={pager:!1,controls:!0,minSlides:2,maxSlides:2,slideWidth:400,moveSlides:1,touchEnabled:!0},"moveSlides",r<250?1:2),t(e,"slideWidth",r),t(e,"prevSelector","#nprev"),t(e,"nextSelector","#nnext"),t(e,"prevText","‹"),t(e,"nextText","›"),t(e,"onSlideBefore",(function(t){var e=t.find(".lazy");e.attr("src",e.attr("data-src"))})),e)),$("ul.similar").length>0){var o,r=actualWidth/4;$("ul.similar").bxSlider((t(o={pager:!1,controls:!0,minSlides:1,maxSlides:4,moveSlides:1,touchEnabled:!0},"moveSlides",r<250?1:2),t(o,"slideWidth",r),t(o,"prevSelector","#sprev"),t(o,"nextSelector","#snext"),t(o,"prevText","‹"),t(o,"nextText","›"),t(o,"onSlideBefore",(function(t){var e=t.find(".lazy");e.attr("src",e.attr("data-src"))})),o))}function a(){eruda.init(),eruda.show(),document.getElementById("mobile-devtools-loader").remove()}if($("#images").length>0&&$("#images").bxSlider({pager:!0,controls:!1,infiniteLoop:!1,touchEnabled:!0,pagerCustom:"#thumbs",onSlideBefore:function(t){var e=t.find(".lazy");e.attr("src",e.attr("data-src"))}}),$("ul.promo").length>0&&$("ul.promo").bxSlider({pager:!1,controls:!0,prevSelector:"#pprev",nextSelector:"#pnext",touchEnabled:!0,prevText:"‹",nextText:"›",onSlideBefore:function(t){var e=t.find(".lazy");e.attr("src",e.attr("data-src"))}}),$("#filters").length>0&&$("input[type=checkbox]:not(.smart-filter)").length>0&&$("input[type=checkbox]:not(.smart-filter)").click((function(){var t=getCookie(this.name),e=[];if(t){var i=t?JSON.parse(t):null;$.isArray(i)&&(e=i)}if(this.checked)e.push(this.value);else for(var n=0;n<e.length;n++)e[n]===this.value&&e.splice(n,1);setCookie(this.name,JSON.stringify(e)),window.location.reload(!0)})),$("#filters").length>0&&$("input[type=checkbox].smart-filter").length>0&&$("input[type=checkbox].smart-filter").click((function(){window.location.href=$(this).data("brand")})),window.eruda)eruda._isInit?eruda._$el[0].querySelector(".eruda-dev-tools").offsetHeight>0?eruda.hide():eruda.show():a();else var l=setInterval((function(){window.eruda&&(clearInterval(l),a())}),40)}))})();
>>>>>>> 79e2382a39232b78d6aa822a58b0a2aed2cd74d3
