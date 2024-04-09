(() => {
    function e(s) {
        return (
            (e =
                "function" == typeof Symbol &&
                "symbol" == typeof Symbol.iterator
                    ? function (e) {
                          return typeof e;
                      }
                    : function (e) {
                          return e &&
                              "function" == typeof Symbol &&
                              e.constructor === Symbol &&
                              e !== Symbol.prototype
                              ? "symbol"
                              : typeof e;
                      }),
            e(s)
        );
    }
    function s(s, r, t) {
        return (
            (r = (function (s) {
                var r = (function (s, r) {
                    if ("object" != e(s) || !s) return s;
                    var t = s[Symbol.toPrimitive];
                    if (void 0 !== t) {
                        var a = t.call(s, r || "default");
                        if ("object" != e(a)) return a;
                        throw new TypeError(
                            "@@toPrimitive must return a primitive value."
                        );
                    }
                    return ("string" === r ? String : Number)(s);
                })(s, "string");
                return "symbol" == e(r) ? r : String(r);
            })(r)) in s
                ? Object.defineProperty(s, r, {
                      value: t,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0,
                  })
                : (s[r] = t),
            s
        );
    }
    function r(e, s, r) {
        "use strict";
        ("" == r || null == r || null == r || "undefined" == r) && (r = 365);
        var t = new Date();
        t.setDate(t.getDate() + r),
            (document.cookie =
                e +
                "=" +
                escape(s) +
                (null === r ? "" : "; expires=" + t.toUTCString()) +
                ";path=/");
    }
    function t(e) {
        "use strict";
        var s,
            r,
            t,
            a = document.cookie.split(";");
        for (s = 0; s < a.length; s++)
            if (
                ((r = a[s].substr(0, a[s].indexOf("="))),
                (t = a[s].substr(a[s].indexOf("=") + 1)),
                (r = r.replace(/^\s+|\s+$/g, "")) === e)
            )
                return unescape(t);
    }
    function a(e) {
        "use strict";
        t(e) &&
            (document.cookie =
                e +
                "=;path=/;Max-Age=-99999999;expires=Thu, 01 Jan 1970 00:00:01 GMT");
    }
    function l(e, s, r, t) {
        "use strict";
        e = (e + "").replace(/[^0-9+\-Ee.]/g, "");
        var a = isFinite(+e) ? +e : 0,
            l = isFinite(+s) ? Math.abs(s) : 0,
            o = void 0 === t ? "," : t,
            n = void 0 === r ? "." : r,
            i = "";
        return (
            (i = (
                l
                    ? (function (e, s) {
                          var r = Math.pow(10, s);
                          return "" + Math.round(e * r) / r;
                      })(a, l)
                    : "" + Math.round(a)
            ).split(".")),
            i[0].length > 3 &&
                (i[0] = i[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, o)),
            (i[1] || "").length < l &&
                ((i[1] = i[1] || ""),
                (i[1] += new Array(l - i[1].length + 1).join("0"))),
            i.join(n)
        );
    }
    function o() {
        "use strict";
        var e = 0,
            s = 0,
            r = $("#price").val();
        if ($("#color").length > 0) {
            var t = $("#color").attr("rel");
            s = t > 0 ? t : 0;
        }
        $("input.types").length > 0 &&
            $("input.types").each(function () {
                var s = $(this).attr("rel");
                e += s > 0 ? s : 0;
            });
        var a = l(parseFloat(r) + parseFloat(s) + parseFloat(e), 2, ".", "");
        if ($("#promo").length > 0) {
            var o = $("#promo").length > 0 ? $("#promo").val() : 0,
                n = l(
                    parseFloat(o) + parseFloat(s) + parseFloat(e),
                    2,
                    ".",
                    ""
                ),
                i = a - n,
                c = parseInt(i / (a / 100));
            $("#p1").html(n + " лв."),
                $("#p2").html("<p></p>" + a + " лв."),
                $("#p3").html(
                    "Отстъпка: <strong>" +
                        c +
                        "%</strong><br />Спестявате: <strong>".numberFormat(
                            parseFloat(i),
                            2,
                            ".",
                            ""
                        ) +
                        " лв.</strong>"
                );
        } else $("#p1").html(a + " лв.");
    }
    function n() {
        var e = $("#stext").val(),
            s = $("#scategory").val();
        if (
            ($("#stext").removeClass("error"),
            "" !== e && null != e && "undefined" !== e && e.length > 2)
        ) {
            var t = encodeURIComponent(e),
                l = N + "tarsene/" + t + "/";
            r("search", t),
                "" !== s &&
                null != s &&
                "undefined" !== s &&
                0 !== s &&
                "0" !== s
                    ? (r("scategory", s), (l += s + "/"))
                    : a("scategory"),
                fbq("track", "Search"),
                (window.location.href = l.replace(/%20/g, "-_-"));
        } else $("#stext").addClass("error");
    }
    function c() {
        "use strict";
        var e = !1,
            s = $("#newsletter").val();
        ("" === s && null === s && void 0 === s && "undefined" === s) ||
        s.indexOf("@") < 1 ||
        s.lastIndexOf(".") < s.indexOf("@") + 2 ||
        s.lastIndexOf(".") + 2 >= s.length
            ? ((e = !0), $("#newsletter").addClass("error"))
            : $("#newsletter").removeClass("error"),
            e
                ? $("#nresults")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, корегирайте възникналите грешки!")
                : ($("#nresults")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(B + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/newsletter.php",
                      type: "POST",
                      data: { mail: s },
                      success: function (e) {
                          "success" === e
                              ? ($("#newsletter").val(""),
                                $("#nresults")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("success")
                                    .html(
                                        I + "Успешно записване за е-бюлетин!"
                                    ))
                              : $("#nresults")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        "duplicate" === e
                                            ? q +
                                                  "Вече сте записан за е-бюлетин!"
                                            : q +
                                                  "Грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#nresults")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(q + "Грешка, моля опитайте отново!");
                      },
                  }));
    }
    function d() {
        var e = !1,
            s = $("#theme").val(),
            r = $("#subject").val(),
            t = $("#other").val(),
            a = $("#name").val(),
            l = ($("#company").val(), $("#phone").val(), $("#email").val()),
            o =
                ($("#state").val(),
                $("#city").val(),
                $("#zip").val(),
                $("#address").val(),
                $("#text").val());
        "" === s || null == s || "undefined" === s
            ? ((e = !0), $("#theme").parent(".slct").addClass("error"))
            : $("#theme").parent(".slct").removeClass("error"),
            "" === r || null == r || "undefined" === r || 0 === r || "0" === r
                ? ((e = !0), $("#subject").parent(".slct").addClass("error"))
                : $("#subject").parent(".slct").removeClass("error"),
            "other" === r &&
                ("" === t ||
                null == t ||
                "undefined" === t ||
                0 === t ||
                "0" === t
                    ? ((e = !0), $("#other").addClass("error"))
                    : $("#other").removeClass("error")),
            "" === a || null == a || "undefined" === a
                ? ((e = !0), $("#name").addClass("error"))
                : $("#name").removeClass("error"),
            "" === l ||
            null == l ||
            "undefined" === l ||
            l.indexOf("@") < 1 ||
            l.lastIndexOf(".") < l.indexOf("@") + 2 ||
            l.lastIndexOf(".") + 2 >= l.length
                ? ((e = !0), $("#email").addClass("error"))
                : $("#email").removeClass("error"),
            "" === o || null == o || "undefined" === o
                ? ((e = !0), $("#text").addClass("error"))
                : $("#text").removeClass("error"),
            $("#accept").is(":checked")
                ? $("#accept").parent(".checkbox").removeClass("error")
                : ((e = !0),
                  $("#accept").parent(".checkbox").addClass("error")),
            "" == grecaptcha.getResponse()
                ? ((e = !0), $("#scode").css("color", "#c30027"))
                : $("#scode").css("color", "#222222"),
            e
                ? $("#result")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("error")
                      .html(q + "Моля коригирайте възникналите грешки!")
                : ($("#result")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("loading")
                      .html(B + "Моля изчакайте ..."),
                  $("#contactform").submit());
    }
    function u() {
        var e = !1,
            s = $("input[name=reason]:checked").val(),
            r = $("#name").val(),
            t = $("#company").val(),
            a = $("#phone").val(),
            l = $("#mail").val(),
            o = $("#date").val(),
            n = $("#number").val(),
            i = $("#item").val(),
            c = $("#codenumber").val(),
            d = $("#text").val();
        "" === s || null == s || "undefined" === s
            ? ((e = !0), $("#reason").css("color", "#c30027"))
            : $("#reason").css("color", "#111111"),
            "" === r || null == r || "undefined" === r
                ? ((e = !0), $("#name").addClass("error"))
                : $("#name").removeClass("error"),
            "" === a || null == a || "undefined" === a
                ? ((e = !0), $("#phone").addClass("error"))
                : $("#phone").removeClass("error"),
            "" === l ||
            null == l ||
            "undefined" === l ||
            l.indexOf("@") < 1 ||
            l.lastIndexOf(".") < l.indexOf("@") + 2 ||
            l.lastIndexOf(".") + 2 >= l.length
                ? ((e = !0), $("#mail").addClass("error"))
                : $("#mail").removeClass("error"),
            "" === o || null == o || "undefined" === o
                ? ((e = !0), $("#date").addClass("error"))
                : $("#date").removeClass("error"),
            "" === n || null == n || "undefined" === n
                ? ((e = !0), $("#number").addClass("error"))
                : $("#number").removeClass("error"),
            "" === i || null == i || "undefined" === i
                ? ((e = !0), $("#item").addClass("error"))
                : $("#item").removeClass("error"),
            "" === c || null == c || "undefined" === c
                ? ((e = !0), $("#codenumber").addClass("error"))
                : $("#codenumber").removeClass("error"),
            "" === d || null == d || "undefined" === d
                ? ((e = !0), $("#text").addClass("error"))
                : $("#text").removeClass("error"),
            $("#accept").is(":checked")
                ? $("#accept").parent(".checkbox").removeClass("error")
                : ((e = !0),
                  $("#accept").parent(".checkbox").addClass("error")),
            "" == grecaptcha.getResponse()
                ? ((e = !0), $("#captcha").css("color", "#c30027"))
                : $("#captcha").css("color", "#222222"),
            e
                ? $("#result")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, коригирайте възникналите грешки!")
                : ($("#result")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(F + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/guaranty.php",
                      type: "POST",
                      data: {
                          reason: s,
                          name: r,
                          company: t,
                          phone: a,
                          mail: l,
                          date: o,
                          number: n,
                          item: i,
                          code: c,
                          text: d,
                      },
                      error: function () {
                          $("#result")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(
                                  q + "Възникна грешка, моля опитайте отново!"
                              );
                      },
                      success: function (e) {
                          $("#result")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success"),
                              "success" === e
                                  ? ($(
                                        "#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text"
                                    )
                                        .removeClass("error")
                                        .val(""),
                                    $("#accept").prop("checked", !1),
                                    $("#result")
                                        .addClass("success")
                                        .html(
                                            I +
                                                "Заявката за връщане на закупения продукт е изпратена успешно!"
                                        ))
                                  : $("result")
                                        .addClass("error")
                                        .html(
                                            q +
                                                "Възникна грешка, моля опитайте отново!"
                                        );
                      },
                  }));
    }
    function m() {
        var e = !1,
            s = $("#user").val(),
            r = $("#pass").val();
        "" === s ||
        null == s ||
        "undefined" === s ||
        s.indexOf("@") < 1 ||
        s.lastIndexOf(".") < s.indexOf("@") + 2 ||
        s.lastIndexOf(".") + 2 >= s.length
            ? ((e = !0), $("#user").addClass("error"))
            : $("#user").removeClass("error"),
            "" === r || null == r || "undefined" === r
                ? ((e = !0), $("#pass").addClass("error"))
                : $("#pass").removeClass("error"),
            e
                ? $("#lresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, коригирайте възникналите грешки!")
                : ($("#lresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(F + "Моля изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/log.php",
                      type: "POST",
                      data: { type: "Login", mail: s, pass: r },
                      success: function (e) {
                          "success" === e
                              ? window.location.reload(!0)
                              : $("#lresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        q +
                                            "Възникна грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#lresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(
                                  q + "Възникна грешка, моля опитайте отново!"
                              );
                      },
                  }));
    }
    function p() {
        "use strict";
        var e = $("#email").val();
        "" === e || null == e || "undefined" === e
            ? ($("#email").removeClass("error").addClass("error"),
              $("#fresult")
                  .removeClass("error")
                  .removeClass("success")
                  .removeClass("loading")
                  .addClass("error")
                  .html(q + "Моля, въведете вашият e-mail адрес!"))
            : e.indexOf("@") < 1 ||
              e.lastIndexOf(".") < e.indexOf("@") + 2 ||
              e.lastIndexOf(".") + 2 >= e.length
            ? ($("#email").removeClass("error").addClass("error"),
              $("#fresult")
                  .removeClass("error")
                  .removeClass("success")
                  .removeClass("loading")
                  .addClass("error")
                  .html(q + "Въведете коректен e-mail адрес!"))
            : ($("#email").removeClass("error"),
              $("#fresult")
                  .removeClass("error")
                  .removeClass("success")
                  .removeClass("loading")
                  .addClass("loading")
                  .html(F + "Моля, изчакайте ..."),
              $.ajax({
                  url: N + "Functions/Requests/password.php",
                  type: "POST",
                  data: { mail: e },
                  success: function (e) {
                      "success" === e
                          ? ($("#email").val(""),
                            $("#fresult")
                                .removeClass("error")
                                .removeClass("loading")
                                .removeClass("success")
                                .addClass("success")
                                .html(
                                    I +
                                        "Паролата Ви е сменена и изпратена успешно!"
                                ))
                          : $("#fresult")
                                .removeClass("error")
                                .removeClass("loading")
                                .removeClass("success")
                                .addClass("error")
                                .html(
                                    q + "Възникна грешка, моля опитайте отново!"
                                );
                  },
                  error: function () {
                      $("#fresult")
                          .removeClass("error")
                          .removeClass("loading")
                          .removeClass("success")
                          .addClass("error")
                          .html(q + "Възникна грешка, моля опитайте отново!");
                  },
              }));
    }
    function h() {
        if ($("#registration").is(":hidden"))
            $("#registration").animate({ height: "toggle" }),
                $(this).html("Създай акаунт");
        else {
            var e = !1,
                s = $("#name").val(),
                r = $("#mail").val(),
                t = $("#phone").val(),
                a = $("#password").val(),
                l = $("#again").val();
            "" === s || null == s || "undefined" === s
                ? ((e = !0), $("#name").addClass("error"))
                : $("#name").removeClass("error"),
                "" === r ||
                null == r ||
                "undefined" === r ||
                r.indexOf("@") < 1 ||
                r.lastIndexOf(".") < r.indexOf("@") + 2 ||
                r.lastIndexOf(".") + 2 >= r.length
                    ? ((e = !0), $("#mail").addClass("error"))
                    : $("#mail").removeClass("error"),
                "" === t || null == t || "undefined" === t
                    ? ((e = !0), $("#phone").addClass("error"))
                    : $("#phone").removeClass("error"),
                "" === a || null == a || "undefined" === a
                    ? ((e = !0), $("#password").addClass("error"))
                    : $("#password").removeClass("error"),
                "" === l || null == l || "undefined" === l
                    ? ((e = !0), $("#again").addClass("error"))
                    : $("#again").removeClass("error"),
                a.length > 0 &&
                    l.length > 0 &&
                    (a !== l
                        ? ((e = !0),
                          $("#password").addClass("error"),
                          $("#again").addClass("error"))
                        : ($("#password").removeClass("error"),
                          $("#again").removeClass("error"))),
                e
                    ? $("#sresult")
                          .removeClass("error")
                          .removeClass("success")
                          .removeClass("loading")
                          .addClass("error")
                          .html(q + "Моля, коригирайте възникналите грешки!")
                    : ($("#sresult")
                          .removeClass("error")
                          .removeClass("success")
                          .removeClass("loading")
                          .addClass("loading")
                          .html(F + "Моля изчакайте ..."),
                      $.ajax({
                          url: N + "Functions/Requests/registration.php",
                          type: "POST",
                          data: {
                              name: s,
                              mail: r,
                              phone: t,
                              password: a,
                              newsletter: $("#subscrib").is(":checked")
                                  ? "add"
                                  : "",
                          },
                          success: function (e) {
                              "success" === e
                                  ? (fbq("track", "CompleteRegistration", {
                                        value: 0,
                                        currency: "EUR",
                                        content_name: "Signup",
                                        status: "complete",
                                    }),
                                    window.location.reload(!0))
                                  : $("#sresult")
                                        .removeClass("error")
                                        .removeClass("success")
                                        .removeClass("loading")
                                        .addClass("error")
                                        .html(
                                            "registered" === e
                                                ? q +
                                                      "Вече имате създаден профил в нашия сайт!"
                                                : q +
                                                      "Възникна грешка, моля опитайте отново!"
                                        );
                          },
                          error: function () {
                              $("#sresult")
                                  .removeClass("error")
                                  .removeClass("success")
                                  .removeClass("loading")
                                  .addClass("error")
                                  .html(
                                      q +
                                          "Възникна грешка, моля опитайте отново!"
                                  );
                          },
                      }));
        }
    }
    function v() {
        "use strict";
        var e = !1,
            s = $("#name").val(),
            r = $("#surname").val(),
            t = $("#mail").val(),
            a = $("#phone").val();
        "" === s || null == s || "undefined" === s
            ? ((e = !0), $("#name").addClass("error"))
            : $("#name").removeClass("error"),
            "" === t ||
            null == t ||
            "undefined" === t ||
            t.indexOf("@") < 1 ||
            t.lastIndexOf(".") < t.indexOf("@") + 2 ||
            t.lastIndexOf(".") + 2 >= t.length
                ? ((e = !0), $("#mail").addClass("error"))
                : $("#mail").removeClass("error"),
            "" === a || null == a || "undefined" === a
                ? ((e = !0), $("#phone").addClass("error"))
                : $("#phone").removeClass("error"),
            e
                ? $("#cresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, корегирайте възникналите грешки!")
                : ($("#cresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(F + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/edit.php",
                      type: "POST",
                      data: { name: s, surname: r, mail: t, phone: a },
                      success: function (e) {
                          "success" === e
                              ? $("#cresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("success")
                                    .html(
                                        I +
                                            "Вашите данни са успешно редактирани!"
                                    )
                              : $("#cresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        "registered" === e
                                            ? q +
                                                  "Въведеният e-mail се използва от друг потребител!"
                                            : q +
                                                  "Грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#cresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(q + "Грешка, моля опитайте отново!");
                      },
                  }));
    }
    function g() {
        "use strict";
        var e = !1,
            s = $("#oldpass").val(),
            r = $("#newpass").val(),
            t = $("#againpass").val();
        "" === s || null == s || "undefined" === s
            ? ((e = !0), $("#oldpass").addClass("error"))
            : $("#oldpass").removeClass("error"),
            "" === r || null == r || "undefined" === r || r !== t
                ? ((e = !0), $("#newpass").addClass("error"))
                : $("#newpass").removeClass("error"),
            "" === t || null == t || "undefined" === t || r !== t
                ? ((e = !0), $("#againpass").addClass("error"))
                : $("#againpass").removeClass("error"),
            e
                ? $("#presult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, корегирайте възникналите грешки!")
                : ($("#presult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(F + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/change.php",
                      type: "POST",
                      data: { old: s, new: r },
                      success: function (e) {
                          "success" === e
                              ? ($("#oldpass, #newpass, #againpass")
                                    .removeClass("error")
                                    .val(""),
                                $("#presult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("success")
                                    .html(
                                        I +
                                            "Паролата за достъп е променена успешно!"
                                    ))
                              : $("#presult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        "old" === e
                                            ? q + "Грешна, старата парола!"
                                            : q +
                                                  "Грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#presult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(q + "Грешка, моля опитайте отново!");
                      },
                  }));
    }
    function f() {
        "use strict";
        if (
            $("#news1").is(":checked") &&
            $("#news2").is(":checked") &&
            $("#news3").is(":checked")
        )
            var e = 1;
        else if ($("#news1").is(":checked") && $("#news2").is(":checked"))
            e = 2;
        else if ($("#news1").is(":checked") && $("#news3").is(":checked"))
            e = 3;
        else if ($("#news2").is(":checked") && $("#news3").is(":checked"))
            e = 4;
        else if ($("#news1").is(":checked")) e = 5;
        else if ($("#news2").is(":checked")) e = 6;
        else if ($("#news3").is(":checked")) e = 7;
        else e = 0;
        $("#newsresult")
            .removeClass("error")
            .removeClass("success")
            .removeClass("loading")
            .addClass("loading")
            .html(F + "Моля, изчакайте ..."),
            $.ajax({
                url: N + "Functions/Requests/subscribe.php",
                type: "POST",
                data: { value: e },
                success: function (e) {
                    "success" === e
                        ? $("#newsresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("success")
                              .html(I + "Успешно редактиране!")
                        : $("#newsresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(q + "Грешка, моля опитайте отново!");
                },
                error: function () {
                    $("#newsresult")
                        .removeClass("error")
                        .removeClass("loading")
                        .removeClass("success")
                        .addClass("error")
                        .html(q + "Грешка, моля опитайте отново!");
                },
            });
    }
    function C() {
        "use strict";
        var e = !1,
            s = $("#tellname").val(),
            r = $("#tellmail").val(),
            t = $("#tellsend").attr("rel");
        "" === r ||
        null == r ||
        "undefined" === r ||
        r.indexOf("@") < 1 ||
        r.lastIndexOf(".") < r.indexOf("@") + 2 ||
        r.lastIndexOf(".") + 2 >= r.length
            ? ((e = !0), $("#tellmail").addClass("error"))
            : $("#tellmail").removeClass("error"),
            $("#tellaccept").is(":checked")
                ? $("#tellaccept").parent().removeClass("error")
                : ((e = !0), $("#tellaccept").parent().addClass("error")),
            e
                ? $("#tellresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, корегирайте възникналите грешки!")
                : ($("#tellresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("loading")
                      .html(F + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/tell.php",
                      type: "POST",
                      data: { item: t, name: s, mail: r },
                      success: function (e) {
                          "success" === e
                              ? ($("#tellname, #tellmail").val(""),
                                $("#tellaccept").prop("checked", !1),
                                $("#tellresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("success")
                                    .html(
                                        I + "Успешно записване за уведомление!"
                                    ))
                              : $("#tellresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(q + "Грешка, моля опитайте отново!");
                      },
                      error: function () {
                          $("#tellresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(q + "Грешка, моля опитайте отново!");
                      },
                  }));
    }
    function w() {
        "use strict";
        var e = !1,
            s = $("#call").attr("dir"),
            r = $("#person").val(),
            t = $("#sms").val(),
            a = Array();
        $("#color").length > 0 && a.push($("#color").val()),
            $("input.types").length > 0 &&
                $("input.types").each(function () {
                    a.push($(this).val());
                }),
            "" === r || null == r || "undefined" === r
                ? ((e = !0), $("#person").addClass("error"))
                : $("#person").removeClass("error"),
            "" === t || null == t || "undefined" === t
                ? ((e = !0), $("#sms").addClass("error"))
                : $("#sms").removeClass("error"),
            e
                ? $("#smsresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("error")
                      .html(q + "Моля, корегирайте възникналите грешки!")
                : ($("#smsresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("loading")
                      .html(F + "Моля, изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/phone.php",
                      type: "POST",
                      data: {
                          id: s,
                          person: r,
                          number: t,
                          options: JSON.stringify(a),
                      },
                      success: function (e) {
                          "success" === e
                              ? ($("#person,#sms").val(""),
                                fbq("track", "Purchase", {
                                    content_ids: [s],
                                    content_type: "product",
                                    value: $("#price").val(),
                                    currency: "BGN",
                                }),
                                $("#smsresult")
                                    .removeClass("error")
                                    .removeClass("success")
                                    .removeClass("loading")
                                    .addClass("success")
                                    .html(
                                        I +
                                            "Приета, очаквайте свързване от оператор!"
                                    ))
                              : $("#smsresult")
                                    .removeClass("error")
                                    .removeClass("success")
                                    .removeClass("loading")
                                    .addClass("error")
                                    .html(
                                        q +
                                            "Възникна грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#smsresult")
                              .removeClass("error")
                              .removeClass("success")
                              .removeClass("loading")
                              .addClass("error")
                              .html(
                                  q + "Възникна грешка, моля опитайте отново!"
                              );
                      },
                  })),
            $.fancybox.update();
    }
    function y() {
        var e = !1,
            s = $("#itemsend").attr("rel"),
            r = $("#persone").val(),
            t = $("#mail").val(),
            a = $("#phone").val(),
            l = $("#text").val();
        "" === r || null == r || "undefined" === r
            ? ((e = !0), $("#persone").addClass("error"))
            : $("#persone").removeClass("error"),
            "" === t ||
            null == t ||
            "undefined" === t ||
            t.indexOf("@") < 1 ||
            t.lastIndexOf(".") < t.indexOf("@") + 2 ||
            t.lastIndexOf(".") + 2 >= t.length
                ? ((e = !0), $("#mail").addClass("error"))
                : $("#mail").removeClass("error"),
            "" === a || null == a || "undefined" === a
                ? ((e = !0), $("#phone").addClass("error"))
                : $("#phone").removeClass("error"),
            "" === l || null == l || "undefined" === l
                ? ((e = !0), $("#text").addClass("error"))
                : $("#text").removeClass("error"),
            $("#accept").is(":checked")
                ? $("#accept").parent(".checkbox").removeClass("error")
                : ((e = !0),
                  $("#accept").parent(".checkbox").addClass("error")),
            "" == grecaptcha.getResponse()
                ? ((e = !0), $("#scode").css("color", "#a90e13"))
                : $("#scode").css("color", "#222222"),
            e
                ? $("#itemresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("error")
                      .html(q + "Моля коригирайте възникналите грешки!")
                : ($("#itemresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("loading")
                      .html(B + "Моля изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/item.php",
                      type: "POST",
                      data: { item: s, name: r, mail: t, phone: a, text: l },
                      success: function (e) {
                          "success" === e
                              ? ($("#persone, #mail, #phone, #text").val(""),
                                $("#accept").prop("checked", !1),
                                $("#itemresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("success")
                                    .html(
                                        I + "Запитването е успешно изпратено!"
                                    ))
                              : $("#itemresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        q +
                                            "Възникна грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#itemresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(
                                  q + "Възникна грешка, моля опитайте отново!"
                              );
                      },
                  }));
    }
    function b(e) {
        for (i = 0; i <= 5; i++)
            i <= e
                ? $("#s" + i)
                      .removeClass("null")
                      .addClass("full")
                : $("#s" + i)
                      .removeClass("full")
                      .addClass("null");
    }
    function x() {
        var e = !1,
            s = $("#reviewsend").attr("rel"),
            r = $("#reating").val(),
            t = $("#review").val();
        "" === r || null == r || "undefined" === r || 0 === r || "0" === r
            ? ((e = !0), $("#startxt").css("color", "#a90e13"))
            : $("#startxt").css("color", "#999999"),
            "" === t || null == t || "undefined" === t
                ? ((e = !0), $("#review").addClass("error"))
                : $("#review").removeClass("error"),
            e
                ? $("#reviewresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("error")
                      .html(q + "Моля коригирайте възникналите грешки!")
                : ($("#reviewresult")
                      .removeClass("error")
                      .removeClass("loading")
                      .removeClass("success")
                      .addClass("loading")
                      .html(B + "Моля изчакайте ..."),
                  $.ajax({
                      url: N + "Functions/Requests/review.php",
                      type: "POST",
                      data: { item: s, vote: r, text: t },
                      success: function (e) {
                          "success" === e
                              ? window.location.reload(!0)
                              : $("#reviewresult")
                                    .removeClass("error")
                                    .removeClass("loading")
                                    .removeClass("success")
                                    .addClass("error")
                                    .html(
                                        q +
                                            "Възникна грешка, моля опитайте отново!"
                                    );
                      },
                      error: function () {
                          $("#reviewresult")
                              .removeClass("error")
                              .removeClass("loading")
                              .removeClass("success")
                              .addClass("error")
                              .html(
                                  q + "Възникна грешка, моля опитайте отново!"
                              );
                      },
                  }));
    }
    function k() {
        "use strict";
        var e = !1,
            s = $("input[name=payment]:checked").val(),
            r = $("#name").val(),
            t = $("#surname").val(),
            a = $("#mail").val(),
            l = $("#phone").val(),
            o = $("#shipping").val(),
            n = $("#dstate").val(),
            i = $("#dcity").val(),
            c = $("#dzip").val(),
            d = $("#daddress").val(),
            u = $("#officename").val();
        if ($("input[name=delivery]").length > 0) {
            var m = $("input[name=delivery]:checked").val();
            "" === m || null == m || "undefined" === m
                ? ((e = !0),
                  $(".ship").addClass("error"),
                  $("#dtxtresult").css("color", "#c30027"))
                : ($(".ship").removeClass("error"),
                  $("#dtxtresult").css("color", "#000000"));
        }
        "" === s || null == s || "undefined" === s
            ? ((e = !0),
              $(".pay").addClass("error"),
              $("#ptxtresult").css("color", "#c30027"))
            : ($(".pay").removeClass("error"),
              $("#ptxtresult").css("color", "#000000")),
            "" === r || null == r || "undefined" === r
                ? ((e = !0), $("#name").addClass("error"))
                : $("#name").removeClass("error"),
            "" === t || null == t || "undefined" === t
                ? ((e = !0), $("#surname").addClass("error"))
                : $("#surname").removeClass("error"),
            "" === a ||
            null == a ||
            "undefined" === a ||
            a.indexOf("@") < 1 ||
            a.lastIndexOf(".") < a.indexOf("@") + 2 ||
            a.lastIndexOf(".") + 2 >= a.length
                ? ((e = !0), $("#mail").addClass("error"))
                : $("#mail").removeClass("error"),
            "" === l || null == l || "undefined" === l
                ? ((e = !0), $("#phone").addClass("error"))
                : $("#phone").removeClass("error"),
            $("#shippinaddress").is(":visible")
                ? ($("#shippingtxt").css("color", "#000000"),
                  $("input[name=shipping]:checked").length > 0
                      ? ($(".sadr").removeClass("error"),
                        "add" == $("input[name=shipping]:checked").val() &&
                            ("" === n || null == n || "undefined" === n
                                ? ((e = !0),
                                  $("#dstate")
                                      .parent(".slct")
                                      .addClass("error"))
                                : $("#dstate")
                                      .parent(".slct")
                                      .removeClass("error"),
                            "" === i || null == i || "undefined" === i
                                ? ((e = !0), $("#dcity").addClass("error"))
                                : $("#dcity").removeClass("error"),
                            "" === c || null == c || "undefined" === c
                                ? ((e = !0), $("#dzip").addClass("error"))
                                : $("#dzip").removeClass("error"),
                            "" === d || null == d || "undefined" === d
                                ? ((e = !0), $("#daddress").addClass("error"))
                                : $("#daddress").removeClass("error")))
                      : 0 == $("input[type=radio][name=shipping]").length &&
                        "add" == o
                      ? ($(".sadr").removeClass("error"),
                        "" === n || null == n || "undefined" === n
                            ? ((e = !0),
                              $("#dstate").parent(".slct").addClass("error"))
                            : $("#dstate").parent(".slct").removeClass("error"),
                        "" === i || null == i || "undefined" === i
                            ? ((e = !0), $("#dcity").addClass("error"))
                            : $("#dcity").removeClass("error"),
                        "" === c || null == c || "undefined" === c
                            ? ((e = !0), $("#dzip").addClass("error"))
                            : $("#dzip").removeClass("error"),
                        "" === d || null == d || "undefined" === d
                            ? ((e = !0), $("#daddress").addClass("error"))
                            : $("#daddress").removeClass("error"))
                      : ((e = !0),
                        $(".sadr").addClass("error"),
                        $("#shippingtxt").css("color", "#c30027")))
                : $("#shippinoffice").is(":visible") &&
                  ("" === u || null == u || "undefined" === u
                      ? ((e = !0),
                        $(".sadr").addClass("error"),
                        $("#shippingtxt").css("color", "#c30027"))
                      : ($(".sadr").removeClass("error"),
                        $("#shippingtxt").css("color", "#000000")));
        var p = $("input[name=confirm]:checked").val();
        "" === p || null == p || "undefined" === p
            ? ((e = !0),
              $(".cmf").addClass("error"),
              $("#confirmtxt").css("color", "#c30027"))
            : ($(".cmf").removeClass("error"),
              $("#confirmtxt").css("color", "#000000")),
            $("#accept").is(":checked")
                ? $("#accept").parent(".checkbox").removeClass("error")
                : ((e = !0),
                  $("#accept").parent(".checkbox").addClass("error")),
            e
                ? $("#oresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading")
                      .addClass("error")
                      .html(q + "Моля, коригирайте възникналите грешки!")
                : ($("#oresult")
                      .removeClass("error")
                      .removeClass("success")
                      .removeClass("loading"),
                  $("#purchase")
                      .attr("action", N + T + "/" + s + "/")
                      .submit());
    }
    function S() {
        dataLayer.push(arguments);
    }
    var O,
        T,
        F,
        B,
        q,
        I,
        R,
        j,
        U,
        P,
        D,
        z,
        _,
        L,
        M = !0,
        E = !0,
        N =
            document.location.protocol +
            "//" +
            self.location.hostname +
            (location.port ? ":" + location.port + "/" : "/");
    document.addEventListener("DOMContentLoaded", function () {
        "use strict";
        (O = screen.width),
            (T = document.getElementById("page").value),
            (F =
                '<img src="' +
                N +
                'Images/Icons/load.gif" width="16px" height="16px" alt="Зареждане ..." />'),
            (B =
                '<img src="' +
                N +
                'Images/Icons/send.gif" width="16px" height="16px" alt="Зареждане ..." />'),
            (q =
                '<img src="' +
                N +
                'Images/Icons/error.png" width="18px" height="16px" alt="Грешка: " />'),
            (I =
                '<img src="' +
                N +
                'Images/Icons/success.png" width="18px" height="16px" alt="Успех: " />'),
            (R =
                '<img src="' +
                N +
                'Images/Icons/loader.gif" width="32px" height="32px" alt="Зареждане ..." />'),
            (j =
                '<img src="' +
                N +
                'Images/Icons/wrong.png" width="32px" height="32px" alt="Грешка!" />');
    }),
        $(window).bind("load", function () {
            "use strict";
            if (
                ((T = $("#page").val()),
                (O = $(window).width()) > 1280 && (O = 1280),
                "accept" !== t("coockiebanner")
                    ? $("#coockiebanner").animate({ opacity: 1 }, 1e3)
                    : $("#coockiebanner").remove(),
                $(document).on("click", "a.boxclose", function () {
                    $("#coockiebanner")
                        .animate({ opacity: 0 }, 800, function () {
                            r("coockiebanner", "accept");
                        })
                        .remove();
                }),
                $(".lazy").length > 0 && $(".lazy").Lazy(),
                $("#newsletterpopup").length > 0)
            ) {
                var e = $("#newsletterpopup").val();
                swal(
                    "success" == e
                        ? {
                              title: "Поздравления!",
                              text: "Oтписахте се успешно от е-бюлетин.",
                              type: e,
                              showCancelButton: !1,
                              showConfirmButton: !1,
                              allowOutsideClick: !0,
                          }
                        : {
                              title: "Грешка!",
                              text: "Моля, опитайте отново.",
                              type: e,
                              showCancelButton: !1,
                              showConfirmButton: !1,
                              allowOutsideClick: !0,
                          }
                );
            }
            if (
                ($("a.close").length > 0 &&
                    $(document).on("click", "a.close", function () {
                        var e = $(this).attr("rel");
                        $("#message" + e).animate(
                            { height: "toggle", opacity: 0 },
                            "slow",
                            function () {
                                r("message" + e, "close", 1);
                            }
                        );
                    }),
                $(document).on("click", "#mtype", function () {
                    $(this).hasClass("open")
                        ? ($(this).removeClass("open"),
                          $("section.types a")
                              .not(".active,.menu")
                              .css("display", "none"))
                        : ($(this).addClass("open"),
                          $("section.types a").css("display", "block"));
                }),
                $(document).on("click", "a.show", function () {
                    $("#menu").animate({ height: "toggle" });
                }),
                O <= 650 &&
                    $(document).click(function (e) {
                        !$(e.target).closest("#cart").length &&
                            $("#cart").is(":visible") &&
                            $("#cart").slideUp("toggle");
                    }),
                $(document).on("click", "a.cart", function () {
                    $("#cart").is(":hidden")
                        ? $("#cart")
                              .html(
                                  '<div align="center">' +
                                      R +
                                      "<br /><br /><br /></div>"
                              )
                              .slideDown("toggle", function () {
                                  E &&
                                      ((E = !1),
                                      $.ajax({
                                          url: N + "Functions/Requests/bag.php",
                                          type: "POST",
                                          data: { option: "Show", page: T },
                                          success: function (e) {
                                              var s = e.split("|||", 2);
                                              $("#cart").slideUp(
                                                  "toggle",
                                                  function () {
                                                      $(this)
                                                          .html(s[0])
                                                          .slideDown("toggle"),
                                                          $("a.cart").html(
                                                              "<big></big>" +
                                                                  (s[1] > 0
                                                                      ? "<p>" +
                                                                        s[1] +
                                                                        "</p>"
                                                                      : "")
                                                          );
                                                  }
                                              ),
                                                  (M = !0),
                                                  (E = !0);
                                          },
                                          error: function () {
                                              $("#cart")
                                                  .slideUp("toggle")
                                                  .html(
                                                      '<span class="center">' +
                                                          j +
                                                          "<br />Презаредете пазарската си количка отново.</span>"
                                                  )
                                                  .slideDown("toggle"),
                                                  (E = !0);
                                          },
                                      }));
                              })
                        : $("#cart").slideUp("toggle");
                }),
                $(document).on("click", "a.minus", function () {
                    var e = 0,
                        s = $(this).attr("dir"),
                        r = $(this).attr("rel"),
                        t = $("#item" + s + "-" + r).val();
                    t > 0 && (e = parseFloat(t) - parseFloat(1)),
                        $("#item" + s + "-" + r).val(parseInt(e)),
                        $("#cart").slideUp("toggle", function () {
                            $(this)
                                .html(
                                    '<div align="center">' +
                                        R +
                                        "<br /><br /><br /></div>"
                                )
                                .slideDown("toggle", function () {
                                    E &&
                                        ((E = !1),
                                        $.ajax({
                                            url:
                                                N +
                                                "Functions/Requests/bag.php",
                                            type: "POST",
                                            data: {
                                                id: s,
                                                qty: e,
                                                types: r,
                                                option: "Update",
                                                page: T,
                                            },
                                            success: function (e) {
                                                var s = e.split("|||", 2);
                                                $("#cart").slideUp(
                                                    "toggle",
                                                    function () {
                                                        $(this)
                                                            .html(s[0])
                                                            .slideDown(
                                                                "toggle"
                                                            ),
                                                            $("a.cart").html(
                                                                "<big></big>" +
                                                                    (s[1] > 0
                                                                        ? "<p>" +
                                                                          s[1] +
                                                                          "</p>"
                                                                        : "")
                                                            );
                                                    }
                                                ),
                                                    (M = !0),
                                                    (E = !0);
                                            },
                                            error: function () {
                                                $("#cart")
                                                    .slideUp("toggle")
                                                    .html(
                                                        '<span class="center">' +
                                                            j +
                                                            "<br />Презаредете пазарската си количка отново.</span>"
                                                    )
                                                    .slideDown("toggle"),
                                                    (E = !0);
                                            },
                                        }));
                                });
                        });
                }),
                $(document).on("keyup", "input.qty", function () {
                    var e = $(this).attr("id").split("-"),
                        s = e[0].replace("item", ""),
                        r = e[1],
                        t = $(this).val(),
                        a = t > 0 ? parseFloat(t) : 0;
                    $("#cart").slideUp("toggle", function () {
                        $(this)
                            .html(
                                '<div align="center">' +
                                    R +
                                    "<br /><br /><br /></div>"
                            )
                            .slideDown("toggle", function () {
                                E &&
                                    ((E = !1),
                                    $.ajax({
                                        url: N + "Functions/Requests/bag.php",
                                        type: "POST",
                                        data: {
                                            id: s,
                                            qty: a,
                                            types: r,
                                            option: "Update",
                                            page: T,
                                        },
                                        success: function (e) {
                                            var s = e.split("|||", 2);
                                            $("#cart").slideUp(
                                                "toggle",
                                                function () {
                                                    $(this)
                                                        .html(s[0])
                                                        .slideDown("toggle"),
                                                        $("a.cart").html(
                                                            "<big></big>" +
                                                                (s[1] > 0
                                                                    ? "<p>" +
                                                                      s[1] +
                                                                      "</p>"
                                                                    : "")
                                                        );
                                                }
                                            ),
                                                (M = !0),
                                                (E = !0);
                                        },
                                        error: function () {
                                            $("#cart")
                                                .slideUp("toggle")
                                                .html(
                                                    '<span class="center">' +
                                                        j +
                                                        "<br />Презаредете пазарската си количка отново.</span>"
                                                )
                                                .slideDown("toggle"),
                                                (E = !0);
                                        },
                                    }));
                            });
                    });
                }),
                $(document).on("click", "a.plus", function () {
                    var e = $(this).attr("dir"),
                        s = $(this).attr("rel"),
                        r = $("#item" + e + "-" + s).val(),
                        t = parseFloat(r) + parseFloat(1);
                    $("#item" + e + "-" + s).val(parseInt(t)),
                        $("#cart").slideUp("toggle", function () {
                            $(this)
                                .html(
                                    '<div align="center">' +
                                        R +
                                        "<br /><br /><br /></div>"
                                )
                                .slideDown("toggle", function () {
                                    E &&
                                        ((E = !1),
                                        $.ajax({
                                            url:
                                                N +
                                                "Functions/Requests/bag.php",
                                            type: "POST",
                                            data: {
                                                id: e,
                                                qty: t,
                                                types: s,
                                                option: "Update",
                                                page: T,
                                            },
                                            success: function (e) {
                                                var s = e.split("|||", 2);
                                                $("#cart").slideUp(
                                                    "toggle",
                                                    function () {
                                                        $(this)
                                                            .html(s[0])
                                                            .slideDown(
                                                                "toggle"
                                                            ),
                                                            $("a.cart").html(
                                                                "<big></big>" +
                                                                    (s[1] > 0
                                                                        ? "<p>" +
                                                                          s[1] +
                                                                          "</p>"
                                                                        : "")
                                                            );
                                                    }
                                                ),
                                                    (M = !0),
                                                    (E = !0);
                                            },
                                            error: function () {
                                                $("#cart")
                                                    .slideUp("toggle")
                                                    .html(
                                                        '<span class="center">' +
                                                            j +
                                                            "<br />Презаредете пазарската си количка отново.</span>"
                                                    )
                                                    .slideDown("toggle"),
                                                    (E = !0);
                                            },
                                        }));
                                });
                        });
                }),
                $(document).on("click", "a.del", function () {
                    var e = $(this).attr("dir"),
                        s = $(this).attr("rel");
                    $("#cart").slideUp("toggle", function () {
                        $(this)
                            .html(
                                '<div align="center">' +
                                    R +
                                    "<br /><br /><br /></div>"
                            )
                            .slideDown("toggle", function () {
                                E &&
                                    ((E = !1),
                                    $.ajax({
                                        url: N + "Functions/Requests/bag.php",
                                        type: "POST",
                                        data: {
                                            id: e,
                                            types: s,
                                            option: "Delete",
                                            page: T,
                                        },
                                        success: function (e) {
                                            if ("error" === e)
                                                $("#cart")
                                                    .slideUp("toggle")
                                                    .html(
                                                        '<span class="center">' +
                                                            j +
                                                            "<br />Презаредете пазарската си количка отново.</span>"
                                                    )
                                                    .slideDown("toggle");
                                            else {
                                                var s = e.split("|||", 2);
                                                $("#cart").slideUp(
                                                    "toggle",
                                                    function () {
                                                        $(this)
                                                            .html(s[0])
                                                            .slideDown(
                                                                "toggle"
                                                            ),
                                                            $("a.cart").html(
                                                                "<big></big>" +
                                                                    (s[1] > 0
                                                                        ? "<p>" +
                                                                          s[1] +
                                                                          "</p>"
                                                                        : "")
                                                            );
                                                    }
                                                );
                                            }
                                            (M = !0), (E = !0);
                                        },
                                        error: function () {
                                            $("#cart")
                                                .slideUp("toggle")
                                                .html(
                                                    '<span class="center">' +
                                                        j +
                                                        "<br />Презаредете пазарската си количка отново.</span>"
                                                )
                                                .slideDown("toggle"),
                                                (E = !0);
                                        },
                                    }));
                            });
                    });
                }),
                $("div.search").length > 0 &&
                    ($(document).on("click", "#sfind", n),
                    $("#stext").keypress(function (e) {
                        13 == e.which && n();
                    }),
                    $("#stext").bind("keyup", function () {
                        var e = $(this).val(),
                            s = $("#scategory").val();
                        e.length > 2
                            ? ($("#livesearh").html(F + "Търсене ..."),
                              $.ajax({
                                  url: N + "Functions/Requests/livesearh.php",
                                  type: "POST",
                                  data: {
                                      search: encodeURIComponent(e),
                                      category: s,
                                  },
                                  success: function (e) {
                                      "error" === e
                                          ? $("#livesearh").html(
                                                q +
                                                    "Грешка, моля опитайте отново!"
                                            )
                                          : ($("#livesearh").html(e),
                                            fbq("track", "Search"));
                                  },
                                  error: function () {
                                      $("#livesearh").html(
                                          q + "Грешка, моля опитайте отново!"
                                      );
                                  },
                              }))
                            : $("#livesearh").html(""),
                            "" == e ||
                            null == e ||
                            null == e ||
                            "undefined" == e
                                ? a("search")
                                : r("search", encodeURIComponent(e)),
                            "" == s ||
                            null == s ||
                            null == s ||
                            "undefined" == s ||
                            0 == s ||
                            "0" == s
                                ? a("scategory")
                                : r("scategory", s);
                    })),
                $("nav").length > 0 && O > 800 && $("nav").scrollToFixed(),
                $("#brand").length > 0 &&
                    $(document).on("change", "#brand", function () {
                        $(this).prop("disabled", "disabled");
                        var e = $(this).val();
                        $.ajax({
                            url: N + "Functions/Requests/models.php",
                            type: "POST",
                            data: { id: e },
                            success: function (e) {
                                if (
                                    ($("#brand").prop("disabled", !1),
                                    $("#model")
                                        .empty()
                                        .append(
                                            '<option value="0">Модел</option>'
                                        )
                                        .prop("disabled", !0),
                                    $("#year")
                                        .empty()
                                        .append(
                                            '<option value="0">Година</option>'
                                        )
                                        .prop("disabled", !0),
                                    e.length > 0 && "error" !== e)
                                ) {
                                    var s = $.parseJSON(e);
                                    $.each(s, function (e, s) {
                                        $("#model").append(
                                            $("<option />", {
                                                value: e,
                                                text: s[0],
                                            }).attr("data-url", s[1])
                                        );
                                    }),
                                        $("#model").prop("disabled", !1);
                                }
                            },
                            error: function () {
                                swal(
                                    "Грешка!",
                                    "Моля, опитайте отново!",
                                    "error"
                                );
                            },
                        });
                    }),
                $("#model").length > 0 &&
                    $(document).on("change", "#model", function () {
                        $(this).prop("disabled", "disabled");
                        var e = $(this).val(),
                            s = $("#brand").val();
                        $.ajax({
                            url: N + "Functions/Requests/years.php",
                            type: "POST",
                            data: { brand: s, model: e },
                            success: function (e) {
                                if (
                                    ($("#model").prop("disabled", !1),
                                    $("#year")
                                        .empty()
                                        .append(
                                            '<option value="0">Година</option>'
                                        )
                                        .prop("disabled", !0),
                                    e.length > 0 && "error" !== e)
                                ) {
                                    var s = $.parseJSON(e);
                                    $.each(s, function (e, s) {
                                        $("#year").append(
                                            $("<option />", {
                                                value: e,
                                                text: s[0],
                                            }).attr("data-url", s[1])
                                        );
                                    }),
                                        $("#year").prop("disabled", !1);
                                }
                            },
                            error: function () {
                                swal(
                                    "Грешка!",
                                    "Моля, опитайте отново!",
                                    "error"
                                );
                            },
                        });
                    }),
                $("#bsend").length > 0 &&
                    $(document).on("click", "#bsend", function () {
                        var e = $("#brand option:selected").attr("data-url");
                        if (
                            "" !== e &&
                            null != e &&
                            "undefined" !== e &&
                            0 !== e &&
                            "0" !== e
                        ) {
                            var s = $("#model option:selected").attr(
                                    "data-url"
                                ),
                                r = $("#year option:selected").attr("data-url"),
                                t = N + "savmestimost/" + e + "/";
                            "" !== s &&
                                null != s &&
                                "undefined" !== s &&
                                0 !== s &&
                                "0" !== s &&
                                (t += s + "/"),
                                "" !== r &&
                                    null != r &&
                                    "undefined" !== r &&
                                    0 !== r &&
                                    "0" !== r &&
                                    (t += r + "/"),
                                (window.location.href = t);
                        } else swal("Грешка!", "Моля, посочете марка!", "error");
                    }),
                $("#slider").length > 0 &&
                    setTimeout(function () {
                        $("#slider").bxSlider({
                            auto: !0,
                            pager: !0,
                            touchEnabled: !0,
                            controls: !1,
                            adaptiveHeightSpeed: !0,
                            onSlideBefore: function (e) {
                                var s = e.find(".lazy");
                                s.attr("src", s.attr("data-src"));
                            },
                        });
                    }, 1e3),
                $(".tabs").length > 0)
            ) {
                var i =
                    $(".content").length > 0
                        ? $(".content:first").attr("data-id")
                        : "";
                i.length > 0
                    ? $("#lastab").length > 0
                        ? O > 800 && $("#tabtn" + i).addClass("select")
                        : $("#tabtn" + i).addClass("select")
                    : $("#lastab").length > 0
                    ? O > 800 && $(".tabs a:first").addClass("select")
                    : $(".tabs a:first").addClass("select"),
                    $("#lastab").length > 0
                        ? O > 800 && $(".content:first").show()
                        : $(".content:first").show(),
                    $(".tabs a").click(function () {
                        return (
                            $(".tabs a").removeClass("select"),
                            $(".content").hide(),
                            $(this).addClass("select"),
                            $($(this).attr("href")).fadeIn(),
                            !1
                        );
                    });
            }
            if (
                ($("#ads").length > 0 &&
                    $("#ads").bxSlider({
                        auto: !0,
                        pager: !1,
                        controls: !0,
                        touchEnabled: !0,
                        minSlides: O < 650 ? 1 : 2,
                        maxSlides: 2,
                        moveSlides: 1,
                        slideMargin: 0,
                        slideWidth: 640,
                        nextSelector: "#nads",
                        prevSelector: "#pads",
                        nextText: "Следващ",
                        prevText: "Предишен",
                        onSlideBefore: function (e) {
                            var s = e.find(".lazy");
                            s.attr("src", s.attr("data-src"));
                        },
                    }),
                window.navigator.userAgent.toLowerCase().indexOf("chrome") >
                    0 &&
                    $("body").on("mousedown", ".bx-viewport a", function () {
                        $(this).attr("href") &&
                            "#" != $(this).attr("href") &&
                            (window.location.href = $(this).attr("href"));
                    }),
                $("ul.category").length > 0 &&
                    $("ul.category").each(function () {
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
                            prevText: "<p>Предишен</p>",
                            nextText: "<p>Следващ</p>",
                            pagerSelector: "#cpager" + $(this).attr("dir"),
                            infiniteLoop: !1,
                            onSlideBefore: function (e) {
                                var s = e.find(".lazy");
                                s.attr("src", s.attr("data-src"));
                            },
                        });
                    }),
                $("article").length > 0)
            ) {
                var B = O < 600 ? O / 2 : (O / 2 - 8) / 2;
                $("article").bxSlider({
                    pager: !1,
                    controls: !0,
                    minSlides: 1,
                    maxSlides: 2,
                    touchEnabled: !0,
                    moveSlides: B < 250 ? 1 : 2,
                    slideWidth: B,
                    prevSelector: "#nprev",
                    nextSelector: "#nnext",
                    prevText: "‹",
                    nextText: "›",
                    onSlideBefore: function (e) {
                        var s = e.find(".lazy");
                        s.attr("src", s.attr("data-src"));
                    },
                });
            }
            if ($("ul.similar").length > 0) {
                B = O / 4;
                $("ul.similar").bxSlider(
                    s(
                        s(
                            s(
                                s(
                                    s(
                                        s(
                                            s(
                                                {
                                                    pager: !1,
                                                    controls: !0,
                                                    minSlides: 1,
                                                    maxSlides: 4,
                                                    moveSlides: 1,
                                                    touchEnabled: !0,
                                                },
                                                "moveSlides",
                                                B < 250 ? 1 : 2
                                            ),
                                            "slideWidth",
                                            B
                                        ),
                                        "prevSelector",
                                        "#sprev"
                                    ),
                                    "nextSelector",
                                    "#snext"
                                ),
                                "prevText",
                                "‹"
                            ),
                            "nextText",
                            "›"
                        ),
                        "onSlideBefore",
                        function (e) {
                            var s = e.find(".lazy");
                            s.attr("src", s.attr("data-src"));
                        }
                    )
                );
            }
            if (
                ($("ul.promo").length > 0 &&
                    $("ul.promo").bxSlider({
                        pager: !1,
                        controls: !0,
                        prevSelector: "#pprev",
                        nextSelector: "#pnext",
                        touchEnabled: !0,
                        prevText: "‹",
                        nextText: "›",
                        onSlideBefore: function (e) {
                            var s = e.find(".lazy");
                            s.attr("src", s.attr("data-src"));
                        },
                    }),
                $("#logos").length > 0 &&
                    $("#logos").bxSlider({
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
                        nextText: "<p>Следващ поизводител</p>",
                        prevText: "<p>Предишен прозиводител</p>",
                        onSlideBefore: function (e) {
                            var s = e.find(".lazy");
                            s.attr("src", s.attr("data-src"));
                        },
                    }),
                $("#alphabet").length > 0 &&
                    $("#alphabet").bxSlider({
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
                        pagerSelector: "#calphabet",
                    }),
                $("#newsletter").length > 0 &&
                    ($("#newsletter").keypress(function (e) {
                        13 === e.which && c();
                    }),
                    $(document).on("click", "#nsend", c)),
                $("#theme").length > 0 &&
                    $(document).on("change", "#theme", function () {
                        var e = $(this).val();
                        if (($(".slct").removeClass("hide"), 1 == e))
                            var s = {
                                0: "Детайли относно темата",
                                1: "Запитване за продукт",
                                2: "Промоционални продукти",
                                3: "Нови продукти",
                                4: "Поръчване на продукт",
                                other: "Друго",
                            };
                        else if (2 == e)
                            s = {
                                0: "Детайли относно темата",
                                1: "Запитване за поръчка",
                                2: "Запитване за доставка",
                                3: "Проблем с поръчка",
                                4: "Проблем с доставка",
                                other: "Друго",
                            };
                        else if (3 == e)
                            s = {
                                0: "Детайли относно темата",
                                1: "Проблеми с профила",
                                2: "Закриване на профил",
                                3: "Откраднат профил",
                                4: "Помощ за профила",
                                other: "Друго",
                            };
                        else if (4 == e)
                            s = {
                                0: "Детайли относно темата",
                                1: "Повреден продукт",
                                2: "Объркан продукт",
                                3: "Замяна на продукт",
                                4: "Връщане на продукт",
                                other: "Друго",
                            };
                        else if (5 == e)
                            s = {
                                0: "Детайли относно темата",
                                1: "С продуктите",
                                2: "С поръчка",
                                3: "С профила",
                                4: "Със сайта",
                                other: "Друго",
                            };
                        else
                            $("#subject").parent(".slct").addClass("hide"),
                                $("#other").addClass("hide");
                        $.each(s, function (e, s) {
                            $("#subject").append(
                                "<option value=" + e + ">" + s + "</option>"
                            );
                        });
                    }),
                $("#subject").length > 0 &&
                    $(document).on("change", "#subject", function () {
                        "other" === $(this).val()
                            ? $("#other").removeClass("hide")
                            : $("#other").addClass("hide");
                    }),
                $("#csend").length > 0 &&
                    ($(document).on("click", "#csend", d),
                    $(
                        "#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address"
                    ).keypress(function (e) {
                        13 == e.which && d();
                    })),
                $("a.question").length > 0 &&
                    $(document).on("click", "a.question", function () {
                        $(this).hasClass("active")
                            ? $(this)
                                  .removeClass("active")
                                  .next()
                                  .slideUp("normal")
                            : $(this)
                                  .addClass("active")
                                  .next()
                                  .slideDown("normal");
                    }),
                $("#gsend").length > 0 &&
                    ($(document).on("click", "#gsend", u),
                    $(
                        "#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text"
                    ).keypress(function (e) {
                        13 == e.which && u();
                    })),
                $("#lsend").length > 0 &&
                    ($(document).on("click", "#lsend", m),
                    $("#user, #pass").keypress(function (e) {
                        13 == e.which && m();
                    })),
                $("a.forgot").length > 0 &&
                    $(document).on("click", "a.forgot", function () {
                        $("#forgot").is(":hidden") &&
                            ($("#forgot").animate({ height: "toggle" }),
                            $("a.forgot").animate({ opacity: 0 }));
                    }),
                $("#psend").length > 0 &&
                    ($(document).on("click", "#psend", p),
                    $("#email").keypress(function (e) {
                        13 == e.which && p();
                    })),
                $("div.sigin a.button").length > 0 &&
                    ($(document).on("click", "div.sigin a.button", h),
                    $("#name, #mail, #phone, #password, #again").keypress(
                        function (e) {
                            13 == e.which && h();
                        }
                    )),
                $("#logout").length > 0 &&
                    $(document).on("click", "#logout", function () {
                        $("#outresult")
                            .removeClass("error")
                            .removeClass("loading")
                            .removeClass("success")
                            .addClass("loading")
                            .html(F + "Моля, изчакайте ..."),
                            $.ajax({
                                url: N + "Functions/Requests/log.php",
                                type: "POST",
                                data: { type: "Logout" },
                                success: function (e) {
                                    "success" === e
                                        ? window.location.reload(!0)
                                        : $("#outresult")
                                              .removeClass("error")
                                              .removeClass("loading")
                                              .removeClass("success")
                                              .addClass("error")
                                              .html(
                                                  q +
                                                      "Грешка, моля опитайте отново!"
                                              );
                                },
                                error: function () {
                                    $("#outresult")
                                        .removeClass("error")
                                        .removeClass("loading")
                                        .removeClass("success")
                                        .addClass("error")
                                        .html(
                                            q + "Грешка, моля опитайте отново!"
                                        );
                                },
                            });
                    }),
                $("#print").length > 0 &&
                    $(document).on("click", "#print", function () {
                        window.print();
                    }),
                $("#addresend").length > 0 &&
                    ($("input[name=type]").change(function () {
                        1 == $("input[name=type]:checked").val()
                            ? $("#company, #vat").show()
                            : $("#company, #vat").hide();
                    }),
                    $(document).on("click", "#addresend", function () {
                        $("#addresadd").is(":hidden")
                            ? $("#addresadd").animate({ height: "toggle" })
                            : (function () {
                                  var e,
                                      s,
                                      r = !1,
                                      t = $("#operation").val(),
                                      a = $("input[name=type]:checked").val(),
                                      l = $("#state").val(),
                                      o = $("#city").val(),
                                      n = $("#zip").val(),
                                      i = $("#address").val();
                                  "" === a || null == a || "undefined" === a
                                      ? ((r = !0),
                                        $("#type").css("color", "#c30027"))
                                      : $("#type").css("color", "#666666"),
                                      $("#company").is(":visible") &&
                                          ("" === (e = $("#company").val()) ||
                                          null == e ||
                                          "undefined" === e
                                              ? ((r = !0),
                                                $("#company").addClass("error"))
                                              : $("#company").removeClass(
                                                    "error"
                                                )),
                                      $("#vat").is(":visible") &&
                                          ("" === (s = $("#vat").val()) ||
                                          null == s ||
                                          "undefined" === s
                                              ? ((r = !0),
                                                $("#vat").addClass("error"))
                                              : $("#vat").removeClass("error")),
                                      "" === l ||
                                      null == l ||
                                      "undefined" === l ||
                                      "0" === l ||
                                      0 === l
                                          ? ((r = !0),
                                            $("#state")
                                                .parent()
                                                .addClass("error"))
                                          : $("#state")
                                                .parent()
                                                .removeClass("error"),
                                      "" === o || null == o || "undefined" === o
                                          ? ((r = !0),
                                            $("#city").addClass("error"))
                                          : $("#city").removeClass("error"),
                                      "" === n || null == n || "undefined" === n
                                          ? ((r = !0),
                                            $("#zip").addClass("error"))
                                          : $("#zip").removeClass("error"),
                                      "" === i || null == i || "undefined" === i
                                          ? ((r = !0),
                                            $("#address").addClass("error"))
                                          : $("#address").removeClass("error"),
                                      r
                                          ? $("#addresresult")
                                                .removeClass("error")
                                                .removeClass("success")
                                                .removeClass("loading")
                                                .addClass("error")
                                                .html(
                                                    q +
                                                        "Моля, корегирайте възникналите грешки!"
                                                )
                                          : ($("#addresresult")
                                                .removeClass("error")
                                                .removeClass("success")
                                                .removeClass("loading")
                                                .addClass("loading")
                                                .html(
                                                    F + "Моля, изчакайте ..."
                                                ),
                                            $.ajax({
                                                url:
                                                    N +
                                                    "Functions/Requests/addres.php",
                                                type: "POST",
                                                data: {
                                                    operation: t,
                                                    type: a,
                                                    company: e,
                                                    vat: s,
                                                    state: l,
                                                    city: o,
                                                    zip: n,
                                                    address: i,
                                                },
                                                success: function (e) {
                                                    "success" === e
                                                        ? window.location.reload(
                                                              !0
                                                          )
                                                        : $("#addresresult")
                                                              .removeClass(
                                                                  "error"
                                                              )
                                                              .removeClass(
                                                                  "loading"
                                                              )
                                                              .removeClass(
                                                                  "success"
                                                              )
                                                              .addClass("error")
                                                              .html(
                                                                  q +
                                                                      "Грешка, моля опитайте отново!"
                                                              );
                                                },
                                                error: function () {
                                                    $("#addresresult")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("error")
                                                        .html(
                                                            q +
                                                                "Грешка, моля опитайте отново!"
                                                        );
                                                },
                                            }));
                              })();
                    })),
                $("a.remove").length > 0 &&
                    $(document).on("click", "a.remove", function () {
                        var e = $(this).attr("rev"),
                            s = $(this).attr("rel");
                        swal(
                            {
                                title: "Сигурни ли сте?",
                                text: "Няма да може да го възтановите след изтриването!",
                                icon: "warning",
                                showCancelButton: !0,
                                confirmButtonColor: "#2bae21",
                                confirmButtonText: "Да, сигурен съм!",
                                cancelButtonText: "Не, сгреших!",
                                closeOnConfirm: !1,
                            },
                            function () {
                                $.ajax({
                                    url: N + "Functions/Requests/addres.php",
                                    type: "POST",
                                    data: {
                                        operation: "delete",
                                        id: e,
                                        type: s,
                                    },
                                    success: function (e) {
                                        "success" == e
                                            ? window.location.reload(!0)
                                            : swal({
                                                  title: "Грешка!",
                                                  text: "Моля, опитайте отново.",
                                                  type: "error",
                                                  showCancelButton: !1,
                                                  showConfirmButton: !1,
                                                  allowOutsideClick: !0,
                                              });
                                    },
                                    error: function () {
                                        swal({
                                            title: "Грешка!",
                                            text: "Моля, опитайте отново.",
                                            type: "error",
                                            showCancelButton: !1,
                                            showConfirmButton: !1,
                                            allowOutsideClick: !0,
                                        });
                                    },
                                });
                            }
                        );
                    }),
                $("#edit").length > 0 &&
                    ($(document).on("click", "#edit", v),
                    $("#name, #surname, #mail, #phone").keypress(function (e) {
                        13 === e.which && v();
                    })),
                $("#change").length > 0 &&
                    ($(document).on("click", "#change", g),
                    $("#oldpass, #newpass, #againpass").keypress(function (e) {
                        13 === e.which && g();
                    })),
                $("#news").length > 0 && $(document).on("click", "#news", f),
                $("a.shows").length > 0 &&
                    $(document).on("click", "a.shows", function () {
                        "null" == $(this).attr("dir")
                            ? a("shows")
                            : r(
                                  "shows",
                                  encodeURIComponent($(this).attr("dir"))
                              ),
                            window.location.reload(!0);
                    }),
                $("a.types").length > 0 &&
                    $(document).on("click", "a.types", function () {
                        "null" == $(this).attr("dir")
                            ? a("types")
                            : r(
                                  "types",
                                  encodeURIComponent($(this).attr("dir"))
                              ),
                            window.location.reload(!0);
                    }),
                $("#order").length > 0 &&
                    $(document).on("change", "#order", function () {
                        var e = $(this).val();
                        0 == e ? a("order") : r("order", e),
                            window.location.reload(!0);
                    }),
                $("#addgarage").length > 0)
            ) {
                var I = $("#addgarage").val(),
                    U = $("#addgarage").attr("data-name"),
                    P = $("#addgarage").attr("data-mid"),
                    D = $("#addgarage").attr("data-mname"),
                    z = $("#addgarage").attr("data-id"),
                    _ = $("#addgarage").attr("data-yname");
                swal({
                    title: "Имате нов автомобил?",
                    text:
                        "Да добавим ли " +
                        U +
                        " " +
                        D +
                        " " +
                        _ +
                        " във вашия гараж.",
                    icon: "warning",
                    showCancelButton: !0,
                    confirmButtonColor: "#30942B",
                    confirmButtonText: "Да",
                    cancelButtonText: "Не",
                    closeOnConfirm: !0,
                }).then(function (e) {
                    e.value &&
                        $.ajax({
                            url: N + "Functions/Requests/garage.php",
                            type: "POST",
                            data: { brand: I, model: P, year: z },
                            success: function (e) {
                                "success" == e
                                    ? $("#item" + i).remove()
                                    : swal({
                                          title: "Грешка!",
                                          text: "Моля, опитайте отново.",
                                          type: "error",
                                          showCancelButton: !1,
                                          showConfirmButton: !1,
                                          allowOutsideClick: !0,
                                      });
                            },
                            error: function () {
                                swal({
                                    title: "Грешка!",
                                    text: "Моля, опитайте отново.",
                                    type: "error",
                                    showCancelButton: !1,
                                    showConfirmButton: !1,
                                    allowOutsideClick: !0,
                                });
                            },
                        });
                });
            }
            if (
                ($("a.item big").length > 0 &&
                    $(document).on("click", "a.item big", function () {
                        var e = $(this).attr("id");
                        return (
                            $.ajax({
                                url: N + "Functions/Requests/remove.php",
                                type: "POST",
                                data: { id: e },
                                success: function (s) {
                                    "success" == s
                                        ? $("#item" + e).remove()
                                        : swal({
                                              title: "Грешка!",
                                              text: "Моля, опитайте отново.",
                                              type: "error",
                                              showCancelButton: !1,
                                              showConfirmButton: !1,
                                              allowOutsideClick: !0,
                                          });
                                },
                                error: function () {
                                    swal({
                                        title: "Грешка!",
                                        text: "Моля, опитайте отново.",
                                        type: "error",
                                        showCancelButton: !1,
                                        showConfirmButton: !1,
                                        allowOutsideClick: !0,
                                    });
                                },
                            }),
                            !1
                        );
                    }),
                $("a.delete").length > 0 &&
                    $(document).on("click", "a.delete", function () {
                        var e = $(this).attr("rev");
                        swal(
                            {
                                title: "Сигурни ли сте?",
                                text: "Няма да може да го възтановите след изтриването!",
                                icon: "warning",
                                showCancelButton: !0,
                                confirmButtonColor: "#2bae21",
                                confirmButtonText: "Да, сигурен съм!",
                                cancelButtonText: "Не, сгреших!",
                                closeOnConfirm: !1,
                            },
                            function () {
                                $.ajax({
                                    url: N + "Functions/Requests/delete.php",
                                    type: "POST",
                                    data: { id: e },
                                    success: function (e) {
                                        "success" == e
                                            ? window.location.reload(!0)
                                            : swal({
                                                  title: "Грешка!",
                                                  text: "Моля, опитайте отново.",
                                                  type: "error",
                                                  showCancelButton: !1,
                                                  showConfirmButton: !1,
                                                  allowOutsideClick: !0,
                                              });
                                    },
                                    error: function () {
                                        swal({
                                            title: "Грешка!",
                                            text: "Моля, опитайте отново.",
                                            type: "error",
                                            showCancelButton: !1,
                                            showConfirmButton: !1,
                                            allowOutsideClick: !0,
                                        });
                                    },
                                });
                            }
                        );
                    }),
                $("#more").length > 0 &&
                    $(document).on("click", "#more", function () {
                        $("#all").animate(
                            { height: "toggle" },
                            400,
                            function () {
                                $("#more").html(
                                    $(this).is(":visible") ? "скрий" : "виж"
                                );
                            }
                        );
                    }),
                $("a.filters").length > 0 &&
                    $(document).on("click", "a.filters", function () {
                        $("#filters").animate({ height: "toggle" });
                    }),
                $(".height").length > 0 &&
                    $(".height").each(function () {
                        var e = $(this),
                            s = $(this).height(),
                            r = "#" + $(this).attr("data-button"),
                            t = $(this).attr("data-height"),
                            a =
                                "" == t ||
                                null == t ||
                                null == t ||
                                "undefined" == t ||
                                0 == t ||
                                "0" == t
                                    ? 250
                                    : t;
                        s > a
                            ? ($(this).addClass("cut"),
                              $(r).css("display", "block"))
                            : ($(this).removeClass("cut"),
                              $(r).css("display", "none")),
                            $(document).on("click", r, function () {
                                s > a &&
                                    (e.removeClass("cut"),
                                    $(r).css("display", "none"));
                            });
                    }),
                $("#filters").length > 0 &&
                    $("a.color").length > 0 &&
                    $(document).on("click", "a.color", function () {
                        var e = t("color"),
                            s = [];
                        if (e) {
                            var a = e ? JSON.parse(e) : null;
                            $.isArray(a) && (s = a);
                        }
                        var l = encodeURIComponent($(this).attr("rel"));
                        -1 != $.inArray(l, s)
                            ? s.splice(s.indexOf(l), 1)
                            : s.push(encodeURIComponent($(this).attr("rel"))),
                            r("color", JSON.stringify(s)),
                            window.location.reload(!0);
                    }),
                ($("#fprice").length > 0 || $("#tprice").length > 0) &&
                    ($(document).on("click", "#go", function () {
                        $("#fprice").val() <= 0
                            ? a("fprice")
                            : r(
                                  "fprice",
                                  encodeURIComponent($("#fprice").val())
                              ),
                            $("#tprice").val() <= 0
                                ? a("tprice")
                                : r(
                                      "tprice",
                                      encodeURIComponent($("#tprice").val())
                                  ),
                            window.location.reload(!0);
                    }),
                    $("#fprice").keypress(function (e) {
                        13 == e.which &&
                            ($("#fprice").val() <= 0
                                ? a("fprice")
                                : r(
                                      "fprice",
                                      encodeURIComponent($("#fprice").val())
                                  ),
                            window.location.reload(!0));
                    }),
                    $("#tprice").keypress(function (e) {
                        13 == e.which &&
                            ($("#tprice").val() <= 0
                                ? a("tprice")
                                : r(
                                      "tprice",
                                      encodeURIComponent($("#tprice").val())
                                  ),
                            window.location.reload(!0));
                    })),
                $("#clean").length > 0 &&
                    $(document).on("click", "#clean", function () {
                        for (
                            var e = $(this).attr("data-cookies").split(","),
                                s = 0;
                            s < e.length;
                            s++
                        )
                            a(e[s]);
                        window.location.reload(!0);
                    }),
                $("#content").length > 0 &&
                    $(document).on("click", "#scount", function () {
                        $("#content").animate({ height: "toggle" });
                    }),
                $("#images").length > 0 &&
                    $("#images").bxSlider({
                        pager: !0,
                        controls: !1,
                        infiniteLoop: !1,
                        touchEnabled: !0,
                        pagerCustom: "#thumbs",
                        onSlideBefore: function (e) {
                            var s = e.find(".lazy");
                            s.attr("src", s.attr("data-src"));
                        },
                    }),
                $("#theight").length > 0)
            ) {
                var L = $("#theight").height();
                L > 660
                    ? ($("#theight").addClass("cut"),
                      $("a.all").css("display", "block"))
                    : ($("#theight").removeClass("cut"),
                      $("a.all").css("display", "none")),
                    $(document).on("click", "a.all", function () {
                        L > 660 &&
                            ($("#theight").removeClass("cut"),
                            $("a.all").css("display", "none"));
                    });
            }
            if (
                ($("a.reviews").length > 0 &&
                    $(document).on("click", "a.reviews", function () {
                        $("html, body").animate(
                            { scrollTop: $("#details").offset().top - 100 },
                            "slow",
                            function () {
                                $(".tabs a").removeClass("select"),
                                    $(".content").hide(),
                                    $("#tabtn5").addClass("select"),
                                    $("#tab5").fadeIn();
                            }
                        );
                    }),
                $("#color").length > 0 &&
                    $(document).on("click", "div.color a", function () {
                        $("#color")
                            .val($(this).attr("dir"))
                            .attr(
                                "rel",
                                $(this).attr("rev") > 0
                                    ? $(this).attr("rev")
                                    : 0
                            ),
                            $("#setcolor").html($(this).attr("rel")),
                            $("div.color a").removeClass("active"),
                            $(this).addClass("active"),
                            o();
                    }),
                $("input.types").length > 0 &&
                    $("input.types").each(function () {
                        var e = $(this);
                        $(document).on(
                            "change",
                            e.attr("data-id"),
                            function () {
                                var s = $("option:selected", this).attr("rel");
                                e
                                    .val($(this).val())
                                    .attr("data-price", s > 0 ? s : 0),
                                    o();
                            }
                        );
                    }),
                $("#tellsend").length > 0 &&
                    ($(document).on("click", "#tellsend", C),
                    $("#tellname,#tellmail").keypress(function (e) {
                        13 == e.which && C();
                    })),
                $("#call").length > 0 &&
                    ($(document).on("click", "#call", function () {
                        var e = !1;
                        if ($("#color").length > 0) {
                            var s = $("#color").val();
                            "" == s ||
                            null == s ||
                            null == s ||
                            "undefined" == s ||
                            0 == s ||
                            "0" == s
                                ? ((e = !0),
                                  $("#cresult").css("color", "#c30027"))
                                : $("#cresult").css("color", "#000000");
                        }
                        $("input.types").length > 0 &&
                            $("input.types").each(function () {
                                var s =
                                        "#name" +
                                        $(this)
                                            .attr("data-id")
                                            .replace("#", ""),
                                    r = $(this).val();
                                "" == r ||
                                null == r ||
                                null == r ||
                                "undefined" == r ||
                                0 == r ||
                                "0" == r
                                    ? ((e = !0), $(s).css("color", "#c30027"))
                                    : $(s).css("color", "#000000");
                            }),
                            e
                                ? $("#result")
                                      .removeClass("error")
                                      .removeClass("loading")
                                      .removeClass("success")
                                      .addClass("error")
                                      .html(
                                          q +
                                              "Моля, отстранете възникналите грешки!"
                                      )
                                : ($("#result")
                                      .removeClass("error")
                                      .removeClass("loading")
                                      .removeClass("success")
                                      .addClass("loading")
                                      .html(F + "Моля изчакайте ..."),
                                  $.fancybox.open({
                                      src: '<div class="sms"><div class="title">Бърза поръчка</div>Въведете Вашия телефон, кликнете върху бутона Поръчай и ние ще Ви се обадим!<br /><input type="text" id="person" placeholder="Вашите 2 имена" /><input type="text" id="sms" placeholder="Телефон за връзка" /><small id="smsresult"></small><a id="now" class="btn">Поръчай</a></div>',
                                      type: "html",
                                      opts: {
                                          afterLoad: function () {
                                              $("#result")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .html("");
                                          },
                                      },
                                  })),
                            $("#sms").keypress(function (e) {
                                13 === e.which && w();
                            });
                    }),
                    $(document).on("click", "#now", w)),
                $("a.item .buy").length > 0 &&
                    $(document).on("click", "a.item .buy", function () {
                        var e = Array(),
                            s = $(this).data("id"),
                            r = ($(this).data("name"), $(this).data("price"));
                        return (
                            $("html,body").animate(
                                { scrollTop: 0 },
                                "slow",
                                function () {
                                    $("#cart")
                                        .html(
                                            '<div align="center">' +
                                                R +
                                                "<br /><br /><br /></div>"
                                        )
                                        .slideDown("toggle", function () {
                                            E &&
                                                ((E = !1),
                                                $.ajax({
                                                    url:
                                                        N +
                                                        "Functions/Requests/bag.php",
                                                    type: "POST",
                                                    data: {
                                                        option: "New",
                                                        id: s,
                                                        types: JSON.stringify(
                                                            e
                                                        ),
                                                    },
                                                    success: function (e) {
                                                        var t = e.split(
                                                            "|||",
                                                            2
                                                        );
                                                        $("#cart").slideUp(
                                                            "toggle",
                                                            function () {
                                                                $(this)
                                                                    .html(t[0])
                                                                    .slideDown(
                                                                        "toggle"
                                                                    ),
                                                                    $(
                                                                        "a.cart"
                                                                    ).html(
                                                                        "<big></big>" +
                                                                            (t[1] >
                                                                            0
                                                                                ? "<p>" +
                                                                                  t[1] +
                                                                                  "</p>"
                                                                                : "")
                                                                    );
                                                            }
                                                        ),
                                                            S(
                                                                "event",
                                                                "add_to_cart",
                                                                {
                                                                    value:
                                                                        parseFloat(
                                                                            r
                                                                        ) +
                                                                        parseFloat(
                                                                            itemColorPrice
                                                                        ) +
                                                                        parseFloat(
                                                                            itemTypePrice
                                                                        ),
                                                                    items: [
                                                                        {
                                                                            id: s,
                                                                            google_business_vertical:
                                                                                "custom",
                                                                        },
                                                                    ],
                                                                }
                                                            ),
                                                            fbq(
                                                                "track",
                                                                "AddToCart",
                                                                {
                                                                    content_ids:
                                                                        [s],
                                                                    content_type:
                                                                        "product",
                                                                    value:
                                                                        parseFloat(
                                                                            r
                                                                        ) +
                                                                        parseFloat(
                                                                            itemColorPrice
                                                                        ) +
                                                                        parseFloat(
                                                                            itemTypePrice
                                                                        ),
                                                                    currency:
                                                                        "BGN",
                                                                }
                                                            ),
                                                            (M = !0),
                                                            (E = !0);
                                                    },
                                                    error: function () {
                                                        $("#cart")
                                                            .slideUp("toggle")
                                                            .html(
                                                                '<span class="center">' +
                                                                    j +
                                                                    "<br />Презаредете пазарската си количка отново.</span>"
                                                            )
                                                            .slideDown(
                                                                "toggle"
                                                            ),
                                                            (E = !0);
                                                    },
                                                }));
                                        });
                                }
                            ),
                            !1
                        );
                    }),
                $("#buy").length > 0 &&
                    $(document).on("click", "#buy", function () {
                        var e = !1,
                            s = 0,
                            r = 0,
                            t = Array(),
                            a = $(this).attr("dir"),
                            l =
                                ($(this).attr("data-name"),
                                $("#promo").length > 0
                                    ? $("#promo").val()
                                    : $("#price").val());
                        if ($("#color").length > 0) {
                            var o = $("#color").val();
                            (r = $("#color").attr("rel")),
                                "" == o ||
                                null == o ||
                                null == o ||
                                "undefined" == o ||
                                0 == o ||
                                "0" == o
                                    ? ((e = !0),
                                      $("#cresult").css("color", "#c30027"))
                                    : (t.push(o),
                                      $("#cresult").css("color", "#000000"));
                        }
                        $("input.types").length > 0 &&
                            $("input.types").each(function () {
                                var r =
                                        "#name" +
                                        $(this)
                                            .attr("data-id")
                                            .replace("#", ""),
                                    a = $(this).val();
                                (s += $("option:selected", this).attr("rel")),
                                    "" == a ||
                                    null == a ||
                                    null == a ||
                                    "undefined" == a ||
                                    0 == a ||
                                    "0" == a
                                        ? ((e = !0),
                                          $(r).css("color", "#c30027"))
                                        : (t.push(a),
                                          $(r).css("color", "#000000"));
                            }),
                            e
                                ? $("#result")
                                      .removeClass("error")
                                      .removeClass("loading")
                                      .removeClass("success")
                                      .addClass("error")
                                      .html(
                                          q +
                                              "Моля, отстранете възникналите грешки!"
                                      )
                                : ($("#result")
                                      .removeClass("error")
                                      .removeClass("loading")
                                      .removeClass("success")
                                      .html(""),
                                  $("html,body").animate(
                                      { scrollTop: 0 },
                                      "slow",
                                      function () {
                                          $("#cart")
                                              .html(
                                                  '<div align="center">' +
                                                      R +
                                                      "<br /><br /><br /></div>"
                                              )
                                              .slideDown("toggle", function () {
                                                  E &&
                                                      ((E = !1),
                                                      $.ajax({
                                                          url:
                                                              N +
                                                              "Functions/Requests/bag.php",
                                                          type: "POST",
                                                          data: {
                                                              option: "New",
                                                              id: a,
                                                              types: JSON.stringify(
                                                                  t
                                                              ),
                                                          },
                                                          success: function (
                                                              e
                                                          ) {
                                                              var t = e.split(
                                                                  "|||",
                                                                  2
                                                              );
                                                              $(
                                                                  "#cart"
                                                              ).slideUp(
                                                                  "toggle",
                                                                  function () {
                                                                      $(this)
                                                                          .html(
                                                                              t[0]
                                                                          )
                                                                          .slideDown(
                                                                              "toggle"
                                                                          ),
                                                                          $(
                                                                              "a.cart"
                                                                          ).html(
                                                                              "<big></big>" +
                                                                                  (t[1] >
                                                                                  0
                                                                                      ? "<p>" +
                                                                                        t[1] +
                                                                                        "</p>"
                                                                                      : "")
                                                                          );
                                                                  }
                                                              ),
                                                                  S(
                                                                      "event",
                                                                      "add_to_cart",
                                                                      {
                                                                          value:
                                                                              parseFloat(
                                                                                  l
                                                                              ) +
                                                                              parseFloat(
                                                                                  r
                                                                              ) +
                                                                              parseFloat(
                                                                                  s
                                                                              ),
                                                                          items: [
                                                                              {
                                                                                  id: a,
                                                                                  google_business_vertical:
                                                                                      "custom",
                                                                              },
                                                                          ],
                                                                      }
                                                                  ),
                                                                  fbq(
                                                                      "track",
                                                                      "AddToCart",
                                                                      {
                                                                          content_ids:
                                                                              [
                                                                                  a,
                                                                              ],
                                                                          content_type:
                                                                              "product",
                                                                          value:
                                                                              parseFloat(
                                                                                  l
                                                                              ) +
                                                                              parseFloat(
                                                                                  r
                                                                              ) +
                                                                              parseFloat(
                                                                                  s
                                                                              ),
                                                                          currency:
                                                                              "BGN",
                                                                      }
                                                                  ),
                                                                  (M = !0),
                                                                  (E = !0);
                                                          },
                                                          error: function () {
                                                              $("#cart")
                                                                  .slideUp(
                                                                      "toggle"
                                                                  )
                                                                  .html(
                                                                      '<span class="center">' +
                                                                          j +
                                                                          "<br />Презаредете пазарската си количка отново.</span>"
                                                                  )
                                                                  .slideDown(
                                                                      "toggle"
                                                                  ),
                                                                  (E = !0);
                                                          },
                                                      }));
                                              });
                                      }
                                  ));
                    }),
                $("a.like").length > 0 &&
                    $(document).on("click", "a.like", function () {
                        var e = $(this).attr("rev"),
                            s = $(this).attr("data-name");
                        $(this).removeClass("yes").removeClass("no").html(F),
                            $.ajax({
                                url: N + "Functions/Requests/like.php",
                                type: "POST",
                                data: { id: e },
                                success: function (r) {
                                    "no" == r || "yes" == r
                                        ? "yes" == r
                                            ? ($("a.like")
                                                  .removeClass("yes")
                                                  .removeClass("no")
                                                  .addClass(r)
                                                  .html(
                                                      "<em></em>Продуктът е харесан"
                                                  ),
                                              fbq("track", "AddToWishlist", {
                                                  content_name: s,
                                                  content_ids: [e],
                                                  content_type: "product",
                                              }))
                                            : $("a.like")
                                                  .removeClass("yes")
                                                  .removeClass("no")
                                                  .addClass(r)
                                                  .html(
                                                      "<em></em>Харесай продукта"
                                                  )
                                        : swal({
                                              title: "Грешка!",
                                              text: "Моля, опитайте отново.",
                                              type: "error",
                                              showCancelButton: !1,
                                              showConfirmButton: !1,
                                              allowOutsideClick: !0,
                                          });
                                },
                                error: function () {
                                    swal({
                                        title: "Грешка!",
                                        text: "Моля, опитайте отново.",
                                        type: "error",
                                        showCancelButton: !1,
                                        showConfirmButton: !1,
                                        allowOutsideClick: !0,
                                    });
                                },
                            });
                    }),
                $('[data-fancybox="share"]').length > 0 &&
                    $('[data-fancybox="share"]').fancybox({
                        toolbar: !0,
                        smallBtn: !1,
                        buttons: ["close"],
                        hash: !1,
                    }),
                $("#itemsend").length > 0 &&
                    ($(document).on("click", "#itemsend", y),
                    $("#persone,#mail,#phone,#text").keypress(function (e) {
                        13 == e.which && y();
                    })),
                $("#reviewsend").length > 0 &&
                    ($("div.add em").hover(
                        function () {
                            b($(this).attr("dir"));
                        },
                        function () {
                            b($("#reating").val());
                        }
                    ),
                    $(document).on("click", "div.add em", function () {
                        var e = $(this).attr("dir"),
                            s = $(this).attr("title");
                        b(e), $("#reating").val(e), $("#startxt").html(s);
                    }),
                    $(document).on("click", "#reviewsend", x),
                    $("#review").keypress(function (e) {
                        13 == e.which && x();
                    })),
                $("#cart").length > 0 &&
                    $(document).on("keyup", "#code", function () {
                        var e = $(this).val();
                        e.length >= 5 &&
                            1 == M &&
                            ((M = !1),
                            $(this).prop("disabled", !0),
                            $("#coderesult")
                                .addClass("loading")
                                .html(F + "Проверка на кода ..."),
                            $.ajax({
                                url: N + "Functions/Requests/code.php",
                                type: "POST",
                                data: { code: e },
                                success: function (e) {
                                    (M = !0),
                                        $("#coderesult")
                                            .removeClass("error")
                                            .removeClass("success")
                                            .removeClass("loading"),
                                        "error" == e
                                            ? ($("#code").prop("disabled", !1),
                                              $("#coderesult")
                                                  .addClass("error")
                                                  .html(
                                                      q + "Кодът не съществува!"
                                                  ))
                                            : "used" == e
                                            ? ($("#code")
                                                  .prop("disabled", !1)
                                                  .val(""),
                                              $("#coderesult")
                                                  .addClass("error")
                                                  .html(
                                                      q +
                                                          "Кодът вече е изпозлван!"
                                                  ))
                                            : "time" == e
                                            ? ($("#code")
                                                  .prop("disabled", !1)
                                                  .val(""),
                                              $("#coderesult")
                                                  .addClass("error")
                                                  .html(q + "Изтекъл код!"))
                                            : $("#cart").slideUp(
                                                  "toggle",
                                                  function () {
                                                      $("#cart")
                                                          .html(
                                                              '<div align="center">' +
                                                                  R +
                                                                  "<br /><br /><br /></div>"
                                                          )
                                                          .slideDown(
                                                              "toggle",
                                                              function () {
                                                                  E &&
                                                                      ((E = !1),
                                                                      $.ajax({
                                                                          url:
                                                                              N +
                                                                              "Functions/Requests/bag.php",
                                                                          type: "POST",
                                                                          data: {
                                                                              option: "Show",
                                                                              page: T,
                                                                          },
                                                                          success:
                                                                              function (
                                                                                  e
                                                                              ) {
                                                                                  var s =
                                                                                      e.split(
                                                                                          "|||",
                                                                                          2
                                                                                      );
                                                                                  $(
                                                                                      "#cart"
                                                                                  ).slideUp(
                                                                                      "toggle",
                                                                                      function () {
                                                                                          $(
                                                                                              this
                                                                                          )
                                                                                              .html(
                                                                                                  s[0]
                                                                                              )
                                                                                              .slideDown(
                                                                                                  "toggle"
                                                                                              ),
                                                                                              $(
                                                                                                  "a.cart"
                                                                                              ).html(
                                                                                                  "<big></big>" +
                                                                                                      (s[1] >
                                                                                                      0
                                                                                                          ? "<p>" +
                                                                                                            s[1] +
                                                                                                            "</p>"
                                                                                                          : "")
                                                                                              );
                                                                                      }
                                                                                  ),
                                                                                      (M =
                                                                                          !0),
                                                                                      (E =
                                                                                          !0);
                                                                              },
                                                                          error: function () {
                                                                              $(
                                                                                  "#cart"
                                                                              )
                                                                                  .slideUp(
                                                                                      "toggle"
                                                                                  )
                                                                                  .html(
                                                                                      '<span class="center">' +
                                                                                          j +
                                                                                          "<br />Презаредете пазарската си количка отново.</span>"
                                                                                  )
                                                                                  .slideDown(
                                                                                      "toggle"
                                                                                  ),
                                                                                  (E =
                                                                                      !0);
                                                                          },
                                                                      }));
                                                              }
                                                          );
                                                  }
                                              );
                                },
                                error: function () {
                                    (M = !0),
                                        $("#code").prop("disabled", !1).val(""),
                                        $("#coderesult")
                                            .removeClass("error")
                                            .removeClass("success")
                                            .removeClass("loading")
                                            .addClass("error")
                                            .html(
                                                q +
                                                    "Моля, въведете текст в полето!"
                                            );
                                },
                            }));
                    }),
                $("input[name=delivery]").length > 0 &&
                    $("input[name=delivery]").change(function () {
                        var e =
                            ($(this).attr("dir"),
                            $(this).attr("lang"),
                            $(this).attr("data-price"));
                        $("#fdelivery").val(e),
                            $("#dprice").html(
                                "<strong>Доставка</strong>" +
                                    l(parseFloat(e), 2, ".", "") +
                                    " лв."
                            ),
                            (function () {
                                var e = $("#fprice").val(),
                                    s = $("#fpayment").val(),
                                    r = $("#fdelivery").val(),
                                    t = $("#fdiscount").val();
                                ("" == s ||
                                    null == s ||
                                    null == s ||
                                    "undefined" == s) &&
                                    (s = 0),
                                    ("" == r ||
                                        null == r ||
                                        null == r ||
                                        "undefined" == r) &&
                                        (r = 0),
                                    ("" == t ||
                                        null == t ||
                                        null == t ||
                                        "undefined" == t) &&
                                        (t = 0),
                                    $("#vprice").html(
                                        l(
                                            ((parseFloat(e) +
                                                parseFloat(s) -
                                                parseFloat(t)) /
                                                100) *
                                                20,
                                            2,
                                            ".",
                                            ""
                                        ) + " лв."
                                    ),
                                    $("#total").html(
                                        l(
                                            parseFloat(e) +
                                                parseFloat(r) +
                                                parseFloat(s) -
                                                parseFloat(t),
                                            2,
                                            ".",
                                            ""
                                        ) + " лв."
                                    );
                            })(),
                            $("#shippinaddress, #shippinoffice")
                                .removeClass("show")
                                .hide(),
                            1 == $(this).attr("dir")
                                ? $("#shippinoffice").show()
                                : ($("#shippinaddress").show(),
                                  $("input[name=shipping]").length < 2 &&
                                      $("#shippinaddress")
                                          .children(".shipping")
                                          .show());
                    }),
                $("input[name=shipping]").length > 0 &&
                    $("input[name=shipping]").change(function () {
                        (("add" === $("input[name=shipping]:checked").val() &&
                            $("div.shipping").is(":hidden")) ||
                            $("div.shipping").is(":visible")) &&
                            $("div.shipping").animate({ height: "toggle" });
                    }),
                $("#office").length > 0 &&
                    ($("#office").select2({
                        placeholder: "Моля посочете името на офиса за доставка",
                        minimumInputLength: 3,
                        ajax: {
                            url: N + "Functions/Requests/offices.php",
                            dataType: "json",
                            delay: 250,
                            data: function (e) {
                                var s = $("input[name=delivery]:checked").attr(
                                    "lang"
                                );
                                return { search: e.term, type: s };
                            },
                            processResults: function (e) {
                                return {
                                    results: $.map(e, function (e) {
                                        var s = "";
                                        return (
                                            "" !== e.zip &&
                                                null !== e.zip &&
                                                void 0 !== e.zip &&
                                                "undefined" !== e.zip &&
                                                (s += e.zip + ", "),
                                            "" !== e.type &&
                                                null !== e.type &&
                                                void 0 !== e.type &&
                                                "undefined" !== e.type &&
                                                (s += e.type + " "),
                                            (s += e.name),
                                            "" !== e.address &&
                                                null !== e.address &&
                                                void 0 !== e.address &&
                                                "undefined" !== e.address &&
                                                (s += ", " + e.address),
                                            "" !== e.municipality &&
                                                null !== e.municipality &&
                                                void 0 !== e.municipality &&
                                                "undefined" !==
                                                    e.municipality &&
                                                (s += ", " + e.municipality),
                                            "" !== e.region &&
                                                null !== e.region &&
                                                void 0 !== e.region &&
                                                "undefined" !== e.region &&
                                                (s += ", " + e.region),
                                            { id: e.id, text: s }
                                        );
                                    }),
                                };
                            },
                        },
                        language: {
                            inputTooShort: function () {
                                return "Въведете повече символи";
                            },
                            inputTooLong: function () {
                                return "Прекалено дълъг критери на търсене";
                            },
                            errorLoading: function () {
                                return "Грешка със зареждането на резултатите";
                            },
                            loadingMore: function () {
                                return "Зареждане на още резултати";
                            },
                            noResults: function () {
                                return "Няма открити резултати";
                            },
                            searching: function () {
                                return "Търсене...";
                            },
                            maximumSelected: function () {
                                return "Грешка със зареждането на резултатите";
                            },
                        },
                    }),
                    $("#office").on("change", function () {
                        $("#officename").val(
                            $(
                                "#office option[value='" +
                                    $("#office").select2("val") +
                                    "']"
                            ).text()
                        );
                    })),
                $("input[name=billing]").length > 0 &&
                    $("input[name=billing]").change(function () {
                        (("add" === $("input[name=billing]:checked").val() &&
                            $("div.billing").is(":hidden")) ||
                            $("div.billing").is(":visible")) &&
                            $("div.billing").animate({ height: "toggle" });
                    }),
                $("#ordered").length > 0 &&
                    ($(document).on("click", "#ordered", k),
                    $(
                        "#name, #surname, #mail, #phone, #icompany #ivat, #istate, #icity, #izip, #iaddress, #dstate, #dcity, #dzip, #daddress"
                    ).keypress(function (e) {
                        13 === e.which && k();
                    })),
                $("#ppform").length > 0 && $("#ppform").submit(),
                $("#timer").length > 0)
            )
                var A = new Date("Nov 20, 2020 0:0:0").getTime(),
                    J = setInterval(function () {
                        var e = new Date().getTime(),
                            s = A - e,
                            r = Math.floor(s / 864e5),
                            t = Math.floor((s % 864e5) / 36e5),
                            a = Math.floor((s % 36e5) / 6e4),
                            l = Math.floor((s % 6e4) / 1e3);
                        (document.getElementById("timer").innerHTML =
                            "<strong>" +
                            r +
                            "</strong>" +
                            (1 == r ? " ден " : " дена ") +
                            "<strong>" +
                            t +
                            "</strong>" +
                            (1 == t ? " час " : " часа ") +
                            "<strong>" +
                            a +
                            "</strong>" +
                            (1 == a ? " минута " : " минути ") +
                            "<strong>" +
                            l +
                            "</strong>" +
                            (1 == l ? " секунда" : " секунди")),
                            s < 0 &&
                                (clearInterval(J), window.location.reload(!0));
                    }, 1e3);
            O < 801 &&
                ($(window).scroll(function () {
                    $("html").scrollTop() > 50 ||
                    $("body").scrollTop() > 50 ||
                    $(window).scrollTop() > 50
                        ? $("#callus").show()
                        : $("#callus").hide();
                }),
                $("a.smenu").length > 0 && $("a.smenu").removeAttr("href")),
                $(document).on("click", "a.smenu", function () {
                    var e = $(this).parent();
                    $(this)
                        .children("span")
                        .children("p")
                        .html(e.children("aside").is(":visible") ? "+" : "-"),
                        e.children("aside").animate({ height: "toggle" });
                }),
                $(".clever-link").length > 0 &&
                    $(".clever-link").click(function () {
                        return window.open($(this).data("link"), "_self"), !1;
                    }),
                $(".social-link").length > 0 &&
                    $(".social-link").click(function () {
                        return window.open($(this).data("link"), "_blank"), !1;
                    });
        }),
        (window.dataLayer = window.dataLayer || []),
        S("js", new Date()),
        S("config", "UA-23386526-23"),
        (U = window),
        (P = document),
        (D = "script"),
        U.fbq ||
            ((z = U.fbq =
                function () {
                    z.callMethod
                        ? z.callMethod.apply(z, arguments)
                        : z.queue.push(arguments);
                }),
            U._fbq || (U._fbq = z),
            (z.push = z),
            (z.loaded = !0),
            (z.version = "2.0"),
            (z.queue = []),
            ((_ = P.createElement(D)).async = !0),
            (_.src = "https://connect.facebook.net/en_US/fbevents.js"),
            (L = P.getElementsByTagName(D)[0]).parentNode.insertBefore(_, L)),
        fbq("init", "872783643158228"),
        fbq("track", "PageView");
})();
