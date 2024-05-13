<<<<<<< HEAD
/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!*************************************************!*\
  !*** ./resources/assets/js/old-js/functions.js ***!
  \*************************************************/
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _defineProperty(obj, key, value) { key = _toPropertyKey(key); if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : String(i); }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
// JavaScript Document

function setCookie(a, b, c) {
  "use strict";

  ("" == c || null == c || void 0 == c || "undefined" == c) && (c = 365);
  var d = new Date();
  d.setDate(d.getDate() + c), document.cookie = a + "=" + escape(b) + (null === c ? "" : "; expires=" + d.toUTCString()) + ";path=/";
}
function getCookie(a) {
  "use strict";

  var b,
    c,
    d,
    e = document.cookie.split(";");
  for (b = 0; b < e.length; b++) if (c = e[b].substr(0, e[b].indexOf("=")), d = e[b].substr(e[b].indexOf("=") + 1), c = c.replace(/^\s+|\s+$/g, ""), c === a) return unescape(d);
}
function deleteCookie(a) {
  "use strict";

  getCookie(a) && (document.cookie = a + "=;path=/;Max-Age=-99999999;expires=Thu, 01 Jan 1970 00:00:01 GMT");
}
function numberFormat(a, b, c, d) {
  "use strict";

  a = (a + "").replace(/[^0-9+\-Ee.]/g, "");
  var e = isFinite(+a) ? +a : 0,
    f = isFinite(+b) ? Math.abs(b) : 0,
    g = "undefined" === typeof d ? "," : d,
    h = "undefined" === typeof c ? "." : c,
    i = "",
    j = function j(a, b) {
      var c = Math.pow(10, b);
      return "" + Math.round(a * c) / c;
    };
  return i = (f ? j(e, f) : "" + Math.round(e)).split("."), i[0].length > 3 && (i[0] = i[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, g)), (i[1] || "").length < f && (i[1] = i[1] || "", i[1] += new Array(f - i[1].length + 1).join("0")), i.join(h);
}
function calculatePrice() {
  "use strict";

  var a = 0,
    b = 0,
    c = $("#price").val();
  if ($("#color").length > 0) {
    var d = $("#color").attr("rel");
    b = d > 0 ? d : 0;
  }
  $("input.types").length > 0 && $("input.types").each(function () {
    var b = $(this).attr("rel");
    a += b > 0 ? b : 0;
  });
  var e = numberFormat(parseFloat(c) + parseFloat(b) + parseFloat(a), 2, ".", "");
  if ($("#promo").length > 0) {
    var f = $("#promo").length > 0 ? $("#promo").val() : 0,
      g = numberFormat(parseFloat(f) + parseFloat(b) + parseFloat(a), 2, ".", ""),
      h = e - g,
      i = parseInt(h / (e / 100));
    $("#p1").html(g + " \u043B\u0432."), $("#p2").html("<p></p>" + e + " \u043B\u0432."), $("#p3").html("\u041E\u0442\u0441\u0442\u044A\u043F\u043A\u0430: <strong>" + i + "%</strong><br />\u0421\u043F\u0435\u0441\u0442\u044F\u0432\u0430\u0442\u0435: <strong>".numberFormat(parseFloat(h), 2, ".", "") + " \u043B\u0432.</strong>");
  } else $("#p1").html(e + " \u043B\u0432.");
}
function sendSearch() {
  var a = $("#stext").val(),
    b = $("#scategory").val();
  if ($("#stext").removeClass("error"), "" !== a && null !== a && void 0 !== a && "undefined" !== a && a.length > 2) {
    var c = encodeURIComponent(a),
      d = siteDir + "tarsene/" + c + "/";
    setCookie("search", c), "" !== b && null !== b && void 0 !== b && "undefined" !== b && 0 !== b && "0" !== b ? (setCookie("scategory", b), d += b + "/") : deleteCookie("scategory"), fbq("track", "Search"), window.location.href = d.replace(/%20/g, "-_-");
  } else $("#stext").addClass("error");
}
function sendNewsletter() {
  "use strict";

  var a = !1,
    b = $("#newsletter").val();
  "" === b && null === b && void 0 === b && "undefined" === b ? (a = !0, $("#newsletter").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#newsletter").addClass("error")) : $("#newsletter").removeClass("error"), a ? $("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(sendIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/newsletter.php",
    type: "POST",
    data: {
      mail: b
    },
    success: function success(a) {
      "success" === a ? ($("#newsletter").val(""), $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043F\u0435\u0448\u043D\u043E \u0437\u0430\u043F\u0438\u0441\u0432\u0430\u043D\u0435 \u0437\u0430 \u0435-\u0431\u044E\u043B\u0435\u0442\u0438\u043D!")) : $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("duplicate" === a ? errorIcon + "\u0412\u0435\u0447\u0435 \u0441\u0442\u0435 \u0437\u0430\u043F\u0438\u0441\u0430\u043D \u0437\u0430 \u0435-\u0431\u044E\u043B\u0435\u0442\u0438\u043D!" : errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendContactSend() {
  var a = !1,
    b = $("#theme").val(),
    c = $("#subject").val(),
    d = $("#other").val(),
    e = $("#name").val(),
    h = ($("#company").val(), $("#phone").val(), $("#email").val()),
    m = ($("#state").val(), $("#city").val(), $("#zip").val(), $("#address").val(), $("#text").val());
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#theme").parent(".slct").addClass("error")) : $("#theme").parent(".slct").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c || 0 === c || "0" === c ? (a = !0, $("#subject").parent(".slct").addClass("error")) : $("#subject").parent(".slct").removeClass("error"), "other" === c && ("" === d || null === d || void 0 === d || "undefined" === d || 0 === d || "0" === d ? (a = !0, $("#other").addClass("error")) : $("#other").removeClass("error")), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#email").addClass("error")) : h.indexOf("@") < 1 || h.lastIndexOf(".") < h.indexOf("@") + 2 || h.lastIndexOf(".") + 2 >= h.length ? (a = !0, $("#email").addClass("error")) : $("#email").removeClass("error"), "" === m || null === m || void 0 === m || "undefined" === m ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#scode").css("color", "#c30027")) : $("#scode").css("color", "#222222"), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $("#contactform").submit());
}
function sendWarranty() {
  var a = !1,
    b = $("input[name=reason]:checked").val(),
    c = $("#name").val(),
    d = $("#company").val(),
    e = $("#phone").val(),
    f = $("#mail").val(),
    g = $("#date").val(),
    h = $("#number").val(),
    i = $("#item").val(),
    j = $("#codenumber").val(),
    k = $("#text").val();
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#reason").css("color", "#c30027")) : $("#reason").css("color", "#111111"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#mail").addClass("error")) : f.indexOf("@") < 1 || f.lastIndexOf(".") < f.indexOf("@") + 2 || f.lastIndexOf(".") + 2 >= f.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === g || null === g || void 0 === g || "undefined" === g ? (a = !0, $("#date").addClass("error")) : $("#date").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#number").addClass("error")) : $("#number").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#item").addClass("error")) : $("#item").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#codenumber").addClass("error")) : $("#codenumber").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#captcha").css("color", "#c30027")) : $("#captcha").css("color", "#222222"), a ? $("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/guaranty.php",
    type: "POST",
    data: {
      reason: b,
      name: c,
      company: d,
      phone: e,
      mail: f,
      date: g,
      number: h,
      item: i,
      code: j,
      text: k
    },
    error: function error() {
      $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    success: function success(a) {
      $("#result").removeClass("error").removeClass("loading").removeClass("success"), "success" === a ? ($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""), $("#accept").prop("checked", !1), $("#result").addClass("success").html(successIcon + "\u0417\u0430\u044F\u0432\u043A\u0430\u0442\u0430 \u0437\u0430 \u0432\u0440\u044A\u0449\u0430\u043D\u0435 \u043D\u0430 \u0437\u0430\u043A\u0443\u043F\u0435\u043D\u0438\u044F \u043F\u0440\u043E\u0434\u0443\u043A\u0442 \u0435 \u0438\u0437\u043F\u0440\u0430\u0442\u0435\u043D\u0430 \u0443\u0441\u043F\u0435\u0448\u043D\u043E!")) : $("result").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendLogin() {
  var a = !1,
    b = $("#user").val(),
    c = $("#pass").val();
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#user").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#user").addClass("error")) : $("#user").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#pass").addClass("error")) : $("#pass").removeClass("error"), a ? $("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/log.php",
    type: "POST",
    data: {
      type: "Login",
      mail: b,
      pass: c
    },
    success: function success(a) {
      "success" === a ? window.location.reload(!0) : $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendPassword() {
  "use strict";

  var a = $("#email").val();
  "" === a || null === a || void 0 === a || "undefined" === a ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u0432\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044F\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!")) : a.indexOf("@") < 1 || a.lastIndexOf(".") < a.indexOf("@") + 2 || a.lastIndexOf(".") + 2 >= a.length ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u043A\u043E\u0440\u0435\u043A\u0442\u0435\u043D e-mail \u0430\u0434\u0440\u0435\u0441!")) : ($("#email").removeClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/password.php",
    type: "POST",
    data: {
      mail: a
    },
    success: function success(a) {
      "success" === a ? ($("#email").val(""), $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u041F\u0430\u0440\u043E\u043B\u0430\u0442\u0430 \u0412\u0438 \u0435 \u0441\u043C\u0435\u043D\u0435\u043D\u0430 \u0438 \u0438\u0437\u043F\u0440\u0430\u0442\u0435\u043D\u0430 \u0443\u0441\u043F\u0435\u0448\u043D\u043E!")) : $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendRegistration() {
  if ($("#registration").is(":hidden")) $("#registration").animate({
    height: "toggle"
  }), $(this).html("\u0421\u044A\u0437\u0434\u0430\u0439 \u0430\u043A\u0430\u0443\u043D\u0442");else {
    var a = !1,
      b = $("#name").val(),
      c = $("#mail").val(),
      d = $("#phone").val(),
      e = $("#password").val(),
      f = $("#again").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#mail").addClass("error")) : c.indexOf("@") < 1 || c.lastIndexOf(".") < c.indexOf("@") + 2 || c.lastIndexOf(".") + 2 >= c.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#password").addClass("error")) : $("#password").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#again").addClass("error")) : $("#again").removeClass("error"), e.length > 0 && f.length > 0 && (e !== f ? (a = !0, $("#password").addClass("error"), $("#again").addClass("error")) : ($("#password").removeClass("error"), $("#again").removeClass("error"))), a ? $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "Functions/Requests/registration.php",
      type: "POST",
      data: {
        name: b,
        mail: c,
        phone: d,
        password: e,
        newsletter: $("#subscrib").is(":checked") ? "add" : ""
      },
      success: function success(a) {
        "success" === a ? (fbq("track", "CompleteRegistration", {
          value: 0,
          currency: "EUR",
          content_name: "Signup",
          status: "complete"
        }), window.location.reload(!0)) : $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered" === a ? errorIcon + "\u0412\u0435\u0447\u0435 \u0438\u043C\u0430\u0442\u0435 \u0441\u044A\u0437\u0434\u0430\u0434\u0435\u043D \u043F\u0440\u043E\u0444\u0438\u043B \u0432 \u043D\u0430\u0448\u0438\u044F \u0441\u0430\u0439\u0442!" : errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      },
      error: function error() {
        $("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    }));
  }
}
function sendAddres() {
  "use strict";

  var a,
    b,
    c = !1,
    d = $("#operation").val(),
    e = $("input[name=type]:checked").val(),
    f = $("#state").val(),
    g = $("#city").val(),
    h = $("#zip").val(),
    i = $("#address").val();
  "" === e || null === e || void 0 === e || "undefined" === e ? (c = !0, $("#type").css("color", "#c30027")) : $("#type").css("color", "#666666"), $("#company").is(":visible") && (a = $("#company").val(), "" === a || null === a || void 0 === a || "undefined" === a ? (c = !0, $("#company").addClass("error")) : $("#company").removeClass("error")), $("#vat").is(":visible") && (b = $("#vat").val(), "" === b || null === b || void 0 === b || "undefined" === b ? (c = !0, $("#vat").addClass("error")) : $("#vat").removeClass("error")), "" === f || null === f || void 0 === f || "undefined" === f || "0" === f || 0 === f ? (c = !0, $("#state").parent().addClass("error")) : $("#state").parent().removeClass("error"), "" === g || null === g || void 0 === g || "undefined" === g ? (c = !0, $("#city").addClass("error")) : $("#city").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (c = !0, $("#zip").addClass("error")) : $("#zip").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (c = !0, $("#address").addClass("error")) : $("#address").removeClass("error"), c ? $("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/addres.php",
    type: "POST",
    data: {
      operation: d,
      type: e,
      company: a,
      vat: b,
      state: f,
      city: g,
      zip: h,
      address: i
    },
    success: function success(a) {
      "success" === a ? window.location.reload(!0) : $("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendEdit() {
  "use strict";

  var a = !1,
    b = $("#name").val(),
    c = $("#surname").val(),
    d = $("#mail").val(),
    e = $("#phone").val();
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#mail").addClass("error")) : d.indexOf("@") < 1 || d.lastIndexOf(".") < d.indexOf("@") + 2 || d.lastIndexOf(".") + 2 >= d.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), a ? $("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/edit.php",
    type: "POST",
    data: {
      name: b,
      surname: c,
      mail: d,
      phone: e
    },
    success: function success(a) {
      "success" === a ? $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0412\u0430\u0448\u0438\u0442\u0435 \u0434\u0430\u043D\u043D\u0438 \u0441\u0430 \u0443\u0441\u043F\u0435\u0448\u043D\u043E \u0440\u0435\u0434\u0430\u043A\u0442\u0438\u0440\u0430\u043D\u0438!") : $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("registered" === a ? errorIcon + "\u0412\u044A\u0432\u0435\u0434\u0435\u043D\u0438\u044F\u0442 e-mail \u0441\u0435 \u0438\u0437\u043F\u043E\u043B\u0437\u0432\u0430 \u043E\u0442 \u0434\u0440\u0443\u0433 \u043F\u043E\u0442\u0440\u0435\u0431\u0438\u0442\u0435\u043B!" : errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendChange() {
  "use strict";

  var a = !1,
    b = $("#oldpass").val(),
    c = $("#newpass").val(),
    d = $("#againpass").val();
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#oldpass").addClass("error")) : $("#oldpass").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c || c !== d ? (a = !0, $("#newpass").addClass("error")) : $("#newpass").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d || c !== d ? (a = !0, $("#againpass").addClass("error")) : $("#againpass").removeClass("error"), a ? $("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/change.php",
    type: "POST",
    data: {
      old: b,
      "new": c
    },
    success: function success(a) {
      "success" === a ? ($("#oldpass, #newpass, #againpass").removeClass("error").val(""), $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u041F\u0430\u0440\u043E\u043B\u0430\u0442\u0430 \u0437\u0430 \u0434\u043E\u0441\u0442\u044A\u043F \u0435 \u043F\u0440\u043E\u043C\u0435\u043D\u0435\u043D\u0430 \u0443\u0441\u043F\u0435\u0448\u043D\u043E!")) : $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("old" === a ? errorIcon + "\u0413\u0440\u0435\u0448\u043D\u0430, \u0441\u0442\u0430\u0440\u0430\u0442\u0430 \u043F\u0430\u0440\u043E\u043B\u0430!" : errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendNews() {
  "use strict";

  if ($("#news1").is(":checked") && $("#news2").is(":checked") && $("#news3").is(":checked")) var a = 1;else if ($("#news1").is(":checked") && $("#news2").is(":checked")) var a = 2;else if ($("#news1").is(":checked") && $("#news3").is(":checked")) var a = 3;else if ($("#news2").is(":checked") && $("#news3").is(":checked")) var a = 4;else if ($("#news1").is(":checked")) var a = 5;else if ($("#news2").is(":checked")) var a = 6;else if ($("#news3").is(":checked")) var a = 7;else var a = 0;
  $("#newsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/subscribe.php",
    type: "POST",
    data: {
      value: a
    },
    success: function success(a) {
      "success" === a ? $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043F\u0435\u0448\u043D\u043E \u0440\u0435\u0434\u0430\u043A\u0442\u0438\u0440\u0430\u043D\u0435!") : $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  });
}
function sendTell() {
  "use strict";

  var a = !1,
    b = $("#tellname").val(),
    c = $("#tellmail").val(),
    d = $("#tellsend").attr("rel");
  "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#tellmail").addClass("error")) : c.indexOf("@") < 1 || c.lastIndexOf(".") < c.indexOf("@") + 2 || c.lastIndexOf(".") + 2 >= c.length ? (a = !0, $("#tellmail").addClass("error")) : $("#tellmail").removeClass("error"), $("#tellaccept").is(":checked") ? $("#tellaccept").parent().removeClass("error") : (a = !0, $("#tellaccept").parent().addClass("error")), a ? $("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/tell.php",
    type: "POST",
    data: {
      item: d,
      name: b,
      mail: c
    },
    success: function success(a) {
      "success" === a ? ($("#tellname, #tellmail").val(""), $("#tellaccept").prop("checked", !1), $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0423\u0441\u043F\u0435\u0448\u043D\u043E \u0437\u0430\u043F\u0438\u0441\u0432\u0430\u043D\u0435 \u0437\u0430 \u0443\u0432\u0435\u0434\u043E\u043C\u043B\u0435\u043D\u0438\u0435!")) : $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function sendSms() {
  "use strict";

  var a = !1,
    b = $("#call").attr("dir"),
    c = $("#person").val(),
    d = $("#sms").val(),
    e = Array();
  $("#color").length > 0 && e.push($("#color").val()), $("input.types").length > 0 && $("input.types").each(function () {
    e.push($(this).val());
  }), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#person").addClass("error")) : $("#person").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#sms").addClass("error")) : $("#sms").removeClass("error"), a ? $("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/phone.php",
    type: "POST",
    data: {
      id: b,
      person: c,
      number: d,
      options: JSON.stringify(e)
    },
    success: function success(a) {
      "success" === a ? ($("#person,#sms").val(""), fbq("track", "Purchase", {
        content_ids: [b],
        content_type: "product",
        value: $("#price").val(),
        currency: "BGN"
      }), $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("success").html(successIcon + "\u041F\u0440\u0438\u0435\u0442\u0430, \u043E\u0447\u0430\u043A\u0432\u0430\u0439\u0442\u0435 \u0441\u0432\u044A\u0440\u0437\u0432\u0430\u043D\u0435 \u043E\u0442 \u043E\u043F\u0435\u0440\u0430\u0442\u043E\u0440!")) : $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  })), $.fancybox.update();
}
function sendItemSend() {
  var a = !1,
    b = $("#itemsend").attr("rel"),
    c = $("#persone").val(),
    d = $("#mail").val(),
    e = $("#phone").val(),
    f = $("#text").val();
  "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#persone").addClass("error")) : $("#persone").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#mail").addClass("error")) : d.indexOf("@") < 1 || d.lastIndexOf(".") < d.indexOf("@") + 2 || d.lastIndexOf(".") + 2 >= d.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#text").addClass("error")) : $("#text").removeClass("error"), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), "" == grecaptcha.getResponse() ? (a = !0, $("#scode").css("color", "#a90e13")) : $("#scode").css("color", "#222222"), a ? $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/item.php",
    type: "POST",
    data: {
      item: b,
      name: c,
      mail: d,
      phone: e,
      text: f
    },
    success: function success(a) {
      "success" === a ? ($("#persone, #mail, #phone, #text").val(""), $("#accept").prop("checked", !1), $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "\u0417\u0430\u043F\u0438\u0442\u0432\u0430\u043D\u0435\u0442\u043E \u0435 \u0443\u0441\u043F\u0435\u0448\u043D\u043E \u0438\u0437\u043F\u0440\u0430\u0442\u0435\u043D\u043E!")) : $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function setStars(a) {
  for (i = 0; i <= 5; i++) i <= a ? $("#s" + i).removeClass("null").addClass("full") : $("#s" + i).removeClass("full").addClass("null");
}
function sendReview() {
  var a = !1,
    b = $("#reviewsend").attr("rel"),
    c = $("#reating").val(),
    d = $("#review").val();
  "" === c || null === c || void 0 === c || "undefined" === c || 0 === c || "0" === c ? (a = !0, $("#startxt").css("color", "#a90e13")) : $("#startxt").css("color", "#999999"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#review").addClass("error")) : $("#review").removeClass("error"), a ? $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(sendIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
    url: siteDir + "Functions/Requests/review.php",
    type: "POST",
    data: {
      item: b,
      vote: c,
      text: d
    },
    success: function success(a) {
      "success" === a ? window.location.reload(!0) : $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    },
    error: function error() {
      $("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
    }
  }));
}
function calculateTotal() {
  var a = $("#fprice").val(),
    b = $("#fpayment").val(),
    c = $("#fdelivery").val(),
    d = $("#fdiscount").val();
  ("" == b || null == b || void 0 == b || "undefined" == b) && (b = 0), ("" == c || null == c || void 0 == c || "undefined" == c) && (c = 0), ("" == d || null == d || void 0 == d || "undefined" == d) && (d = 0), $("#vprice").html(numberFormat((parseFloat(a) + parseFloat(b) - parseFloat(d)) / 100 * 20, 2, ".", "") + " \u043B\u0432."), $("#total").html(numberFormat(parseFloat(a) + parseFloat(c) + parseFloat(b) - parseFloat(d), 2, ".", "") + " \u043B\u0432.");
}
function sendOrder() {
  "use strict";

  var a = !1,
    b = $("input[name=payment]:checked").val(),
    c = $("#name").val(),
    d = $("#surname").val(),
    e = $("#mail").val(),
    f = $("#phone").val(),
    g = $("#shipping").val(),
    h = $("#dstate").val(),
    i = $("#dcity").val(),
    j = $("#dzip").val(),
    k = $("#daddress").val(),
    l = $("#officename").val();
  if ($("input[name=delivery]").length > 0) {
    var m = $("input[name=delivery]:checked").val();
    "" === m || null === m || void 0 === m || "undefined" === m ? (a = !0, $(".ship").addClass("error"), $("#dtxtresult").css("color", "#c30027")) : ($(".ship").removeClass("error"), $("#dtxtresult").css("color", "#000000"));
  }
  "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $(".pay").addClass("error"), $("#ptxtresult").css("color", "#c30027")) : ($(".pay").removeClass("error"), $("#ptxtresult").css("color", "#000000")), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#name").addClass("error")) : $("#name").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#surname").addClass("error")) : $("#surname").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#mail").addClass("error")) : e.indexOf("@") < 1 || e.lastIndexOf(".") < e.indexOf("@") + 2 || e.lastIndexOf(".") + 2 >= e.length ? (a = !0, $("#mail").addClass("error")) : $("#mail").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#phone").addClass("error")) : $("#phone").removeClass("error"), $("#shippinaddress").is(":visible") ? ($("#shippingtxt").css("color", "#000000"), $("input[name=shipping]:checked").length > 0 ? ($(".sadr").removeClass("error"), "add" == $("input[name=shipping]:checked").val() && ("" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#dstate").parent(".slct").addClass("error")) : $("#dstate").parent(".slct").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#dcity").addClass("error")) : $("#dcity").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#dzip").addClass("error")) : $("#dzip").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#daddress").addClass("error")) : $("#daddress").removeClass("error"))) : 0 == $("input[type=radio][name=shipping]").length && "add" == g ? ($(".sadr").removeClass("error"), "" === h || null === h || void 0 === h || "undefined" === h ? (a = !0, $("#dstate").parent(".slct").addClass("error")) : $("#dstate").parent(".slct").removeClass("error"), "" === i || null === i || void 0 === i || "undefined" === i ? (a = !0, $("#dcity").addClass("error")) : $("#dcity").removeClass("error"), "" === j || null === j || void 0 === j || "undefined" === j ? (a = !0, $("#dzip").addClass("error")) : $("#dzip").removeClass("error"), "" === k || null === k || void 0 === k || "undefined" === k ? (a = !0, $("#daddress").addClass("error")) : $("#daddress").removeClass("error")) : (a = !0, $(".sadr").addClass("error"), $("#shippingtxt").css("color", "#c30027"))) : $("#shippinoffice").is(":visible") && ("" === l || null === l || void 0 === l || "undefined" === l ? (a = !0, $(".sadr").addClass("error"), $("#shippingtxt").css("color", "#c30027")) : ($(".sadr").removeClass("error"), $("#shippingtxt").css("color", "#000000")));
  var n = $("input[name=confirm]:checked").val();
  "" === n || null === n || void 0 === n || "undefined" === n ? (a = !0, $(".cmf").addClass("error"), $("#confirmtxt").css("color", "#c30027")) : ($(".cmf").removeClass("error"), $("#confirmtxt").css("color", "#000000")), $("#accept").is(":checked") ? $("#accept").parent(".checkbox").removeClass("error") : (a = !0, $("#accept").parent(".checkbox").addClass("error")), a ? $("#oresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#oresult").removeClass("error").removeClass("success").removeClass("loading"), $("#purchase").attr("action", siteDir + selectPage + "/" + b + "/").submit());
}
function gtag() {
  dataLayer.push(arguments);
}
var checkCode = !0,
  sendRequest = !0,
  actualWidth,
  selectPage,
  loadIcon,
  sendIcon,
  errorIcon,
  successIcon,
  cartIcon,
  wrongIcon,
  siteDir = document.location.protocol + "//" + self.location.hostname + (location.port ? ":" + location.port + "/" : "/");
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  actualWidth = screen.width, selectPage = document.getElementById("page").value, loadIcon = '<img src="' + siteDir + "Images/Icons/load.gif\" width=\"16px\" height=\"16px\" alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />", sendIcon = '<img src="' + siteDir + "Images/Icons/send.gif\" width=\"16px\" height=\"16px\" alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />", errorIcon = '<img src="' + siteDir + "Images/Icons/error.png\" width=\"18px\" height=\"16px\" alt=\"\u0413\u0440\u0435\u0448\u043A\u0430: \" />", successIcon = '<img src="' + siteDir + "Images/Icons/success.png\" width=\"18px\" height=\"16px\" alt=\"\u0423\u0441\u043F\u0435\u0445: \" />", cartIcon = '<img src="' + siteDir + "Images/Icons/loader.gif\" width=\"32px\" height=\"32px\" alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />", wrongIcon = '<img src="' + siteDir + "Images/Icons/wrong.png\" width=\"32px\" height=\"32px\" alt=\"\u0413\u0440\u0435\u0448\u043A\u0430!\" />";
}), $(window).bind("load", function () {
  "use strict";

  if (selectPage = $("#page").val(), actualWidth = $(window).width(), actualWidth > 1280 && (actualWidth = 1280), "accept" !== getCookie("coockiebanner") ? $("#coockiebanner").animate({
    opacity: 1
  }, 1e3) : $("#coockiebanner").remove(), $(document).on("click", "a.boxclose", function () {
    $("#coockiebanner").animate({
      opacity: 0
    }, 800, function () {
      setCookie("coockiebanner", "accept");
    }).remove();
  }), $(".lazy").length > 0 && $(".lazy").Lazy(), $("#newsletterpopup").length > 0) {
    var a = $("#newsletterpopup").val();
    swal("success" == a ? {
      title: "\u041F\u043E\u0437\u0434\u0440\u0430\u0432\u043B\u0435\u043D\u0438\u044F!",
      text: "O\u0442\u043F\u0438\u0441\u0430\u0445\u0442\u0435 \u0441\u0435 \u0443\u0441\u043F\u0435\u0448\u043D\u043E \u043E\u0442 \u0435-\u0431\u044E\u043B\u0435\u0442\u0438\u043D.",
      type: a,
      showCancelButton: !1,
      showConfirmButton: !1,
      allowOutsideClick: !0
    } : {
      title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
      text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
      type: a,
      showCancelButton: !1,
      showConfirmButton: !1,
      allowOutsideClick: !0
    });
  }
  if ($("a.close").length > 0 && $(document).on("click", "a.close", function () {
    var a = $(this).attr("rel");
    $("#message" + a).animate({
      height: "toggle",
      opacity: 0
    }, "slow", function () {
      setCookie("message" + a, "close", 1);
    });
  }), $(document).on("click", "#mtype", function () {
    $(this).hasClass("open") ? ($(this).removeClass("open"), $("section.types a").not(".active,.menu").css("display", "none")) : ($(this).addClass("open"), $("section.types a").css("display", "block"));
  }), $(document).on("click", "a.show", function () {
    $("#menu").animate({
      height: "toggle"
    });
  }), actualWidth <= 650 && $(document).click(function (a) {
    var b = $(a.target);
    !b.closest("#cart").length && $("#cart").is(":visible") && $("#cart").slideUp("toggle");
  }), $(document).on("click", "a.cart", function () {
    $("#cart").is(":hidden") ? $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
      sendRequest && (sendRequest = !1, $.ajax({
        url: siteDir + "Functions/Requests/bag.php",
        type: "POST",
        data: {
          option: "Show",
          page: selectPage
        },
        success: function success(a) {
          var b = a.split("|||", 2);
          $("#cart").slideUp("toggle", function () {
            $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
          }), checkCode = !0, sendRequest = !0;
        },
        error: function error() {
          $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
        }
      }));
    }) : $("#cart").slideUp("toggle");
  }), $(document).on("click", "a.minus", function () {
    var a = 0,
      b = $(this).attr("dir"),
      c = $(this).attr("rel"),
      d = $("#item" + b + "-" + c).val();
    d > 0 && (a = parseFloat(d) - parseFloat(1)), $("#item" + b + "-" + c).val(parseInt(a)), $("#cart").slideUp("toggle", function () {
      $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            id: b,
            qty: a,
            types: c,
            option: "Update",
            page: selectPage
          },
          success: function success(a) {
            var b = a.split("|||", 2);
            $("#cart").slideUp("toggle", function () {
              $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
            }), checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    });
  }), $(document).on("keyup", "input.qty", function () {
    var a = $(this).attr("id").split("-"),
      b = a[0].replace("item", ""),
      c = a[1],
      d = $(this).val(),
      e = d > 0 ? parseFloat(d) : 0;
    $("#cart").slideUp("toggle", function () {
      $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            id: b,
            qty: e,
            types: c,
            option: "Update",
            page: selectPage
          },
          success: function success(a) {
            var b = a.split("|||", 2);
            $("#cart").slideUp("toggle", function () {
              $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
            }), checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    });
  }), $(document).on("click", "a.plus", function () {
    var a = $(this).attr("dir"),
      b = $(this).attr("rel"),
      c = $("#item" + a + "-" + b).val(),
      d = parseFloat(c) + parseFloat(1);
    $("#item" + a + "-" + b).val(parseInt(d)), $("#cart").slideUp("toggle", function () {
      $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            id: a,
            qty: d,
            types: b,
            option: "Update",
            page: selectPage
          },
          success: function success(a) {
            var b = a.split("|||", 2);
            $("#cart").slideUp("toggle", function () {
              $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
            }), checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    });
  }), $(document).on("click", "a.del", function () {
    var a = $(this).attr("dir"),
      b = $(this).attr("rel");
    $("#cart").slideUp("toggle", function () {
      $(this).html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            id: a,
            types: b,
            option: "Delete",
            page: selectPage
          },
          success: function success(a) {
            if ("error" === a) $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle");else {
              var b = a.split("|||", 2);
              $("#cart").slideUp("toggle", function () {
                $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
              });
            }
            checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    });
  }), $("div.search").length > 0 && ($(document).on("click", "#sfind", sendSearch), $("#stext").keypress(function (a) {
    13 == a.which && sendSearch();
  }), $("#stext").bind("keyup", function () {
    var b = $(this).val(),
      c = $("#scategory").val();
    b.length > 2 ? ($("#livesearh").html(loadIcon + "\u0422\u044A\u0440\u0441\u0435\u043D\u0435 ..."), $.ajax({
      url: siteDir + "Functions/Requests/livesearh.php",
      type: "POST",
      data: {
        search: encodeURIComponent(b),
        category: c
      },
      success: function success(a) {
        "error" === a ? $("#livesearh").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!") : ($("#livesearh").html(a), fbq("track", "Search"));
      },
      error: function error() {
        $("#livesearh").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    })) : $("#livesearh").html(""), "" == b || null == b || void 0 == b || "undefined" == b ? deleteCookie("search") : setCookie("search", encodeURIComponent(b)), "" == c || null == c || void 0 == c || "undefined" == c || 0 == c || "0" == c ? deleteCookie("scategory") : setCookie("scategory", c);
  })), $("nav").length > 0 && actualWidth > 800 && $("nav").scrollToFixed(), $("#brand").length > 0 && $(document).on("change", "#brand", function () {
    $(this).prop("disabled", "disabled");
    var a = $(this).val();
    $.ajax({
      url: siteDir + "Functions/Requests/models.php",
      type: "POST",
      data: {
        id: a
      },
      success: function success(a) {
        if ($("#brand").prop("disabled", !1), $("#model").empty().append("<option value=\"0\">\u041C\u043E\u0434\u0435\u043B</option>").prop("disabled", !0), $("#year").empty().append("<option value=\"0\">\u0413\u043E\u0434\u0438\u043D\u0430</option>").prop("disabled", !0), a.length > 0 && "error" !== a) {
          var b = $.parseJSON(a);
          $.each(b, function (a, b) {
            $("#model").append($("<option />", {
              value: a,
              text: b[0]
            }).attr("data-url", b[1]));
          }), $("#model").prop("disabled", !1);
        }
      },
      error: function error() {
        swal("\u0413\u0440\u0435\u0448\u043A\u0430!", "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!", "error");
      }
    });
  }), $("#model").length > 0 && $(document).on("change", "#model", function () {
    $(this).prop("disabled", "disabled");
    var a = $(this).val(),
      b = $("#brand").val();
    $.ajax({
      url: siteDir + "Functions/Requests/years.php",
      type: "POST",
      data: {
        brand: b,
        model: a
      },
      success: function success(a) {
        if ($("#model").prop("disabled", !1), $("#year").empty().append("<option value=\"0\">\u0413\u043E\u0434\u0438\u043D\u0430</option>").prop("disabled", !0), a.length > 0 && "error" !== a) {
          var b = $.parseJSON(a);
          $.each(b, function (a, b) {
            $("#year").append($("<option />", {
              value: a,
              text: b[0]
            }).attr("data-url", b[1]));
          }), $("#year").prop("disabled", !1);
        }
      },
      error: function error() {
        swal("\u0413\u0440\u0435\u0448\u043A\u0430!", "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!", "error");
      }
    });
  }), $("#bsend").length > 0 && $(document).on("click", "#bsend", function () {
    var a = $("#brand option:selected").attr("data-url");
    if ("" === a || null === a || void 0 === a || "undefined" === a || 0 === a || "0" === a) return void swal("\u0413\u0440\u0435\u0448\u043A\u0430!", "\u041C\u043E\u043B\u044F, \u043F\u043E\u0441\u043E\u0447\u0435\u0442\u0435 \u043C\u0430\u0440\u043A\u0430!", "error");
    var b = $("#model option:selected").attr("data-url"),
      c = $("#year option:selected").attr("data-url"),
      d = siteDir + "savmestimost/" + a + "/";
    "" !== b && null !== b && void 0 !== b && "undefined" !== b && 0 !== b && "0" !== b && (d += b + "/"), "" !== c && null !== c && void 0 !== c && "undefined" !== c && 0 !== c && "0" !== c && (d += c + "/"), window.location.href = d;
  }), $("#slider").length > 0 && setTimeout(function () {
    $("#slider").bxSlider({
      auto: !0,
      pager: !0,
      touchEnabled: !0,
      controls: !1,
      adaptiveHeightSpeed: !0,
      onSlideBefore: function onSlideBefore(a) {
        var d = a.find(".lazy");
        d.attr("src", d.attr("data-src"));
      }
    });
  }, 1e3), $(".tabs").length > 0) {
    var b = $(".content").length > 0 ? $(".content:first").attr("data-id") : "";
    b.length > 0 ? $("#lastab").length > 0 ? actualWidth > 800 && $("#tabtn" + b).addClass("select") : $("#tabtn" + b).addClass("select") : $("#lastab").length > 0 ? actualWidth > 800 && $(".tabs a:first").addClass("select") : $(".tabs a:first").addClass("select"), $("#lastab").length > 0 ? actualWidth > 800 && $(".content:first").show() : $(".content:first").show(), $(".tabs a").click(function () {
      return $(".tabs a").removeClass("select"), $(".content").hide(), $(this).addClass("select"), $($(this).attr("href")).fadeIn(), !1;
    });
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
    nextText: "\u0421\u043B\u0435\u0434\u0432\u0430\u0449",
    prevText: "\u041F\u0440\u0435\u0434\u0438\u0448\u0435\u043D",
    onSlideBefore: function onSlideBefore(a) {
      var d = a.find(".lazy");
      d.attr("src", d.attr("data-src"));
    }
  }), window.navigator.userAgent.toLowerCase().indexOf("chrome") > 0 && $("body").on("mousedown", ".bx-viewport a", function () {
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
  }), $("article").length > 0) {
    var c = actualWidth < 600 ? actualWidth / 2 : (actualWidth / 2 - 8) / 2;
    $("article").bxSlider({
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
      nextText: "\u203A",
      onSlideBefore: function onSlideBefore(a) {
        var d = a.find(".lazy");
        d.attr("src", d.attr("data-src"));
      }
    });
  }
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
  if ($("ul.promo").length > 0 && $("ul.promo").bxSlider({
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
    nextText: "<p>\u0421\u043B\u0435\u0434\u0432\u0430\u0449 \u043F\u043E\u0438\u0437\u0432\u043E\u0434\u0438\u0442\u0435\u043B</p>",
    prevText: "<p>\u041F\u0440\u0435\u0434\u0438\u0448\u0435\u043D \u043F\u0440\u043E\u0437\u0438\u0432\u043E\u0434\u0438\u0442\u0435\u043B</p>",
    onSlideBefore: function onSlideBefore(a) {
      var d = a.find(".lazy");
      d.attr("src", d.attr("data-src"));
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
    13 === a.which && sendNewsletter();
  }), $(document).on("click", "#nsend", sendNewsletter)), $("#theme").length > 0 && $(document).on("change", "#theme", function () {
    var a = $(this).val();
    if ($(".slct").removeClass("hide"), 1 == a) var b = {
      0: "\u0414\u0435\u0442\u0430\u0439\u043B\u0438 \u043E\u0442\u043D\u043E\u0441\u043D\u043E \u0442\u0435\u043C\u0430\u0442\u0430",
      1: "\u0417\u0430\u043F\u0438\u0442\u0432\u0430\u043D\u0435 \u0437\u0430 \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      2: "\u041F\u0440\u043E\u043C\u043E\u0446\u0438\u043E\u043D\u0430\u043B\u043D\u0438 \u043F\u0440\u043E\u0434\u0443\u043A\u0442\u0438",
      3: "\u041D\u043E\u0432\u0438 \u043F\u0440\u043E\u0434\u0443\u043A\u0442\u0438",
      4: "\u041F\u043E\u0440\u044A\u0447\u0432\u0430\u043D\u0435 \u043D\u0430 \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      other: "\u0414\u0440\u0443\u0433\u043E"
    };else if (2 == a) var b = {
      0: "\u0414\u0435\u0442\u0430\u0439\u043B\u0438 \u043E\u0442\u043D\u043E\u0441\u043D\u043E \u0442\u0435\u043C\u0430\u0442\u0430",
      1: "\u0417\u0430\u043F\u0438\u0442\u0432\u0430\u043D\u0435 \u0437\u0430 \u043F\u043E\u0440\u044A\u0447\u043A\u0430",
      2: "\u0417\u0430\u043F\u0438\u0442\u0432\u0430\u043D\u0435 \u0437\u0430 \u0434\u043E\u0441\u0442\u0430\u0432\u043A\u0430",
      3: "\u041F\u0440\u043E\u0431\u043B\u0435\u043C \u0441 \u043F\u043E\u0440\u044A\u0447\u043A\u0430",
      4: "\u041F\u0440\u043E\u0431\u043B\u0435\u043C \u0441 \u0434\u043E\u0441\u0442\u0430\u0432\u043A\u0430",
      other: "\u0414\u0440\u0443\u0433\u043E"
    };else if (3 == a) var b = {
      0: "\u0414\u0435\u0442\u0430\u0439\u043B\u0438 \u043E\u0442\u043D\u043E\u0441\u043D\u043E \u0442\u0435\u043C\u0430\u0442\u0430",
      1: "\u041F\u0440\u043E\u0431\u043B\u0435\u043C\u0438 \u0441 \u043F\u0440\u043E\u0444\u0438\u043B\u0430",
      2: "\u0417\u0430\u043A\u0440\u0438\u0432\u0430\u043D\u0435 \u043D\u0430 \u043F\u0440\u043E\u0444\u0438\u043B",
      3: "\u041E\u0442\u043A\u0440\u0430\u0434\u043D\u0430\u0442 \u043F\u0440\u043E\u0444\u0438\u043B",
      4: "\u041F\u043E\u043C\u043E\u0449 \u0437\u0430 \u043F\u0440\u043E\u0444\u0438\u043B\u0430",
      other: "\u0414\u0440\u0443\u0433\u043E"
    };else if (4 == a) var b = {
      0: "\u0414\u0435\u0442\u0430\u0439\u043B\u0438 \u043E\u0442\u043D\u043E\u0441\u043D\u043E \u0442\u0435\u043C\u0430\u0442\u0430",
      1: "\u041F\u043E\u0432\u0440\u0435\u0434\u0435\u043D \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      2: "\u041E\u0431\u044A\u0440\u043A\u0430\u043D \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      3: "\u0417\u0430\u043C\u044F\u043D\u0430 \u043D\u0430 \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      4: "\u0412\u0440\u044A\u0449\u0430\u043D\u0435 \u043D\u0430 \u043F\u0440\u043E\u0434\u0443\u043A\u0442",
      other: "\u0414\u0440\u0443\u0433\u043E"
    };else if (5 == a) var b = {
      0: "\u0414\u0435\u0442\u0430\u0439\u043B\u0438 \u043E\u0442\u043D\u043E\u0441\u043D\u043E \u0442\u0435\u043C\u0430\u0442\u0430",
      1: "\u0421 \u043F\u0440\u043E\u0434\u0443\u043A\u0442\u0438\u0442\u0435",
      2: "\u0421 \u043F\u043E\u0440\u044A\u0447\u043A\u0430",
      3: "\u0421 \u043F\u0440\u043E\u0444\u0438\u043B\u0430",
      4: "\u0421\u044A\u0441 \u0441\u0430\u0439\u0442\u0430",
      other: "\u0414\u0440\u0443\u0433\u043E"
    };else $("#subject").parent(".slct").addClass("hide"), $("#other").addClass("hide");
    $.each(b, function (a, b) {
      $("#subject").append("<option value=" + a + ">" + b + "</option>");
    });
  }), $("#subject").length > 0 && $(document).on("change", "#subject", function () {
    "other" === $(this).val() ? $("#other").removeClass("hide") : $("#other").addClass("hide");
  }), $("#csend").length > 0 && ($(document).on("click", "#csend", sendContactSend), $("#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address").keypress(function (a) {
    13 == a.which && sendContactSend();
  })), $("a.question").length > 0 && $(document).on("click", "a.question", function () {
    $(this).hasClass("active") ? $(this).removeClass("active").next().slideUp("normal") : $(this).addClass("active").next().slideDown("normal");
  }), $("#gsend").length > 0 && ($(document).on("click", "#gsend", sendWarranty), $("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").keypress(function (a) {
    13 == a.which && sendWarranty();
  })), $("#lsend").length > 0 && ($(document).on("click", "#lsend", sendLogin), $("#user, #pass").keypress(function (a) {
    13 == a.which && sendLogin();
  })), $("a.forgot").length > 0 && $(document).on("click", "a.forgot", function () {
    $("#forgot").is(":hidden") && ($("#forgot").animate({
      height: "toggle"
    }), $("a.forgot").animate({
      opacity: 0
    }));
  }), $("#psend").length > 0 && ($(document).on("click", "#psend", sendPassword), $("#email").keypress(function (a) {
    13 == a.which && sendPassword();
  })), $("div.sigin a.button").length > 0 && ($(document).on("click", "div.sigin a.button", sendRegistration), $("#name, #mail, #phone, #password, #again").keypress(function (a) {
    13 == a.which && sendRegistration();
  })), $("#logout").length > 0 && $(document).on("click", "#logout", function () {
    $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "Functions/Requests/log.php",
      type: "POST",
      data: {
        type: "Logout"
      },
      success: function success(a) {
        "success" === a ? window.location.reload(!0) : $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      },
      error: function error() {
        $("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0413\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    });
  }), $("#print").length > 0 && $(document).on("click", "#print", function () {
    window.print();
  }), $("#addresend").length > 0 && ($("input[name=type]").change(function () {
    1 == $("input[name=type]:checked").val() ? $("#company, #vat").show() : $("#company, #vat").hide();
  }), $(document).on("click", "#addresend", function () {
    $("#addresadd").is(":hidden") ? $("#addresadd").animate({
      height: "toggle"
    }) : sendAddres();
  })), $("a.remove").length > 0 && $(document).on("click", "a.remove", function () {
    var a = $(this).attr("rev"),
      b = $(this).attr("rel");
    swal({
      title: "\u0421\u0438\u0433\u0443\u0440\u043D\u0438 \u043B\u0438 \u0441\u0442\u0435?",
      text: "\u041D\u044F\u043C\u0430 \u0434\u0430 \u043C\u043E\u0436\u0435 \u0434\u0430 \u0433\u043E \u0432\u044A\u0437\u0442\u0430\u043D\u043E\u0432\u0438\u0442\u0435 \u0441\u043B\u0435\u0434 \u0438\u0437\u0442\u0440\u0438\u0432\u0430\u043D\u0435\u0442\u043E!",
      icon: "warning",
      showCancelButton: !0,
      confirmButtonColor: "#2bae21",
      confirmButtonText: "\u0414\u0430, \u0441\u0438\u0433\u0443\u0440\u0435\u043D \u0441\u044A\u043C!",
      cancelButtonText: "\u041D\u0435, \u0441\u0433\u0440\u0435\u0448\u0438\u0445!",
      closeOnConfirm: !1
    }, function () {
      $.ajax({
        url: siteDir + "Functions/Requests/addres.php",
        type: "POST",
        data: {
          operation: "delete",
          id: a,
          type: b
        },
        success: function success(a) {
          "success" == a ? window.location.reload(!0) : swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        },
        error: function error() {
          swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        }
      });
    });
  }), $("#edit").length > 0 && ($(document).on("click", "#edit", sendEdit), $("#name, #surname, #mail, #phone").keypress(function (a) {
    13 === a.which && sendEdit();
  })), $("#change").length > 0 && ($(document).on("click", "#change", sendChange), $("#oldpass, #newpass, #againpass").keypress(function (a) {
    13 === a.which && sendChange();
  })), $("#news").length > 0 && $(document).on("click", "#news", sendNews), $("a.shows").length > 0 && $(document).on("click", "a.shows", function () {
    "null" == $(this).attr("dir") ? deleteCookie("shows") : setCookie("shows", encodeURIComponent($(this).attr("dir"))), window.location.reload(!0);
  }), $("a.types").length > 0 && $(document).on("click", "a.types", function () {
    "null" == $(this).attr("dir") ? deleteCookie("types") : setCookie("types", encodeURIComponent($(this).attr("dir"))), window.location.reload(!0);
  }), $("#order").length > 0 && $(document).on("change", "#order", function () {
    var a = $(this).val();
    0 == a ? deleteCookie("order") : setCookie("order", a), window.location.reload(!0);
  }), $("#addgarage").length > 0) {
    var d = $("#addgarage").val(),
      e = $("#addgarage").attr("data-name"),
      f = $("#addgarage").attr("data-mid"),
      g = $("#addgarage").attr("data-mname"),
      h = $("#addgarage").attr("data-id"),
      i = $("#addgarage").attr("data-yname");
    swal({
      title: "\u0418\u043C\u0430\u0442\u0435 \u043D\u043E\u0432 \u0430\u0432\u0442\u043E\u043C\u043E\u0431\u0438\u043B?",
      text: "\u0414\u0430 \u0434\u043E\u0431\u0430\u0432\u0438\u043C \u043B\u0438 " + e + " " + g + " " + i + " \u0432\u044A\u0432 \u0432\u0430\u0448\u0438\u044F \u0433\u0430\u0440\u0430\u0436.",
      icon: "warning",
      showCancelButton: !0,
      confirmButtonColor: "#30942B",
      confirmButtonText: "\u0414\u0430",
      cancelButtonText: "\u041D\u0435",
      closeOnConfirm: !0
    }).then(function (a) {
      a.value && $.ajax({
        url: siteDir + "Functions/Requests/garage.php",
        type: "POST",
        data: {
          brand: d,
          model: f,
          year: h
        },
        success: function success(a) {
          "success" == a ? $("#item" + b).remove() : swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        },
        error: function error() {
          swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        }
      });
    });
  }
  if ($("a.item big").length > 0 && $(document).on("click", "a.item big", function () {
    var a = $(this).attr("id");
    return $.ajax({
      url: siteDir + "Functions/Requests/remove.php",
      type: "POST",
      data: {
        id: a
      },
      success: function success(b) {
        "success" == b ? $("#item" + a).remove() : swal({
          title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
          text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
          type: "error",
          showCancelButton: !1,
          showConfirmButton: !1,
          allowOutsideClick: !0
        });
      },
      error: function error() {
        swal({
          title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
          text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
          type: "error",
          showCancelButton: !1,
          showConfirmButton: !1,
          allowOutsideClick: !0
        });
      }
    }), !1;
  }), $("a.delete").length > 0 && $(document).on("click", "a.delete", function () {
    var a = $(this).attr("rev");
    swal({
      title: "\u0421\u0438\u0433\u0443\u0440\u043D\u0438 \u043B\u0438 \u0441\u0442\u0435?",
      text: "\u041D\u044F\u043C\u0430 \u0434\u0430 \u043C\u043E\u0436\u0435 \u0434\u0430 \u0433\u043E \u0432\u044A\u0437\u0442\u0430\u043D\u043E\u0432\u0438\u0442\u0435 \u0441\u043B\u0435\u0434 \u0438\u0437\u0442\u0440\u0438\u0432\u0430\u043D\u0435\u0442\u043E!",
      icon: "warning",
      showCancelButton: !0,
      confirmButtonColor: "#2bae21",
      confirmButtonText: "\u0414\u0430, \u0441\u0438\u0433\u0443\u0440\u0435\u043D \u0441\u044A\u043C!",
      cancelButtonText: "\u041D\u0435, \u0441\u0433\u0440\u0435\u0448\u0438\u0445!",
      closeOnConfirm: !1
    }, function () {
      $.ajax({
        url: siteDir + "Functions/Requests/delete.php",
        type: "POST",
        data: {
          id: a
        },
        success: function success(a) {
          "success" == a ? window.location.reload(!0) : swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        },
        error: function error() {
          swal({
            title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
            text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
            type: "error",
            showCancelButton: !1,
            showConfirmButton: !1,
            allowOutsideClick: !0
          });
        }
      });
    });
  }), $("#more").length > 0 && $(document).on("click", "#more", function () {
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
    $("#fprice").val() <= 0 ? deleteCookie("fprice") : setCookie("fprice", encodeURIComponent($("#fprice").val())), $("#tprice").val() <= 0 ? deleteCookie("tprice") : setCookie("tprice", encodeURIComponent($("#tprice").val())), window.location.reload(!0);
  }), $("#fprice").keypress(function (a) {
    13 == a.which && ($("#fprice").val() <= 0 ? deleteCookie("fprice") : setCookie("fprice", encodeURIComponent($("#fprice").val())), window.location.reload(!0));
  }), $("#tprice").keypress(function (a) {
    13 == a.which && ($("#tprice").val() <= 0 ? deleteCookie("tprice") : setCookie("tprice", encodeURIComponent($("#tprice").val())), window.location.reload(!0));
  })), $("#clean").length > 0 && $(document).on("click", "#clean", function () {
    for (var a = $(this).attr("data-cookies").split(","), b = 0; b < a.length; b++) deleteCookie(a[b]);
    window.location.reload(!0);
  }), $("#content").length > 0 && $(document).on("click", "#scount", function () {
    $("#content").animate({
      height: "toggle"
    });
  }), $("#images").length > 0 && $("#images").bxSlider({
    pager: !0,
    controls: !1,
    infiniteLoop: !1,
    touchEnabled: !0,
    pagerCustom: "#thumbs",
    onSlideBefore: function onSlideBefore(a) {
      var d = a.find(".lazy");
      d.attr("src", d.attr("data-src"));
    }
  }), $("#theight").length > 0) {
    var j = $("#theight").height();
    j > 660 ? ($("#theight").addClass("cut"), $("a.all").css("display", "block")) : ($("#theight").removeClass("cut"), $("a.all").css("display", "none")), $(document).on("click", "a.all", function () {
      j > 660 && ($("#theight").removeClass("cut"), $("a.all").css("display", "none"));
    });
  }
  if ($("a.reviews").length > 0 && $(document).on("click", "a.reviews", function () {
    $("html, body").animate({
      scrollTop: $("#details").offset().top - 100
    }, "slow", function () {
      $(".tabs a").removeClass("select"), $(".content").hide(), $("#tabtn5").addClass("select"), $("#tab5").fadeIn();
    });
  }), $("#color").length > 0 && $(document).on("click", "div.color a", function () {
    $("#color").val($(this).attr("dir")).attr("rel", $(this).attr("rev") > 0 ? $(this).attr("rev") : 0), $("#setcolor").html($(this).attr("rel")), $("div.color a").removeClass("active"), $(this).addClass("active"), calculatePrice();
  }), $("input.types").length > 0 && $("input.types").each(function () {
    var a = $(this);
    $(document).on("change", a.attr("data-id"), function () {
      var b = $("option:selected", this).attr("rel");
      a.val($(this).val()).attr("data-price", b > 0 ? b : 0), calculatePrice();
    });
  }), $("#tellsend").length > 0 && ($(document).on("click", "#tellsend", sendTell), $("#tellname,#tellmail").keypress(function (a) {
    13 == a.which && sendTell();
  })), $("#call").length > 0 && ($(document).on("click", "#call", function () {
    var a = !1;
    if ($("#color").length > 0) {
      var b = $("#color").val();
      "" == b || null == b || void 0 == b || "undefined" == b || 0 == b || "0" == b ? (a = !0, $("#cresult").css("color", "#c30027")) : $("#cresult").css("color", "#000000");
    }
    $("input.types").length > 0 && $("input.types").each(function () {
      var b = "#name" + $(this).attr("data-id").replace("#", ""),
        c = $(this).val();
      "" == c || null == c || void 0 == c || "undefined" == c || 0 == c || "0" == c ? (a = !0, $(b).css("color", "#c30027")) : $(b).css("color", "#000000");
    }), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043E\u0442\u0441\u0442\u0440\u0430\u043D\u0435\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.fancybox.open({
      src: "<div class=\"sms\"><div class=\"title\">\u0411\u044A\u0440\u0437\u0430 \u043F\u043E\u0440\u044A\u0447\u043A\u0430</div>\u0412\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u0412\u0430\u0448\u0438\u044F \u0442\u0435\u043B\u0435\u0444\u043E\u043D, \u043A\u043B\u0438\u043A\u043D\u0435\u0442\u0435 \u0432\u044A\u0440\u0445\u0443 \u0431\u0443\u0442\u043E\u043D\u0430 \u041F\u043E\u0440\u044A\u0447\u0430\u0439 \u0438 \u043D\u0438\u0435 \u0449\u0435 \u0412\u0438 \u0441\u0435 \u043E\u0431\u0430\u0434\u0438\u043C!<br /><input type=\"text\" id=\"person\" placeholder=\"\u0412\u0430\u0448\u0435\u0442\u043E \u0438\u043C\u0435\" /><input type=\"text\" id=\"sms\" placeholder=\"\u0422\u0435\u043B\u0435\u0444\u043E\u043D \u0437\u0430 \u0432\u0440\u044A\u0437\u043A\u0430\" /><small id=\"smsresult\"></small><a id=\"now\" class=\"btn\">\u041F\u043E\u0440\u044A\u0447\u0430\u0439</a></div>",
      type: "html",
      opts: {
        afterLoad: function afterLoad() {
          $("#result").removeClass("error").removeClass("loading").removeClass("success").html("");
        }
      }
    })), $("#sms").keypress(function (a) {
      13 === a.which && sendSms();
    });
  }), $(document).on("click", "#now", sendSms)), $("a.item .buy").length > 0 && $(document).on("click", "a.item .buy", function () {
    var a = Array(),
      b = $(this).data("id"),
      d = ($(this).data("name"), $(this).data("price"));
    return $("html,body").animate({
      scrollTop: 0
    }, "slow", function () {
      $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            option: "New",
            id: b,
            types: JSON.stringify(a)
          },
          success: function success(a) {
            var c = a.split("|||", 2);
            $("#cart").slideUp("toggle", function () {
              $(this).html(c[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (c[1] > 0 ? "<p>" + c[1] + "</p>" : ""));
            }), gtag("event", "add_to_cart", {
              value: parseFloat(d) + parseFloat(itemColorPrice) + parseFloat(itemTypePrice),
              items: [{
                id: b,
                google_business_vertical: "custom"
              }]
            }), fbq("track", "AddToCart", {
              content_ids: [b],
              content_type: "product",
              value: parseFloat(d) + parseFloat(itemColorPrice) + parseFloat(itemTypePrice),
              currency: "BGN"
            }), checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    }), !1;
  }), $("#buy").length > 0 && $(document).on("click", "#buy", function () {
    var a = !1,
      b = 0,
      c = 0,
      d = Array(),
      e = $(this).attr("dir"),
      g = ($(this).attr("data-name"), $("#promo").length > 0 ? $("#promo").val() : $("#price").val());
    if ($("#color").length > 0) {
      var h = $("#color").val();
      c = $("#color").attr("rel"), "" == h || null == h || void 0 == h || "undefined" == h || 0 == h || "0" == h ? (a = !0, $("#cresult").css("color", "#c30027")) : (d.push(h), $("#cresult").css("color", "#000000"));
    }
    $("input.types").length > 0 && $("input.types").each(function () {
      var c = "#name" + $(this).attr("data-id").replace("#", ""),
        e = $(this).val();
      b += $("option:selected", this).attr("rel"), "" == e || null == e || void 0 == e || "undefined" == e || 0 == e || "0" == e ? (a = !0, $(c).css("color", "#c30027")) : (d.push(e), $(c).css("color", "#000000"));
    }), a ? $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043E\u0442\u0441\u0442\u0440\u0430\u043D\u0435\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#result").removeClass("error").removeClass("loading").removeClass("success").html(""), $("html,body").animate({
      scrollTop: 0
    }, "slow", function () {
      $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
        sendRequest && (sendRequest = !1, $.ajax({
          url: siteDir + "Functions/Requests/bag.php",
          type: "POST",
          data: {
            option: "New",
            id: e,
            types: JSON.stringify(d)
          },
          success: function success(a) {
            var d = a.split("|||", 2);
            $("#cart").slideUp("toggle", function () {
              $(this).html(d[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (d[1] > 0 ? "<p>" + d[1] + "</p>" : ""));
            }), gtag("event", "add_to_cart", {
              value: parseFloat(g) + parseFloat(c) + parseFloat(b),
              items: [{
                id: e,
                google_business_vertical: "custom"
              }]
            }), fbq("track", "AddToCart", {
              content_ids: [e],
              content_type: "product",
              value: parseFloat(g) + parseFloat(c) + parseFloat(b),
              currency: "BGN"
            }), checkCode = !0, sendRequest = !0;
          },
          error: function error() {
            $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
          }
        }));
      });
    }));
  }), $("a.like").length > 0 && $(document).on("click", "a.like", function () {
    var a = $(this).attr("rev"),
      b = $(this).attr("data-name");
    $(this).removeClass("yes").removeClass("no").html(loadIcon), $.ajax({
      url: siteDir + "Functions/Requests/like.php",
      type: "POST",
      data: {
        id: a
      },
      success: function success(c) {
        "no" == c || "yes" == c ? "yes" == c ? ($("a.like").removeClass("yes").removeClass("no").addClass(c).html("<em></em>\u041F\u0440\u043E\u0434\u0443\u043A\u0442\u044A\u0442 \u0435 \u0445\u0430\u0440\u0435\u0441\u0430\u043D"), fbq("track", "AddToWishlist", {
          content_name: b,
          content_ids: [a],
          content_type: "product"
        })) : $("a.like").removeClass("yes").removeClass("no").addClass(c).html("<em></em>\u0425\u0430\u0440\u0435\u0441\u0430\u0439 \u043F\u0440\u043E\u0434\u0443\u043A\u0442\u0430") : swal({
          title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
          text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
          type: "error",
          showCancelButton: !1,
          showConfirmButton: !1,
          allowOutsideClick: !0
        });
      },
      error: function error() {
        swal({
          title: "\u0413\u0440\u0435\u0448\u043A\u0430!",
          text: "\u041C\u043E\u043B\u044F, \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E.",
          type: "error",
          showCancelButton: !1,
          showConfirmButton: !1,
          allowOutsideClick: !0
        });
      }
    });
  }), $('[data-fancybox="share"]').length > 0 && $('[data-fancybox="share"]').fancybox({
    toolbar: !0,
    smallBtn: !1,
    buttons: ["close"],
    hash: !1
  }), $("#itemsend").length > 0 && ($(document).on("click", "#itemsend", sendItemSend), $("#persone,#mail,#phone,#text").keypress(function (a) {
    13 == a.which && sendItemSend();
  })), $("#reviewsend").length > 0 && ($("div.add em").hover(function () {
    setStars($(this).attr("dir"));
  }, function () {
    setStars($("#reating").val());
  }), $(document).on("click", "div.add em", function () {
    var a = $(this).attr("dir"),
      b = $(this).attr("title");
    setStars(a), $("#reating").val(a), $("#startxt").html(b);
  }), $(document).on("click", "#reviewsend", sendReview), $("#review").keypress(function (a) {
    13 == a.which && sendReview();
  })), $("#cart").length > 0 && $(document).on("keyup", "#code", function () {
    var a = $(this).val();
    a.length >= 5 && 1 == checkCode && (checkCode = !1, $(this).prop("disabled", !0), $("#coderesult").addClass("loading").html(loadIcon + "\u041F\u0440\u043E\u0432\u0435\u0440\u043A\u0430 \u043D\u0430 \u043A\u043E\u0434\u0430 ..."), $.ajax({
      url: siteDir + "Functions/Requests/code.php",
      type: "POST",
      data: {
        code: a
      },
      success: function success(a) {
        checkCode = !0, $("#coderesult").removeClass("error").removeClass("success").removeClass("loading"), "error" == a ? ($("#code").prop("disabled", !1), $("#coderesult").addClass("error").html(errorIcon + "\u041A\u043E\u0434\u044A\u0442 \u043D\u0435 \u0441\u044A\u0449\u0435\u0441\u0442\u0432\u0443\u0432\u0430!")) : "used" == a ? ($("#code").prop("disabled", !1).val(""), $("#coderesult").addClass("error").html(errorIcon + "\u041A\u043E\u0434\u044A\u0442 \u0432\u0435\u0447\u0435 \u0435 \u0438\u0437\u043F\u043E\u0437\u043B\u0432\u0430\u043D!")) : "time" == a ? ($("#code").prop("disabled", !1).val(""), $("#coderesult").addClass("error").html(errorIcon + "\u0418\u0437\u0442\u0435\u043A\u044A\u043B \u043A\u043E\u0434!")) : $("#cart").slideUp("toggle", function () {
          $("#cart").html('<div align="center">' + cartIcon + "<br /><br /><br /></div>").slideDown("toggle", function () {
            sendRequest && (sendRequest = !1, $.ajax({
              url: siteDir + "Functions/Requests/bag.php",
              type: "POST",
              data: {
                option: "Show",
                page: selectPage
              },
              success: function success(a) {
                var b = a.split("|||", 2);
                $("#cart").slideUp("toggle", function () {
                  $(this).html(b[0]).slideDown("toggle"), $("a.cart").html("<big></big>" + (b[1] > 0 ? "<p>" + b[1] + "</p>" : ""));
                }), checkCode = !0, sendRequest = !0;
              },
              error: function error() {
                $("#cart").slideUp("toggle").html('<span class="center">' + wrongIcon + "<br />\u041F\u0440\u0435\u0437\u0430\u0440\u0435\u0434\u0435\u0442\u0435 \u043F\u0430\u0437\u0430\u0440\u0441\u043A\u0430\u0442\u0430 \u0441\u0438 \u043A\u043E\u043B\u0438\u0447\u043A\u0430 \u043E\u0442\u043D\u043E\u0432\u043E.</span>").slideDown("toggle"), sendRequest = !0;
              }
            }));
          });
        });
      },
      error: function error() {
        checkCode = !0, $("#code").prop("disabled", !1).val(""), $("#coderesult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u0432\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u0442\u0435\u043A\u0441\u0442 \u0432 \u043F\u043E\u043B\u0435\u0442\u043E!");
      }
    }));
  }), $("input[name=delivery]").length > 0 && $("input[name=delivery]").change(function () {
    var c = ($(this).attr("dir"), $(this).attr("lang"), $(this).attr("data-price"));
    $("#fdelivery").val(c), $("#dprice").html("<strong>\u0414\u043E\u0441\u0442\u0430\u0432\u043A\u0430</strong>" + numberFormat(parseFloat(c), 2, ".", "") + " \u043B\u0432."), calculateTotal(), $("#shippinaddress, #shippinoffice").removeClass("show").hide(), 1 == $(this).attr("dir") ? $("#shippinoffice").show() : ($("#shippinaddress").show(), $("input[name=shipping]").length < 2 && $("#shippinaddress").children(".shipping").show());
  }), $("input[name=shipping]").length > 0 && $("input[name=shipping]").change(function () {
    "add" === $("input[name=shipping]:checked").val() && $("div.shipping").is(":hidden") ? $("div.shipping").animate({
      height: "toggle"
    }) : $("div.shipping").is(":visible") && $("div.shipping").animate({
      height: "toggle"
    });
  }), $("#office").length > 0 && ($("#office").select2({
    placeholder: "\u041C\u043E\u043B\u044F \u043F\u043E\u0441\u043E\u0447\u0435\u0442\u0435 \u0438\u043C\u0435\u0442\u043E \u043D\u0430 \u043E\u0444\u0438\u0441\u0430 \u0437\u0430 \u0434\u043E\u0441\u0442\u0430\u0432\u043A\u0430",
    minimumInputLength: 3,
    ajax: {
      url: siteDir + "Functions/Requests/offices.php",
      dataType: "json",
      delay: 250,
      data: function data(a) {
        var b = $("input[name=delivery]:checked").attr("lang");
        return {
          search: a.term,
          type: b
        };
      },
      processResults: function processResults(a) {
        return {
          results: $.map(a, function (a) {
            var b = "";
            return "" !== a.zip && null !== a.zip && void 0 !== a.zip && "undefined" !== a.zip && (b += a.zip + ", "), "" !== a.type && null !== a.type && void 0 !== a.type && "undefined" !== a.type && (b += a.type + " "), b += a.name, "" !== a.address && null !== a.address && void 0 !== a.address && "undefined" !== a.address && (b += ", " + a.address), "" !== a.municipality && null !== a.municipality && void 0 !== a.municipality && "undefined" !== a.municipality && (b += ", " + a.municipality), "" !== a.region && null !== a.region && void 0 !== a.region && "undefined" !== a.region && (b += ", " + a.region), {
              id: a.id,
              text: b
            };
          })
        };
      }
    },
    language: {
      inputTooShort: function inputTooShort() {
        return "\u0412\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u043F\u043E\u0432\u0435\u0447\u0435 \u0441\u0438\u043C\u0432\u043E\u043B\u0438";
      },
      inputTooLong: function inputTooLong() {
        return "\u041F\u0440\u0435\u043A\u0430\u043B\u0435\u043D\u043E \u0434\u044A\u043B\u044A\u0433 \u043A\u0440\u0438\u0442\u0435\u0440\u0438 \u043D\u0430 \u0442\u044A\u0440\u0441\u0435\u043D\u0435";
      },
      errorLoading: function errorLoading() {
        return "\u0413\u0440\u0435\u0448\u043A\u0430 \u0441\u044A\u0441 \u0437\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435\u0442\u043E \u043D\u0430 \u0440\u0435\u0437\u0443\u043B\u0442\u0430\u0442\u0438\u0442\u0435";
      },
      loadingMore: function loadingMore() {
        return "\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 \u043D\u0430 \u043E\u0449\u0435 \u0440\u0435\u0437\u0443\u043B\u0442\u0430\u0442\u0438";
      },
      noResults: function noResults() {
        return "\u041D\u044F\u043C\u0430 \u043E\u0442\u043A\u0440\u0438\u0442\u0438 \u0440\u0435\u0437\u0443\u043B\u0442\u0430\u0442\u0438";
      },
      searching: function searching() {
        return "\u0422\u044A\u0440\u0441\u0435\u043D\u0435...";
      },
      maximumSelected: function maximumSelected() {
        return "\u0413\u0440\u0435\u0448\u043A\u0430 \u0441\u044A\u0441 \u0437\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435\u0442\u043E \u043D\u0430 \u0440\u0435\u0437\u0443\u043B\u0442\u0430\u0442\u0438\u0442\u0435";
      }
    }
  }), $("#office").on("change", function () {
    $("#officename").val($("#office option[value='" + $("#office").select2("val") + "']").text());
  })), $("input[name=billing]").length > 0 && $("input[name=billing]").change(function () {
    "add" === $("input[name=billing]:checked").val() && $("div.billing").is(":hidden") ? $("div.billing").animate({
      height: "toggle"
    }) : $("div.billing").is(":visible") && $("div.billing").animate({
      height: "toggle"
    });
  }), $("#ordered").length > 0 && ($(document).on("click", "#ordered", sendOrder), $("#name, #surname, #mail, #phone, #icompany #ivat, #istate, #icity, #izip, #iaddress, #dstate, #dcity, #dzip, #daddress").keypress(function (a) {
    13 === a.which && sendOrder();
  })), $("#ppform").length > 0 && $("#ppform").submit(), $("#timer").length > 0) var k = new Date("Nov 20, 2020 0:0:0").getTime(),
    l = setInterval(function () {
      var a = new Date().getTime(),
        b = k - a,
        c = Math.floor(b / 864e5),
        d = Math.floor(b % 864e5 / 36e5),
        e = Math.floor(b % 36e5 / 6e4),
        f = Math.floor(b % 6e4 / 1e3);
      document.getElementById("timer").innerHTML = "<strong>" + c + "</strong>" + (1 == c ? " \u0434\u0435\u043D " : " \u0434\u0435\u043D\u0430 ") + "<strong>" + d + "</strong>" + (1 == d ? " \u0447\u0430\u0441 " : " \u0447\u0430\u0441\u0430 ") + "<strong>" + e + "</strong>" + (1 == e ? " \u043C\u0438\u043D\u0443\u0442\u0430 " : " \u043C\u0438\u043D\u0443\u0442\u0438 ") + "<strong>" + f + "</strong>" + (1 == f ? " \u0441\u0435\u043A\u0443\u043D\u0434\u0430" : " \u0441\u0435\u043A\u0443\u043D\u0434\u0438"), b < 0 && (clearInterval(l), window.location.reload(!0));
    }, 1e3);
  actualWidth < 801 && ($(window).scroll(function () {
    $("html").scrollTop() > 50 || $("body").scrollTop() > 50 || $(window).scrollTop() > 50 ? $("#callus").show() : $("#callus").hide();
  }), $("a.smenu").length > 0 && $("a.smenu").removeAttr("href")), $(document).on("click", "a.smenu", function () {
    var a = $(this).parent();
    $(this).children("span").children("p").html(a.children("aside").is(":visible") ? "+" : "-"), a.children("aside").animate({
      height: "toggle"
    });
  }), $(".clever-link").length > 0 && $(".clever-link").click(function () {
    return window.open($(this).data("link"), "_self"), !1;
  }), $(".social-link").length > 0 && $(".social-link").click(function () {
    return window.open($(this).data("link"), "_blank"), !1;
  });
}), window.dataLayer = window.dataLayer || [], gtag("js", new Date()), gtag("config", "UA-23386526-23"), !function (a, b, c, d, e, f, g) {
  a.fbq || (e = a.fbq = function () {
    e.callMethod ? e.callMethod.apply(e, arguments) : e.queue.push(arguments);
  }, a._fbq || (a._fbq = e), e.push = e, e.loaded = !0, e.version = "2.0", e.queue = [], f = b.createElement(c), f.async = !0, f.src = d, g = b.getElementsByTagName(c)[0], g.parentNode.insertBefore(f, g));
}(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js"), fbq("init", "872783643158228"), fbq("track", "PageView");
/******/ })()
;
=======
(()=>{function e(e,s,r){return s in e?Object.defineProperty(e,s,{value:r,enumerable:!0,configurable:!0,writable:!0}):e[s]=r,e}function s(e,s,r){"use strict";(""==r||null==r||null==r||"undefined"==r)&&(r=365);var t=new Date;t.setDate(t.getDate()+r),document.cookie=e+"="+escape(s)+(null===r?"":"; expires="+t.toUTCString())+";path=/"}function r(e){"use strict";var s,r,t,a=document.cookie.split(";");for(s=0;s<a.length;s++)if(r=a[s].substr(0,a[s].indexOf("=")),t=a[s].substr(a[s].indexOf("=")+1),(r=r.replace(/^\s+|\s+$/g,""))===e)return unescape(t)}function t(e){"use strict";r(e)&&(document.cookie=e+"=;path=/;Max-Age=-99999999;expires=Thu, 01 Jan 1970 00:00:01 GMT")}function a(e,s,r,t){"use strict";e=(e+"").replace(/[^0-9+\-Ee.]/g,"");var a=isFinite(+e)?+e:0,l=isFinite(+s)?Math.abs(s):0,o=void 0===t?",":t,n=void 0===r?".":r,i="";return(i=(l?function(e,s){var r=Math.pow(10,s);return""+Math.round(e*r)/r}(a,l):""+Math.round(a)).split("."))[0].length>3&&(i[0]=i[0].replace(/\B(?=(?:\d{3})+(?!\d))/g,o)),(i[1]||"").length<l&&(i[1]=i[1]||"",i[1]+=new Array(l-i[1].length+1).join("0")),i.join(n)}function l(){"use strict";var e=0,s=0,r=$("#price").val();if($("#color").length>0){var t=$("#color").attr("rel");s=t>0?t:0}$("input.types").length>0&&$("input.types").each((function(){var s=$(this).attr("rel");e+=s>0?s:0}));var l=a(parseFloat(r)+parseFloat(s)+parseFloat(e),2,".","");if($("#promo").length>0){var o=$("#promo").length>0?$("#promo").val():0,n=a(parseFloat(o)+parseFloat(s)+parseFloat(e),2,".",""),i=l-n,c=parseInt(i/(l/100));$("#p1").html(n+" лв."),$("#p2").html("<p></p>"+l+" лв."),$("#p3").html("Отстъпка: <strong>"+c+"%</strong><br />Спестявате: <strong>".numberFormat(parseFloat(i),2,".","")+" лв.</strong>")}else $("#p1").html(l+" лв.")}function o(){var e=$("#stext").val(),r=$("#scategory").val();if($("#stext").removeClass("error"),""!==e&&null!=e&&"undefined"!==e&&e.length>2){var a=encodeURIComponent(e),l=E+"tarsene/"+a+"/";s("search",a),""!==r&&null!=r&&"undefined"!==r&&0!==r&&"0"!==r?(s("scategory",r),l+=r+"/"):t("scategory"),fbq("track","Search"),window.location.href=l.replace(/%20/g,"-_-")}else $("#stext").addClass("error")}function n(){"use strict";var e=!1,s=$("#newsletter").val();""===s&&null===s&&void 0===s&&"undefined"===s||s.indexOf("@")<1||s.lastIndexOf(".")<s.indexOf("@")+2||s.lastIndexOf(".")+2>=s.length?(e=!0,$("#newsletter").addClass("error")):$("#newsletter").removeClass("error"),e?$("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(F+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/newsletter.php",type:"POST",data:{mail:s},success:function(e){"success"===e?($("#newsletter").val(""),$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Успешно записване за е-бюлетин!")):$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("duplicate"===e?B+"Вече сте записан за е-бюлетин!":B+"Грешка, моля опитайте отново!")},error:function(){$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}}))}function c(){var e=!1,s=$("#theme").val(),r=$("#subject").val(),t=$("#other").val(),a=$("#name").val(),l=($("#company").val(),$("#phone").val(),$("#email").val()),o=($("#state").val(),$("#city").val(),$("#zip").val(),$("#address").val(),$("#text").val());""===s||null==s||"undefined"===s?(e=!0,$("#theme").parent(".slct").addClass("error")):$("#theme").parent(".slct").removeClass("error"),""===r||null==r||"undefined"===r||0===r||"0"===r?(e=!0,$("#subject").parent(".slct").addClass("error")):$("#subject").parent(".slct").removeClass("error"),"other"===r&&(""===t||null==t||"undefined"===t||0===t||"0"===t?(e=!0,$("#other").addClass("error")):$("#other").removeClass("error")),""===a||null==a||"undefined"===a?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===l||null==l||"undefined"===l||l.indexOf("@")<1||l.lastIndexOf(".")<l.indexOf("@")+2||l.lastIndexOf(".")+2>=l.length?(e=!0,$("#email").addClass("error")):$("#email").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#text").addClass("error")):$("#text").removeClass("error"),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),""==grecaptcha.getResponse()?(e=!0,$("#scode").css("color","#c30027")):$("#scode").css("color","#222222"),e?$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля коригирайте възникналите грешки!"):($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(F+"Моля изчакайте ..."),$("#contactform").submit())}function d(){var e=!1,s=$("input[name=reason]:checked").val(),r=$("#name").val(),t=$("#company").val(),a=$("#phone").val(),l=$("#mail").val(),o=$("#date").val(),n=$("#number").val(),i=$("#item").val(),c=$("#codenumber").val(),d=$("#text").val();""===s||null==s||"undefined"===s?(e=!0,$("#reason").css("color","#c30027")):$("#reason").css("color","#111111"),""===r||null==r||"undefined"===r?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),""===l||null==l||"undefined"===l||l.indexOf("@")<1||l.lastIndexOf(".")<l.indexOf("@")+2||l.lastIndexOf(".")+2>=l.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#date").addClass("error")):$("#date").removeClass("error"),""===n||null==n||"undefined"===n?(e=!0,$("#number").addClass("error")):$("#number").removeClass("error"),""===i||null==i||"undefined"===i?(e=!0,$("#item").addClass("error")):$("#item").removeClass("error"),""===c||null==c||"undefined"===c?(e=!0,$("#codenumber").addClass("error")):$("#codenumber").removeClass("error"),""===d||null==d||"undefined"===d?(e=!0,$("#text").addClass("error")):$("#text").removeClass("error"),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),""==grecaptcha.getResponse()?(e=!0,$("#captcha").css("color","#c30027")):$("#captcha").css("color","#222222"),e?$("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, коригирайте възникналите грешки!"):($("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/guaranty.php",type:"POST",data:{reason:s,name:r,company:t,phone:a,mail:l,date:o,number:n,item:i,code:c,text:d},error:function(){$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},success:function(e){$("#result").removeClass("error").removeClass("loading").removeClass("success"),"success"===e?($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""),$("#accept").prop("checked",!1),$("#result").addClass("success").html(q+"Заявката за връщане на закупения продукт е изпратена успешно!")):$("result").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}function u(){var e=!1,s=$("#user").val(),r=$("#pass").val();""===s||null==s||"undefined"===s||s.indexOf("@")<1||s.lastIndexOf(".")<s.indexOf("@")+2||s.lastIndexOf(".")+2>=s.length?(e=!0,$("#user").addClass("error")):$("#user").removeClass("error"),""===r||null==r||"undefined"===r?(e=!0,$("#pass").addClass("error")):$("#pass").removeClass("error"),e?$("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, коригирайте възникналите грешки!"):($("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля изчакайте ..."),$.ajax({url:E+"Functions/Requests/log.php",type:"POST",data:{type:"Login",mail:s,pass:r},success:function(e){"success"===e?window.location.reload(!0):$("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}function m(){"use strict";var e=$("#email").val();""===e||null==e||"undefined"===e?($("#email").removeClass("error").addClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, въведете вашият e-mail адрес!")):e.indexOf("@")<1||e.lastIndexOf(".")<e.indexOf("@")+2||e.lastIndexOf(".")+2>=e.length?($("#email").removeClass("error").addClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Въведете коректен e-mail адрес!")):($("#email").removeClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/password.php",type:"POST",data:{mail:e},success:function(e){"success"===e?($("#email").val(""),$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Паролата Ви е сменена и изпратена успешно!")):$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}function p(){if($("#registration").is(":hidden"))$("#registration").animate({height:"toggle"}),$(this).html("Създай акаунт");else{var e=!1,s=$("#name").val(),r=$("#mail").val(),t=$("#phone").val(),a=$("#password").val(),l=$("#again").val();""===s||null==s||"undefined"===s?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===r||null==r||"undefined"===r||r.indexOf("@")<1||r.lastIndexOf(".")<r.indexOf("@")+2||r.lastIndexOf(".")+2>=r.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===t||null==t||"undefined"===t?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#password").addClass("error")):$("#password").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#again").addClass("error")):$("#again").removeClass("error"),a.length>0&&l.length>0&&(a!==l?(e=!0,$("#password").addClass("error"),$("#again").addClass("error")):($("#password").removeClass("error"),$("#again").removeClass("error"))),e?$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, коригирайте възникналите грешки!"):($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля изчакайте ..."),$.ajax({url:E+"Functions/Requests/registration.php",type:"POST",data:{name:s,mail:r,phone:t,password:a,newsletter:$("#subscrib").is(":checked")?"add":""},success:function(e){"success"===e?(fbq("track","CompleteRegistration",{value:0,currency:"EUR",content_name:"Signup",status:"complete"}),window.location.reload(!0)):$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered"===e?B+"Вече имате създаден профил в нашия сайт!":B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}}function h(){"use strict";var e=!1,s=$("#name").val(),r=$("#surname").val(),t=$("#mail").val(),a=$("#phone").val();""===s||null==s||"undefined"===s?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===t||null==t||"undefined"===t||t.indexOf("@")<1||t.lastIndexOf(".")<t.indexOf("@")+2||t.lastIndexOf(".")+2>=t.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),e?$("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/edit.php",type:"POST",data:{name:s,surname:r,mail:t,phone:a},success:function(e){"success"===e?$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Вашите данни са успешно редактирани!"):$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("registered"===e?B+"Въведеният e-mail се използва от друг потребител!":B+"Грешка, моля опитайте отново!")},error:function(){$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}}))}function v(){"use strict";var e=!1,s=$("#oldpass").val(),r=$("#newpass").val(),t=$("#againpass").val();""===s||null==s||"undefined"===s?(e=!0,$("#oldpass").addClass("error")):$("#oldpass").removeClass("error"),""===r||null==r||"undefined"===r||r!==t?(e=!0,$("#newpass").addClass("error")):$("#newpass").removeClass("error"),""===t||null==t||"undefined"===t||r!==t?(e=!0,$("#againpass").addClass("error")):$("#againpass").removeClass("error"),e?$("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#presult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/change.php",type:"POST",data:{old:s,new:r},success:function(e){"success"===e?($("#oldpass, #newpass, #againpass").removeClass("error").val(""),$("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Паролата за достъп е променена успешно!")):$("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("old"===e?B+"Грешна, старата парола!":B+"Грешка, моля опитайте отново!")},error:function(){$("#presult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}}))}function g(){"use strict";if($("#news1").is(":checked")&&$("#news2").is(":checked")&&$("#news3").is(":checked"))var e=1;else if($("#news1").is(":checked")&&$("#news2").is(":checked"))e=2;else if($("#news1").is(":checked")&&$("#news3").is(":checked"))e=3;else if($("#news2").is(":checked")&&$("#news3").is(":checked"))e=4;else if($("#news1").is(":checked"))e=5;else if($("#news2").is(":checked"))e=6;else if($("#news3").is(":checked"))e=7;else e=0;$("#newsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/subscribe.php",type:"POST",data:{value:e},success:function(e){"success"===e?$("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Успешно редактиране!"):$("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")},error:function(){$("#newsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}})}function f(){"use strict";var e=!1,s=$("#tellname").val(),r=$("#tellmail").val(),t=$("#tellsend").attr("rel");""===r||null==r||"undefined"===r||r.indexOf("@")<1||r.lastIndexOf(".")<r.indexOf("@")+2||r.lastIndexOf(".")+2>=r.length?(e=!0,$("#tellmail").addClass("error")):$("#tellmail").removeClass("error"),$("#tellaccept").is(":checked")?$("#tellaccept").parent().removeClass("error"):(e=!0,$("#tellaccept").parent().addClass("error")),e?$("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#tellresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/tell.php",type:"POST",data:{item:t,name:s,mail:r},success:function(e){"success"===e?($("#tellname, #tellmail").val(""),$("#tellaccept").prop("checked",!1),$("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Успешно записване за уведомление!")):$("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")},error:function(){$("#tellresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}}))}function C(){"use strict";var e=!1,s=$("#call").attr("dir"),r=$("#person").val(),t=$("#sms").val(),a=Array();$("#color").length>0&&a.push($("#color").val()),$("input.types").length>0&&$("input.types").each((function(){a.push($(this).val())})),""===r||null==r||"undefined"===r?(e=!0,$("#person").addClass("error")):$("#person").removeClass("error"),""===t||null==t||"undefined"===t?(e=!0,$("#sms").addClass("error")):$("#sms").removeClass("error"),e?$("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/phone.php",type:"POST",data:{id:s,person:r,number:t,options:JSON.stringify(a)},success:function(e){"success"===e?($("#person,#sms").val(""),fbq("track","Purchase",{content_ids:[s],content_type:"product",value:$("#price").val(),currency:"BGN"}),$("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("success").html(q+"Приета, очаквайте свързване от оператор!")):$("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}})),$.fancybox.update()}function w(){var e=!1,s=$("#itemsend").attr("rel"),r=$("#persone").val(),t=$("#mail").val(),a=$("#phone").val(),l=$("#text").val();""===r||null==r||"undefined"===r?(e=!0,$("#persone").addClass("error")):$("#persone").removeClass("error"),""===t||null==t||"undefined"===t||t.indexOf("@")<1||t.lastIndexOf(".")<t.indexOf("@")+2||t.lastIndexOf(".")+2>=t.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#text").addClass("error")):$("#text").removeClass("error"),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),""==grecaptcha.getResponse()?(e=!0,$("#scode").css("color","#a90e13")):$("#scode").css("color","#222222"),e?$("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля коригирайте възникналите грешки!"):($("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(F+"Моля изчакайте ..."),$.ajax({url:E+"Functions/Requests/item.php",type:"POST",data:{item:s,name:r,mail:t,phone:a,text:l},success:function(e){"success"===e?($("#persone, #mail, #phone, #text").val(""),$("#accept").prop("checked",!1),$("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(q+"Запитването е успешно изпратено!")):$("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#itemresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}function y(e){for(i=0;i<=5;i++)i<=e?$("#s"+i).removeClass("null").addClass("full"):$("#s"+i).removeClass("full").addClass("null")}function b(){var e=!1,s=$("#reviewsend").attr("rel"),r=$("#reating").val(),t=$("#review").val();""===r||null==r||"undefined"===r||0===r||"0"===r?(e=!0,$("#startxt").css("color","#a90e13")):$("#startxt").css("color","#999999"),""===t||null==t||"undefined"===t?(e=!0,$("#review").addClass("error")):$("#review").removeClass("error"),e?$("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля коригирайте възникналите грешки!"):($("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(F+"Моля изчакайте ..."),$.ajax({url:E+"Functions/Requests/review.php",type:"POST",data:{item:s,vote:r,text:t},success:function(e){"success"===e?window.location.reload(!0):$("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")},error:function(){$("#reviewresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Възникна грешка, моля опитайте отново!")}}))}function x(){"use strict";var e=!1,s=$("input[name=payment]:checked").val(),r=$("#name").val(),t=$("#surname").val(),a=$("#mail").val(),l=$("#phone").val(),o=$("#shipping").val(),n=$("#dstate").val(),i=$("#dcity").val(),c=$("#dzip").val(),d=$("#daddress").val(),u=$("#officename").val();if($("input[name=delivery]").length>0){var m=$("input[name=delivery]:checked").val();""===m||null==m||"undefined"===m?(e=!0,$(".ship").addClass("error"),$("#dtxtresult").css("color","#c30027")):($(".ship").removeClass("error"),$("#dtxtresult").css("color","#000000"))}""===s||null==s||"undefined"===s?(e=!0,$(".pay").addClass("error"),$("#ptxtresult").css("color","#c30027")):($(".pay").removeClass("error"),$("#ptxtresult").css("color","#000000")),""===r||null==r||"undefined"===r?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===t||null==t||"undefined"===t?(e=!0,$("#surname").addClass("error")):$("#surname").removeClass("error"),""===a||null==a||"undefined"===a||a.indexOf("@")<1||a.lastIndexOf(".")<a.indexOf("@")+2||a.lastIndexOf(".")+2>=a.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),$("#shippinaddress").is(":visible")?($("#shippingtxt").css("color","#000000"),$("input[name=shipping]:checked").length>0?($(".sadr").removeClass("error"),"add"==$("input[name=shipping]:checked").val()&&(""===n||null==n||"undefined"===n?(e=!0,$("#dstate").parent(".slct").addClass("error")):$("#dstate").parent(".slct").removeClass("error"),""===i||null==i||"undefined"===i?(e=!0,$("#dcity").addClass("error")):$("#dcity").removeClass("error"),""===c||null==c||"undefined"===c?(e=!0,$("#dzip").addClass("error")):$("#dzip").removeClass("error"),""===d||null==d||"undefined"===d?(e=!0,$("#daddress").addClass("error")):$("#daddress").removeClass("error"))):0==$("input[type=radio][name=shipping]").length&&"add"==o?($(".sadr").removeClass("error"),""===n||null==n||"undefined"===n?(e=!0,$("#dstate").parent(".slct").addClass("error")):$("#dstate").parent(".slct").removeClass("error"),""===i||null==i||"undefined"===i?(e=!0,$("#dcity").addClass("error")):$("#dcity").removeClass("error"),""===c||null==c||"undefined"===c?(e=!0,$("#dzip").addClass("error")):$("#dzip").removeClass("error"),""===d||null==d||"undefined"===d?(e=!0,$("#daddress").addClass("error")):$("#daddress").removeClass("error")):(e=!0,$(".sadr").addClass("error"),$("#shippingtxt").css("color","#c30027"))):$("#shippinoffice").is(":visible")&&(""===u||null==u||"undefined"===u?(e=!0,$(".sadr").addClass("error"),$("#shippingtxt").css("color","#c30027")):($(".sadr").removeClass("error"),$("#shippingtxt").css("color","#000000")));var p=$("input[name=confirm]:checked").val();""===p||null==p||"undefined"===p?(e=!0,$(".cmf").addClass("error"),$("#confirmtxt").css("color","#c30027")):($(".cmf").removeClass("error"),$("#confirmtxt").css("color","#000000")),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),e?$("#oresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, коригирайте възникналите грешки!"):($("#oresult").removeClass("error").removeClass("success").removeClass("loading"),$("#purchase").attr("action",E+S+"/"+s+"/").submit())}function k(){dataLayer.push(arguments)}var O,S,T,F,B,q,I,R,j,U,P,D,z,_,L=!0,M=!0,E=document.location.protocol+"//"+self.location.hostname+(location.port?":"+location.port+"/":"/");document.addEventListener("DOMContentLoaded",(function(){"use strict";O=screen.width,S=document.getElementById("page").value,T='<img src="'+E+'Images/Icons/load.gif" width="16px" height="16px" alt="Зареждане ..." />',F='<img src="'+E+'Images/Icons/send.gif" width="16px" height="16px" alt="Зареждане ..." />',B='<img src="'+E+'Images/Icons/error.png" width="18px" height="16px" alt="Грешка: " />',q='<img src="'+E+'Images/Icons/success.png" width="18px" height="16px" alt="Успех: " />',I='<img src="'+E+'Images/Icons/loader.gif" width="32px" height="32px" alt="Зареждане ..." />',R='<img src="'+E+'Images/Icons/wrong.png" width="32px" height="32px" alt="Грешка!" />'})),$(window).bind("load",(function(){"use strict";if(S=$("#page").val(),(O=$(window).width())>1280&&(O=1280),"accept"!==r("coockiebanner")?$("#coockiebanner").animate({opacity:1},1e3):$("#coockiebanner").remove(),$(document).on("click","a.boxclose",(function(){$("#coockiebanner").animate({opacity:0},800,(function(){s("coockiebanner","accept")})).remove()})),$(".lazy").length>0&&$(".lazy").Lazy(),$("#newsletterpopup").length>0){var i=$("#newsletterpopup").val();swal("success"==i?{title:"Поздравления!",text:"Oтписахте се успешно от е-бюлетин.",type:i,showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0}:{title:"Грешка!",text:"Моля, опитайте отново.",type:i,showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}if($("a.close").length>0&&$(document).on("click","a.close",(function(){var e=$(this).attr("rel");$("#message"+e).animate({height:"toggle",opacity:0},"slow",(function(){s("message"+e,"close",1)}))})),$(document).on("click","#mtype",(function(){$(this).hasClass("open")?($(this).removeClass("open"),$("section.types a").not(".active,.menu").css("display","none")):($(this).addClass("open"),$("section.types a").css("display","block"))})),$(document).on("click","a.show",(function(){$("#menu").animate({height:"toggle"})})),O<=650&&$(document).click((function(e){!$(e.target).closest("#cart").length&&$("#cart").is(":visible")&&$("#cart").slideUp("toggle")})),$(document).on("click","a.cart",(function(){$("#cart").is(":hidden")?$("#cart").html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{option:"Show",page:S},success:function(e){var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))})),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))})):$("#cart").slideUp("toggle")})),$(document).on("click","a.minus",(function(){var e=0,s=$(this).attr("dir"),r=$(this).attr("rel"),t=$("#item"+s+"-"+r).val();t>0&&(e=parseFloat(t)-parseFloat(1)),$("#item"+s+"-"+r).val(parseInt(e)),$("#cart").slideUp("toggle",(function(){$(this).html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{id:s,qty:e,types:r,option:"Update",page:S},success:function(e){var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))})),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))}))})),$(document).on("keyup","input.qty",(function(){var e=$(this).attr("id").split("-"),s=e[0].replace("item",""),r=e[1],t=$(this).val(),a=t>0?parseFloat(t):0;$("#cart").slideUp("toggle",(function(){$(this).html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{id:s,qty:a,types:r,option:"Update",page:S},success:function(e){var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))})),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))}))})),$(document).on("click","a.plus",(function(){var e=$(this).attr("dir"),s=$(this).attr("rel"),r=$("#item"+e+"-"+s).val(),t=parseFloat(r)+parseFloat(1);$("#item"+e+"-"+s).val(parseInt(t)),$("#cart").slideUp("toggle",(function(){$(this).html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{id:e,qty:t,types:s,option:"Update",page:S},success:function(e){var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))})),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))}))})),$(document).on("click","a.del",(function(){var e=$(this).attr("dir"),s=$(this).attr("rel");$("#cart").slideUp("toggle",(function(){$(this).html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{id:e,types:s,option:"Delete",page:S},success:function(e){if("error"===e)$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle");else{var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))}))}L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))}))})),$("div.search").length>0&&($(document).on("click","#sfind",o),$("#stext").keypress((function(e){13==e.which&&o()})),$("#stext").bind("keyup",(function(){var e=$(this).val(),r=$("#scategory").val();e.length>2?($("#livesearh").html(T+"Търсене ..."),$.ajax({url:E+"Functions/Requests/livesearh.php",type:"POST",data:{search:encodeURIComponent(e),category:r},success:function(e){"error"===e?$("#livesearh").html(B+"Грешка, моля опитайте отново!"):($("#livesearh").html(e),fbq("track","Search"))},error:function(){$("#livesearh").html(B+"Грешка, моля опитайте отново!")}})):$("#livesearh").html(""),""==e||null==e||null==e||"undefined"==e?t("search"):s("search",encodeURIComponent(e)),""==r||null==r||null==r||"undefined"==r||0==r||"0"==r?t("scategory"):s("scategory",r)}))),$("nav").length>0&&O>800&&$("nav").scrollToFixed(),$("#brand").length>0&&$(document).on("change","#brand",(function(){$(this).prop("disabled","disabled");var e=$(this).val();$.ajax({url:E+"Functions/Requests/models.php",type:"POST",data:{id:e},success:function(e){if($("#brand").prop("disabled",!1),$("#model").empty().append('<option value="0">Модел</option>').prop("disabled",!0),$("#year").empty().append('<option value="0">Година</option>').prop("disabled",!0),e.length>0&&"error"!==e){var s=$.parseJSON(e);$.each(s,(function(e,s){$("#model").append($("<option />",{value:e,text:s[0]}).attr("data-url",s[1]))})),$("#model").prop("disabled",!1)}},error:function(){swal("Грешка!","Моля, опитайте отново!","error")}})})),$("#model").length>0&&$(document).on("change","#model",(function(){$(this).prop("disabled","disabled");var e=$(this).val(),s=$("#brand").val();$.ajax({url:E+"Functions/Requests/years.php",type:"POST",data:{brand:s,model:e},success:function(e){if($("#model").prop("disabled",!1),$("#year").empty().append('<option value="0">Година</option>').prop("disabled",!0),e.length>0&&"error"!==e){var s=$.parseJSON(e);$.each(s,(function(e,s){$("#year").append($("<option />",{value:e,text:s[0]}).attr("data-url",s[1]))})),$("#year").prop("disabled",!1)}},error:function(){swal("Грешка!","Моля, опитайте отново!","error")}})})),$("#bsend").length>0&&$(document).on("click","#bsend",(function(){var e=$("#brand option:selected").attr("data-url");if(""!==e&&null!=e&&"undefined"!==e&&0!==e&&"0"!==e){var s=$("#model option:selected").attr("data-url"),r=$("#year option:selected").attr("data-url"),t=E+"savmestimost/"+e+"/";""!==s&&null!=s&&"undefined"!==s&&0!==s&&"0"!==s&&(t+=s+"/"),""!==r&&null!=r&&"undefined"!==r&&0!==r&&"0"!==r&&(t+=r+"/"),window.location.href=t}else swal("Грешка!","Моля, посочете марка!","error")})),$("#slider").length>0&&setTimeout((function(){$("#slider").bxSlider({auto:!0,pager:!0,touchEnabled:!0,controls:!1,adaptiveHeightSpeed:!0,onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}})}),1e3),$(".tabs").length>0){var F=$(".content").length>0?$(".content:first").attr("data-id"):"";F.length>0?$("#lastab").length>0?O>800&&$("#tabtn"+F).addClass("select"):$("#tabtn"+F).addClass("select"):$("#lastab").length>0?O>800&&$(".tabs a:first").addClass("select"):$(".tabs a:first").addClass("select"),$("#lastab").length>0?O>800&&$(".content:first").show():$(".content:first").show(),$(".tabs a").click((function(){return $(".tabs a").removeClass("select"),$(".content").hide(),$(this).addClass("select"),$($(this).attr("href")).fadeIn(),!1}))}if($("#ads").length>0&&$("#ads").bxSlider({auto:!0,pager:!1,controls:!0,touchEnabled:!0,minSlides:O<650?1:2,maxSlides:2,moveSlides:1,slideMargin:0,slideWidth:640,nextSelector:"#nads",prevSelector:"#pads",nextText:"Следващ",prevText:"Предишен",onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}}),window.navigator.userAgent.toLowerCase().indexOf("chrome")>0&&$("body").on("mousedown",".bx-viewport a",(function(){$(this).attr("href")&&"#"!=$(this).attr("href")&&(window.location.href=$(this).attr("href"))})),$("ul.category").length>0&&$("ul.category").each((function(){$("#category"+$(this).attr("dir")).bxSlider({pager:!0,controls:!0,minSlides:1,maxSlides:3,moveSlides:1,slideWidth:255,touchEnabled:!0,prevSelector:"#cprev"+$(this).attr("dir"),nextSelector:"#cnext"+$(this).attr("dir"),prevText:"<p>Предишен</p>",nextText:"<p>Следващ</p>",pagerSelector:"#cpager"+$(this).attr("dir"),infiniteLoop:!1,onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}})})),$("article").length>0){var q=O<600?O/2:(O/2-8)/2;$("article").bxSlider({pager:!1,controls:!0,minSlides:1,maxSlides:2,touchEnabled:!0,moveSlides:q<250?1:2,slideWidth:q,prevSelector:"#nprev",nextSelector:"#nnext",prevText:"‹",nextText:"›",onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}})}if($("ul.similar").length>0){var j;q=O/4;$("ul.similar").bxSlider((e(j={pager:!1,controls:!0,minSlides:1,maxSlides:4,moveSlides:1,touchEnabled:!0},"moveSlides",q<250?1:2),e(j,"slideWidth",q),e(j,"prevSelector","#sprev"),e(j,"nextSelector","#snext"),e(j,"prevText","‹"),e(j,"nextText","›"),e(j,"onSlideBefore",(function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))})),j))}if($("ul.promo").length>0&&$("ul.promo").bxSlider({pager:!1,controls:!0,prevSelector:"#pprev",nextSelector:"#pnext",touchEnabled:!0,prevText:"‹",nextText:"›",onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}}),$("#logos").length>0&&$("#logos").bxSlider({pager:!1,controls:!0,infiniteLoop:!1,minSlides:1,maxSlides:7,moveSlides:1,slideMargin:0,slideWidth:170,nextSelector:"#nlogo",prevSelector:"#plogo",touchEnabled:!0,nextText:"<p>Следващ поизводител</p>",prevText:"<p>Предишен прозиводител</p>",onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}}),$("#alphabet").length>0&&$("#alphabet").bxSlider({adaptiveHeight:!0,infiniteLoop:!1,pager:!0,controls:!1,minSlides:1,maxSlides:8,moveSlides:2,slideMargin:0,slideWidth:160,touchEnabled:!0,pagerSelector:"#calphabet"}),$("#newsletter").length>0&&($("#newsletter").keypress((function(e){13===e.which&&n()})),$(document).on("click","#nsend",n)),$("#theme").length>0&&$(document).on("change","#theme",(function(){var e=$(this).val();if($(".slct").removeClass("hide"),1==e)var s={0:"Детайли относно темата",1:"Запитване за продукт",2:"Промоционални продукти",3:"Нови продукти",4:"Поръчване на продукт",other:"Друго"};else if(2==e)s={0:"Детайли относно темата",1:"Запитване за поръчка",2:"Запитване за доставка",3:"Проблем с поръчка",4:"Проблем с доставка",other:"Друго"};else if(3==e)s={0:"Детайли относно темата",1:"Проблеми с профила",2:"Закриване на профил",3:"Откраднат профил",4:"Помощ за профила",other:"Друго"};else if(4==e)s={0:"Детайли относно темата",1:"Повреден продукт",2:"Объркан продукт",3:"Замяна на продукт",4:"Връщане на продукт",other:"Друго"};else if(5==e)s={0:"Детайли относно темата",1:"С продуктите",2:"С поръчка",3:"С профила",4:"Със сайта",other:"Друго"};else $("#subject").parent(".slct").addClass("hide"),$("#other").addClass("hide");$.each(s,(function(e,s){$("#subject").append("<option value="+e+">"+s+"</option>")}))})),$("#subject").length>0&&$(document).on("change","#subject",(function(){"other"===$(this).val()?$("#other").removeClass("hide"):$("#other").addClass("hide")})),$("#csend").length>0&&($(document).on("click","#csend",c),$("#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address").keypress((function(e){13==e.which&&c()}))),$("a.question").length>0&&$(document).on("click","a.question",(function(){$(this).hasClass("active")?$(this).removeClass("active").next().slideUp("normal"):$(this).addClass("active").next().slideDown("normal")})),$("#gsend").length>0&&($(document).on("click","#gsend",d),$("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").keypress((function(e){13==e.which&&d()}))),$("#lsend").length>0&&($(document).on("click","#lsend",u),$("#user, #pass").keypress((function(e){13==e.which&&u()}))),$("a.forgot").length>0&&$(document).on("click","a.forgot",(function(){$("#forgot").is(":hidden")&&($("#forgot").animate({height:"toggle"}),$("a.forgot").animate({opacity:0}))})),$("#psend").length>0&&($(document).on("click","#psend",m),$("#email").keypress((function(e){13==e.which&&m()}))),$("div.sigin a.button").length>0&&($(document).on("click","div.sigin a.button",p),$("#name, #mail, #phone, #password, #again").keypress((function(e){13==e.which&&p()}))),$("#logout").length>0&&$(document).on("click","#logout",(function(){$("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/log.php",type:"POST",data:{type:"Logout"},success:function(e){"success"===e?window.location.reload(!0):$("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")},error:function(){$("#outresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}})})),$("#print").length>0&&$(document).on("click","#print",(function(){window.print()})),$("#addresend").length>0&&($("input[name=type]").change((function(){1==$("input[name=type]:checked").val()?$("#company, #vat").show():$("#company, #vat").hide()})),$(document).on("click","#addresend",(function(){$("#addresadd").is(":hidden")?$("#addresadd").animate({height:"toggle"}):function(){var e,s,r=!1,t=$("#operation").val(),a=$("input[name=type]:checked").val(),l=$("#state").val(),o=$("#city").val(),n=$("#zip").val(),i=$("#address").val();""===a||null==a||"undefined"===a?(r=!0,$("#type").css("color","#c30027")):$("#type").css("color","#666666"),$("#company").is(":visible")&&(""===(e=$("#company").val())||null==e||"undefined"===e?(r=!0,$("#company").addClass("error")):$("#company").removeClass("error")),$("#vat").is(":visible")&&(""===(s=$("#vat").val())||null==s||"undefined"===s?(r=!0,$("#vat").addClass("error")):$("#vat").removeClass("error")),""===l||null==l||"undefined"===l||"0"===l||0===l?(r=!0,$("#state").parent().addClass("error")):$("#state").parent().removeClass("error"),""===o||null==o||"undefined"===o?(r=!0,$("#city").addClass("error")):$("#city").removeClass("error"),""===n||null==n||"undefined"===n?(r=!0,$("#zip").addClass("error")):$("#zip").removeClass("error"),""===i||null==i||"undefined"===i?(r=!0,$("#address").addClass("error")):$("#address").removeClass("error"),r?$("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, корегирайте възникналите грешки!"):($("#addresresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(T+"Моля, изчакайте ..."),$.ajax({url:E+"Functions/Requests/addres.php",type:"POST",data:{operation:t,type:a,company:e,vat:s,state:l,city:o,zip:n,address:i},success:function(e){"success"===e?window.location.reload(!0):$("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")},error:function(){$("#addresresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Грешка, моля опитайте отново!")}}))}()}))),$("a.remove").length>0&&$(document).on("click","a.remove",(function(){var e=$(this).attr("rev"),s=$(this).attr("rel");swal({title:"Сигурни ли сте?",text:"Няма да може да го възтановите след изтриването!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#2bae21",confirmButtonText:"Да, сигурен съм!",cancelButtonText:"Не, сгреших!",closeOnConfirm:!1},(function(){$.ajax({url:E+"Functions/Requests/addres.php",type:"POST",data:{operation:"delete",id:e,type:s},success:function(e){"success"==e?window.location.reload(!0):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})}))})),$("#edit").length>0&&($(document).on("click","#edit",h),$("#name, #surname, #mail, #phone").keypress((function(e){13===e.which&&h()}))),$("#change").length>0&&($(document).on("click","#change",v),$("#oldpass, #newpass, #againpass").keypress((function(e){13===e.which&&v()}))),$("#news").length>0&&$(document).on("click","#news",g),$("a.shows").length>0&&$(document).on("click","a.shows",(function(){"null"==$(this).attr("dir")?t("shows"):s("shows",encodeURIComponent($(this).attr("dir"))),window.location.reload(!0)})),$("a.types").length>0&&$(document).on("click","a.types",(function(){"null"==$(this).attr("dir")?t("types"):s("types",encodeURIComponent($(this).attr("dir"))),window.location.reload(!0)})),$("#order").length>0&&$(document).on("change","#order",(function(){var e=$(this).val();0==e?t("order"):s("order",e),window.location.reload(!0)})),$("#addgarage").length>0){var U=$("#addgarage").val(),P=$("#addgarage").attr("data-name"),D=$("#addgarage").attr("data-mid"),z=$("#addgarage").attr("data-mname"),_=$("#addgarage").attr("data-id"),N=$("#addgarage").attr("data-yname");swal({title:"Имате нов автомобил?",text:"Да добавим ли "+P+" "+z+" "+N+" във вашия гараж.",icon:"warning",showCancelButton:!0,confirmButtonColor:"#30942B",confirmButtonText:"Да",cancelButtonText:"Не",closeOnConfirm:!0}).then((function(e){e.value&&$.ajax({url:E+"Functions/Requests/garage.php",type:"POST",data:{brand:U,model:D,year:_},success:function(e){"success"==e?$("#item"+F).remove():swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})}))}if($("a.item big").length>0&&$(document).on("click","a.item big",(function(){var e=$(this).attr("id");return $.ajax({url:E+"Functions/Requests/remove.php",type:"POST",data:{id:e},success:function(s){"success"==s?$("#item"+e).remove():swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}}),!1})),$("a.delete").length>0&&$(document).on("click","a.delete",(function(){var e=$(this).attr("rev");swal({title:"Сигурни ли сте?",text:"Няма да може да го възтановите след изтриването!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#2bae21",confirmButtonText:"Да, сигурен съм!",cancelButtonText:"Не, сгреших!",closeOnConfirm:!1},(function(){$.ajax({url:E+"Functions/Requests/delete.php",type:"POST",data:{id:e},success:function(e){"success"==e?window.location.reload(!0):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})}))})),$("#more").length>0&&$(document).on("click","#more",(function(){$("#all").animate({height:"toggle"},400,(function(){$("#more").html($(this).is(":visible")?"скрий":"виж")}))})),$("a.filters").length>0&&$(document).on("click","a.filters",(function(){$("#filters").animate({height:"toggle"})})),$(".height").length>0&&$(".height").each((function(){var e=$(this),s=$(this).height(),r="#"+$(this).attr("data-button"),t=$(this).attr("data-height"),a=""==t||null==t||null==t||"undefined"==t||0==t||"0"==t?250:t;s>a?($(this).addClass("cut"),$(r).css("display","block")):($(this).removeClass("cut"),$(r).css("display","none")),$(document).on("click",r,(function(){s>a&&(e.removeClass("cut"),$(r).css("display","none"))}))})),$("#filters").length>0&&$("a.color").length>0&&$(document).on("click","a.color",(function(){var e=r("color"),t=[];if(e){var a=e?JSON.parse(e):null;$.isArray(a)&&(t=a)}var l=encodeURIComponent($(this).attr("rel"));-1!=$.inArray(l,t)?t.splice(t.indexOf(l),1):t.push(encodeURIComponent($(this).attr("rel"))),s("color",JSON.stringify(t)),window.location.reload(!0)})),($("#fprice").length>0||$("#tprice").length>0)&&($(document).on("click","#go",(function(){$("#fprice").val()<=0?t("fprice"):s("fprice",encodeURIComponent($("#fprice").val())),$("#tprice").val()<=0?t("tprice"):s("tprice",encodeURIComponent($("#tprice").val())),window.location.reload(!0)})),$("#fprice").keypress((function(e){13==e.which&&($("#fprice").val()<=0?t("fprice"):s("fprice",encodeURIComponent($("#fprice").val())),window.location.reload(!0))})),$("#tprice").keypress((function(e){13==e.which&&($("#tprice").val()<=0?t("tprice"):s("tprice",encodeURIComponent($("#tprice").val())),window.location.reload(!0))}))),$("#clean").length>0&&$(document).on("click","#clean",(function(){for(var e=$(this).attr("data-cookies").split(","),s=0;s<e.length;s++)t(e[s]);window.location.reload(!0)})),$("#content").length>0&&$(document).on("click","#scount",(function(){$("#content").animate({height:"toggle"})})),$("#images").length>0&&$("#images").bxSlider({pager:!0,controls:!1,infiniteLoop:!1,touchEnabled:!0,pagerCustom:"#thumbs",onSlideBefore:function(e){var s=e.find(".lazy");s.attr("src",s.attr("data-src"))}}),$("#theight").length>0){var A=$("#theight").height();A>660?($("#theight").addClass("cut"),$("a.all").css("display","block")):($("#theight").removeClass("cut"),$("a.all").css("display","none")),$(document).on("click","a.all",(function(){A>660&&($("#theight").removeClass("cut"),$("a.all").css("display","none"))}))}if($("a.reviews").length>0&&$(document).on("click","a.reviews",(function(){$("html, body").animate({scrollTop:$("#details").offset().top-100},"slow",(function(){$(".tabs a").removeClass("select"),$(".content").hide(),$("#tabtn5").addClass("select"),$("#tab5").fadeIn()}))})),$("#color").length>0&&$(document).on("click","div.color a",(function(){$("#color").val($(this).attr("dir")).attr("rel",$(this).attr("rev")>0?$(this).attr("rev"):0),$("#setcolor").html($(this).attr("rel")),$("div.color a").removeClass("active"),$(this).addClass("active"),l()})),$("input.types").length>0&&$("input.types").each((function(){var e=$(this);$(document).on("change",e.attr("data-id"),(function(){var s=$("option:selected",this).attr("rel");e.val($(this).val()).attr("data-price",s>0?s:0),l()}))})),$("#tellsend").length>0&&($(document).on("click","#tellsend",f),$("#tellname,#tellmail").keypress((function(e){13==e.which&&f()}))),$("#call").length>0&&($(document).on("click","#call",(function(){var e=!1;if($("#color").length>0){var s=$("#color").val();""==s||null==s||null==s||"undefined"==s||0==s||"0"==s?(e=!0,$("#cresult").css("color","#c30027")):$("#cresult").css("color","#000000")}$("input.types").length>0&&$("input.types").each((function(){var s="#name"+$(this).attr("data-id").replace("#",""),r=$(this).val();""==r||null==r||null==r||"undefined"==r||0==r||"0"==r?(e=!0,$(s).css("color","#c30027")):$(s).css("color","#000000")})),e?$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля, отстранете възникналите грешки!"):($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(T+"Моля изчакайте ..."),$.fancybox.open({src:'<div class="sms"><div class="title">Бърза поръчка</div>Въведете Вашия телефон, кликнете върху бутона Поръчай и ние ще Ви се обадим!<br /><input type="text" id="person" placeholder="Вашето име" /><input type="text" id="sms" placeholder="Телефон за връзка" /><small id="smsresult"></small><a id="now" class="btn">Поръчай</a></div>',type:"html",opts:{afterLoad:function(){$("#result").removeClass("error").removeClass("loading").removeClass("success").html("")}}})),$("#sms").keypress((function(e){13===e.which&&C()}))})),$(document).on("click","#now",C)),$("a.item .buy").length>0&&$(document).on("click","a.item .buy",(function(){var e=Array(),s=$(this).data("id"),r=($(this).data("name"),$(this).data("price"));return $("html,body").animate({scrollTop:0},"slow",(function(){$("#cart").html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{option:"New",id:s,types:JSON.stringify(e)},success:function(e){var t=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(t[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(t[1]>0?"<p>"+t[1]+"</p>":""))})),k("event","add_to_cart",{value:parseFloat(r)+parseFloat(itemColorPrice)+parseFloat(itemTypePrice),items:[{id:s,google_business_vertical:"custom"}]}),fbq("track","AddToCart",{content_ids:[s],content_type:"product",value:parseFloat(r)+parseFloat(itemColorPrice)+parseFloat(itemTypePrice),currency:"BGN"}),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))})),!1})),$("#buy").length>0&&$(document).on("click","#buy",(function(){var e=!1,s=0,r=0,t=Array(),a=$(this).attr("dir"),l=($(this).attr("data-name"),$("#promo").length>0?$("#promo").val():$("#price").val());if($("#color").length>0){var o=$("#color").val();r=$("#color").attr("rel"),""==o||null==o||null==o||"undefined"==o||0==o||"0"==o?(e=!0,$("#cresult").css("color","#c30027")):(t.push(o),$("#cresult").css("color","#000000"))}$("input.types").length>0&&$("input.types").each((function(){var r="#name"+$(this).attr("data-id").replace("#",""),a=$(this).val();s+=$("option:selected",this).attr("rel"),""==a||null==a||null==a||"undefined"==a||0==a||"0"==a?(e=!0,$(r).css("color","#c30027")):(t.push(a),$(r).css("color","#000000"))})),e?$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(B+"Моля, отстранете възникналите грешки!"):($("#result").removeClass("error").removeClass("loading").removeClass("success").html(""),$("html,body").animate({scrollTop:0},"slow",(function(){$("#cart").html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{option:"New",id:a,types:JSON.stringify(t)},success:function(e){var t=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(t[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(t[1]>0?"<p>"+t[1]+"</p>":""))})),k("event","add_to_cart",{value:parseFloat(l)+parseFloat(r)+parseFloat(s),items:[{id:a,google_business_vertical:"custom"}]}),fbq("track","AddToCart",{content_ids:[a],content_type:"product",value:parseFloat(l)+parseFloat(r)+parseFloat(s),currency:"BGN"}),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))})))})),$("a.like").length>0&&$(document).on("click","a.like",(function(){var e=$(this).attr("rev"),s=$(this).attr("data-name");$(this).removeClass("yes").removeClass("no").html(T),$.ajax({url:E+"Functions/Requests/like.php",type:"POST",data:{id:e},success:function(r){"no"==r||"yes"==r?"yes"==r?($("a.like").removeClass("yes").removeClass("no").addClass(r).html("<em></em>Продуктът е харесан"),fbq("track","AddToWishlist",{content_name:s,content_ids:[e],content_type:"product"})):$("a.like").removeClass("yes").removeClass("no").addClass(r).html("<em></em>Харесай продукта"):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})})),$('[data-fancybox="share"]').length>0&&$('[data-fancybox="share"]').fancybox({toolbar:!0,smallBtn:!1,buttons:["close"],hash:!1}),$("#itemsend").length>0&&($(document).on("click","#itemsend",w),$("#persone,#mail,#phone,#text").keypress((function(e){13==e.which&&w()}))),$("#reviewsend").length>0&&($("div.add em").hover((function(){y($(this).attr("dir"))}),(function(){y($("#reating").val())})),$(document).on("click","div.add em",(function(){var e=$(this).attr("dir"),s=$(this).attr("title");y(e),$("#reating").val(e),$("#startxt").html(s)})),$(document).on("click","#reviewsend",b),$("#review").keypress((function(e){13==e.which&&b()}))),$("#cart").length>0&&$(document).on("keyup","#code",(function(){var e=$(this).val();e.length>=5&&1==L&&(L=!1,$(this).prop("disabled",!0),$("#coderesult").addClass("loading").html(T+"Проверка на кода ..."),$.ajax({url:E+"Functions/Requests/code.php",type:"POST",data:{code:e},success:function(e){L=!0,$("#coderesult").removeClass("error").removeClass("success").removeClass("loading"),"error"==e?($("#code").prop("disabled",!1),$("#coderesult").addClass("error").html(B+"Кодът не съществува!")):"used"==e?($("#code").prop("disabled",!1).val(""),$("#coderesult").addClass("error").html(B+"Кодът вече е изпозлван!")):"time"==e?($("#code").prop("disabled",!1).val(""),$("#coderesult").addClass("error").html(B+"Изтекъл код!")):$("#cart").slideUp("toggle",(function(){$("#cart").html('<div align="center">'+I+"<br /><br /><br /></div>").slideDown("toggle",(function(){M&&(M=!1,$.ajax({url:E+"Functions/Requests/bag.php",type:"POST",data:{option:"Show",page:S},success:function(e){var s=e.split("|||",2);$("#cart").slideUp("toggle",(function(){$(this).html(s[0]).slideDown("toggle"),$("a.cart").html("<big></big>"+(s[1]>0?"<p>"+s[1]+"</p>":""))})),L=!0,M=!0},error:function(){$("#cart").slideUp("toggle").html('<span class="center">'+R+"<br />Презаредете пазарската си количка отново.</span>").slideDown("toggle"),M=!0}}))}))}))},error:function(){L=!0,$("#code").prop("disabled",!1).val(""),$("#coderesult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(B+"Моля, въведете текст в полето!")}}))})),$("input[name=delivery]").length>0&&$("input[name=delivery]").change((function(){var e=($(this).attr("dir"),$(this).attr("lang"),$(this).attr("data-price"));$("#fdelivery").val(e),$("#dprice").html("<strong>Доставка</strong>"+a(parseFloat(e),2,".","")+" лв."),function(){var e=$("#fprice").val(),s=$("#fpayment").val(),r=$("#fdelivery").val(),t=$("#fdiscount").val();(""==s||null==s||null==s||"undefined"==s)&&(s=0),(""==r||null==r||null==r||"undefined"==r)&&(r=0),(""==t||null==t||null==t||"undefined"==t)&&(t=0),$("#vprice").html(a((parseFloat(e)+parseFloat(s)-parseFloat(t))/100*20,2,".","")+" лв."),$("#total").html(a(parseFloat(e)+parseFloat(r)+parseFloat(s)-parseFloat(t),2,".","")+" лв.")}(),$("#shippinaddress, #shippinoffice").removeClass("show").hide(),1==$(this).attr("dir")?$("#shippinoffice").show():($("#shippinaddress").show(),$("input[name=shipping]").length<2&&$("#shippinaddress").children(".shipping").show())})),$("input[name=shipping]").length>0&&$("input[name=shipping]").change((function(){("add"===$("input[name=shipping]:checked").val()&&$("div.shipping").is(":hidden")||$("div.shipping").is(":visible"))&&$("div.shipping").animate({height:"toggle"})})),$("#office").length>0&&($("#office").select2({placeholder:"Моля посочете името на офиса за доставка",minimumInputLength:3,ajax:{url:E+"Functions/Requests/offices.php",dataType:"json",delay:250,data:function(e){var s=$("input[name=delivery]:checked").attr("lang");return{search:e.term,type:s}},processResults:function(e){return{results:$.map(e,(function(e){var s="";return""!==e.zip&&null!==e.zip&&void 0!==e.zip&&"undefined"!==e.zip&&(s+=e.zip+", "),""!==e.type&&null!==e.type&&void 0!==e.type&&"undefined"!==e.type&&(s+=e.type+" "),s+=e.name,""!==e.address&&null!==e.address&&void 0!==e.address&&"undefined"!==e.address&&(s+=", "+e.address),""!==e.municipality&&null!==e.municipality&&void 0!==e.municipality&&"undefined"!==e.municipality&&(s+=", "+e.municipality),""!==e.region&&null!==e.region&&void 0!==e.region&&"undefined"!==e.region&&(s+=", "+e.region),{id:e.id,text:s}}))}}},language:{inputTooShort:function(){return"Въведете повече символи"},inputTooLong:function(){return"Прекалено дълъг критери на търсене"},errorLoading:function(){return"Грешка със зареждането на резултатите"},loadingMore:function(){return"Зареждане на още резултати"},noResults:function(){return"Няма открити резултати"},searching:function(){return"Търсене..."},maximumSelected:function(){return"Грешка със зареждането на резултатите"}}}),$("#office").on("change",(function(){$("#officename").val($("#office option[value='"+$("#office").select2("val")+"']").text())}))),$("input[name=billing]").length>0&&$("input[name=billing]").change((function(){("add"===$("input[name=billing]:checked").val()&&$("div.billing").is(":hidden")||$("div.billing").is(":visible"))&&$("div.billing").animate({height:"toggle"})})),$("#ordered").length>0&&($(document).on("click","#ordered",x),$("#name, #surname, #mail, #phone, #icompany #ivat, #istate, #icity, #izip, #iaddress, #dstate, #dcity, #dzip, #daddress").keypress((function(e){13===e.which&&x()}))),$("#ppform").length>0&&$("#ppform").submit(),$("#timer").length>0)var J=new Date("Nov 20, 2020 0:0:0").getTime(),W=setInterval((function(){var e=(new Date).getTime(),s=J-e,r=Math.floor(s/864e5),t=Math.floor(s%864e5/36e5),a=Math.floor(s%36e5/6e4),l=Math.floor(s%6e4/1e3);document.getElementById("timer").innerHTML="<strong>"+r+"</strong>"+(1==r?" ден ":" дена ")+"<strong>"+t+"</strong>"+(1==t?" час ":" часа ")+"<strong>"+a+"</strong>"+(1==a?" минута ":" минути ")+"<strong>"+l+"</strong>"+(1==l?" секунда":" секунди"),s<0&&(clearInterval(W),window.location.reload(!0))}),1e3);O<801&&($(window).scroll((function(){$("html").scrollTop()>50||$("body").scrollTop()>50||$(window).scrollTop()>50?$("#callus").show():$("#callus").hide()})),$("a.smenu").length>0&&$("a.smenu").removeAttr("href")),$(document).on("click","a.smenu",(function(){var e=$(this).parent();$(this).children("span").children("p").html(e.children("aside").is(":visible")?"+":"-"),e.children("aside").animate({height:"toggle"})})),$(".clever-link").length>0&&$(".clever-link").click((function(){return window.open($(this).data("link"),"_self"),!1})),$(".social-link").length>0&&$(".social-link").click((function(){return window.open($(this).data("link"),"_blank"),!1}))})),window.dataLayer=window.dataLayer||[],k("js",new Date),k("config","UA-23386526-23"),j=window,U=document,P="script",j.fbq||(D=j.fbq=function(){D.callMethod?D.callMethod.apply(D,arguments):D.queue.push(arguments)},j._fbq||(j._fbq=D),D.push=D,D.loaded=!0,D.version="2.0",D.queue=[],(z=U.createElement(P)).async=!0,z.src="https://connect.facebook.net/en_US/fbevents.js",(_=U.getElementsByTagName(P)[0]).parentNode.insertBefore(z,_)),fbq("init","872783643158228"),fbq("track","PageView")})();
>>>>>>> 79e2382a39232b78d6aa822a58b0a2aed2cd74d3
