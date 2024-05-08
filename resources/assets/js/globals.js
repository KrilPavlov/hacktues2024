$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

// Countdown Timer
$(document).ready(function () {
    if ($("#count-down-timer")) {
        let countdownTo = $("#count-down-timer").data("date");
        countDownTimer(countdownTo);
    }
});

// $(document).ready(function () {
//     const header = $("header");
//     let headerHight = header.css("height");
//     $("main").css("padding-top", headerHight);
//     if ($(window).width() < 567) {
//         let mb = "12rem";
//         $(".price-details.dynamic").css("margin-bottom", mb);
//         $(".primary-btn.dynamic").css("bottom", headerHight);
//     }

//     if ($(".form-group input").val() != "") {
//         $(".form-group input").addClass("has-content");
//     } else {
//         $(".form-group input").removeClass("has-content");
//     }

//     $("#brand").on("change", function () {
//         if ($("#brand").val() != "") {
//             $(".select-container").removeClass("disabled");
//         }
//     });

//     if ($("textarea").val() != "") {
//         $("textarea").addClass("has-content");
//     } else {
//         $("textarea").removeClass("has-content");
//     }

//     if ($("#borica-form").length) {
//         $("#borica-form").submit();
//     }

//     $(function () {
//         $(".lazy").Lazy();
//     });

//     // Form
//     $(".search-input input").keyup(function () {
//         if ($(this).val() != "") {
//             $(".autocomplete").addClass("show");
//             $(".search-input .search").addClass("active");
//         } else {
//             $(".autocomplete").removeClass("show");
//             $(".search-input .search").removeClass("active");
//         }
//     });

//     // Input labels
//     $(".form-group input, textarea").focusout(function () {
//         if ($(this).val() != "") {
//             $(this).addClass("has-content");
//         } else {
//             $(this).removeClass("has-content");
//         }
//     });

//     // Toggle classes
//     $(".basket-btn").on("click", function () {
//         $(".basket").toggleClass("show");
//     });
//     $(".basket-btn-m").on("click", function () {
//         $(".basket").toggleClass("show");
//         $("body").toggleClass("stop-scrolling");
//         $("html").toggleClass("stop-scrolling");
//     });
//     $(".close").on("click", function () {
//         $(".basket").removeClass("show");
//         $("body").removeClass("open-dropdown-m");
//     });
//     $(".loggedin-con").on("click", function () {
//         $(this).toggleClass("show");
//     });
//     $(".loggedin").on("click", function () {
//         $(this).toggleClass("show");
//     });
//     $(".burgur-menu").on("click", function () {
//         $("header").toggleClass("active");
//         $("nav").toggleClass("active");
//         $("body").toggleClass("stop-scrolling");
//         $("html").toggleClass("stop-scrolling");
//     });
//     $(".cat-cont").on("click", function (e) {
//         $(this).toggleClass("active");
//     });
//     $(".close-category").on("click", function () {
//         $(".cat-cont.actite").removeClass("active");
//     });
//     $(".category").on("click", function () {
//         $(this).toggleClass("active");
//         $(".cat-cont").toggleClass("active");
//     });
//     $("#more").on("click", function () {
//         $(this).toggleClass("active");
//         $("#all.content").toggleClass("active");
//     });
//     $("#scount").on("click", function () {
//         $("#content.content").toggleClass("active");
//     });

//     // Aside filters listing page
//     $("#morecatdesc").on("click", function () {
//         $(".categorydescription").toggleClass("cut");
//         $(".hide-mes").toggleClass("hide");
//         $(".show-mes").toggleClass("show");
//     });
//     $("#morebrands").on("click", function () {
//         $(".height.brands").toggleClass("cut");
//         $(".hide-m-b").toggleClass("hide");
//         $(".show-m-b").toggleClass("show");
//     });
//     $("#moremanufacturer").on("click", function () {
//         $(".height.manu").toggleClass("cut");
//         $(".hide-ma-b").toggleClass("hide");
//         $(".show-ma-b").toggleClass("show");
//     });
//     $("#moremodels").on("click", function () {
//         $(".height.models").toggleClass("cut");
//         $(".hide-m-m").toggleClass("hide");
//         $(".show-m-m").toggleClass("show");
//     });
//     $("#morecategories").on("click", function () {
//         $(".height.category").toggleClass("cut");
//         $(".hide-m-c").toggleClass("hide");
//         $(".show-m-c").toggleClass("show");
//     });
//     $(".showmore").on("click", function () {
//         $("ul.height.filter").toggleClass("sh");
//         $(".hide-f-f").toggleClass("hide");
//         $(".show-f-f").toggleClass("show");
//     });

//     // Dynamic filters
//     $(".height.filter").each(function () {
//         if ($(this).height() > 250) {
//             $(this).addClass("cut");
//         } else {
//             $(this).next().toggleClass("hide");
//         }
//     });
//     // Dynamic filters

//     if ($("#manu-cat").children().length < 10) {
//         $("#manu-cat").addClass("fixed-height");
//         $("#moremanufacturer.cat").addClass("hide-btn");
//     } else {
//         $("#manu-cat").removeClass("fixed-height");
//     }
//     if ($("#cat-h").children().length < 10) {
//         $("#cat-h").addClass("fixed-height");
//         $("#morecategories.cat").addClass("hide-btn");
//     } else {
//         $("#cat-h").removeClass("fixed-height");
//     }
//     if ($("#brand-cat").children().length < 10) {
//         $("#brand-cat").addClass("fixed-height");
//         $("#morebrands.cat").addClass("hide-btn");
//     } else {
//         $("#brand-cat").removeClass("fixed-height");
//     }

//     // Filter on mobile
//     $("a.filters").on("click", function () {
//         $("aside#filters").toggleClass("show");
//     });

//     function sendAddres() {
//         document.getElementById("add-address-form").submit();
//     }

//     // Profile address edit
//     $("input[name=type]").change(function () {
//         1 == $("input[name=type]:checked").val()
//             ? $("#company, #vat").show()
//             : $("#company, #vat").hide();
//     });
//     $(document).on("click", "#addresend", function () {
//         $("#addresadd").is(":hidden")
//             ? $("#addresadd").animate({ height: "toggle" })
//             : sendAddres();
//     });

//     if ($("a.remove").length > 0) {
//         $(document).on("click", "a.remove", function () {
//             var a = $(this).attr("rev"),
//                 b = $(this).attr("rel");
//             swal(
//                 {
//                     title: "\u0421\u0438\u0433\u0443\u0440\u043d\u0438 \u043b\u0438 \u0441\u0442\u0435?",
//                     text: "\u041d\u044f\u043c\u0430 \u0434\u0430 \u043c\u043e\u0436\u0435 \u0434\u0430 \u0433\u043e \u0432\u044a\u0437\u0442\u0430\u043d\u043e\u0432\u0438\u0442\u0435 \u0441\u043b\u0435\u0434 \u0438\u0437\u0442\u0440\u0438\u0432\u0430\u043d\u0435\u0442\u043e!",
//                     icon: "warning",
//                     showCancelButton: !0,
//                     confirmButtonColor: "#2bae21",
//                     confirmButtonText:
//                         "\u0414\u0430, \u0441\u0438\u0433\u0443\u0440\u0435\u043d \u0441\u044a\u043c!",
//                     cancelButtonText:
//                         "\u041d\u0435, \u0441\u0433\u0440\u0435\u0448\u0438\u0445!",
//                     closeOnConfirm: !1,
//                 },
//                 function () {
//                     $.ajax({
//                         url: siteDir + "profil/adresi/delete/" + b + "/" + a,
//                         type: "POST",
//                         data: {
//                             operation: "delete",
//                             _method: "DELETE",
//                             id: a,
//                             type: b,
//                         },
//                         success: function (a) {
//                             "success" == a
//                                 ? window.location.reload(!0)
//                                 : swal({
//                                       title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                                       text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                                       type: "error",
//                                       showCancelButton: !1,
//                                       showConfirmButton: !1,
//                                       allowOutsideClick: !0,
//                                   });
//                         },
//                         error: function () {
//                             swal({
//                                 title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                                 text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                                 type: "error",
//                                 showCancelButton: !1,
//                                 showConfirmButton: !1,
//                                 allowOutsideClick: !0,
//                             });
//                         },
//                     });
//                 }
//             );
//         });
//     }

//     function sendSms() {
//         var a = false,
//             b = $("#call").attr("dir"),
//             c = $("#person").val(),
//             d = $("#sms").val(),
//             e = Array(),
//             f = $("#fast_email").val(),
//             g = $("#fast_address").val(),
//             quantity = $("#fast_quantity").val();

//         $("#color").length > 0 && e.push($("#color").val()),
//             $("input.types").length > 0 &&
//                 $("input.types").each(function () {
//                     e.push($(this).val());
//                 }),
//             "" === c || null === c || void 0 === c || "undefined" === c
//                 ? ((a = !0), $("#person").addClass("error"))
//                 : $("#person").removeClass("error"),
//             "" === d || null === d || void 0 === d || "undefined" === d
//                 ? ((a = !0), $("#sms").addClass("error"))
//                 : $("#sms").removeClass("error"),
//             "" === f || null === f || void 0 === f || "undefined" === f
//                 ? ((a = !0), $("#fast_email").addClass("error"))
//                 : $("#fast_email").removeClass("error"),
//             "" === g || null === g || void 0 === g || "undefined" === g
//                 ? ((a = !0), $("#fast_address").addClass("error"))
//                 : $("#fast_address").removeClass("error"),
//             a
//                 ? $("#smsresult")
//                       .removeClass("error")
//                       .removeClass("loading")
//                       .removeClass("success")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#smsresult")
//                       .removeClass("error")
//                       .removeClass("loading")
//                       .removeClass("success")
//                       .addClass("loading")
//                       .html(
//                           loadIcon +
//                               "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   quantity == null || quantity == "" || quantity < 1
//                       ? $("#fast_quantity").addClass("error")
//                       : $("#fast_quantity").removeClass("error"),
//                   $.ajax({
//                       url: siteDir + "orders/fast",
//                       type: "POST",
//                       data: {
//                           id: b,
//                           person: c,
//                           number: d,
//                           email: f,
//                           address: g,
//                           quantity: quantity,
//                           options: JSON.stringify(e),
//                       },
//                       success: function (a) {
//                           console.log(a);
//                           if ("success" === a) {
//                               window.location.href =
//                                   $("#call").attr("data-route");
//                               $(
//                                   "#person,#sms,#fast_email,#fast_address,#fast_quantity"
//                               ).val(""),
//                                   fbq(
//                                       "track",
//                                       "Purchase",
//                                       {
//                                           content_ids: [b],
//                                           content_type: "product",
//                                           value: $("#price").val(),
//                                           currency: "BGN",
//                                       },
//                                       $("#smsresult")
//                                           .removeClass("error")
//                                           .removeClass("success")
//                                           .removeClass("loading")
//                                           .addClass("success")
//                                   );

//                               toastMsg(
//                                   "success",
//                                   successIcon,
//                                   "Вашата поръчка е приета!"
//                               );
//                           } else {
//                               $("#smsresult")
//                                   .removeClass("error")
//                                   .removeClass("success")
//                                   .removeClass("loading")
//                                   .addClass("error");
//                               toastMsg("error", errorIcon, a.error);
//                           }

//                           // Close popup
//                           $.fancybox.close();
//                           setTimeout(() => detachToast(), 10000);
//                       },
//                       error: function (a) {
//                           $("#smsresult")
//                               .removeClass("error")
//                               .removeClass("success")
//                               .removeClass("loading")
//                               .addClass("error");
//                           $.fancybox.update();
//                           $.fancybox.close();
//                           toastMsg(
//                               "error",
//                               errorIcon,
//                               "Възникна грешка, моля опитайте отново"
//                           );
//                           setTimeout(() => detachToast(), 10000);
//                       },
//                   }));
//     }

//     // Toast notification for successful, error or warning msg
//     // classState options are -> success, error, warning
//     function toastMsg(classState, icon, msg) {
//         const $toast = $(
//             `<div class="js-toast-msg ${classState}">${icon} ${msg}</div>`
//         );
//         const $header = $("header");
//         $header.append($toast);
//     }
//     function detachToast() {
//         $(".js-toast-msg").detach();
//     }
//     if ($("#call").length > 0) {
//         $(document).on("click", "#call", function () {
//             var a = !1;
//             if ($("#color").length > 0) {
//                 var b = $("#color").val();
//                 "" == b ||
//                 null == b ||
//                 void 0 == b ||
//                 "undefined" == b ||
//                 0 == b ||
//                 "0" == b
//                     ? ((a = !0), $("#cresult").css("color", "#c30027"))
//                     : $("#cresult").css("color", "#000000");
//             }
//             $("input.types").length > 0 &&
//                 $("input.types").each(function () {
//                     var b = "#name" + $(this).attr("data-id").replace("#", ""),
//                         c = $(this).val();
//                     "" == c ||
//                     null == c ||
//                     void 0 == c ||
//                     "undefined" == c ||
//                     0 == c ||
//                     "0" == c
//                         ? ((a = !0), $(b).css("color", "#c30027"))
//                         : $(b).css("color", "#000000");
//                 }),
//                 a
//                     ? $("#result")
//                           .removeClass("error")
//                           .removeClass("loading")
//                           .removeClass("success")
//                           .addClass("error")
//                           .html(
//                               errorIcon +
//                                   "\u041c\u043e\u043b\u044f, \u043e\u0442\u0441\u0442\u0440\u0430\u043d\u0435\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                           )
//                     : ($("#result")
//                           .removeClass("error")
//                           .removeClass("loading")
//                           .removeClass("success")
//                           .addClass("loading")
//                           .html(
//                               loadIcon +
//                                   "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                           ),
//                       $.fancybox.open({
//                           src: '<div class="sms"><div class="title">\u0411\u044a\u0440\u0437\u0430 \u043f\u043e\u0440\u044a\u0447\u043a\u0430</div>Въведете вашите данни и финализирайте с бутона ПОРЪЧАЙ<br /><input type="text" id="person" placeholder="\u0412\u0430\u0448\u0435\u0442\u043e \u0438\u043c\u0435" /><input type="text" id="sms" placeholder="\u0422\u0435\u043b\u0435\u0444\u043e\u043d \u0437\u0430 \u0432\u0440\u044a\u0437\u043a\u0430" /><input type="email" id="fast_email" placeholder="Имейл" /><input type="text" id="fast_address" placeholder="Данни за доставка" /><input type="number" id="fast_quantity" placeholder="Количество" value="" /><span id="smsresult"></span><a id="now" class="btn">\u041f\u043e\u0440\u044a\u0447\u0430\u0439</a></div>',
//                           type: "html",
//                           opts: {
//                               afterLoad: function () {
//                                   $("#result")
//                                       .removeClass("error")
//                                       .removeClass("loading")
//                                       .removeClass("success")
//                                       .html("");
//                               },
//                           },
//                       })),
//                 $("#sms").keypress(function (a) {
//                     13 === a.which && sendSms();
//                 });
//         });

//         $(document).on("click", "#now", sendSms);
//     }

//     // Login
//     $("a.forgot").length > 0 &&
//         $(document).on("click", "a.forgot", function () {
//             $("#forgot").is(":hidden") &&
//                 ($("#forgot").animate({ height: "toggle" }),
//                 $("a.forgot").animate({ opacity: 0 }));
//         });

//     $("a.forgot-b2b").length > 0 &&
//         $(document).on("click", "a.forgot-b2b", function () {
//             $("#forgot-b2b").is(":hidden") &&
//                 ($("#forgot-b2b").animate({ height: "toggle" }),
//                 $("a.forgot-b2b").animate({ opacity: 0 }));
//         });

//     $("a.regist").on("click", function () {
//         if ($("#registration").is(":hidden"))
//             $("#registration").animate({ height: "toggle" });
//         $(this).toggleClass("hide");
//         $("a.acc").toggleClass("show");
//     });

//     $("a.regist-b2b").on("click", function () {
//         if ($("#registration-b2b").is(":hidden"))
//             $("#registration-b2b").animate({ height: "toggle" });
//         $(this).toggleClass("hide");
//         $("a.acc-b2b").toggleClass("show");
//     });

//     // Social media links
//     $(".social-link").length > 0 &&
//         $(".social-link").click(function () {
//             return window.open($(this).data("link"), "_blank"), !1;
//         });

//     // FAQ
//     $("a.question").length > 0 &&
//         $(document).on("click", "a.question", function () {
//             $(this).hasClass("active")
//                 ? $(this).removeClass("active").next().slideUp("normal")
//                 : $(this).addClass("active").next().slideDown("normal");
//         });

//     // hamburger menu
//     const menuBtn = document.querySelector(".menu-btn");
//     let menuOpen = false;
//     menuBtn.addEventListener("click", () => {
//         if (!menuOpen) {
//             menuBtn.classList.add("open");
//             menuOpen = true;
//         } else {
//             menuBtn.classList.remove("open");
//             menuOpen = false;
//         }
//     });
//     // Dynamic margin
//     let container = $(".container");
//     let containerMargin = container.css("margin-left");
//     $(".slogan-cont").css("left", containerMargin);
//     $(".slider").ready(function () {
//         $(".hero .slick-dots").css("left", containerMargin);
//     });

//     // Close modal
//     $(document).on("click", "body", function (e) {
//         if (
//             $(e.target).closest(".basket, .basket-btn-m, .basket-btn")
//                 .length === 0
//         ) {
//             if ($(".basket").hasClass("show")) {
//                 $(".basket").removeClass("show");
//                 if ($(window).width() < 767) {
//                     $("body").toggleClass("open-dropdown-m");
//                 }
//             }
//         }
//         if ($(e.target).closest(".autocomplete, .search-input").length === 0) {
//             if ($(".autocomplete").hasClass("show")) {
//                 $(".autocomplete").removeClass("show");
//             }
//         }
//     });
//     $(document).on("click", "body", function (e) {
//         if ($(e.target).closest(".loggedin, .account-dropdown").length === 0) {
//             if ($(".loggedin").hasClass("show")) {
//                 $(".loggedin").removeClass("show");
//             }
//         }
//     });

//     //   Form
//     $("select, input").change(function () {
//         if ($(this).val() != "") {
//             $(this).parent().addClass("has-content");
//         } else {
//             $(this).removeClass("has-content");
//         }
//     });
//     $(".hover-con-cat").hover(function () {
//         $("body").toggleClass("open-dropdown");
//         $("html").toggleClass("open-dropdown");
//     });

//     $(".basket").hover(function () {
//         if ($(window).width() > 767) {
//             $("body").toggleClass("open-dropdown");
//             $("html").toggleClass("open-dropdown");
//         }
//     });
//     // $("#theme").on("change", function () {
//     //     if ($("#theme").length > 0) {
//     //         $(".slct").removeClass("hide");
//     //     }
//     // });

//     // Contact form - theme select
//     // $("#theme").on("change", function () {
//     //     $("#subject").html("");
//     //     $("#other").addClass("hide");
//     //     var a = $(this).val();
//     //     if (($(".slct").removeClass("hide"), 1 == a))
//     //         var b = {
//     //             0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
//     //             1: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             2: "\u041f\u0440\u043e\u043c\u043e\u0446\u0438\u043e\u043d\u0430\u043b\u043d\u0438 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438",
//     //             3: "\u041d\u043e\u0432\u0438 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438",
//     //             4: "\u041f\u043e\u0440\u044a\u0447\u0432\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             other: "\u0414\u0440\u0443\u0433\u043e",
//     //         };
//     //     else if (2 == a)
//     //         var b = {
//     //             0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
//     //             1: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
//     //             2: "\u0417\u0430\u043f\u0438\u0442\u0432\u0430\u043d\u0435 \u0437\u0430 \u0434\u043e\u0441\u0442\u0430\u0432\u043a\u0430",
//     //             3: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c \u0441 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
//     //             4: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c \u0441 \u0434\u043e\u0441\u0442\u0430\u0432\u043a\u0430",
//     //             other: "\u0414\u0440\u0443\u0433\u043e",
//     //         };
//     //     else if (3 == a)
//     //         var b = {
//     //             0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
//     //             1: "\u041f\u0440\u043e\u0431\u043b\u0435\u043c\u0438 \u0441 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
//     //             2: "\u0417\u0430\u043a\u0440\u0438\u0432\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0444\u0438\u043b",
//     //             3: "\u041e\u0442\u043a\u0440\u0430\u0434\u043d\u0430\u0442 \u043f\u0440\u043e\u0444\u0438\u043b",
//     //             4: "\u041f\u043e\u043c\u043e\u0449 \u0437\u0430 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
//     //             other: "\u0414\u0440\u0443\u0433\u043e",
//     //         };
//     //     else if (4 == a)
//     //         var b = {
//     //             0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
//     //             1: "\u041f\u043e\u0432\u0440\u0435\u0434\u0435\u043d \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             2: "\u041e\u0431\u044a\u0440\u043a\u0430\u043d \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             3: "\u0417\u0430\u043c\u044f\u043d\u0430 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             4: "\u0412\u0440\u044a\u0449\u0430\u043d\u0435 \u043d\u0430 \u043f\u0440\u043e\u0434\u0443\u043a\u0442",
//     //             other: "\u0414\u0440\u0443\u0433\u043e",
//     //         };
//     //     else if (5 == a)
//     //         var b = {
//     //             0: "\u0414\u0435\u0442\u0430\u0439\u043b\u0438 \u043e\u0442\u043d\u043e\u0441\u043d\u043e \u0442\u0435\u043c\u0430\u0442\u0430",
//     //             1: "\u0421 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0438\u0442\u0435",
//     //             2: "\u0421 \u043f\u043e\u0440\u044a\u0447\u043a\u0430",
//     //             3: "\u0421 \u043f\u0440\u043e\u0444\u0438\u043b\u0430",
//     //             4: "\u0421\u044a\u0441 \u0441\u0430\u0439\u0442\u0430",
//     //             other: "\u0414\u0440\u0443\u0433\u043e",
//     //         };
//     //     else
//     //         $("#subject").parent(".slct").addClass("hide"),
//     //             $("#other").addClass("hide");
//     //     $.each(b, function (a, b) {
//     //         $("#subject").append("<option value=" + a + ">" + b + "</option>");
//     //     });
//     // });
//     $("#subject").length > 0 &&
//         $(document).on("change", "#subject", function () {
//             "other" === $(this).val()
//                 ? $("#other").removeClass("hide")
//                 : $("#other").addClass("hide");
//         });

//     // Tabs
//     if ($(".tabs").length > 0) {
//         var b =
//             $(".content").length > 0 ? $(".content:first").attr("data-id") : "";
//         b.length > 0
//             ? $("#lastab").length > 0
//                 ? actualWidth > 800 && $("#tabtn" + b).addClass("select")
//                 : $("#tabtn" + b).addClass("select")
//             : $("#lastab").length > 0
//             ? actualWidth > 800 && $(".tabs a:first").addClass("select")
//             : $(".tabs a:first").addClass("select"),
//             $("#lastab").length > 0
//                 ? actualWidth > 800 && $(".content:first").show()
//                 : $(".content:first").show(),
//             $(".tabs a").click(function () {
//                 return (
//                     $(".tabs a").removeClass("select"),
//                     $(".content").hide(),
//                     $(this).addClass("select"),
//                     $($(this).attr("href")).fadeIn(),
//                     !1
//                 );
//             });
//     }

//     //   Slider

//     let slider_arrows = true;
//     let pagination = true;
//     let autoplay = true;
//     let pause_on_hover = false;
//     let slider_timeout = 2000;
//     let slider_slide_speed = 400;

//     if ($("#hero-slider").length != 0) {
//         slider_arrows = $("#hero-slider").data("arrows") ? true : false;
//         pagination = $("#hero-slider").data("pagination") ? true : false;
//         autoplay = $("#hero-slider").data("autoplay") ? true : false;
//         pause_on_hover = $("#hero-slider").data("pause-on-hover")
//             ? true
//             : false;
//         slider_timeout = $("#hero-slider").data("timeout");
//         slider_slide_speed = $("#hero-slider").data("slide-speed");
//     }

//     $(".slider").slick({
//         slidesToShow: 1,
//         slidesToScroll: 1,
//         arrows: slider_arrows,
//         speed: slider_slide_speed,
//         infinite: true,
//         autoplay: autoplay,
//         autoplaySpeed: slider_timeout,
//         fade: true,
//         dots: pagination,
//         pauseOnHover: pause_on_hover,
//         nextArrow:
//             '<div class="arrow-con next"><i class="arrow right"></i> </div>',
//         prevArrow:
//             '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
//     });

//     $(".brands-carousel").slick({
//         slidesToShow: 3,
//         slidesToScroll: 3,
//         dots: true,
//         arrows: false,
//         focusOnSelect: true,
//         responsive: [
//             {
//                 breakpoint: 1025,
//                 settings: {
//                     slidesToShow: 2,
//                     slidesToScroll: 2,
//                 },
//             },
//             {
//                 breakpoint: 769,
//                 settings: {
//                     slidesToShow: 2,
//                     slidesToScroll: 2,
//                 },
//             },
//             {
//                 breakpoint: 567,
//                 settings: {
//                     slidesToShow: 1,
//                     slidesToScroll: 1,
//                 },
//             },
//         ],
//     });

//     $(".cars-carousel").slick({
//         slidesToShow: 9,
//         slidesToScroll: 3,
//         arrows: true,
//         infinite: false,
//         centralMode: true,
//         nextArrow:
//             '<div class="arrow-con next"><i class="arrow right"></i> </div>',
//         prevArrow:
//             '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
//         responsive: [
//             {
//                 breakpoint: 1024,
//                 settings: {
//                     slidesToShow: 6,
//                     slidesToScroll: 3,
//                 },
//             },
//             {
//                 breakpoint: 768,
//                 settings: {
//                     slidesToShow: 6,
//                     slidesToScroll: 3,
//                 },
//             },
//             {
//                 breakpoint: 567,
//                 settings: {
//                     slidesToShow: 3,
//                     slidesToScroll: 3,
//                 },
//             },
//         ],
//     });

//     $(".js-slider-products").slick({
//         infinite: false,
//         arrows: true,
//         slidesToShow: 4,
//         slidesToScroll: 4,
//         touchMove: true,
//         swipe: true,
//         prevArrow: `<button class="arrow-left">
//       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-short" viewBox="0 0 16 16">
//         <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"/>
//       </svg>
//     </button>`,
//         nextArrow: `<button class="arrow-right">
//           <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">
//             <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z"/>
//           </svg>
//     </button>`,
//         responsive: [
//             {
//                 breakpoint: 1024,
//                 settings: {
//                     slidesToShow: 3,
//                     slidesToScroll: 3,
//                 },
//             },
//             {
//                 breakpoint: 700,
//                 settings: {
//                     slidesToShow: 2,
//                     slidesToScroll: 2,
//                 },
//             },
//         ],
//     });

//     if ($("#lsend").length > 0) {
//         $(document).on("click", "#lsend", sendLogin);
//         $("#user, #pass").keypress(function (a) {
//             13 == a.which && sendLogin();
//         });
//     }
//     if ($("#lsend-b2b").length > 0) {
//         $(document).on("click", "#lsend-b2b", sendLoginB2b);
//         $("#b2b-user, #b2b-pass").keypress(function (a) {
//             13 == a.which && sendLoginB2b();
//         });
//     }

//     if ($("#psend").length > 0) {
//         $(document).on("click", "#psend", sendPassword);
//     }

//     if ($("#psend-b2b").length > 0) {
//         $(document).on("click", "#psend-b2b", sendPasswordb2b);
//     }

//     if ($("div.sigin.b2b a.button").length > 0) {
//         $(document).on(
//             "click",
//             "div.sigin.b2b a.button.acc-b2b",
//             sendRegistrationb2b
//         );
//         $("#name, #mail, #phone, #password, #again").keypress(function (a) {
//             13 == a.which && sendRegistrationb2b();
//         });
//     }

//     if ($("div.sigin a.button").length > 0) {
//         $(document).on("click", "div.sigin a.button.acc", sendRegistration);
//         $("#name, #mail, #phone, #password, #again").keypress(function (a) {
//             13 == a.which && sendRegistration();
//         });
//     }
//     function setStars(a) {
//         for (i = 0; i <= 5; i++)
//             i <= a
//                 ? $("#s" + i)
//                       .removeClass("null")
//                       .addClass("full")
//                 : $("#s" + i)
//                       .removeClass("full")
//                       .addClass("null");
//     }

//     if ($("#reviewsend").length > 0) {
//         $("div.add em").hover(
//             function () {
//                 setStars($(this).attr("dir"));
//             },
//             function () {
//                 setStars($("#reating").val());
//             }
//         );

//         $(document).on("click", "div.add em", function () {
//             var a = $(this).attr("dir"),
//                 b = $(this).attr("title");
//             setStars(a), $("#reating").val(a), $("#startxt").html(b);
//         });
//     }

//     if ($("a.reviews").length > 0) {
//         $(document).on("click", "a.reviews", function () {
//             $("html, body").animate(
//                 { scrollTop: $("#details").offset().top - 200 },
//                 "linear",
//                 function () {
//                     $(".tabs a").removeClass("select");
//                     $(".content").hide();
//                     $("#tabtn5").addClass("select");
//                     $("#tab5").fadeIn();
//                 }
//             );
//         });
//     }

//     let siteDir =
//         document.location.protocol +
//         "//" +
//         self.location.hostname +
//         (location.port ? ":" + location.port + "/" : "/");
//     let loadIcon =
//         '<img src="' +
//         siteDir +
//         'Images/Icons/load.gif" width="16px" height="16px"  alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />';
//     let sendIcon =
//         '<img src="' +
//         siteDir +
//         'Images/Icons/send.gif" width="16px" height="16px" alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />';
//     let errorIcon =
//         '<img src="' +
//         siteDir +
//         'images/error.png" width="18px" height="16px" alt="\u0413\u0440\u0435\u0448\u043a\u0430: " />';
//     let successIcon =
//         '<img src="' +
//         siteDir +
//         'images/success.png" width="18px" height="16px" alt="\u0423\u0441\u043f\u0435\u0445: " />';
//     let cartIcon =
//         '<img src="' +
//         siteDir +
//         'Images/Icons/loader.gif" width="32px" height="32px" alt="\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043d\u0435 ..." />';
//     let wrongIcon =
//         '<img src="' +
//         siteDir +
//         'Images/Icons/wrong.png" width="32px" height="32px" alt="\u0413\u0440\u0435\u0448\u043a\u0430!" />';

//     $(document).on("click", "a.like", function () {
//         var a = $(this).attr("rev"),
//             b = $(this).attr("data-name");
//         $(this).removeClass("yes").removeClass("no").html(loadIcon);
//         $.ajax({
//             url: siteDir + "items/like",
//             type: "POST",
//             data: { id: a },
//             success: function (c) {
//                 "no" == c || "yes" == c
//                     ? "yes" == c
//                         ? ($("a.like")
//                               .removeClass("yes")
//                               .removeClass("no")
//                               .addClass(c)
//                               .html(
//                                   "<em></em>\u041f\u0440\u043e\u0434\u0443\u043a\u0442\u044a\u0442 \u0435 \u0445\u0430\u0440\u0435\u0441\u0430\u043d"
//                               ),
//                           fbq("track", "AddToWishlist", {
//                               content_name: b,
//                               content_ids: [a],
//                               content_type: "product",
//                           }))
//                         : $("a.like")
//                               .removeClass("yes")
//                               .removeClass("no")
//                               .addClass(c)
//                               .html(
//                                   "<em></em>\u0425\u0430\u0440\u0435\u0441\u0430\u0439 \u043f\u0440\u043e\u0434\u0443\u043a\u0442\u0430"
//                               )
//                     : swal({
//                           title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                           text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                           type: "error",
//                           showCancelButton: !1,
//                           showConfirmButton: !1,
//                           allowOutsideClick: !0,
//                       });
//             },
//             error: function () {
//                 swal({
//                     title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                     text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                     type: "error",
//                     showCancelButton: !1,
//                     showConfirmButton: !1,
//                     allowOutsideClick: !0,
//                 });
//             },
//         });
//     });

//     $(document).on("click", "a.like-b2b", function () {
//         var a = $(this).attr("rev"),
//             b = $(this).attr("data-name");
//         $(this).removeClass("yes").removeClass("no").html(loadIcon);
//         $.ajax({
//             url: siteDir + "items/like",
//             type: "POST",
//             data: { id: a },
//             success: function (c) {
//                 "no" == c || "yes" == c
//                     ? "yes" == c
//                         ? ($("a.like-b2b")
//                               .removeClass("yes")
//                               .removeClass("no")
//                               .addClass(c)
//                               .html(
//                                   '<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n' +
//                                       '                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n' +
//                                       '                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n' +
//                                       "                                </svg>\n" +
//                                       "                                Продуктът е добавен в избрани"
//                               ),
//                           fbq("track", "AddToWishlist", {
//                               content_name: b,
//                               content_ids: [a],
//                               content_type: "product",
//                           }))
//                         : $("a.like-b2b")
//                               .removeClass("yes")
//                               .removeClass("no")
//                               .addClass(c)
//                               .html(
//                                   '<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n' +
//                                       '                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n' +
//                                       '                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n' +
//                                       "                                </svg>\n" +
//                                       "                                Добави в избрани"
//                               )
//                     : swal({
//                           title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                           text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                           type: "error",
//                           showCancelButton: !1,
//                           showConfirmButton: !1,
//                           allowOutsideClick: !0,
//                       });
//             },
//             error: function () {
//                 swal({
//                     title: "\u0413\u0440\u0435\u0448\u043a\u0430!",
//                     text: "\u041c\u043e\u043b\u044f, \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e.",
//                     type: "error",
//                     showCancelButton: !1,
//                     showConfirmButton: !1,
//                     allowOutsideClick: !0,
//                 });
//             },
//         });
//     });

//     function sendLogin() {
//         var a = !1,
//             b = $("#user").val(),
//             c = $("#pass").val();
//         "" === b || null === b || void 0 === b || "undefined" === b
//             ? ((a = !0), $("#user").addClass("error"))
//             : b.indexOf("@") < 1 ||
//               b.lastIndexOf(".") < b.indexOf("@") + 2 ||
//               b.lastIndexOf(".") + 2 >= b.length
//             ? ((a = !0), $("#user").addClass("error"))
//             : $("#user").removeClass("error"),
//             "" === c || null === c || void 0 === c || "undefined" === c
//                 ? ((a = !0), $("#pass").addClass("error"))
//                 : $("#pass").removeClass("error"),
//             a
//                 ? $("#lresult")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#lresult")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("loading")
//                       .html(
//                           loadIcon +
//                               "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $.ajax({
//                       url: siteDir + "login",
//                       type: "POST",
//                       data: { type: "Login", mail: b, pass: c },
//                       success: function (a) {
//                           if (a == "success") {
//                               window.location.reload(!0);
//                           } else {
//                               $("#lresult")
//                                   .removeClass("error")
//                                   .removeClass("loading")
//                                   .removeClass("success")
//                                   .addClass("error")
//                                   .html(
//                                       errorIcon +
//                                           "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                   );
//                           }
//                       },
//                       error: function () {
//                           $("#lresult")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success")
//                               .addClass("error")
//                               .html(
//                                   errorIcon +
//                                       "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                               );
//                       },
//                   }));
//     }

//     function sendLoginB2b() {
//         var a = !1,
//             b = $("#b2b-user").val(),
//             c = $("#b2b-pass").val();
//         "" === b || null === b || void 0 === b || "undefined" === b
//             ? ((a = !0), $("#b2b-user").addClass("error"))
//             : b.indexOf("@") < 1 ||
//               b.lastIndexOf(".") < b.indexOf("@") + 2 ||
//               b.lastIndexOf(".") + 2 >= b.length
//             ? ((a = !0), $("#b2b-user").addClass("error"))
//             : $("#b2b-user").removeClass("error"),
//             "" === c || null === c || void 0 === c || "undefined" === c
//                 ? ((a = !0), $("#b2b-pass").addClass("error"))
//                 : $("#b2b-pass").removeClass("error"),
//             a
//                 ? $("#lresult-b2b")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#lresult-b2b")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("loading")
//                       .html(
//                           loadIcon +
//                               "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $.ajax({
//                       url: siteDir + "b2b/login",
//                       type: "POST",
//                       data: { type: "Login", mail: b, pass: c },
//                       success: function (a) {
//                           if (a == "success") {
//                               window.location.replace("/");
//                           } else {
//                               $("#lresult-b2b")
//                                   .removeClass("error")
//                                   .removeClass("loading")
//                                   .removeClass("success")
//                                   .addClass("error")
//                                   .html(
//                                       errorIcon +
//                                           "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                   );
//                           }
//                       },
//                       error: function () {
//                           $("#lresult-b2b")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success")
//                               .addClass("error")
//                               .html(
//                                   errorIcon +
//                                       "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                               );
//                       },
//                   }));
//     }

//     function sendPassword() {
//         "use strict";
//         var a = $("#email").val();
//         "" === a || null === a || void 0 === a || "undefined" === a
//             ? ($("#email").removeClass("error").addClass("error"),
//               $("#fresult")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("error")
//                   .html(
//                       errorIcon +
//                           "\u041c\u043e\u043b\u044f, \u0432\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044f\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!"
//                   ))
//             : a.indexOf("@") < 1 ||
//               a.lastIndexOf(".") < a.indexOf("@") + 2 ||
//               a.lastIndexOf(".") + 2 >= a.length
//             ? ($("#email").removeClass("error").addClass("error"),
//               $("#fresult")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("error")
//                   .html(
//                       errorIcon +
//                           "\u0412\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u043a\u043e\u0440\u0435\u043a\u0442\u0435\u043d e-mail \u0430\u0434\u0440\u0435\u0441!"
//                   ))
//             : ($("#email").removeClass("error"),
//               $("#fresult")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("loading")
//                   .html(
//                       loadIcon +
//                           "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                   ),
//               $.ajax({
//                   url: siteDir + "forgot-password",
//                   type: "POST",
//                   data: { mail: a },
//                   success: function (a) {
//                       "success" === a
//                           ? ($("#email").val(""),
//                             $("#fresult")
//                                 .removeClass("error")
//                                 .removeClass("loading")
//                                 .removeClass("success")
//                                 .addClass("success")
//                                 .html(
//                                     successIcon +
//                                         "\u041f\u0430\u0440\u043e\u043b\u0430\u0442\u0430 \u0412\u0438 \u0435 \u0441\u043c\u0435\u043d\u0435\u043d\u0430 \u0438 \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!"
//                                 ))
//                           : $("#fresult")
//                                 .removeClass("error")
//                                 .removeClass("loading")
//                                 .removeClass("success")
//                                 .addClass("error")
//                                 .html(
//                                     errorIcon +
//                                         "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                 );
//                   },
//                   error: function () {
//                       $("#fresult")
//                           .removeClass("error")
//                           .removeClass("loading")
//                           .removeClass("success")
//                           .addClass("error")
//                           .html(
//                               errorIcon +
//                                   "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                           );
//                   },
//               }));
//     }
//     function sendPasswordb2b() {
//         "use strict";
//         var a = $("#email-b2b").val();
//         "" === a || null === a || void 0 === a || "undefined" === a
//             ? ($("#email-b2b").removeClass("error").addClass("error"),
//               $("#fresult-b2b")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("error")
//                   .html(
//                       errorIcon +
//                           "\u041c\u043e\u043b\u044f, \u0432\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044f\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!"
//                   ))
//             : a.indexOf("@") < 1 ||
//               a.lastIndexOf(".") < a.indexOf("@") + 2 ||
//               a.lastIndexOf(".") + 2 >= a.length
//             ? ($("#email").removeClass("error").addClass("error"),
//               $("#fresult-b2b")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("error")
//                   .html(
//                       errorIcon +
//                           "\u0412\u044a\u0432\u0435\u0434\u0435\u0442\u0435 \u043a\u043e\u0440\u0435\u043a\u0442\u0435\u043d e-mail \u0430\u0434\u0440\u0435\u0441!"
//                   ))
//             : ($("#email-b2b").removeClass("error"),
//               $("#fresult-b2b")
//                   .removeClass("error")
//                   .removeClass("success")
//                   .removeClass("loading")
//                   .addClass("loading")
//                   .html(
//                       loadIcon +
//                           "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                   ),
//               $.ajax({
//                   url: siteDir + "forgot-password",
//                   type: "POST",
//                   data: { mail: a, b2b: true },
//                   success: function (a) {
//                       "success" === a
//                           ? ($("#email").val(""),
//                             $("#fresult-b2b")
//                                 .removeClass("error-b2b")
//                                 .removeClass("loading")
//                                 .removeClass("success")
//                                 .addClass("success")
//                                 .html(
//                                     successIcon +
//                                         "Изпратен е имейл за рестартиране на паролата!"
//                                 ))
//                           : $("#fresult")
//                                 .removeClass("error")
//                                 .removeClass("loading")
//                                 .removeClass("success")
//                                 .addClass("error")
//                                 .html(
//                                     errorIcon +
//                                         "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                 );
//                   },
//                   error: function () {
//                       $("#fresult-b2b")
//                           .removeClass("error")
//                           .removeClass("loading")
//                           .removeClass("success")
//                           .addClass("error")
//                           .html(
//                               errorIcon +
//                                   "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                           );
//                   },
//               }));
//     }

//     function sendRegistration() {
//         if ($("#registration").is(":hidden"))
//             $("#registration").animate({ height: "toggle" }),
//                 $(this).html(
//                     "\u0421\u044a\u0437\u0434\u0430\u0439 \u0430\u043a\u0430\u0443\u043d\u0442"
//                 );
//         else {
//             var a = !1,
//                 b = $("#name").val(),
//                 c = $("#mail").val(),
//                 d = $("#phone").val(),
//                 e = $("#password").val(),
//                 f = $("#again").val();
//             "" === b || null === b || void 0 === b || "undefined" === b
//                 ? ((a = !0), $("#name").addClass("error"))
//                 : $("#name").removeClass("error"),
//                 "" === c || null === c || void 0 === c || "undefined" === c
//                     ? ((a = !0), $("#mail").addClass("error"))
//                     : c.indexOf("@") < 1 ||
//                       c.lastIndexOf(".") < c.indexOf("@") + 2 ||
//                       c.lastIndexOf(".") + 2 >= c.length
//                     ? ((a = !0), $("#mail").addClass("error"))
//                     : $("#mail").removeClass("error"),
//                 "" === d || null === d || void 0 === d || "undefined" === d
//                     ? ((a = !0), $("#phone").addClass("error"))
//                     : $("#phone").removeClass("error"),
//                 "" === e || null === e || void 0 === e || "undefined" === e
//                     ? ((a = !0), $("#password").addClass("error"))
//                     : $("#password").removeClass("error"),
//                 "" === f || null === f || void 0 === f || "undefined" === f
//                     ? ((a = !0), $("#again").addClass("error"))
//                     : $("#again").removeClass("error"),
//                 e.length > 0 &&
//                     f.length > 0 &&
//                     (e !== f
//                         ? ((a = !0),
//                           $("#password").addClass("error"),
//                           $("#again").addClass("error"))
//                         : ($("#password").removeClass("error"),
//                           $("#again").removeClass("error"))),
//                 a
//                     ? $("#sresult")
//                           .removeClass("error")
//                           .removeClass("success")
//                           .removeClass("loading")
//                           .addClass("error")
//                           .html(
//                               errorIcon +
//                                   "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                           )
//                     : ($("#sresult")
//                           .removeClass("error")
//                           .removeClass("success")
//                           .removeClass("loading")
//                           .addClass("loading")
//                           .html(
//                               loadIcon +
//                                   "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                           ),
//                       $.ajax({
//                           url: siteDir + "register",
//                           type: "POST",
//                           data: {
//                               name: b,
//                               mail: c,
//                               phone: d,
//                               password: e,
//                               newsletter: $("#subscrib").is(":checked")
//                                   ? "add"
//                                   : "",
//                           },
//                           success: function (a) {
//                               "success" === a
//                                   ? (fbq("track", "CompleteRegistration", {
//                                         value: 0,
//                                         currency: "EUR",
//                                         content_name: "Signup",
//                                         status: "complete",
//                                     }),
//                                     window.location.reload(!0))
//                                   : $("#sresult")
//                                         .removeClass("error")
//                                         .removeClass("success")
//                                         .removeClass("loading")
//                                         .addClass("error")
//                                         .html(
//                                             "registered" === a
//                                                 ? errorIcon +
//                                                       "\u0412\u0435\u0447\u0435 \u0438\u043c\u0430\u0442\u0435 \u0441\u044a\u0437\u0434\u0430\u0434\u0435\u043d \u043f\u0440\u043e\u0444\u0438\u043b \u0432 \u043d\u0430\u0448\u0438\u044f \u0441\u0430\u0439\u0442!"
//                                                 : errorIcon +
//                                                       "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                         );
//                           },
//                           error: function () {
//                               $("#sresult")
//                                   .removeClass("error")
//                                   .removeClass("success")
//                                   .removeClass("loading")
//                                   .addClass("error")
//                                   .html(
//                                       errorIcon +
//                                           "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                   );
//                           },
//                       }));
//         }

//         if ($("#edit").length > 0) {
//             $(document).on("click", "#edit", sendEdit);
//             $("#name, #surname, #mail, #phone").keypress(function (a) {
//                 13 === a.which && sendEdit();
//             });
//         }
//     }
//     function sendRegistrationb2b() {
//         if ($("#registration-b2b").is(":hidden"))
//             $("#registration-b2b").animate({ height: "toggle" }),
//                 $(this).html(
//                     "\u0421\u044a\u0437\u0434\u0430\u0439 \u0430\u043a\u0430\u0443\u043d\u0442"
//                 );
//         else {
//             var a = !1,
//                 b = $("#name-b2b").val(),
//                 c = $("#mail-b2b").val(),
//                 d = $("#phone-b2b").val(),
//                 e = $("#password-b2b").val(),
//                 f = $("#again-b2b").val();
//             "" === b || null === b || void 0 === b || "undefined" === b
//                 ? ((a = !0), $("#name-b2b").addClass("error"))
//                 : $("#name-b2b").removeClass("error"),
//                 "" === c || null === c || void 0 === c || "undefined" === c
//                     ? ((a = !0), $("#mail-b2b").addClass("error"))
//                     : c.indexOf("@") < 1 ||
//                       c.lastIndexOf(".") < c.indexOf("@") + 2 ||
//                       c.lastIndexOf(".") + 2 >= c.length
//                     ? ((a = !0), $("#mail-b2b").addClass("error"))
//                     : $("#mail-b2b").removeClass("error"),
//                 "" === d || null === d || void 0 === d || "undefined" === d
//                     ? ((a = !0), $("#phone-b2b").addClass("error"))
//                     : $("#phone-b2b").removeClass("error"),
//                 "" === e || null === e || void 0 === e || "undefined" === e
//                     ? ((a = !0), $("#password-b2b").addClass("error"))
//                     : $("#password-b2b").removeClass("error"),
//                 "" === f || null === f || void 0 === f || "undefined" === f
//                     ? ((a = !0), $("#again-b2b").addClass("error"))
//                     : $("#again-b2b").removeClass("error"),
//                 e.length > 0 &&
//                     f.length > 0 &&
//                     (e !== f
//                         ? ((a = !0),
//                           $("#password-b2b").addClass("error"),
//                           $("#again-b2b").addClass("error"))
//                         : ($("#password-b2b").removeClass("error"),
//                           $("#again-b2b").removeClass("error"))),
//                 a
//                     ? $("#sresult-b2b")
//                           .removeClass("error")
//                           .removeClass("success")
//                           .removeClass("loading")
//                           .addClass("error")
//                           .html(
//                               errorIcon +
//                                   "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                           )
//                     : ($("#sresult")
//                           .removeClass("error")
//                           .removeClass("success")
//                           .removeClass("loading")
//                           .addClass("loading")
//                           .html(
//                               loadIcon +
//                                   "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                           ),
//                       $.ajax({
//                           url: siteDir + "register",
//                           type: "POST",
//                           data: {
//                               name: b,
//                               mail: c,
//                               phone: d,
//                               password: e,
//                               newsletter: $("#subscrib-b2b").is(":checked")
//                                   ? "add"
//                                   : "",
//                           },
//                           success: function (a) {
//                               "success" === a
//                                   ? (fbq("track", "CompleteRegistration", {
//                                         value: 0,
//                                         currency: "EUR",
//                                         content_name: "Signup",
//                                         status: "complete",
//                                     }),
//                                     window.location.reload(!0))
//                                   : $("#sresult-b2b")
//                                         .removeClass("error")
//                                         .removeClass("success")
//                                         .removeClass("loading")
//                                         .addClass("error")
//                                         .html(
//                                             "registered" === a
//                                                 ? errorIcon +
//                                                       "\u0412\u0435\u0447\u0435 \u0438\u043c\u0430\u0442\u0435 \u0441\u044a\u0437\u0434\u0430\u0434\u0435\u043d \u043f\u0440\u043e\u0444\u0438\u043b \u0432 \u043d\u0430\u0448\u0438\u044f \u0441\u0430\u0439\u0442!"
//                                                 : errorIcon +
//                                                       "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                         );
//                           },
//                           error: function () {
//                               $("#sresult-b2b")
//                                   .removeClass("error")
//                                   .removeClass("success")
//                                   .removeClass("loading")
//                                   .addClass("error")
//                                   .html(
//                                       errorIcon +
//                                           "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                   );
//                           },
//                       }));
//         }

//         if ($("#edit").length > 0) {
//             $(document).on("click", "#edit", sendEdit);
//             $("#name, #surname, #mail, #phone").keypress(function (a) {
//                 13 === a.which && sendEdit();
//             });
//         }
//     }

//     function sendEdit() {
//         "use strict";
//         var a = !1,
//             b = $("#name").val(),
//             c = $("#surname").val(),
//             d = $("#mail").val(),
//             e = $("#phone").val();
//         "" === b || null === b || void 0 === b || "undefined" === b
//             ? ((a = !0), $("#name").addClass("error"))
//             : $("#name").removeClass("error"),
//             "" === d || null === d || void 0 === d || "undefined" === d
//                 ? ((a = !0), $("#mail").addClass("error"))
//                 : d.indexOf("@") < 1 ||
//                   d.lastIndexOf(".") < d.indexOf("@") + 2 ||
//                   d.lastIndexOf(".") + 2 >= d.length
//                 ? ((a = !0), $("#mail").addClass("error"))
//                 : $("#mail").removeClass("error"),
//             "" === e || null === e || void 0 === e || "undefined" === e
//                 ? ((a = !0), $("#phone").addClass("error"))
//                 : $("#phone").removeClass("error"),
//             a
//                 ? $("#cresult")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#cresult")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("loading")
//                       .html(
//                           loadIcon +
//                               "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $.ajax({
//                       url: siteDir + "Functions/Requests/edit.php",
//                       type: "POST",
//                       data: { name: b, surname: c, mail: d, phone: e },
//                       success: function (a) {
//                           "success" === a
//                               ? $("#cresult")
//                                     .removeClass("error")
//                                     .removeClass("loading")
//                                     .removeClass("success")
//                                     .addClass("success")
//                                     .html(
//                                         successIcon +
//                                             "\u0412\u0430\u0448\u0438\u0442\u0435 \u0434\u0430\u043d\u043d\u0438 \u0441\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e \u0440\u0435\u0434\u0430\u043a\u0442\u0438\u0440\u0430\u043d\u0438!"
//                                     )
//                               : $("#cresult")
//                                     .removeClass("error")
//                                     .removeClass("loading")
//                                     .removeClass("success")
//                                     .addClass("error")
//                                     .html(
//                                         "registered" === a
//                                             ? errorIcon +
//                                                   "\u0412\u044a\u0432\u0435\u0434\u0435\u043d\u0438\u044f\u0442 e-mail \u0441\u0435 \u0438\u0437\u043f\u043e\u043b\u0437\u0432\u0430 \u043e\u0442 \u0434\u0440\u0443\u0433 \u043f\u043e\u0442\u0440\u0435\u0431\u0438\u0442\u0435\u043b!"
//                                             : errorIcon +
//                                                   "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                     );
//                       },
//                       error: function () {
//                           $("#cresult")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success")
//                               .addClass("error")
//                               .html(
//                                   errorIcon +
//                                       "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                               );
//                       },
//                   }));
//     }

//     $("#newsletter").keypress(function (a) {
//         13 === a.which && sendNewsletter();
//     });
//     $(document).on("click", "#nsend", sendNewsletter);

//     function sendNewsletter() {
//         "use strict";
//         var a = !1,
//             b = $("#newsletter").val();
//         "" === b && null === b && void 0 === b && "undefined" === b
//             ? ((a = !0), $("#newsletter").addClass("error"))
//             : b.indexOf("@") < 1 ||
//               b.lastIndexOf(".") < b.indexOf("@") + 2 ||
//               b.lastIndexOf(".") + 2 >= b.length
//             ? ((a = !0), $("#newsletter").addClass("error"))
//             : $("#newsletter").removeClass("error"),
//             a
//                 ? $("#nresults")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#nresults")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("loading")
//                       .html(
//                           sendIcon +
//                               "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $.ajax({
//                       url: siteDir + "newsletter",
//                       type: "POST",
//                       data: { mail: b },
//                       success: function (a) {
//                           "success" === a
//                               ? ($("#newsletter").val(""),
//                                 $("#nresults")
//                                     .removeClass("error")
//                                     .removeClass("loading")
//                                     .removeClass("success")
//                                     .addClass("success")
//                                     .html(
//                                         successIcon +
//                                             "\u0423\u0441\u043f\u0435\u0448\u043d\u043e \u0437\u0430\u043f\u0438\u0441\u0432\u0430\u043d\u0435 \u0437\u0430 \u0435-\u0431\u044e\u043b\u0435\u0442\u0438\u043d!"
//                                     ))
//                               : $("#nresults")
//                                     .removeClass("error")
//                                     .removeClass("loading")
//                                     .removeClass("success")
//                                     .addClass("error")
//                                     .html(
//                                         "duplicate" === a
//                                             ? errorIcon +
//                                                   "\u0412\u0435\u0447\u0435 \u0441\u0442\u0435 \u0437\u0430\u043f\u0438\u0441\u0430\u043d \u0437\u0430 \u0435-\u0431\u044e\u043b\u0435\u0442\u0438\u043d!"
//                                             : errorIcon +
//                                                   "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                     );
//                       },
//                       error: function () {
//                           $("#nresults")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success")
//                               .addClass("error")
//                               .html(
//                                   errorIcon +
//                                       "\u0413\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                               );
//                       },
//                   }));
//     }

//     $(document).on("click", "#csend", sendContactSend),
//         $(
//             "#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address"
//         ).keypress(function (a) {
//             13 == a.which && sendContactSend();
//         });
//     $("#gsend").length > 0 &&
//         ($(document).on("click", "#gsend", sendWarranty),
//         $(
//             "#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text"
//         ).keypress(function (a) {
//             13 == a.which && sendWarranty();
//         }));

//     function sendContactSend() {
//         var a = !1,
//             b = $("#theme").val(),
//             c = $("#subject").val(),
//             d = $("#other").val(),
//             e = $("#name").val(),
//             h = ($("#company").val(), $("#phone").val(), $("#email").val()),
//             m =
//                 ($("#state").val(),
//                 $("#city").val(),
//                 $("#zip").val(),
//                 $("#address").val(),
//                 $("#text").val());
//         "" === b || null === b || void 0 === b || "undefined" === b
//             ? ((a = !0), $("#theme").parent(".slct").addClass("error"))
//             : $("#theme").parent(".slct").removeClass("error"),
//             "" === c ||
//             null === c ||
//             void 0 === c ||
//             "undefined" === c ||
//             0 === c ||
//             "0" === c
//                 ? ((a = !0), $("#subject").parent(".slct").addClass("error"))
//                 : $("#subject").parent(".slct").removeClass("error"),
//             "other" === c &&
//                 ("" === d ||
//                 null === d ||
//                 void 0 === d ||
//                 "undefined" === d ||
//                 0 === d ||
//                 "0" === d
//                     ? ((a = !0), $("#other").addClass("error"))
//                     : $("#other").removeClass("error")),
//             "" === e || null === e || void 0 === e || "undefined" === e
//                 ? ((a = !0), $("#name").addClass("error"))
//                 : $("#name").removeClass("error"),
//             "" === h || null === h || void 0 === h || "undefined" === h
//                 ? ((a = !0), $("#email").addClass("error"))
//                 : h.indexOf("@") < 1 ||
//                   h.lastIndexOf(".") < h.indexOf("@") + 2 ||
//                   h.lastIndexOf(".") + 2 >= h.length
//                 ? ((a = !0), $("#email").addClass("error"))
//                 : $("#email").removeClass("error"),
//             "" === m || null === m || void 0 === m || "undefined" === m
//                 ? ((a = !0), $("#text").addClass("error"))
//                 : $("#text").removeClass("error"),
//             $("#accept").is(":checked")
//                 ? $("#accept").parent(".checkbox").removeClass("error")
//                 : ((a = !0),
//                   $("#accept").parent(".checkbox").addClass("error")),
//             "" == grecaptcha.getResponse()
//                 ? ((a = !0), $("#scode").css("color", "#c30027"))
//                 : $("#scode").css("color", "#222222"),
//             a
//                 ? $("#result")
//                       .removeClass("error")
//                       .removeClass("loading")
//                       .removeClass("success")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#result")
//                       .removeClass("error")
//                       .removeClass("loading")
//                       .removeClass("success")
//                       .addClass("loading")
//                       .html(
//                           sendIcon +
//                               "\u041c\u043e\u043b\u044f \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $("#contactform").submit());
//     }
//     function sendWarranty() {
//         var a = !1,
//             b = $("input[name=reason]:checked").val(),
//             c = $("#name").val(),
//             d = $("#company").val(),
//             e = $("#phone").val(),
//             f = $("#mail").val(),
//             g = $("#date").val(),
//             h = $("#number").val(),
//             i = $("#item").val(),
//             j = $("#codenumber").val(),
//             k = $("#text").val();
//         "" === b || null === b || void 0 === b || "undefined" === b
//             ? ((a = !0), $("#reason").css("color", "#c30027"))
//             : $("#reason").css("color", "#111111"),
//             "" === c || null === c || void 0 === c || "undefined" === c
//                 ? ((a = !0), $("#name").addClass("error"))
//                 : $("#name").removeClass("error"),
//             "" === e || null === e || void 0 === e || "undefined" === e
//                 ? ((a = !0), $("#phone").addClass("error"))
//                 : $("#phone").removeClass("error"),
//             "" === f || null === f || void 0 === f || "undefined" === f
//                 ? ((a = !0), $("#mail").addClass("error"))
//                 : f.indexOf("@") < 1 ||
//                   f.lastIndexOf(".") < f.indexOf("@") + 2 ||
//                   f.lastIndexOf(".") + 2 >= f.length
//                 ? ((a = !0), $("#mail").addClass("error"))
//                 : $("#mail").removeClass("error"),
//             "" === g || null === g || void 0 === g || "undefined" === g
//                 ? ((a = !0), $("#date").addClass("error"))
//                 : $("#date").removeClass("error"),
//             "" === h || null === h || void 0 === h || "undefined" === h
//                 ? ((a = !0), $("#number").addClass("error"))
//                 : $("#number").removeClass("error"),
//             "" === i || null === i || void 0 === i || "undefined" === i
//                 ? ((a = !0), $("#item").addClass("error"))
//                 : $("#item").removeClass("error"),
//             "" === j || null === j || void 0 === j || "undefined" === j
//                 ? ((a = !0), $("#codenumber").addClass("error"))
//                 : $("#codenumber").removeClass("error"),
//             "" === k || null === k || void 0 === k || "undefined" === k
//                 ? ((a = !0), $("#text").addClass("error"))
//                 : $("#text").removeClass("error"),
//             $("#accept").is(":checked")
//                 ? $("#accept").parent(".checkbox").removeClass("error")
//                 : ((a = !0),
//                   $("#accept").parent(".checkbox").addClass("error")),
//             "" == grecaptcha.getResponse()
//                 ? ((a = !0), $("#captcha").css("color", "#c30027"))
//                 : $("#captcha").css("color", "#222222"),
//             a
//                 ? $("#result")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("error")
//                       .html(
//                           errorIcon +
//                               "\u041c\u043e\u043b\u044f, \u043a\u043e\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044a\u0437\u043d\u0438\u043a\u043d\u0430\u043b\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043a\u0438!"
//                       )
//                 : ($("#result")
//                       .removeClass("error")
//                       .removeClass("success")
//                       .removeClass("loading")
//                       .addClass("loading")
//                       .html(
//                           loadIcon +
//                               "\u041c\u043e\u043b\u044f, \u0438\u0437\u0447\u0430\u043a\u0430\u0439\u0442\u0435 ..."
//                       ),
//                   $.ajax({
//                       url: siteDir + "Functions/Requests/guaranty.php",
//                       type: "POST",
//                       data: {
//                           reason: b,
//                           name: c,
//                           company: d,
//                           phone: e,
//                           mail: f,
//                           date: g,
//                           number: h,
//                           item: i,
//                           code: j,
//                           text: k,
//                       },
//                       success: function (a) {
//                           $("#result")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success"),
//                               "success" === a
//                                   ? ($(
//                                         "#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text"
//                                     )
//                                         .removeClass("error")
//                                         .val(""),
//                                     $("#accept").prop("checked", !1),
//                                     $("#result")
//                                         .addClass("success")
//                                         .html(
//                                             successIcon +
//                                                 "\u0417\u0430\u044f\u0432\u043a\u0430\u0442\u0430 \u0437\u0430 \u0432\u0440\u044a\u0449\u0430\u043d\u0435 \u043d\u0430 \u0437\u0430\u043a\u0443\u043f\u0435\u043d\u0438\u044f \u043f\u0440\u043e\u0434\u0443\u043a\u0442 \u0435 \u0438\u0437\u043f\u0440\u0430\u0442\u0435\u043d\u0430 \u0443\u0441\u043f\u0435\u0448\u043d\u043e!"
//                                         ))
//                                   : $("result")
//                                         .addClass("error")
//                                         .html(
//                                             errorIcon +
//                                                 "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                                         );
//                       },
//                       error: function () {
//                           $("#result")
//                               .removeClass("error")
//                               .removeClass("loading")
//                               .removeClass("success")
//                               .addClass("error")
//                               .html(
//                                   errorIcon +
//                                       "\u0412\u044a\u0437\u043d\u0438\u043a\u043d\u0430 \u0433\u0440\u0435\u0448\u043a\u0430, \u043c\u043e\u043b\u044f \u043e\u043f\u0438\u0442\u0430\u0439\u0442\u0435 \u043e\u0442\u043d\u043e\u0432\u043e!"
//                               );
//                       },
//                   }));
//     }
// });

$("#color").length > 0 &&
    $(document).on("click", "div.color a", function () {
        $("#color")
            .val($(this).attr("dir"))
            .attr("rel", $(this).attr("rev") > 0 ? $(this).attr("rev") : 0),
            $("#setcolor").html($(this).attr("rel")),
            $("div.color a").removeClass("active"),
            $(this).addClass("active");
    })(
        /*window.dataLayer = window.dataLayer || []
  gtag("js", new Date)
  gtag("config", "UA-23386526-23")
  !function (a, b, c, d, e, f, g) {
    a.fbq || (e = a.fbq = function () {
      e.callMethod ? e.callMethod.apply(e, arguments) : e.queue.push(arguments)
    }, a._fbq || (a._fbq = e), e.push = e, e.loaded = !0, e.version = "2.0", e.queue = [], f = b.createElement(c), f.async = !0, f.src = d, g = b.getElementsByTagName(c)[0], g.parentNode.insertBefore(f, g))
  }*/
        window,
        document,
        "script",
        "https://connect.facebook.net/en_US/fbevents.js"
    );
fbq("init", "872783643158228");
fbq("track", "PageView");

$(document).ready(function () {
    $(".clever-link").click(function () {
        return window.open($(this).data("link"), "_blank");
    });

    // Cookies
    if (!$("#cookieAlert")) {
        $("main").removeClass("cookie");
    }

    $("#close-cookie").click(function () {
        $("#cookieAlert").removeClass("show");

        setTimeout(function () {
            let header = $("header");
            let headerHight = header.css("height");

            $("main").css("padding-top", headerHight);
            if ($(window).width() < 567) {
                let marginBottom = "2rem";
                $(".price-details.dynamic").css("margin-bottom", marginBottom);
                let fixed = "8rem";
                $(".primary-btn.dynamic").css("bottom", fixed);
            }
        }, 300);
    });

    /*$('#close-cookie').click(function() {
    $('#cookieAlert').removeClass('show');
    $('main').removeClass('cookie');
  })

  var cookieAlert = document.querySelector(".cookiealert");
  var mainClass = document.querySelector("main.cookie");

  var acceptMessage = document.querySelector(".acceptcookies");

  if (!cookieAlert) {
     return;
  }

  cookieAlert.offsetHeight; // Force browser to trigger reflow (https://stackoverflow.com/a/39451131)

  // Show the alert if we cant find the "acceptCookies" cookie
  if (!getMsgCookie("acceptMessage")) {
      cookieAlert.classList.add("show");
      mainClass.classList.add("cookie");
  }

  // When clicking on the agree button, create a 1 year
  // cookie to remember user's choice and close the banner
  acceptMessage.addEventListener("click", function () {
      setMsgCookie("acceptMessage", true, 365);
      cookieAlert.classList.remove("show");
      mainClass.classList.remove("cookie");

      // dispatch the accept event
      window.dispatchEvent(new Event("cookieAlertAccept"))
  });

  // Cookie functions from w3schools
  function setMsgCookie(cname, cvalue, exdays) {
      var d = new Date();
      d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
      var expires = "expires=" + d.toUTCString();
      document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
  }

  function getMsgCookie(cname) {
      var name = cname + "=";
      var decodedCookie = decodeURIComponent(document.cookie);
      var ca = decodedCookie.split(';');
      for (var i = 0; i < ca.length; i++) {
          var c = ca[i];
          while (c.charAt(0) === ' ') {
              c = c.substring(1);
          }
          if (c.indexOf(name) === 0) {
              return c.substring(name.length, c.length);
          }
      }
      return "";
  }*/
});

$(window).scroll(function () {
    if ($(this).scrollTop() > 40) {
        $(".cookiealert").removeClass("scroll");
    } else {
        $(".cookiealert").addClass("scroll");
    }
});

function countDownTimer(date) {
    //$( "p" ).add( "div" ).addClass( "widget" );
    var futureTime = new Date(date).getTime();

    setInterval(function () {
        // Time left between future and current time in Seconds
        var timeLeft = Math.floor((futureTime - new Date().getTime()) / 1000);

        // Days left = time left / Seconds per Day
        var days = Math.floor(timeLeft / 86400);

        // 86400 seconds per Day
        timeLeft -= days * 86400;

        // Hours left = time left / Seconds per Hour
        var hours = Math.floor(timeLeft / 3600) % 24;

        // 3600 seconds per Hour
        timeLeft -= hours * 3600;

        // Minutes left = time left / Minutes per Hour
        var min = Math.floor(timeLeft / 60) % 60;

        // 60 seconds per minute
        timeLeft -= min * 60;

        // Seconds Left
        var sec = timeLeft % 60;

        $("#countdown-days").text(days);
        $("#countdown-hours").text(hours);
        $("#countdown-minutes").text(min);
        $("#countdown-seconds").text(sec);
    }, 0);
}

// Countdown Timer
$(document).ready(function () {
    if ($("#count-down-timer")) {
        let countdownTo = $("#count-down-timer").data("date");
        countDownTimer(countdownTo);
    }
});
