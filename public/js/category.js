/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!*****************************************!*\
  !*** ./resources/assets/js/category.js ***!
  \*****************************************/
$(document).ready(function () {
  $("#filters").length > 0 && $("input[type=checkbox]:not(.smart-filter)").length > 0 && $("input[type=checkbox]:not(.smart-filter)").click(function () {
    var a = getCookie(this.name),
        b = [];

    if (a) {
      var c = a ? JSON.parse(a) : null;
      $.isArray(c) && (b = c);
    }

    if (this.checked) b.push(this.value);else for (var d = 0; d < b.length; d++) {
      b[d] === this.value && b.splice(d, 1);
    }
    setCookie(this.name, JSON.stringify(b)), window.location.reload(!0);
  });
  $("#filters").length > 0 && $("input[type=checkbox].smart-filter").length > 0 && $("input[type=checkbox].smart-filter").click(function () {
    window.location.href = $(this).data('brand');
  });
  $("#more").length > 0 && $(document).on("click", "#more", function () {
    $("#all").animate({
      height: "toggle"
    }, 400, function () {
      $("#more").html($(this).is(":visible") ? "\u0441\u043A\u0440\u0438\u0439" : "\u0432\u0438\u0436");
    });
  }), $("a.filters").length > 0 && $(document).on("click", "a.filters", function () {
    $("#filters").animate({
      height: "toggle"
    });
  }), $(".height").length > 0 && $(".height").each(function () {
    var a = $(this),
        b = $(this).height(),
        c = "#" + $(this).attr("data-button"),
        d = $(this).attr("data-height"),
        e = "" == d || null == d || void 0 == d || "undefined" == d || 0 == d || "0" == d ? 250 : d;
    b > e ? ($(this).addClass("cut"), $(c).css("display", "block")) : ($(this).removeClass("cut"), $(c).css("display", "none")), $(document).on("click", c, function () {
      b > e && (a.removeClass("cut"), $(c).css("display", "none"));
    });
  }), $("#filters").length > 0 && $("a.color").length > 0 && $(document).on("click", "a.color", function () {
    var a = getCookie("color"),
        b = [];

    if (a) {
      var c = a ? JSON.parse(a) : null;
      $.isArray(c) && (b = c);
    }

    var d = encodeURIComponent($(this).attr("rel"));
    -1 != $.inArray(d, b) ? b.splice(b.indexOf(d), 1) : b.push(encodeURIComponent($(this).attr("rel"))), setCookie("color", JSON.stringify(b)), window.location.reload(!0);
  });
});
/******/ })()
;