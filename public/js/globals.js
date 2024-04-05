(() => {
    var e,
        s = {
            4807: () => {
                function e(e) {
                    var s = new Date(e).getTime();
                    setInterval(function () {
                        var e = Math.floor((s - new Date().getTime()) / 1e3),
                            a = Math.floor(e / 86400);
                        e -= 86400 * a;
                        var r = Math.floor(e / 3600) % 24;
                        e -= 3600 * r;
                        var o = Math.floor(e / 60) % 60,
                            l = (e -= 60 * o) % 60;
                        $("#countdown-days").text(a),
                            $("#countdown-hours").text(r),
                            $("#countdown-minutes").text(o),
                            $("#countdown-seconds").text(l);
                    }, 0);
                }
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                }),
                    $(document).ready(function () {
                        $("#count-down-timer") &&
                            e($("#count-down-timer").data("date"));
                    }),
                    $(document).ready(function () {
                        var e = $("header").css("height");
                        if (
                            ($("main").css("padding-top", e),
                            $(window).width() < 567)
                        ) {
                            $(".price-details.dynamic").css(
                                "margin-bottom",
                                "12rem"
                            ),
                                $(".primary-btn.dynamic").css("bottom", e);
                        }
                        function s() {
                            var e = !1,
                                s = $("#call").attr("dir"),
                                o = $("#person").val(),
                                l = $("#sms").val(),
                                t = Array(),
                                n = $("#fast_email").val(),
                                i = $("#fast_address").val(),
                                d = $("#fast_quantity").val();
                            $("#color").length > 0 && t.push($("#color").val()),
                                $("input.types").length > 0 &&
                                    $("input.types").each(function () {
                                        t.push($(this).val());
                                    }),
                                "" === o || null == o || "undefined" === o
                                    ? ((e = !0), $("#person").addClass("error"))
                                    : $("#person").removeClass("error"),
                                "" === l || null == l || "undefined" === l
                                    ? ((e = !0), $("#sms").addClass("error"))
                                    : $("#sms").removeClass("error"),
                                "" === n || null == n || "undefined" === n
                                    ? ((e = !0),
                                      $("#fast_email").addClass("error"))
                                    : $("#fast_email").removeClass("error"),
                                "" === i || null == i || "undefined" === i
                                    ? ((e = !0),
                                      $("#fast_address").addClass("error"))
                                    : $("#fast_address").removeClass("error"),
                                e
                                    ? $("#smsresult")
                                          .removeClass("error")
                                          .removeClass("loading")
                                          .removeClass("success")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля, корегирайте възникналите грешки!"
                                          )
                                    : ($("#smsresult")
                                          .removeClass("error")
                                          .removeClass("loading")
                                          .removeClass("success")
                                          .addClass("loading")
                                          .html(f + "Моля, изчакайте ..."),
                                      null == d || "" == d || d < 1
                                          ? $("#fast_quantity").addClass(
                                                "error"
                                            )
                                          : $("#fast_quantity").removeClass(
                                                "error"
                                            ),
                                      $.ajax({
                                          url: g + "orders/fast",
                                          type: "POST",
                                          data: {
                                              id: s,
                                              person: o,
                                              number: l,
                                              email: n,
                                              address: i,
                                              quantity: d,
                                              options: JSON.stringify(t),
                                          },
                                          success: function (e) {
                                              "success" === e
                                                  ? ((window.location.href =
                                                        $("#call").attr(
                                                            "data-route"
                                                        )),
                                                    $(
                                                        "#person,#sms,#fast_email,#fast_address,#fast_quantity"
                                                    ).val(""),
                                                    fbq(
                                                        "track",
                                                        "Purchase",
                                                        {
                                                            content_ids: [s],
                                                            content_type:
                                                                "product",
                                                            value: $(
                                                                "#price"
                                                            ).val(),
                                                            currency: "BGN",
                                                        },
                                                        $("#smsresult")
                                                            .removeClass(
                                                                "error"
                                                            )
                                                            .removeClass(
                                                                "success"
                                                            )
                                                            .removeClass(
                                                                "loading"
                                                            )
                                                            .addClass("success")
                                                    ),
                                                    a(
                                                        "success",
                                                        w,
                                                        "Вашата поръчка е приета!"
                                                    ))
                                                  : ($("#smsresult")
                                                        .removeClass("error")
                                                        .removeClass("success")
                                                        .removeClass("loading")
                                                        .addClass("error"),
                                                    a(
                                                        "error",
                                                        b,
                                                        "Възникна грешка, моля опитайте отново"
                                                    )),
                                                  $.fancybox.close(),
                                                  setTimeout(function () {
                                                      return r();
                                                  }, 1e4);
                                          },
                                          error: function (e) {
                                              $("#smsresult")
                                                  .removeClass("error")
                                                  .removeClass("success")
                                                  .removeClass("loading")
                                                  .addClass("error"),
                                                  $.fancybox.update(),
                                                  $.fancybox.close(),
                                                  a(
                                                      "error",
                                                      b,
                                                      "Възникна грешка, моля опитайте отново"
                                                  ),
                                                  setTimeout(function () {
                                                      return r();
                                                  }, 1e4);
                                          },
                                      }));
                        }
                        function a(e, s, a) {
                            var r = $(
                                '<div class="js-toast-msg '
                                    .concat(e, '">')
                                    .concat(s, " ")
                                    .concat(a, "</div>")
                            );
                            $("header").append(r);
                        }
                        function r() {
                            $(".js-toast-msg").detach();
                        }
                        "" != $(".form-group input").val()
                            ? $(".form-group input").addClass("has-content")
                            : $(".form-group input").removeClass("has-content"),
                            $("#brand").on("change", function () {
                                "" != $("#brand").val() &&
                                    $(".select-container").removeClass(
                                        "disabled"
                                    );
                            }),
                            "" != $("textarea").val()
                                ? $("textarea").addClass("has-content")
                                : $("textarea").removeClass("has-content"),
                            $("#borica-form").length &&
                                $("#borica-form").submit(),
                            $(function () {
                                $(".lazy").Lazy();
                            }),
                            $(".search-input input").keyup(function () {
                                "" != $(this).val()
                                    ? ($(".autocomplete").addClass("show"),
                                      $(".search-input .search").addClass(
                                          "active"
                                      ))
                                    : ($(".autocomplete").removeClass("show"),
                                      $(".search-input .search").removeClass(
                                          "active"
                                      ));
                            }),
                            $(".form-group input, textarea").focusout(
                                function () {
                                    "" != $(this).val()
                                        ? $(this).addClass("has-content")
                                        : $(this).removeClass("has-content");
                                }
                            ),
                            $(".basket-btn").on("click", function () {
                                $(".basket").toggleClass("show");
                            }),
                            $(".basket-btn-m").on("click", function () {
                                $(".basket").toggleClass("show"),
                                    $("body").toggleClass("stop-scrolling"),
                                    $("html").toggleClass("stop-scrolling");
                            }),
                            $(".close").on("click", function () {
                                $(".basket").removeClass("show"),
                                    $("body").removeClass("open-dropdown-m");
                            }),
                            $(".loggedin-con").on("click", function () {
                                $(this).toggleClass("show");
                            }),
                            $(".loggedin").on("click", function () {
                                $(this).toggleClass("show");
                            }),
                            $(".burgur-menu").on("click", function () {
                                $("header").toggleClass("active"),
                                    $("nav").toggleClass("active"),
                                    $("body").toggleClass("stop-scrolling"),
                                    $("html").toggleClass("stop-scrolling");
                            }),
                            $(".cat-cont").on("click", function (e) {
                                $(this).toggleClass("active");
                            }),
                            $(".close-category").on("click", function () {
                                $(".cat-cont.actite").removeClass("active");
                            }),
                            $(".category").on("click", function () {
                                $(this).toggleClass("active"),
                                    $(".cat-cont").toggleClass("active");
                            }),
                            $("#more").on("click", function () {
                                $(this).toggleClass("active"),
                                    $("#all.content").toggleClass("active");
                            }),
                            $("#scount").on("click", function () {
                                $("#content.content").toggleClass("active");
                            }),
                            $("#morecatdesc").on("click", function () {
                                $(".categorydescription").toggleClass("cut"),
                                    $(".hide-mes").toggleClass("hide"),
                                    $(".show-mes").toggleClass("show");
                            }),
                            $("#morebrands").on("click", function () {
                                $(".height.brands").toggleClass("cut"),
                                    $(".hide-m-b").toggleClass("hide"),
                                    $(".show-m-b").toggleClass("show");
                            }),
                            $("#moremanufacturer").on("click", function () {
                                $(".height.manu").toggleClass("cut"),
                                    $(".hide-ma-b").toggleClass("hide"),
                                    $(".show-ma-b").toggleClass("show");
                            }),
                            $("#moremodels").on("click", function () {
                                $(".height.models").toggleClass("cut"),
                                    $(".hide-m-m").toggleClass("hide"),
                                    $(".show-m-m").toggleClass("show");
                            }),
                            $("#morecategories").on("click", function () {
                                $(".height.category").toggleClass("cut"),
                                    $(".hide-m-c").toggleClass("hide"),
                                    $(".show-m-c").toggleClass("show");
                            }),
                            $(".showmore").on("click", function () {
                                $("ul.height.filter").toggleClass("sh"),
                                    $(".hide-f-f").toggleClass("hide"),
                                    $(".show-f-f").toggleClass("show");
                            }),
                            $(".height.filter").each(function () {
                                $(this).height() > 250
                                    ? $(this).addClass("cut")
                                    : $(this).next().toggleClass("hide");
                            }),
                            $("#manu-cat").children().length < 10
                                ? ($("#manu-cat").addClass("fixed-height"),
                                  $("#moremanufacturer.cat").addClass(
                                      "hide-btn"
                                  ))
                                : $("#manu-cat").removeClass("fixed-height"),
                            $("#cat-h").children().length < 10
                                ? ($("#cat-h").addClass("fixed-height"),
                                  $("#morecategories.cat").addClass("hide-btn"))
                                : $("#cat-h").removeClass("fixed-height"),
                            $("#brand-cat").children().length < 10
                                ? ($("#brand-cat").addClass("fixed-height"),
                                  $("#morebrands.cat").addClass("hide-btn"))
                                : $("#brand-cat").removeClass("fixed-height"),
                            $("a.filters").on("click", function () {
                                $("aside#filters").toggleClass("show");
                            }),
                            $("input[name=type]").change(function () {
                                1 == $("input[name=type]:checked").val()
                                    ? $("#company, #vat").show()
                                    : $("#company, #vat").hide();
                            }),
                            $(document).on("click", "#addresend", function () {
                                $("#addresadd").is(":hidden")
                                    ? $("#addresadd").animate({
                                          height: "toggle",
                                      })
                                    : document
                                          .getElementById("add-address-form")
                                          .submit();
                            }),
                            $("a.remove").length > 0 &&
                                $(document).on(
                                    "click",
                                    "a.remove",
                                    function () {
                                        var e = $(this).attr("rev"),
                                            s = $(this).attr("rel");
                                        swal(
                                            {
                                                title: "Сигурни ли сте?",
                                                text: "Няма да може да го възтановите след изтриването!",
                                                icon: "warning",
                                                showCancelButton: !0,
                                                confirmButtonColor: "#2bae21",
                                                confirmButtonText:
                                                    "Да, сигурен съм!",
                                                cancelButtonText:
                                                    "Не, сгреших!",
                                                closeOnConfirm: !1,
                                            },
                                            function () {
                                                $.ajax({
                                                    url:
                                                        g +
                                                        "profil/adresi/delete/" +
                                                        s +
                                                        "/" +
                                                        e,
                                                    type: "POST",
                                                    data: {
                                                        operation: "delete",
                                                        _method: "DELETE",
                                                        id: e,
                                                        type: s,
                                                    },
                                                    success: function (e) {
                                                        "success" == e
                                                            ? window.location.reload(
                                                                  !0
                                                              )
                                                            : swal({
                                                                  title: "Грешка!",
                                                                  text: "Моля, опитайте отново.",
                                                                  type: "error",
                                                                  showCancelButton:
                                                                      !1,
                                                                  showConfirmButton:
                                                                      !1,
                                                                  allowOutsideClick:
                                                                      !0,
                                                              });
                                                    },
                                                    error: function () {
                                                        swal({
                                                            title: "Грешка!",
                                                            text: "Моля, опитайте отново.",
                                                            type: "error",
                                                            showCancelButton:
                                                                !1,
                                                            showConfirmButton:
                                                                !1,
                                                            allowOutsideClick:
                                                                !0,
                                                        });
                                                    },
                                                });
                                            }
                                        );
                                    }
                                ),
                            $("#call").length > 0 &&
                                ($(document).on("click", "#call", function () {
                                    var e = !1;
                                    if ($("#color").length > 0) {
                                        var a = $("#color").val();
                                        "" == a ||
                                        null == a ||
                                        null == a ||
                                        "undefined" == a ||
                                        0 == a ||
                                        "0" == a
                                            ? ((e = !0),
                                              $("#cresult").css(
                                                  "color",
                                                  "#c30027"
                                              ))
                                            : $("#cresult").css(
                                                  "color",
                                                  "#000000"
                                              );
                                    }
                                    $("input.types").length > 0 &&
                                        $("input.types").each(function () {
                                            var s =
                                                    "#name" +
                                                    $(this)
                                                        .attr("data-id")
                                                        .replace("#", ""),
                                                a = $(this).val();
                                            "" == a ||
                                            null == a ||
                                            null == a ||
                                            "undefined" == a ||
                                            0 == a ||
                                            "0" == a
                                                ? ((e = !0),
                                                  $(s).css("color", "#c30027"))
                                                : $(s).css("color", "#000000");
                                        }),
                                        e
                                            ? $("#result")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Моля, отстранете възникналите грешки!"
                                                  )
                                            : ($("#result")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("loading")
                                                  .html(
                                                      f + "Моля изчакайте ..."
                                                  ),
                                              $.fancybox.open({
                                                  src: '<div class="sms"><div class="title">Бърза поръчка</div>Въведете вашите данни и финализирайте с бутона ПОРЪЧАЙ<br /><input type="text" id="person" placeholder="Вашите 2 имена" /><input type="text" id="sms" placeholder="Телефон за връзка" /><input type="email" id="fast_email" placeholder="Имейл" /><input type="text" id="fast_address" placeholder="Данни за доставка" /><input type="number" id="fast_quantity" placeholder="Количество" value="" /><span id="smsresult"></span><a id="now" class="btn">Поръчай</a></div>',
                                                  type: "html",
                                                  opts: {
                                                      afterLoad: function () {
                                                          $("#result")
                                                              .removeClass(
                                                                  "error"
                                                              )
                                                              .removeClass(
                                                                  "loading"
                                                              )
                                                              .removeClass(
                                                                  "success"
                                                              )
                                                              .html("");
                                                      },
                                                  },
                                              })),
                                        $("#sms").keypress(function (e) {
                                            13 === e.which && s();
                                        });
                                }),
                                
                                $(document).on("click", "#now", s)),
                            $("a.forgot").length > 0 &&
                                $(document).on(
                                    "click",
                                    "a.forgot",
                                    function () {
                                        $("#forgot").is(":hidden") &&
                                            ($("#forgot").animate({
                                                height: "toggle",
                                            }),
                                            $("a.forgot").animate({
                                                opacity: 0,
                                            }));
                                    }
                                ),
                            $("a.forgot-b2b").length > 0 &&
                                $(document).on(
                                    "click",
                                    "a.forgot-b2b",
                                    function () {
                                        $("#forgot-b2b").is(":hidden") &&
                                            ($("#forgot-b2b").animate({
                                                height: "toggle",
                                            }),
                                            $("a.forgot-b2b").animate({
                                                opacity: 0,
                                            }));
                                    }
                                ),
                            $("a.regist").on("click", function () {
                                $("#registration").is(":hidden") &&
                                    $("#registration").animate({
                                        height: "toggle",
                                    }),
                                    $(this).toggleClass("hide"),
                                    $("a.acc").toggleClass("show");
                            }),
                            $("a.regist-b2b").on("click", function () {
                                $("#registration-b2b").is(":hidden") &&
                                    $("#registration-b2b").animate({
                                        height: "toggle",
                                    }),
                                    $(this).toggleClass("hide"),
                                    $("a.acc-b2b").toggleClass("show");
                            }),
                            $(".social-link").length > 0 &&
                                $(".social-link").click(function () {
                                    return (
                                        window.open(
                                            $(this).data("link"),
                                            "_blank"
                                        ),
                                        !1
                                    );
                                }),
                            $("a.question").length > 0 &&
                                $(document).on(
                                    "click",
                                    "a.question",
                                    function () {
                                        $(this).hasClass("active")
                                            ? $(this)
                                                  .removeClass("active")
                                                  .next()
                                                  .slideUp("normal")
                                            : $(this)
                                                  .addClass("active")
                                                  .next()
                                                  .slideDown("normal");
                                    }
                                );
                        var o = document.querySelector(".menu-btn"),
                            l = !1;
                        o.addEventListener("click", function () {
                            l
                                ? (o.classList.remove("open"), (l = !1))
                                : (o.classList.add("open"), (l = !0));
                        });
                        var t = $(".container").css("margin-left");
                        if (
                            ($(".slogan-cont").css("left", t),
                            $(".slider").ready(function () {
                                $(".hero .slick-dots").css("left", t);
                            }),
                            $(document).on("click", "body", function (e) {
                                0 ===
                                    $(e.target).closest(
                                        ".basket, .basket-btn-m, .basket-btn"
                                    ).length &&
                                    $(".basket").hasClass("show") &&
                                    ($(".basket").removeClass("show"),
                                    $(window).width() < 767 &&
                                        $("body").toggleClass(
                                            "open-dropdown-m"
                                        )),
                                    0 ===
                                        $(e.target).closest(
                                            ".autocomplete, .search-input"
                                        ).length &&
                                        $(".autocomplete").hasClass("show") &&
                                        $(".autocomplete").removeClass("show");
                            }),
                            $(document).on("click", "body", function (e) {
                                0 ===
                                    $(e.target).closest(
                                        ".loggedin, .account-dropdown"
                                    ).length &&
                                    $(".loggedin").hasClass("show") &&
                                    $(".loggedin").removeClass("show");
                            }),
                            $("select, input").change(function () {
                                "" != $(this).val()
                                    ? $(this).parent().addClass("has-content")
                                    : $(this).removeClass("has-content");
                            }),
                            $(".hover-con-cat").hover(function () {
                                $("body").toggleClass("open-dropdown"),
                                    $("html").toggleClass("open-dropdown");
                            }),
                            $(".basket").hover(function () {
                                $(window).width() > 767 &&
                                    ($("body").toggleClass("open-dropdown"),
                                    $("html").toggleClass("open-dropdown"));
                            }),
                            $("#theme").on("change", function () {
                                $("#theme").length > 0 &&
                                    $(".slct").removeClass("hide");
                            }),
                            $("#theme").on("change", function () {
                                $("#subject").html(""),
                                    $("#other").addClass("hide");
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
                                    $("#subject")
                                        .parent(".slct")
                                        .addClass("hide"),
                                        $("#other").addClass("hide");
                                $.each(s, function (e, s) {
                                    $("#subject").append(
                                        "<option value=" +
                                            e +
                                            ">" +
                                            s +
                                            "</option>"
                                    );
                                });
                            }),
                            $("#subject").length > 0 &&
                                $(document).on(
                                    "change",
                                    "#subject",
                                    function () {
                                        "other" === $(this).val()
                                            ? $("#other").removeClass("hide")
                                            : $("#other").addClass("hide");
                                    }
                                ),
                            $(".tabs").length > 0)
                        ) {
                            var n =
                                $(".content").length > 0
                                    ? $(".content:first").attr("data-id")
                                    : "";
                            n.length > 0
                                ? $("#lastab").length > 0
                                    ? actualWidth > 800 &&
                                      $("#tabtn" + n).addClass("select")
                                    : $("#tabtn" + n).addClass("select")
                                : $("#lastab").length > 0
                                ? actualWidth > 800 &&
                                  $(".tabs a:first").addClass("select")
                                : $(".tabs a:first").addClass("select"),
                                $("#lastab").length > 0
                                    ? actualWidth > 800 &&
                                      $(".content:first").show()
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
                        var d = !0,
                            c = !0,
                            m = !0,
                            u = !1,
                            h = 2e3,
                            v = 400;
                        function C(e) {
                            for (i = 0; i <= 5; i++)
                                i <= e
                                    ? $("#s" + i)
                                          .removeClass("null")
                                          .addClass("full")
                                    : $("#s" + i)
                                          .removeClass("full")
                                          .addClass("null");
                        }
                        0 != $("#hero-slider").length &&
                            ((d = !!$("#hero-slider").data("arrows")),
                            (c = !!$("#hero-slider").data("pagination")),
                            (m = !!$("#hero-slider").data("autoplay")),
                            (u = !!$("#hero-slider").data("pause-on-hover")),
                            (h = $("#hero-slider").data("timeout")),
                            (v = $("#hero-slider").data("slide-speed"))),
                            $(".slider").slick({
                                slidesToShow: 1,
                                slidesToScroll: 1,
                                arrows: d,
                                speed: v,
                                infinite: !0,
                                autoplay: m,
                                autoplaySpeed: h,
                                fade: !0,
                                dots: c,
                                pauseOnHover: u,
                                nextArrow:
                                    '<div class="arrow-con next"><i class="arrow right"></i> </div>',
                                prevArrow:
                                    '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
                            }),
                            $(".brands-carousel").slick({
                                slidesToShow: 3,
                                slidesToScroll: 3,
                                dots: !0,
                                arrows: !1,
                                focusOnSelect: !0,
                                responsive: [
                                    {
                                        breakpoint: 1025,
                                        settings: {
                                            slidesToShow: 2,
                                            slidesToScroll: 2,
                                        },
                                    },
                                    {
                                        breakpoint: 769,
                                        settings: {
                                            slidesToShow: 2,
                                            slidesToScroll: 2,
                                        },
                                    },
                                    {
                                        breakpoint: 567,
                                        settings: {
                                            slidesToShow: 1,
                                            slidesToScroll: 1,
                                        },
                                    },
                                ],
                            }),
                            $(".cars-carousel").slick({
                                slidesToShow: 9,
                                slidesToScroll: 3,
                                arrows: !0,
                                infinite: !1,
                                centralMode: !0,
                                nextArrow:
                                    '<div class="arrow-con next"><i class="arrow right"></i> </div>',
                                prevArrow:
                                    '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
                                responsive: [
                                    {
                                        breakpoint: 1024,
                                        settings: {
                                            slidesToShow: 6,
                                            slidesToScroll: 3,
                                        },
                                    },
                                    {
                                        breakpoint: 768,
                                        settings: {
                                            slidesToShow: 6,
                                            slidesToScroll: 3,
                                        },
                                    },
                                    {
                                        breakpoint: 567,
                                        settings: {
                                            slidesToShow: 3,
                                            slidesToScroll: 3,
                                        },
                                    },
                                ],
                            }),
                            $(".js-slider-products").slick({
                                infinite: !1,
                                arrows: !0,
                                slidesToShow: 4,
                                slidesToScroll: 4,
                                touchMove: !0,
                                swipe: !0,
                                prevArrow:
                                    '<button class="arrow-left">\n      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-short" viewBox="0 0 16 16">\n        <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"/>\n      </svg>\n    </button>',
                                nextArrow:
                                    '<button class="arrow-right">\n          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">\n            <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z"/>\n          </svg>\n    </button>',
                                responsive: [
                                    {
                                        breakpoint: 1024,
                                        settings: {
                                            slidesToShow: 3,
                                            slidesToScroll: 3,
                                        },
                                    },
                                    {
                                        breakpoint: 700,
                                        settings: {
                                            slidesToShow: 2,
                                            slidesToScroll: 2,
                                        },
                                    },
                                ],
                            }),
                            $("#lsend").length > 0 &&
                                ($(document).on("click", "#lsend", k),
                                $("#user, #pass").keypress(function (e) {
                                    13 == e.which && k();
                                })),
                            $("#lsend-b2b").length > 0 &&
                                ($(document).on("click", "#lsend-b2b", x),
                                $("#b2b-user, #b2b-pass").keypress(function (
                                    e
                                ) {
                                    13 == e.which && x();
                                })),
                            $("#psend").length > 0 &&
                                $(document).on("click", "#psend", function () {
                                    "use strict";
                                    var e = $("#email").val();
                                    "" === e || null == e || "undefined" === e
                                        ? ($("#email")
                                              .removeClass("error")
                                              .addClass("error"),
                                          $("#fresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("error")
                                              .html(
                                                  b +
                                                      "Моля, въведете вашият e-mail адрес!"
                                              ))
                                        : e.indexOf("@") < 1 ||
                                          e.lastIndexOf(".") <
                                              e.indexOf("@") + 2 ||
                                          e.lastIndexOf(".") + 2 >= e.length
                                        ? ($("#email")
                                              .removeClass("error")
                                              .addClass("error"),
                                          $("#fresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("error")
                                              .html(
                                                  b +
                                                      "Въведете коректен e-mail адрес!"
                                              ))
                                        : ($("#email").removeClass("error"),
                                          $("#fresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("loading")
                                              .html(f + "Моля, изчакайте ..."),
                                          $.ajax({
                                              url: g + "forgot-password",
                                              type: "POST",
                                              data: { mail: e },
                                              success: function (e) {
                                                  "success" === e
                                                      ? ($("#email").val(""),
                                                        $("#fresult")
                                                            .removeClass(
                                                                "error"
                                                            )
                                                            .removeClass(
                                                                "loading"
                                                            )
                                                            .removeClass(
                                                                "success"
                                                            )
                                                            .addClass("success")
                                                            .html(
                                                                w +
                                                                    "Паролата Ви е сменена и изпратена успешно!"
                                                            ))
                                                      : $("#fresult")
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
                                                                b +
                                                                    "Възникна грешка, моля опитайте отново!"
                                                            );
                                              },
                                              error: function () {
                                                  $("#fresult")
                                                      .removeClass("error")
                                                      .removeClass("loading")
                                                      .removeClass("success")
                                                      .addClass("error")
                                                      .html(
                                                          b +
                                                              "Възникна грешка, моля опитайте отново!"
                                                      );
                                              },
                                          }));
                                }),
                            $("#psend-b2b").length > 0 &&
                                $(document).on(
                                    "click",
                                    "#psend-b2b",
                                    function () {
                                        "use strict";
                                        var e = $("#email-b2b").val();
                                        "" === e ||
                                        null == e ||
                                        "undefined" === e
                                            ? ($("#email-b2b")
                                                  .removeClass("error")
                                                  .addClass("error"),
                                              $("#fresult-b2b")
                                                  .removeClass("error")
                                                  .removeClass("success")
                                                  .removeClass("loading")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Моля, въведете вашият e-mail адрес!"
                                                  ))
                                            : e.indexOf("@") < 1 ||
                                              e.lastIndexOf(".") <
                                                  e.indexOf("@") + 2 ||
                                              e.lastIndexOf(".") + 2 >= e.length
                                            ? ($("#email")
                                                  .removeClass("error")
                                                  .addClass("error"),
                                              $("#fresult-b2b")
                                                  .removeClass("error")
                                                  .removeClass("success")
                                                  .removeClass("loading")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Въведете коректен e-mail адрес!"
                                                  ))
                                            : ($("#email-b2b").removeClass(
                                                  "error"
                                              ),
                                              $("#fresult-b2b")
                                                  .removeClass("error")
                                                  .removeClass("success")
                                                  .removeClass("loading")
                                                  .addClass("loading")
                                                  .html(
                                                      f + "Моля, изчакайте ..."
                                                  ),
                                              $.ajax({
                                                  url: g + "forgot-password",
                                                  type: "POST",
                                                  data: { mail: e, b2b: !0 },
                                                  success: function (e) {
                                                      "success" === e
                                                          ? ($("#email").val(
                                                                ""
                                                            ),
                                                            $("#fresult-b2b")
                                                                .removeClass(
                                                                    "error-b2b"
                                                                )
                                                                .removeClass(
                                                                    "loading"
                                                                )
                                                                .removeClass(
                                                                    "success"
                                                                )
                                                                .addClass(
                                                                    "success"
                                                                )
                                                                .html(
                                                                    w +
                                                                        "Изпратен е имейл за рестартиране на паролата!"
                                                                ))
                                                          : $("#fresult")
                                                                .removeClass(
                                                                    "error"
                                                                )
                                                                .removeClass(
                                                                    "loading"
                                                                )
                                                                .removeClass(
                                                                    "success"
                                                                )
                                                                .addClass(
                                                                    "error"
                                                                )
                                                                .html(
                                                                    b +
                                                                        "Възникна грешка, моля опитайте отново!"
                                                                );
                                                  },
                                                  error: function () {
                                                      $("#fresult-b2b")
                                                          .removeClass("error")
                                                          .removeClass(
                                                              "loading"
                                                          )
                                                          .removeClass(
                                                              "success"
                                                          )
                                                          .addClass("error")
                                                          .html(
                                                              b +
                                                                  "Възникна грешка, моля опитайте отново!"
                                                          );
                                                  },
                                              }));
                                    }
                                ),
                            $("div.sigin.b2b a.button").length > 0 &&
                                ($(document).on(
                                    "click",
                                    "div.sigin.b2b a.button.acc-b2b",
                                    O
                                ),
                                $(
                                    "#name, #mail, #phone, #password, #again"
                                ).keypress(function (e) {
                                    13 == e.which && O();
                                })),
                            $("div.sigin a.button").length > 0 &&
                                ($(document).on(
                                    "click",
                                    "div.sigin a.button.acc",
                                    y
                                ),
                                $(
                                    "#name, #mail, #phone, #password, #again"
                                ).keypress(function (e) {
                                    13 == e.which && y();
                                })),
                            $("#reviewsend").length > 0 &&
                                ($("div.add em").hover(
                                    function () {
                                        C($(this).attr("dir"));
                                    },
                                    function () {
                                        C($("#reating").val());
                                    }
                                ),
                                $(document).on(
                                    "click",
                                    "div.add em",
                                    function () {
                                        var e = $(this).attr("dir"),
                                            s = $(this).attr("title");
                                        C(e),
                                            $("#reating").val(e),
                                            $("#startxt").html(s);
                                    }
                                )),
                            $("a.reviews").length > 0 &&
                                $(document).on(
                                    "click",
                                    "a.reviews",
                                    function () {
                                        $("html, body").animate(
                                            {
                                                scrollTop:
                                                    $("#details").offset().top -
                                                    200,
                                            },
                                            "linear",
                                            function () {
                                                $(".tabs a").removeClass(
                                                    "select"
                                                ),
                                                    $(".content").hide(),
                                                    $("#tabtn5").addClass(
                                                        "select"
                                                    ),
                                                    $("#tab5").fadeIn();
                                            }
                                        );
                                    }
                                );
                        var g =
                                document.location.protocol +
                                "//" +
                                self.location.hostname +
                                (location.port
                                    ? ":" + location.port + "/"
                                    : "/"),
                            f =
                                '<img src="' +
                                g +
                                'Images/Icons/load.gif" width="16px" height="16px"  alt="Зареждане ..." />',
                            p =
                                '<img src="' +
                                g +
                                'Images/Icons/send.gif" width="16px" height="16px" alt="Зареждане ..." />',
                            b =
                                '<img src="' +
                                g +
                                'images/error.png" width="18px" height="16px" alt="Грешка: " />',
                            w =
                                '<img src="' +
                                g +
                                'images/success.png" width="18px" height="16px" alt="Успех: " />';
                        function k() {
                            var e = !1,
                                s = $("#user").val(),
                                a = $("#pass").val();
                            "" === s ||
                            null == s ||
                            "undefined" === s ||
                            s.indexOf("@") < 1 ||
                            s.lastIndexOf(".") < s.indexOf("@") + 2 ||
                            s.lastIndexOf(".") + 2 >= s.length
                                ? ((e = !0), $("#user").addClass("error"))
                                : $("#user").removeClass("error"),
                                "" === a || null == a || "undefined" === a
                                    ? ((e = !0), $("#pass").addClass("error"))
                                    : $("#pass").removeClass("error"),
                                e
                                    ? $("#lresult")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля, коригирайте възникналите грешки!"
                                          )
                                    : ($("#lresult")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("loading")
                                          .html(f + "Моля изчакайте ..."),
                                      $.ajax({
                                          url: g + "login",
                                          type: "POST",
                                          data: {
                                              type: "Login",
                                              mail: s,
                                              pass: a,
                                          },
                                          success: function (e) {
                                              "success" == e
                                                  ? window.location.reload(!0)
                                                  : $("#lresult")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("error")
                                                        .html(
                                                            b +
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
                                                      b +
                                                          "Възникна грешка, моля опитайте отново!"
                                                  );
                                          },
                                      }));
                        }
                        function x() {
                            var e = !1,
                                s = $("#b2b-user").val(),
                                a = $("#b2b-pass").val();
                            "" === s ||
                            null == s ||
                            "undefined" === s ||
                            s.indexOf("@") < 1 ||
                            s.lastIndexOf(".") < s.indexOf("@") + 2 ||
                            s.lastIndexOf(".") + 2 >= s.length
                                ? ((e = !0), $("#b2b-user").addClass("error"))
                                : $("#b2b-user").removeClass("error"),
                                "" === a || null == a || "undefined" === a
                                    ? ((e = !0),
                                      $("#b2b-pass").addClass("error"))
                                    : $("#b2b-pass").removeClass("error"),
                                e
                                    ? $("#lresult-b2b")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля, коригирайте възникналите грешки!"
                                          )
                                    : ($("#lresult-b2b")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("loading")
                                          .html(f + "Моля изчакайте ..."),
                                      $.ajax({
                                          url: g + "b2b/login",
                                          type: "POST",
                                          data: {
                                              type: "Login",
                                              mail: s,
                                              pass: a,
                                          },
                                          success: function (e) {
                                              "success" == e
                                                  ? window.location.replace("/")
                                                  : $("#lresult-b2b")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("error")
                                                        .html(
                                                            b +
                                                                "Възникна грешка, моля опитайте отново!"
                                                        );
                                          },
                                          error: function () {
                                              $("#lresult-b2b")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Възникна грешка, моля опитайте отново!"
                                                  );
                                          },
                                      }));
                        }
                        function y() {
                            if ($("#registration").is(":hidden"))
                                $("#registration").animate({
                                    height: "toggle",
                                }),
                                    $(this).html("Създай акаунт");
                            else {
                                var e = !1,
                                    s = $("#name").val(),
                                    a = $("#mail").val(),
                                    r = $("#phone").val(),
                                    o = $("#password").val(),
                                    l = $("#again").val();
                                "" === s || null == s || "undefined" === s
                                    ? ((e = !0), $("#name").addClass("error"))
                                    : $("#name").removeClass("error"),
                                    "" === a ||
                                    null == a ||
                                    "undefined" === a ||
                                    a.indexOf("@") < 1 ||
                                    a.lastIndexOf(".") < a.indexOf("@") + 2 ||
                                    a.lastIndexOf(".") + 2 >= a.length
                                        ? ((e = !0),
                                          $("#mail").addClass("error"))
                                        : $("#mail").removeClass("error"),
                                    "" === r || null == r || "undefined" === r
                                        ? ((e = !0),
                                          $("#phone").addClass("error"))
                                        : $("#phone").removeClass("error"),
                                    "" === o || null == o || "undefined" === o
                                        ? ((e = !0),
                                          $("#password").addClass("error"))
                                        : $("#password").removeClass("error"),
                                    "" === l || null == l || "undefined" === l
                                        ? ((e = !0),
                                          $("#again").addClass("error"))
                                        : $("#again").removeClass("error"),
                                    o.length > 0 &&
                                        l.length > 0 &&
                                        (o !== l
                                            ? ((e = !0),
                                              $("#password").addClass("error"),
                                              $("#again").addClass("error"))
                                            : ($("#password").removeClass(
                                                  "error"
                                              ),
                                              $("#again").removeClass(
                                                  "error"
                                              ))),
                                    e
                                        ? $("#sresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("error")
                                              .html(
                                                  b +
                                                      "Моля, коригирайте възникналите грешки!"
                                              )
                                        : ($("#sresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("loading")
                                              .html(f + "Моля изчакайте ..."),
                                          $.ajax({
                                              url: g + "register",
                                              type: "POST",
                                              data: {
                                                  name: s,
                                                  mail: a,
                                                  phone: r,
                                                  password: o,
                                                  newsletter: $("#subscrib").is(
                                                      ":checked"
                                                  )
                                                      ? "add"
                                                      : "",
                                              },
                                              success: function (e) {
                                                  "success" === e
                                                      ? (fbq(
                                                            "track",
                                                            "CompleteRegistration",
                                                            {
                                                                value: 0,
                                                                currency: "EUR",
                                                                content_name:
                                                                    "Signup",
                                                                status: "complete",
                                                            }
                                                        ),
                                                        window.location.reload(
                                                            !0
                                                        ))
                                                      : $("#sresult")
                                                            .removeClass(
                                                                "error"
                                                            )
                                                            .removeClass(
                                                                "success"
                                                            )
                                                            .removeClass(
                                                                "loading"
                                                            )
                                                            .addClass("error")
                                                            .html(
                                                                "registered" ===
                                                                    e
                                                                    ? b +
                                                                          "Вече имате създаден профил в нашия сайт!"
                                                                    : b +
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
                                                          b +
                                                              "Възникна грешка, моля опитайте отново!"
                                                      );
                                              },
                                          }));
                            }
                            $("#edit").length > 0 &&
                                ($(document).on("click", "#edit", T),
                                $("#name, #surname, #mail, #phone").keypress(
                                    function (e) {
                                        13 === e.which && T();
                                    }
                                ));
                        }
                        function O() {
                            if ($("#registration-b2b").is(":hidden"))
                                $("#registration-b2b").animate({
                                    height: "toggle",
                                }),
                                    $(this).html("Създай акаунт");
                            else {
                                var e = !1,
                                    s = $("#name-b2b").val(),
                                    a = $("#mail-b2b").val(),
                                    r = $("#phone-b2b").val(),
                                    o = $("#password-b2b").val(),
                                    l = $("#again-b2b").val();
                                "" === s || null == s || "undefined" === s
                                    ? ((e = !0),
                                      $("#name-b2b").addClass("error"))
                                    : $("#name-b2b").removeClass("error"),
                                    "" === a ||
                                    null == a ||
                                    "undefined" === a ||
                                    a.indexOf("@") < 1 ||
                                    a.lastIndexOf(".") < a.indexOf("@") + 2 ||
                                    a.lastIndexOf(".") + 2 >= a.length
                                        ? ((e = !0),
                                          $("#mail-b2b").addClass("error"))
                                        : $("#mail-b2b").removeClass("error"),
                                    "" === r || null == r || "undefined" === r
                                        ? ((e = !0),
                                          $("#phone-b2b").addClass("error"))
                                        : $("#phone-b2b").removeClass("error"),
                                    "" === o || null == o || "undefined" === o
                                        ? ((e = !0),
                                          $("#password-b2b").addClass("error"))
                                        : $("#password-b2b").removeClass(
                                              "error"
                                          ),
                                    "" === l || null == l || "undefined" === l
                                        ? ((e = !0),
                                          $("#again-b2b").addClass("error"))
                                        : $("#again-b2b").removeClass("error"),
                                    o.length > 0 &&
                                        l.length > 0 &&
                                        (o !== l
                                            ? ((e = !0),
                                              $("#password-b2b").addClass(
                                                  "error"
                                              ),
                                              $("#again-b2b").addClass("error"))
                                            : ($("#password-b2b").removeClass(
                                                  "error"
                                              ),
                                              $("#again-b2b").removeClass(
                                                  "error"
                                              ))),
                                    e
                                        ? $("#sresult-b2b")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("error")
                                              .html(
                                                  b +
                                                      "Моля, коригирайте възникналите грешки!"
                                              )
                                        : ($("#sresult")
                                              .removeClass("error")
                                              .removeClass("success")
                                              .removeClass("loading")
                                              .addClass("loading")
                                              .html(f + "Моля изчакайте ..."),
                                          $.ajax({
                                              url: g + "register",
                                              type: "POST",
                                              data: {
                                                  name: s,
                                                  mail: a,
                                                  phone: r,
                                                  password: o,
                                                  newsletter: $(
                                                      "#subscrib-b2b"
                                                  ).is(":checked")
                                                      ? "add"
                                                      : "",
                                              },
                                              success: function (e) {
                                                  "success" === e
                                                      ? (fbq(
                                                            "track",
                                                            "CompleteRegistration",
                                                            {
                                                                value: 0,
                                                                currency: "EUR",
                                                                content_name:
                                                                    "Signup",
                                                                status: "complete",
                                                            }
                                                        ),
                                                        window.location.reload(
                                                            !0
                                                        ))
                                                      : $("#sresult-b2b")
                                                            .removeClass(
                                                                "error"
                                                            )
                                                            .removeClass(
                                                                "success"
                                                            )
                                                            .removeClass(
                                                                "loading"
                                                            )
                                                            .addClass("error")
                                                            .html(
                                                                "registered" ===
                                                                    e
                                                                    ? b +
                                                                          "Вече имате създаден профил в нашия сайт!"
                                                                    : b +
                                                                          "Възникна грешка, моля опитайте отново!"
                                                            );
                                              },
                                              error: function () {
                                                  $("#sresult-b2b")
                                                      .removeClass("error")
                                                      .removeClass("success")
                                                      .removeClass("loading")
                                                      .addClass("error")
                                                      .html(
                                                          b +
                                                              "Възникна грешка, моля опитайте отново!"
                                                      );
                                              },
                                          }));
                            }
                            $("#edit").length > 0 &&
                                ($(document).on("click", "#edit", T),
                                $("#name, #surname, #mail, #phone").keypress(
                                    function (e) {
                                        13 === e.which && T();
                                    }
                                ));
                        }
                        function T() {
                            "use strict";
                            var e = !1,
                                s = $("#name").val(),
                                a = $("#surname").val(),
                                r = $("#mail").val(),
                                o = $("#phone").val();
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
                                "" === o || null == o || "undefined" === o
                                    ? ((e = !0), $("#phone").addClass("error"))
                                    : $("#phone").removeClass("error"),
                                e
                                    ? $("#cresult")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля, корегирайте възникналите грешки!"
                                          )
                                    : ($("#cresult")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("loading")
                                          .html(f + "Моля, изчакайте ..."),
                                      $.ajax({
                                          url:
                                              g + "Functions/Requests/edit.php",
                                          type: "POST",
                                          data: {
                                              name: s,
                                              surname: a,
                                              mail: r,
                                              phone: o,
                                          },
                                          success: function (e) {
                                              "success" === e
                                                  ? $("#cresult")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("success")
                                                        .html(
                                                            w +
                                                                "Вашите данни са успешно редактирани!"
                                                        )
                                                  : $("#cresult")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("error")
                                                        .html(
                                                            "registered" === e
                                                                ? b +
                                                                      "Въведеният e-mail се използва от друг потребител!"
                                                                : b +
                                                                      "Грешка, моля опитайте отново!"
                                                        );
                                          },
                                          error: function () {
                                              $("#cresult")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Грешка, моля опитайте отново!"
                                                  );
                                          },
                                      }));
                        }
                        function S() {
                            "use strict";
                            var e = !1,
                                s = $("#newsletter").val();
                            ("" === s &&
                                null === s &&
                                void 0 === s &&
                                "undefined" === s) ||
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
                                          .html(
                                              b +
                                                  "Моля, корегирайте възникналите грешки!"
                                          )
                                    : ($("#nresults")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("loading")
                                          .html(p + "Моля, изчакайте ..."),
                                      $.ajax({
                                          url: g + "newsletter",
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
                                                            w +
                                                                "Успешно записване за е-бюлетин!"
                                                        ))
                                                  : $("#nresults")
                                                        .removeClass("error")
                                                        .removeClass("loading")
                                                        .removeClass("success")
                                                        .addClass("error")
                                                        .html(
                                                            "duplicate" === e
                                                                ? b +
                                                                      "Вече сте записан за е-бюлетин!"
                                                                : b +
                                                                      "Грешка, моля опитайте отново!"
                                                        );
                                          },
                                          error: function () {
                                              $("#nresults")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Грешка, моля опитайте отново!"
                                                  );
                                          },
                                      }));
                        }
                        function _() {
                            var e = !1,
                                s = $("#theme").val(),
                                a = $("#subject").val(),
                                r = $("#other").val(),
                                o = $("#name").val(),
                                l =
                                    ($("#company").val(),
                                    $("#phone").val(),
                                    $("#email").val()),
                                t =
                                    ($("#state").val(),
                                    $("#city").val(),
                                    $("#zip").val(),
                                    $("#address").val(),
                                    $("#text").val());
                            "" === s || null == s || "undefined" === s
                                ? ((e = !0),
                                  $("#theme").parent(".slct").addClass("error"))
                                : $("#theme")
                                      .parent(".slct")
                                      .removeClass("error"),
                                "" === a ||
                                null == a ||
                                "undefined" === a ||
                                0 === a ||
                                "0" === a
                                    ? ((e = !0),
                                      $("#subject")
                                          .parent(".slct")
                                          .addClass("error"))
                                    : $("#subject")
                                          .parent(".slct")
                                          .removeClass("error"),
                                "other" === a &&
                                    ("" === r ||
                                    null == r ||
                                    "undefined" === r ||
                                    0 === r ||
                                    "0" === r
                                        ? ((e = !0),
                                          $("#other").addClass("error"))
                                        : $("#other").removeClass("error")),
                                "" === o || null == o || "undefined" === o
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
                                "" === t || null == t || "undefined" === t
                                    ? ((e = !0), $("#text").addClass("error"))
                                    : $("#text").removeClass("error"),
                                $("#accept").is(":checked")
                                    ? $("#accept")
                                          .parent(".checkbox")
                                          .removeClass("error")
                                    : ((e = !0),
                                      $("#accept")
                                          .parent(".checkbox")
                                          .addClass("error")),
                                "" == grecaptcha.getResponse()
                                    ? ((e = !0),
                                      $("#scode").css("color", "#c30027"))
                                    : $("#scode").css("color", "#222222"),
                                e
                                    ? $("#result")
                                          .removeClass("error")
                                          .removeClass("loading")
                                          .removeClass("success")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля коригирайте възникналите грешки!"
                                          )
                                    : ($("#result")
                                          .removeClass("error")
                                          .removeClass("loading")
                                          .removeClass("success")
                                          .addClass("loading")
                                          .html(p + "Моля изчакайте ..."),
                                      $("#contactform").submit());
                        }
                        function j() {
                            var e = !1,
                                s = $("input[name=reason]:checked").val(),
                                a = $("#name").val(),
                                r = $("#company").val(),
                                o = $("#phone").val(),
                                l = $("#mail").val(),
                                t = $("#date").val(),
                                n = $("#number").val(),
                                i = $("#item").val(),
                                d = $("#codenumber").val(),
                                c = $("#text").val();
                            "" === s || null == s || "undefined" === s
                                ? ((e = !0),
                                  $("#reason").css("color", "#c30027"))
                                : $("#reason").css("color", "#111111"),
                                "" === a || null == a || "undefined" === a
                                    ? ((e = !0), $("#name").addClass("error"))
                                    : $("#name").removeClass("error"),
                                "" === o || null == o || "undefined" === o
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
                                "" === t || null == t || "undefined" === t
                                    ? ((e = !0), $("#date").addClass("error"))
                                    : $("#date").removeClass("error"),
                                "" === n || null == n || "undefined" === n
                                    ? ((e = !0), $("#number").addClass("error"))
                                    : $("#number").removeClass("error"),
                                "" === i || null == i || "undefined" === i
                                    ? ((e = !0), $("#item").addClass("error"))
                                    : $("#item").removeClass("error"),
                                "" === d || null == d || "undefined" === d
                                    ? ((e = !0),
                                      $("#codenumber").addClass("error"))
                                    : $("#codenumber").removeClass("error"),
                                "" === c || null == c || "undefined" === c
                                    ? ((e = !0), $("#text").addClass("error"))
                                    : $("#text").removeClass("error"),
                                $("#accept").is(":checked")
                                    ? $("#accept")
                                          .parent(".checkbox")
                                          .removeClass("error")
                                    : ((e = !0),
                                      $("#accept")
                                          .parent(".checkbox")
                                          .addClass("error")),
                                "" == grecaptcha.getResponse()
                                    ? ((e = !0),
                                      $("#captcha").css("color", "#c30027"))
                                    : $("#captcha").css("color", "#222222"),
                                e
                                    ? $("#result")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("error")
                                          .html(
                                              b +
                                                  "Моля, коригирайте възникналите грешки!"
                                          )
                                    : ($("#result")
                                          .removeClass("error")
                                          .removeClass("success")
                                          .removeClass("loading")
                                          .addClass("loading")
                                          .html(f + "Моля, изчакайте ..."),
                                      $.ajax({
                                          url:
                                              g +
                                              "Functions/Requests/guaranty.php",
                                          type: "POST",
                                          data: {
                                              reason: s,
                                              name: a,
                                              company: r,
                                              phone: o,
                                              mail: l,
                                              date: t,
                                              number: n,
                                              item: i,
                                              code: d,
                                              text: c,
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
                                                            .removeClass(
                                                                "error"
                                                            )
                                                            .val(""),
                                                        $("#accept").prop(
                                                            "checked",
                                                            !1
                                                        ),
                                                        $("#result")
                                                            .addClass("success")
                                                            .html(
                                                                w +
                                                                    "Заявката за връщане на закупения продукт е изпратена успешно!"
                                                            ))
                                                      : $("result")
                                                            .addClass("error")
                                                            .html(
                                                                b +
                                                                    "Възникна грешка, моля опитайте отново!"
                                                            );
                                          },
                                          error: function () {
                                              $("#result")
                                                  .removeClass("error")
                                                  .removeClass("loading")
                                                  .removeClass("success")
                                                  .addClass("error")
                                                  .html(
                                                      b +
                                                          "Възникна грешка, моля опитайте отново!"
                                                  );
                                          },
                                      }));
                        }
                        $(document).on("click", "a.like", function () {
                            var e = $(this).attr("rev"),
                                s = $(this).attr("data-name");
                            $(this)
                                .removeClass("yes")
                                .removeClass("no")
                                .html(f),
                                $.ajax({
                                    url: g + "items/like",
                                    type: "POST",
                                    data: { id: e },
                                    success: function (a) {
                                        "no" == a || "yes" == a
                                            ? "yes" == a
                                                ? ($("a.like")
                                                      .removeClass("yes")
                                                      .removeClass("no")
                                                      .addClass(a)
                                                      .html(
                                                          "<em></em>Продуктът е харесан"
                                                      ),
                                                  fbq(
                                                      "track",
                                                      "AddToWishlist",
                                                      {
                                                          content_name: s,
                                                          content_ids: [e],
                                                          content_type:
                                                              "product",
                                                      }
                                                  ))
                                                : $("a.like")
                                                      .removeClass("yes")
                                                      .removeClass("no")
                                                      .addClass(a)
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
                            $(document).on("click", "a.like-b2b", function () {
                                var e = $(this).attr("rev"),
                                    s = $(this).attr("data-name");
                                $(this)
                                    .removeClass("yes")
                                    .removeClass("no")
                                    .html(f),
                                    $.ajax({
                                        url: g + "items/like",
                                        type: "POST",
                                        data: { id: e },
                                        success: function (a) {
                                            "no" == a || "yes" == a
                                                ? "yes" == a
                                                    ? ($("a.like-b2b")
                                                          .removeClass("yes")
                                                          .removeClass("no")
                                                          .addClass(a)
                                                          .html(
                                                              '<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n                                </svg>\n                                Продуктът е добавен в избрани'
                                                          ),
                                                      fbq(
                                                          "track",
                                                          "AddToWishlist",
                                                          {
                                                              content_name: s,
                                                              content_ids: [e],
                                                              content_type:
                                                                  "product",
                                                          }
                                                      ))
                                                    : $("a.like-b2b")
                                                          .removeClass("yes")
                                                          .removeClass("no")
                                                          .addClass(a)
                                                          .html(
                                                              '<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n                                </svg>\n                                Добави в избрани'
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
                            $("#newsletter").keypress(function (e) {
                                13 === e.which && S();
                            }),
                            $(document).on("click", "#nsend", S),
                            $(document).on("click", "#csend", _),
                            $(
                                "#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address"
                            ).keypress(function (e) {
                                13 == e.which && _();
                            }),
                            $("#gsend").length > 0 &&
                                ($(document).on("click", "#gsend", j),
                                $(
                                    "#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text"
                                ).keypress(function (e) {
                                    13 == e.which && j();
                                }));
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
                                $(this).addClass("active");
                        })(
                            window,
                            document,
                            "script",
                            "https://connect.facebook.net/en_US/fbevents.js"
                        ),
                    fbq("init", "872783643158228"),
                    fbq("track", "PageView"),
                    $(document).ready(function () {
                        $(".clever-link").click(function () {
                            return window.open($(this).data("link"), "_blank");
                        }),
                            $("#cookieAlert") ||
                                $("main").removeClass("cookie"),
                            $("#close-cookie").click(function () {
                                $("#cookieAlert").removeClass("show"),
                                    setTimeout(function () {
                                        var e = $("header").css("height");
                                        if (
                                            ($("main").css("padding-top", e),
                                            $(window).width() < 567)
                                        ) {
                                            $(".price-details.dynamic").css(
                                                "margin-bottom",
                                                "2rem"
                                            );
                                            $(".primary-btn.dynamic").css(
                                                "bottom",
                                                "8rem"
                                            );
                                        }
                                    }, 300);
                            });
                    }),
                    $(window).scroll(function () {
                        $(this).scrollTop() > 40
                            ? $(".cookiealert").removeClass("scroll")
                            : $(".cookiealert").addClass("scroll");
                    }),
                    $(document).ready(function () {
                        $("#count-down-timer") &&
                            e($("#count-down-timer").data("date"));
                    });
            },
            9315: () => {},
            2241: () => {},
            5445: () => {},
            8056: () => {},
            7967: () => {},
            2044: () => {},
            9844: () => {},
            8301: () => {},
            7759: () => {},
            7427: () => {},
            5386: () => {},
            1985: () => {},
            2110: () => {},
            5813: () => {},
            5180: () => {},
            9236: () => {},
            4471: () => {},
        },
        a = {};
    function r(e) {
        var o = a[e];
        if (void 0 !== o) return o.exports;
        var l = (a[e] = { exports: {} });
        return s[e](l, l.exports, r), l.exports;
    }
    (r.m = s),
        (e = []),
        (r.O = (s, a, o, l) => {
            if (!a) {
                var t = 1 / 0;
                for (c = 0; c < e.length; c++) {
                    for (var [a, o, l] = e[c], n = !0, i = 0; i < a.length; i++)
                        (!1 & l || t >= l) &&
                        Object.keys(r.O).every((e) => r.O[e](a[i]))
                            ? a.splice(i--, 1)
                            : ((n = !1), l < t && (t = l));
                    if (n) {
                        e.splice(c--, 1);
                        var d = o();
                        void 0 !== d && (s = d);
                    }
                }
                return s;
            }
            l = l || 0;
            for (var c = e.length; c > 0 && e[c - 1][2] > l; c--)
                e[c] = e[c - 1];
            e[c] = [a, o, l];
        }),
        (r.o = (e, s) => Object.prototype.hasOwnProperty.call(e, s)),
        (() => {
            var e = {
                870: 0,
                379: 0,
                644: 0,
                112: 0,
                761: 0,
                170: 0,
                767: 0,
                827: 0,
                662: 0,
                680: 0,
                332: 0,
                246: 0,
                532: 0,
                930: 0,
                518: 0,
                915: 0,
                475: 0,
                288: 0,
            };
            r.O.j = (s) => 0 === e[s];
            var s = (s, a) => {
                    var o,
                        l,
                        [t, n, i] = a,
                        d = 0;
                    if (t.some((s) => 0 !== e[s])) {
                        for (o in n) r.o(n, o) && (r.m[o] = n[o]);
                        if (i) var c = i(r);
                    }
                    for (s && s(a); d < t.length; d++)
                        (l = t[d]), r.o(e, l) && e[l] && e[l][0](), (e[l] = 0);
                    return r.O(c);
                },
                a = (self.webpackChunk = self.webpackChunk || []);
            a.forEach(s.bind(null, 0)), (a.push = s.bind(null, a.push.bind(a)));
        })(),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(4807)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(5813)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(5180)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(9236)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(4471)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(9315)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(2241)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(5445)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(8056)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(7967)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(2044)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(9844)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(8301)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(7759)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(7427)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(5386)
        ),
        r.O(
            void 0,
            [
                379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
                518, 915, 475, 288,
            ],
            () => r(1985)
        );
    var o = r.O(
        void 0,
        [
            379, 644, 112, 761, 170, 767, 827, 662, 680, 332, 246, 532, 930,
            518, 915, 475, 288,
        ],
        () => r(2110)
    );
    o = r.O(o);
})();
