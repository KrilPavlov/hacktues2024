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
        error: function () {
            $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
        success: function (a) {
            $("#result").removeClass("error").removeClass("loading").removeClass("success"), "success" === a ? ($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""), $("#accept").prop("checked", !1), $("#result").addClass("success").html(successIcon + "\u0417\u0430\u044f\u0432\u043a\u0430\u0442\u0430 \u0437\u0430 \u0432\u0440\u044a\u0449\u0430\u043d\u0435 \u043d\u0430 \u0437\u0430\u043a\u0443\u043f\u0435\u043d\u0438\u044f \u043f\u0440\u043e\u0434\u0443\u043a\u0442 \u0435 \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!")) : $("result").addClass("error").html(errorIcon + "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!")
        },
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
    }), $(".lazy").length > 0 && $(".lazy").Lazy(), $("#newsletterpopup").length > 0) {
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
            setCookie("message" + a, "close", 1)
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
            touchEnabled: false,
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
        touchEnabled: false,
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
            touchEnabled: false,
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
    }), $("article").length > 0) {
        var c = actualWidth < 600 ? actualWidth / 2 : (actualWidth / 2 - 8) / 2;
        $("article").bxSlider({
            pager: !1,
            controls: !0,
            minSlides: 1,
            maxSlides: 2,
            touchEnabled: false,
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
            touchEnabled: false,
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
        touchEnabled: false,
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
        touchEnabled: false,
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
        touchEnabled: false,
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
            icon: "warning",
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
            icon: "warning",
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
            icon: "warning",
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
        touchEnabled: false,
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