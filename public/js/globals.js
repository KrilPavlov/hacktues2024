<<<<<<< HEAD
/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/assets/js/globals.js":
/*!****************************************!*\
  !*** ./resources/assets/js/globals.js ***!
  \****************************************/
/***/ (() => {

$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

// Countdown Timer
$(document).ready(function () {
  if ($('#count-down-timer')) {
    var countdownTo = $('#count-down-timer').data('date');
    countDownTimer(countdownTo);
  }
});
$(document).ready(function () {
  var header = $('header');
  var headerHight = header.css('height');
  $("main").css("padding-top", headerHight);
  if ($(window).width() < 567) {
    var mb = '12rem';
    $(".price-details.dynamic").css("margin-bottom", mb);
    $(".primary-btn.dynamic").css("bottom", headerHight);
  }
  if ($('.form-group input').val() != "") {
    $('.form-group input').addClass("has-content");
  } else {
    $('.form-group input').removeClass("has-content");
  }
  $('#brand').on('change', function () {
    if ($('#brand').val() != "") {
      $('.select-container').removeClass("disabled");
    }
  });
  if ($('textarea').val() != "") {
    $('textarea').addClass("has-content");
  } else {
    $('textarea').removeClass("has-content");
  }
  if ($("#borica-form").length) {
    $("#borica-form").submit();
  }
  $(function () {
    $('.lazy').Lazy();
  });

  // Form
  $(".search-input input").keyup(function () {
    if ($(this).val() != "") {
      $('.autocomplete').addClass('show');
      $('.search-input .search').addClass('active');
    } else {
      $('.autocomplete').removeClass('show');
      $('.search-input .search').removeClass('active');
    }
  });

  // Input labels
  $(".form-group input, textarea").focusout(function () {
    if ($(this).val() != "") {
      $(this).addClass("has-content");
    } else {
      $(this).removeClass("has-content");
    }
  });

  // Toggle classes
  $(".basket-btn").on("click", function () {
    $(".basket").toggleClass('show');
  });
  $(".basket-btn-m").on("click", function () {
    $(".basket").toggleClass('show');
    $('body').toggleClass('stop-scrolling');
    $('html').toggleClass('stop-scrolling');
  });
  $(".close").on("click", function () {
    $(".basket").removeClass('show');
    $('body').removeClass('open-dropdown-m');
  });
  $(".loggedin-con").on("click", function () {
    $(this).toggleClass('show');
  });
  $(".loggedin").on("click", function () {
    $(this).toggleClass('show');
  });
  $(".burgur-menu").on("click", function () {
    $('header').toggleClass('active');
    $('nav').toggleClass('active');
    $('body').toggleClass('stop-scrolling');
    $('html').toggleClass('stop-scrolling');
  });
  $(".cat-cont").on("click", function (e) {
    $(this).toggleClass('active');
  });
  $(".close-category").on("click", function () {
    $(".cat-cont.actite").removeClass('active');
  });
  $(".category").on("click", function () {
    $(this).toggleClass('active');
    $(".cat-cont").toggleClass('active');
  });
  $("#more").on("click", function () {
    $(this).toggleClass('active');
    $("#all.content").toggleClass('active');
  });
  $("#scount").on("click", function () {
    $("#content.content").toggleClass('active');
  });

  // Aside filters listing page
  $("#morecatdesc").on("click", function () {
    $(".categorydescription").toggleClass('cut');
    $('.hide-mes').toggleClass('hide');
    $('.show-mes').toggleClass('show');
  });
  $("#morebrands").on("click", function () {
    $('.height.brands').toggleClass('cut');
    $('.hide-m-b').toggleClass('hide');
    $('.show-m-b').toggleClass('show');
  });
  $("#moremanufacturer").on("click", function () {
    $('.height.manu').toggleClass('cut');
    $('.hide-ma-b').toggleClass('hide');
    $('.show-ma-b').toggleClass('show');
  });
  $("#moremodels").on("click", function () {
    $('.height.models').toggleClass('cut');
    $('.hide-m-m').toggleClass('hide');
    $('.show-m-m').toggleClass('show');
  });
  $("#morecategories").on("click", function () {
    $('.height.category').toggleClass('cut');
    $('.hide-m-c').toggleClass('hide');
    $('.show-m-c').toggleClass('show');
  });
  $(".showmore").on("click", function () {
    $('ul.height.filter').toggleClass('sh');
    $('.hide-f-f').toggleClass('hide');
    $('.show-f-f').toggleClass('show');
  });

  // Dynamic filters
  $(".height.filter").each(function () {
    if ($(this).height() > 250) {
      $(this).addClass('cut');
    } else {
      $(this).next().toggleClass('hide');
    }
  });
  // Dynamic filters

  if ($('#manu-cat').children().length < 10) {
    $('#manu-cat').addClass('fixed-height');
    $('#moremanufacturer.cat').addClass('hide-btn');
  } else {
    $('#manu-cat').removeClass('fixed-height');
  }
  if ($('#cat-h').children().length < 10) {
    $('#cat-h').addClass('fixed-height');
    $('#morecategories.cat').addClass('hide-btn');
  } else {
    $('#cat-h').removeClass('fixed-height');
  }
  if ($('#brand-cat').children().length < 10) {
    $('#brand-cat').addClass('fixed-height');
    $('#morebrands.cat').addClass('hide-btn');
  } else {
    $('#brand-cat').removeClass('fixed-height');
  }

  // Filter on mobile
  $("a.filters").on("click", function () {
    $('aside#filters').toggleClass('show');
  });
  function sendAddres() {
    document.getElementById('add-address-form').submit();
  }

  // Profile address edit
  $("input[name=type]").change(function () {
    1 == $("input[name=type]:checked").val() ? $("#company, #vat").show() : $("#company, #vat").hide();
  });
  $(document).on("click", "#addresend", function () {
    $("#addresadd").is(":hidden") ? $("#addresadd").animate({
      height: "toggle"
    }) : sendAddres();
  });
  if ($("a.remove").length > 0) {
    $(document).on("click", "a.remove", function () {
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
          url: siteDir + "profil/adresi/delete/" + b + "/" + a,
          type: "POST",
          data: {
            operation: "delete",
            _method: "DELETE",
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
    });
  }
  function sendSms() {
    var a = false,
      b = $("#call").attr("dir"),
      c = $("#person").val(),
      d = $("#sms").val(),
      e = Array(),
      f = $('#fast_email').val(),
      g = $('#fast_address').val(),
      quantity = $('#fast_quantity').val();
    $("#color").length > 0 && e.push($("#color").val()), $("input.types").length > 0 && $("input.types").each(function () {
      e.push($(this).val());
    }), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#person").addClass("error")) : $("#person").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#sms").addClass("error")) : $("#sms").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#fast_email").addClass("error")) : $("#fast_email").removeClass("error"), "" === g || null === g || void 0 === g || "undefined" === g ? (a = !0, $("#fast_address").addClass("error")) : $("#fast_address").removeClass("error"), a ? $("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), quantity == null || quantity == '' || quantity < 1 ? $("#fast_quantity").addClass("error") : $("#fast_quantity").removeClass("error"), $.ajax({
      url: siteDir + "orders/fast",
      type: "POST",
      data: {
        id: b,
        person: c,
        number: d,
        email: f,
        address: g,
        quantity: quantity,
        options: JSON.stringify(e)
      },
      success: function success(a) {
        console.log(a);
        if ("success" === a) {
          window.location.href = $('#call').attr("data-route");
          $("#person,#sms,#fast_email,#fast_address,#fast_quantity").val(""), fbq("track", "Purchase", {
            content_ids: [b],
            content_type: "product",
            value: $("#price").val(),
            currency: "BGN"
          }, $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("success"));
          toastMsg('success', successIcon, 'Ð’Ð°ÑˆÐ°Ñ‚Ð° Ð¿Ð¾Ñ€ÑŠÑ‡ÐºÐ° Ðµ Ð¿Ñ€Ð¸ÐµÑ‚Ð°!');
        } else {
          $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error");
          toastMsg('error', errorIcon, a.error);
        }

        // Close popup
        $.fancybox.close();
        setTimeout(function () {
          return detachToast();
        }, 10000);
      },
      error: function error(a) {
        $("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error");
        $.fancybox.update();
        $.fancybox.close();
        toastMsg('error', errorIcon, 'Ð’ÑŠÐ·Ð½Ð¸ÐºÐ½Ð° Ð³Ñ€ÐµÑˆÐºÐ°, Ð¼Ð¾Ð»Ñ Ð¾Ð¿Ð¸Ñ‚Ð°Ð¹Ñ‚Ðµ Ð¾Ñ‚Ð½Ð¾Ð²Ð¾');
        setTimeout(function () {
          return detachToast();
        }, 10000);
      }
    }));
  }

  // Toast notification for successful, error or warning msg
  // classState options are -> success, error, warning
  function toastMsg(classState, icon, msg) {
    var $toast = $("<div class=\"js-toast-msg ".concat(classState, "\">").concat(icon, " ").concat(msg, "</div>"));
    var $header = $('header');
    $header.append($toast);
  }
  function detachToast() {
    $('.js-toast-msg').detach();
  }
  if ($("#call").length > 0) {
    $(document).on("click", "#call", function () {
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
        src: "<div class=\"sms\"><div class=\"title\">\u0411\u044A\u0440\u0437\u0430 \u043F\u043E\u0440\u044A\u0447\u043A\u0430</div>\xD0\u2019\xD1\u0160\xD0\xB2\xD0\xB5\xD0\xB4\xD0\xB5\xD1\u201A\xD0\xB5 \xD0\xB2\xD0\xB0\xD1\u02C6\xD0\xB8\xD1\u201A\xD0\xB5 \xD0\xB4\xD0\xB0\xD0\xBD\xD0\xBD\xD0\xB8 \xD0\xB8 \xD1\u201E\xD0\xB8\xD0\xBD\xD0\xB0\xD0\xBB\xD0\xB8\xD0\xB7\xD0\xB8\xD1\u20AC\xD0\xB0\xD0\xB9\xD1\u201A\xD0\xB5 \xD1\x81 \xD0\xB1\xD1\u0192\xD1\u201A\xD0\xBE\xD0\xBD\xD0\xB0 \xD0\u0178\xD0\u017E\xD0 \xD0\xAA\xD0\xA7\xD0\x90\xD0\u2122<br /><input type=\"text\" id=\"person\" placeholder=\"\u0412\u0430\u0448\u0435\u0442\u043E \u0438\u043C\u0435\" /><input type=\"text\" id=\"sms\" placeholder=\"\u0422\u0435\u043B\u0435\u0444\u043E\u043D \u0437\u0430 \u0432\u0440\u044A\u0437\u043A\u0430\" /><input type=\"email\" id=\"fast_email\" placeholder=\"\xD0\u02DC\xD0\xBC\xD0\xB5\xD0\xB9\xD0\xBB\" /><input type=\"text\" id=\"fast_address\" placeholder=\"\xD0\u201D\xD0\xB0\xD0\xBD\xD0\xBD\xD0\xB8 \xD0\xB7\xD0\xB0 \xD0\xB4\xD0\xBE\xD1\x81\xD1\u201A\xD0\xB0\xD0\xB2\xD0\xBA\xD0\xB0\" /><input type=\"number\" id=\"fast_quantity\" placeholder=\"\xD0\u0161\xD0\xBE\xD0\xBB\xD0\xB8\xD1\u2021\xD0\xB5\xD1\x81\xD1\u201A\xD0\xB2\xD0\xBE\" value=\"\" /><span id=\"smsresult\"></span><a id=\"now\" class=\"btn\">\u041F\u043E\u0440\u044A\u0447\u0430\u0439</a></div>",
        type: "html",
        opts: {
          afterLoad: function afterLoad() {
            $("#result").removeClass("error").removeClass("loading").removeClass("success").html("");
          }
        }
      })), $("#sms").keypress(function (a) {
        13 === a.which && sendSms();
      });
    });
    $(document).on("click", "#now", sendSms);
  }

  // Login
  $("a.forgot").length > 0 && $(document).on("click", "a.forgot", function () {
    $("#forgot").is(":hidden") && ($("#forgot").animate({
      height: "toggle"
    }), $("a.forgot").animate({
      opacity: 0
    }));
  });
  $("a.forgot-b2b").length > 0 && $(document).on("click", "a.forgot-b2b", function () {
    $("#forgot-b2b").is(":hidden") && ($("#forgot-b2b").animate({
      height: "toggle"
    }), $("a.forgot-b2b").animate({
      opacity: 0
    }));
  });
  $("a.regist").on("click", function () {
    if ($("#registration").is(":hidden")) $("#registration").animate({
      height: "toggle"
    });
    $(this).toggleClass('hide');
    $("a.acc").toggleClass('show');
  });
  $("a.regist-b2b").on("click", function () {
    if ($("#registration-b2b").is(":hidden")) $("#registration-b2b").animate({
      height: "toggle"
    });
    $(this).toggleClass('hide');
    $("a.acc-b2b").toggleClass('show');
  });

  // Social media links
  $(".social-link").length > 0 && $(".social-link").click(function () {
    return window.open($(this).data("link"), "_blank"), !1;
  });

  // FAQ
  $("a.question").length > 0 && $(document).on("click", "a.question", function () {
    $(this).hasClass("active") ? $(this).removeClass("active").next().slideUp("normal") : $(this).addClass("active").next().slideDown("normal");
  });

  // hamburger menu
  var menuBtn = document.querySelector('.menu-btn');
  var menuOpen = false;
  menuBtn.addEventListener('click', function () {
    if (!menuOpen) {
      menuBtn.classList.add('open');
      menuOpen = true;
    } else {
      menuBtn.classList.remove('open');
      menuOpen = false;
    }
  });
  // Dynamic margin
  var container = $('.container');
  var containerMargin = container.css('margin-left');
  $(".slogan-cont").css("left", containerMargin);
  $('.slider').ready(function () {
    $(".hero .slick-dots").css("left", containerMargin);
  });

  // Close modal
  $(document).on('click', 'body', function (e) {
    if ($(e.target).closest('.basket, .basket-btn-m, .basket-btn').length === 0) {
      if ($(".basket").hasClass('show')) {
        $(".basket").removeClass('show');
        if ($(window).width() < 767) {
          $('body').toggleClass('open-dropdown-m');
        }
      }
    }
    if ($(e.target).closest('.autocomplete, .search-input').length === 0) {
      if ($(".autocomplete").hasClass('show')) {
        $(".autocomplete").removeClass('show');
      }
    }
  });
  $(document).on('click', 'body', function (e) {
    if ($(e.target).closest('.loggedin, .account-dropdown').length === 0) {
      if ($(".loggedin").hasClass('show')) {
        $(".loggedin").removeClass('show');
      }
    }
  });

  //   Form
  $("select, input").change(function () {
    if ($(this).val() != "") {
      $(this).parent().addClass('has-content');
    } else {
      $(this).removeClass('has-content');
    }
  });
  $('.hover-con-cat').hover(function () {
    $('body').toggleClass('open-dropdown');
    $('html').toggleClass('open-dropdown');
  });
  $('.basket').hover(function () {
    if ($(window).width() > 767) {
      $('body').toggleClass('open-dropdown');
      $('html').toggleClass('open-dropdown');
    }
  });
  $("#theme").on("change", function () {
    if ($("#theme").length > 0) {
      $(".slct").removeClass("hide");
    }
  });

  // Tabs
  if ($(".tabs").length > 0) {
    var b = $(".content").length > 0 ? $(".content:first").attr("data-id") : "";
    b.length > 0 ? $("#lastab").length > 0 ? actualWidth > 800 && $("#tabtn" + b).addClass("select") : $("#tabtn" + b).addClass("select") : $("#lastab").length > 0 ? actualWidth > 800 && $(".tabs a:first").addClass("select") : $(".tabs a:first").addClass("select"), $("#lastab").length > 0 ? actualWidth > 800 && $(".content:first").show() : $(".content:first").show(), $(".tabs a").click(function () {
      return $(".tabs a").removeClass("select"), $(".content").hide(), $(this).addClass("select"), $($(this).attr("href")).fadeIn(), !1;
    });
  }

  //   Slider

  var slider_arrows = true;
  var pagination = true;
  var autoplay = true;
  var pause_on_hover = false;
  var slider_timeout = 2000;
  var slider_slide_speed = 400;
  if ($('#hero-slider').length != 0) {
    slider_arrows = $('#hero-slider').data('arrows') ? true : false;
    pagination = $('#hero-slider').data('pagination') ? true : false;
    autoplay = $('#hero-slider').data('autoplay') ? true : false;
    pause_on_hover = $('#hero-slider').data('pause-on-hover') ? true : false;
    slider_timeout = $('#hero-slider').data('timeout');
    slider_slide_speed = $('#hero-slider').data('slide-speed');
  }
  $('.slider').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: slider_arrows,
    speed: slider_slide_speed,
    infinite: true,
    autoplay: autoplay,
    autoplaySpeed: slider_timeout,
    fade: true,
    dots: pagination,
    pauseOnHover: pause_on_hover,
    nextArrow: '<div class="arrow-con next"><i class="arrow right"></i> </div>',
    prevArrow: '<div class="arrow-con prev"><i class="arrow left"></i> </div>'
  });
  $('.brands-carousel').slick({
    slidesToShow: 3,
    slidesToScroll: 3,
    dots: true,
    arrows: false,
    focusOnSelect: true,
    responsive: [{
      breakpoint: 1025,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    }, {
      breakpoint: 769,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    }, {
      breakpoint: 567,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }]
  });
  $('.cars-carousel').slick({
    slidesToShow: 9,
    slidesToScroll: 3,
    arrows: true,
    infinite: false,
    centralMode: true,
    nextArrow: '<div class="arrow-con next"><i class="arrow right"></i> </div>',
    prevArrow: '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
    responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 6,
        slidesToScroll: 3
      }
    }, {
      breakpoint: 768,
      settings: {
        slidesToShow: 6,
        slidesToScroll: 3
      }
    }, {
      breakpoint: 567,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3
      }
    }]
  });
  $('.js-slider-products').slick({
    infinite: false,
    arrows: true,
    slidesToShow: 4,
    slidesToScroll: 4,
    touchMove: true,
    swipe: true,
    prevArrow: "<button class=\"arrow-left\">\n      <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-left-short\" viewBox=\"0 0 16 16\">\n        <path fill-rule=\"evenodd\" d=\"M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z\"/>\n      </svg>\n    </button>",
    nextArrow: "<button class=\"arrow-right\">\n          <svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" fill=\"currentColor\" class=\"bi bi-arrow-right-short\" viewBox=\"0 0 16 16\">\n            <path fill-rule=\"evenodd\" d=\"M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z\"/>\n          </svg>\n    </button>",
    responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3
      }
    }, {
      breakpoint: 700,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    }]
  });
  if ($("#lsend").length > 0) {
    $(document).on("click", "#lsend", sendLogin);
    $("#user, #pass").keypress(function (a) {
      13 == a.which && sendLogin();
    });
  }
  if ($("#lsend-b2b").length > 0) {
    $(document).on("click", "#lsend-b2b", sendLoginB2b);
    $("#b2b-user, #b2b-pass").keypress(function (a) {
      13 == a.which && sendLoginB2b();
    });
  }
  if ($("#psend").length > 0) {
    $(document).on("click", "#psend", sendPassword);
  }
  if ($("#psend-b2b").length > 0) {
    $(document).on("click", "#psend-b2b", sendPasswordb2b);
  }
  if ($("div.sigin.b2b a.button").length > 0) {
    $(document).on("click", "div.sigin.b2b a.button.acc-b2b", sendRegistrationb2b);
    $("#name, #mail, #phone, #password, #again").keypress(function (a) {
      13 == a.which && sendRegistrationb2b();
    });
  }
  if ($("div.sigin a.button").length > 0) {
    $(document).on("click", "div.sigin a.button.acc", sendRegistration);
    $("#name, #mail, #phone, #password, #again").keypress(function (a) {
      13 == a.which && sendRegistration();
    });
  }
  function setStars(a) {
    for (i = 0; i <= 5; i++) i <= a ? $("#s" + i).removeClass("null").addClass("full") : $("#s" + i).removeClass("full").addClass("null");
  }
  if ($("#reviewsend").length > 0) {
    $("div.add em").hover(function () {
      setStars($(this).attr("dir"));
    }, function () {
      setStars($("#reating").val());
    });
    $(document).on("click", "div.add em", function () {
      var a = $(this).attr("dir"),
        b = $(this).attr("title");
      setStars(a), $("#reating").val(a), $("#startxt").html(b);
    });
  }
  if ($("a.reviews").length > 0) {
    $(document).on("click", "a.reviews", function () {
      $("html, body").animate({
        scrollTop: $("#details").offset().top - 200
      }, 'linear', function () {
        $(".tabs a").removeClass("select");
        $(".content").hide();
        $("#tabtn5").addClass("select");
        $("#tab5").fadeIn();
      });
    });
  }
  var siteDir = document.location.protocol + "//" + self.location.hostname + (location.port ? ":" + location.port + "/" : "/");
  var loadIcon = '<img src="' + siteDir + "Images/Icons/load.gif\" width=\"16px\" height=\"16px\"  alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />";
  var sendIcon = '<img src="' + siteDir + "Images/Icons/send.gif\" width=\"16px\" height=\"16px\" alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />";
  var errorIcon = '<img src="' + siteDir + "images/error.png\" width=\"18px\" height=\"16px\" alt=\"\u0413\u0440\u0435\u0448\u043A\u0430: \" />";
  var successIcon = '<img src="' + siteDir + "images/success.png\" width=\"18px\" height=\"16px\" alt=\"\u0423\u0441\u043F\u0435\u0445: \" />";
  var cartIcon = '<img src="' + siteDir + "Images/Icons/loader.gif\" width=\"32px\" height=\"32px\" alt=\"\u0417\u0430\u0440\u0435\u0436\u0434\u0430\u043D\u0435 ...\" />";
  var wrongIcon = '<img src="' + siteDir + "Images/Icons/wrong.png\" width=\"32px\" height=\"32px\" alt=\"\u0413\u0440\u0435\u0448\u043A\u0430!\" />";
  $(document).on("click", "a.like", function () {
    var a = $(this).attr("rev"),
      b = $(this).attr("data-name");
    $(this).removeClass("yes").removeClass("no").html(loadIcon);
    $.ajax({
      url: siteDir + "items/like",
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
  });
  $(document).on("click", "a.like-b2b", function () {
    var a = $(this).attr("rev"),
      b = $(this).attr("data-name");
    $(this).removeClass("yes").removeClass("no").html(loadIcon);
    $.ajax({
      url: siteDir + "items/like",
      type: "POST",
      data: {
        id: a
      },
      success: function success(c) {
        "no" == c || "yes" == c ? "yes" == c ? ($("a.like-b2b").removeClass("yes").removeClass("no").addClass(c).html("<svg id=\"Group_353\" data-name=\"Group 353\" xmlns=\"http://www.w3.org/2000/svg\" width=\"13.542\" height=\"13.518\" viewBox=\"0 0 13.542 13.518\">\n" + "                                    <path id=\"Path_176\" data-name=\"Path 176\" d=\"M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z\" transform=\"translate(-31.917 37.335)\" fill=\"#717171\"/>\n" + "                                    <path id=\"Path_177\" data-name=\"Path 177\" d=\"M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z\" transform=\"translate(-159.796 14.704)\" fill=\"#717171\"/>\n" + "                                </svg>\n" + "                                ÐŸÑ€Ð¾Ð´ÑƒÐºÑ‚ÑŠÑ‚ Ðµ Ð´Ð¾Ð±Ð°Ð²ÐµÐ½ Ð² Ð¸Ð·Ð±Ñ€Ð°Ð½Ð¸"), fbq("track", "AddToWishlist", {
          content_name: b,
          content_ids: [a],
          content_type: "product"
        })) : $("a.like-b2b").removeClass("yes").removeClass("no").addClass(c).html("<svg id=\"Group_353\" data-name=\"Group 353\" xmlns=\"http://www.w3.org/2000/svg\" width=\"13.542\" height=\"13.518\" viewBox=\"0 0 13.542 13.518\">\n" + "                                    <path id=\"Path_176\" data-name=\"Path 176\" d=\"M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z\" transform=\"translate(-31.917 37.335)\" fill=\"#717171\"/>\n" + "                                    <path id=\"Path_177\" data-name=\"Path 177\" d=\"M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z\" transform=\"translate(-159.796 14.704)\" fill=\"#717171\"/>\n" + "                                </svg>\n" + "                                Ð”Ð¾Ð±Ð°Ð²Ð¸ Ð² Ð¸Ð·Ð±Ñ€Ð°Ð½Ð¸") : swal({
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
  function sendLogin() {
    var a = !1,
      b = $("#user").val(),
      c = $("#pass").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#user").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#user").addClass("error")) : $("#user").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#pass").addClass("error")) : $("#pass").removeClass("error"), a ? $("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "login",
      type: "POST",
      data: {
        type: "Login",
        mail: b,
        pass: c
      },
      success: function success(a) {
        if (a == 'success') {
          window.location.reload(!0);
        } else {
          $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
        }
      },
      error: function error() {
        $("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    }));
  }
  function sendLoginB2b() {
    var a = !1,
      b = $("#b2b-user").val(),
      c = $("#b2b-pass").val();
    "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#b2b-user").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#b2b-user").addClass("error")) : $("#b2b-user").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#b2b-pass").addClass("error")) : $("#b2b-pass").removeClass("error"), a ? $("#lresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#lresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "b2b/login",
      type: "POST",
      data: {
        type: "Login",
        mail: b,
        pass: c
      },
      success: function success(a) {
        if (a == 'success') {
          window.location.replace('/');
        } else {
          $("#lresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
        }
      },
      error: function error() {
        $("#lresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    }));
  }
  function sendPassword() {
    "use strict";

    var a = $("#email").val();
    "" === a || null === a || void 0 === a || "undefined" === a ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u0432\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044F\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!")) : a.indexOf("@") < 1 || a.lastIndexOf(".") < a.indexOf("@") + 2 || a.lastIndexOf(".") + 2 >= a.length ? ($("#email").removeClass("error").addClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u043A\u043E\u0440\u0435\u043A\u0442\u0435\u043D e-mail \u0430\u0434\u0440\u0435\u0441!")) : ($("#email").removeClass("error"), $("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "forgot-password",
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
  function sendPasswordb2b() {
    "use strict";

    var a = $("#email-b2b").val();
    "" === a || null === a || void 0 === a || "undefined" === a ? ($("#email-b2b").removeClass("error").addClass("error"), $("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u0432\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u0432\u0430\u0448\u0438\u044F\u0442 e-mail \u0430\u0434\u0440\u0435\u0441!")) : a.indexOf("@") < 1 || a.lastIndexOf(".") < a.indexOf("@") + 2 || a.lastIndexOf(".") + 2 >= a.length ? ($("#email").removeClass("error").addClass("error"), $("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0432\u0435\u0434\u0435\u0442\u0435 \u043A\u043E\u0440\u0435\u043A\u0442\u0435\u043D e-mail \u0430\u0434\u0440\u0435\u0441!")) : ($("#email-b2b").removeClass("error"), $("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "forgot-password",
      type: "POST",
      data: {
        mail: a,
        b2b: true
      },
      success: function success(a) {
        "success" === a ? ($("#email").val(""), $("#fresult-b2b").removeClass("error-b2b").removeClass("loading").removeClass("success").addClass("success").html(successIcon + "Ð˜Ð·Ð¿Ñ€Ð°Ñ‚ÐµÐ½ Ðµ Ð¸Ð¼ÐµÐ¹Ð» Ð·Ð° Ñ€ÐµÑÑ‚Ð°Ñ€Ñ‚Ð¸Ñ€Ð°Ð½Ðµ Ð½Ð° Ð¿Ð°Ñ€Ð¾Ð»Ð°Ñ‚Ð°!")) : $("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      },
      error: function error() {
        $("#fresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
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
        url: siteDir + "register",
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
    if ($("#edit").length > 0) {
      $(document).on("click", "#edit", sendEdit);
      $("#name, #surname, #mail, #phone").keypress(function (a) {
        13 === a.which && sendEdit();
      });
    }
  }
  function sendRegistrationb2b() {
    if ($("#registration-b2b").is(":hidden")) $("#registration-b2b").animate({
      height: "toggle"
    }), $(this).html("\u0421\u044A\u0437\u0434\u0430\u0439 \u0430\u043A\u0430\u0443\u043D\u0442");else {
      var a = !1,
        b = $("#name-b2b").val(),
        c = $("#mail-b2b").val(),
        d = $("#phone-b2b").val(),
        e = $("#password-b2b").val(),
        f = $("#again-b2b").val();
      "" === b || null === b || void 0 === b || "undefined" === b ? (a = !0, $("#name-b2b").addClass("error")) : $("#name-b2b").removeClass("error"), "" === c || null === c || void 0 === c || "undefined" === c ? (a = !0, $("#mail-b2b").addClass("error")) : c.indexOf("@") < 1 || c.lastIndexOf(".") < c.indexOf("@") + 2 || c.lastIndexOf(".") + 2 >= c.length ? (a = !0, $("#mail-b2b").addClass("error")) : $("#mail-b2b").removeClass("error"), "" === d || null === d || void 0 === d || "undefined" === d ? (a = !0, $("#phone-b2b").addClass("error")) : $("#phone-b2b").removeClass("error"), "" === e || null === e || void 0 === e || "undefined" === e ? (a = !0, $("#password-b2b").addClass("error")) : $("#password-b2b").removeClass("error"), "" === f || null === f || void 0 === f || "undefined" === f ? (a = !0, $("#again-b2b").addClass("error")) : $("#again-b2b").removeClass("error"), e.length > 0 && f.length > 0 && (e !== f ? (a = !0, $("#password-b2b").addClass("error"), $("#again-b2b").addClass("error")) : ($("#password-b2b").removeClass("error"), $("#again-b2b").removeClass("error"))), a ? $("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0438\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(loadIcon + "\u041C\u043E\u043B\u044F \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
        url: siteDir + "register",
        type: "POST",
        data: {
          name: b,
          mail: c,
          phone: d,
          password: e,
          newsletter: $("#subscrib-b2b").is(":checked") ? "add" : ""
        },
        success: function success(a) {
          "success" === a ? (fbq("track", "CompleteRegistration", {
            value: 0,
            currency: "EUR",
            content_name: "Signup",
            status: "complete"
          }), window.location.reload(!0)) : $("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered" === a ? errorIcon + "\u0412\u0435\u0447\u0435 \u0438\u043C\u0430\u0442\u0435 \u0441\u044A\u0437\u0434\u0430\u0434\u0435\u043D \u043F\u0440\u043E\u0444\u0438\u043B \u0432 \u043D\u0430\u0448\u0438\u044F \u0441\u0430\u0439\u0442!" : errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
        },
        error: function error() {
          $("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
        }
      }));
    }
    if ($("#edit").length > 0) {
      $(document).on("click", "#edit", sendEdit);
      $("#name, #surname, #mail, #phone").keypress(function (a) {
        13 === a.which && sendEdit();
      });
    }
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
  $("#newsletter").keypress(function (a) {
    13 === a.which && sendNewsletter();
  });
  $(document).on("click", "#nsend", sendNewsletter);
  function sendNewsletter() {
    "use strict";

    var a = !1,
      b = $("#newsletter").val();
    "" === b && null === b && void 0 === b && "undefined" === b ? (a = !0, $("#newsletter").addClass("error")) : b.indexOf("@") < 1 || b.lastIndexOf(".") < b.indexOf("@") + 2 || b.lastIndexOf(".") + 2 >= b.length ? (a = !0, $("#newsletter").addClass("error")) : $("#newsletter").removeClass("error"), a ? $("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(errorIcon + "\u041C\u043E\u043B\u044F, \u043A\u043E\u0440\u0435\u0433\u0438\u0440\u0430\u0439\u0442\u0435 \u0432\u044A\u0437\u043D\u0438\u043A\u043D\u0430\u043B\u0438\u0442\u0435 \u0433\u0440\u0435\u0448\u043A\u0438!") : ($("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(sendIcon + "\u041C\u043E\u043B\u044F, \u0438\u0437\u0447\u0430\u043A\u0430\u0439\u0442\u0435 ..."), $.ajax({
      url: siteDir + "newsletter",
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
  $(document).on("click", "#csend", sendContactSend), $("#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address").keypress(function (a) {
    13 == a.which && sendContactSend();
  });
  $("#gsend").length > 0 && ($(document).on("click", "#gsend", sendWarranty), $("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").keypress(function (a) {
    13 == a.which && sendWarranty();
  }));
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
      success: function success(a) {
        $("#result").removeClass("error").removeClass("loading").removeClass("success"), "success" === a ? ($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""), $("#accept").prop("checked", !1), $("#result").addClass("success").html(successIcon + "\u0417\u0430\u044F\u0432\u043A\u0430\u0442\u0430 \u0437\u0430 \u0432\u0440\u044A\u0449\u0430\u043D\u0435 \u043D\u0430 \u0437\u0430\u043A\u0443\u043F\u0435\u043D\u0438\u044F \u043F\u0440\u043E\u0434\u0443\u043A\u0442 \u0435 \u0438\u0437\u043F\u0440\u0430\u0442\u0435\u043D\u0430 \u0443\u0441\u043F\u0435\u0448\u043D\u043E!")) : $("result").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      },
      error: function error() {
        $("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(errorIcon + "\u0412\u044A\u0437\u043D\u0438\u043A\u043D\u0430 \u0433\u0440\u0435\u0448\u043A\u0430, \u043C\u043E\u043B\u044F \u043E\u043F\u0438\u0442\u0430\u0439\u0442\u0435 \u043E\u0442\u043D\u043E\u0432\u043E!");
      }
    }));
  }
});
$("#color").length > 0 && $(document).on("click", "div.color a", function () {
  $("#color").val($(this).attr("dir")).attr("rel", $(this).attr("rev") > 0 ? $(this).attr("rev") : 0), $("#setcolor").html($(this).attr("rel")), $("div.color a").removeClass("active"), $(this).addClass("active");
})

/*window.dataLayer = window.dataLayer || []
gtag("js", new Date)
gtag("config", "UA-23386526-23")
!function (a, b, c, d, e, f, g) {
  a.fbq || (e = a.fbq = function () {
    e.callMethod ? e.callMethod.apply(e, arguments) : e.queue.push(arguments)
  }, a._fbq || (a._fbq = e), e.push = e, e.loaded = !0, e.version = "2.0", e.queue = [], f = b.createElement(c), f.async = !0, f.src = d, g = b.getElementsByTagName(c)[0], g.parentNode.insertBefore(f, g))
}*/(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js");
fbq("init", "872783643158228");
fbq("track", "PageView");
$(document).ready(function () {
  $(".clever-link").click(function () {
    return window.open($(this).data("link"), "_blank");
  });

  // Cookies
  if (!$('#cookieAlert')) {
    $('main').removeClass('cookie');
  }
  $('#close-cookie').click(function () {
    $('#cookieAlert').removeClass('show');
    setTimeout(function () {
      var header = $('header');
      var headerHight = header.css('height');
      $("main").css("padding-top", headerHight);
      if ($(window).width() < 567) {
        var marginBottom = '2rem';
        $(".price-details.dynamic").css("margin-bottom", marginBottom);
        var fixed = '8rem';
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
    $('.cookiealert').removeClass("scroll");
  } else {
    $('.cookiealert').addClass("scroll");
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
    $('#countdown-days').text(days);
    $('#countdown-hours').text(hours);
    $('#countdown-minutes').text(min);
    $('#countdown-seconds').text(sec);
  }, 0);
}

// Countdown Timer
$(document).ready(function () {
  if ($('#count-down-timer')) {
    var countdownTo = $('#count-down-timer').data('date');
    countDownTimer(countdownTo);
  }
});

/***/ }),

/***/ "./resources/assets/css/layouts/pages/brands.scss":
/*!********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/brands.scss ***!
  \********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/infoPages.scss":
/*!***********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/infoPages.scss ***!
  \***********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/manufacturers.scss":
/*!***************************************************************!*\
  !*** ./resources/assets/css/layouts/pages/manufacturers.scss ***!
  \***************************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/blog.scss":
/*!******************************************************!*\
  !*** ./resources/assets/css/layouts/pages/blog.scss ***!
  \******************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/success.scss":
/*!*********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/success.scss ***!
  \*********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/about.scss":
/*!*******************************************************!*\
  !*** ./resources/assets/css/layouts/pages/about.scss ***!
  \*******************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/profile.scss":
/*!*********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/profile.scss ***!
  \*********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/styleb2b.sass":
/*!**********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/styleb2b.sass ***!
  \**********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/contacts.scss":
/*!**********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/contacts.scss ***!
  \**********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/login.scss":
/*!*******************************************************!*\
  !*** ./resources/assets/css/layouts/pages/login.scss ***!
  \*******************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/headline.scss":
/*!**********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/headline.scss ***!
  \**********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/components/footer.scss":
/*!*****************************************************!*\
  !*** ./resources/assets/css/components/footer.scss ***!
  \*****************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/css/app.css":
/*!*******************************!*\
  !*** ./resources/css/app.css ***!
  \*******************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/maxauto.sass":
/*!*******************************************!*\
  !*** ./resources/assets/css/maxauto.sass ***!
  \*******************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/components/header.sass":
/*!*****************************************************!*\
  !*** ./resources/assets/css/components/header.sass ***!
  \*****************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/category.scss":
/*!**********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/category.scss ***!
  \**********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./resources/assets/css/layouts/pages/product.scss":
/*!*********************************************************!*\
  !*** ./resources/assets/css/layouts/pages/product.scss ***!
  \*********************************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = __webpack_modules__;
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/chunk loaded */
/******/ 	(() => {
/******/ 		var deferred = [];
/******/ 		__webpack_require__.O = (result, chunkIds, fn, priority) => {
/******/ 			if(chunkIds) {
/******/ 				priority = priority || 0;
/******/ 				for(var i = deferred.length; i > 0 && deferred[i - 1][2] > priority; i--) deferred[i] = deferred[i - 1];
/******/ 				deferred[i] = [chunkIds, fn, priority];
/******/ 				return;
/******/ 			}
/******/ 			var notFulfilled = Infinity;
/******/ 			for (var i = 0; i < deferred.length; i++) {
/******/ 				var [chunkIds, fn, priority] = deferred[i];
/******/ 				var fulfilled = true;
/******/ 				for (var j = 0; j < chunkIds.length; j++) {
/******/ 					if ((priority & 1 === 0 || notFulfilled >= priority) && Object.keys(__webpack_require__.O).every((key) => (__webpack_require__.O[key](chunkIds[j])))) {
/******/ 						chunkIds.splice(j--, 1);
/******/ 					} else {
/******/ 						fulfilled = false;
/******/ 						if(priority < notFulfilled) notFulfilled = priority;
/******/ 					}
/******/ 				}
/******/ 				if(fulfilled) {
/******/ 					deferred.splice(i--, 1)
/******/ 					var r = fn();
/******/ 					if (r !== undefined) result = r;
/******/ 				}
/******/ 			}
/******/ 			return result;
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/jsonp chunk loading */
/******/ 	(() => {
/******/ 		// no baseURI
/******/ 		
/******/ 		// object to store loaded and loading chunks
/******/ 		// undefined = chunk not loaded, null = chunk preloaded/prefetched
/******/ 		// [resolve, reject, Promise] = chunk loading, 0 = chunk loaded
/******/ 		var installedChunks = {
/******/ 			"/js/globals": 0,
/******/ 			"css/header": 0,
/******/ 			"css/maxauto": 0,
/******/ 			"css/product": 0,
/******/ 			"css/category": 0,
/******/ 			"css/app": 0,
/******/ 			"css/footer": 0,
/******/ 			"css/headline": 0,
/******/ 			"css/login": 0,
/******/ 			"css/contacts": 0,
/******/ 			"css/styleb2b": 0,
/******/ 			"css/profile": 0,
/******/ 			"css/about": 0,
/******/ 			"css/success": 0,
/******/ 			"css/blog": 0,
/******/ 			"css/manufacturers": 0,
/******/ 			"css/infoPages": 0,
/******/ 			"css/brands": 0
/******/ 		};
/******/ 		
/******/ 		// no chunk on demand loading
/******/ 		
/******/ 		// no prefetching
/******/ 		
/******/ 		// no preloaded
/******/ 		
/******/ 		// no HMR
/******/ 		
/******/ 		// no HMR manifest
/******/ 		
/******/ 		__webpack_require__.O.j = (chunkId) => (installedChunks[chunkId] === 0);
/******/ 		
/******/ 		// install a JSONP callback for chunk loading
/******/ 		var webpackJsonpCallback = (parentChunkLoadingFunction, data) => {
/******/ 			var [chunkIds, moreModules, runtime] = data;
/******/ 			// add "moreModules" to the modules object,
/******/ 			// then flag all "chunkIds" as loaded and fire callback
/******/ 			var moduleId, chunkId, i = 0;
/******/ 			if(chunkIds.some((id) => (installedChunks[id] !== 0))) {
/******/ 				for(moduleId in moreModules) {
/******/ 					if(__webpack_require__.o(moreModules, moduleId)) {
/******/ 						__webpack_require__.m[moduleId] = moreModules[moduleId];
/******/ 					}
/******/ 				}
/******/ 				if(runtime) var result = runtime(__webpack_require__);
/******/ 			}
/******/ 			if(parentChunkLoadingFunction) parentChunkLoadingFunction(data);
/******/ 			for(;i < chunkIds.length; i++) {
/******/ 				chunkId = chunkIds[i];
/******/ 				if(__webpack_require__.o(installedChunks, chunkId) && installedChunks[chunkId]) {
/******/ 					installedChunks[chunkId][0]();
/******/ 				}
/******/ 				installedChunks[chunkId] = 0;
/******/ 			}
/******/ 			return __webpack_require__.O(result);
/******/ 		}
/******/ 		
/******/ 		var chunkLoadingGlobal = self["webpackChunk"] = self["webpackChunk"] || [];
/******/ 		chunkLoadingGlobal.forEach(webpackJsonpCallback.bind(null, 0));
/******/ 		chunkLoadingGlobal.push = webpackJsonpCallback.bind(null, chunkLoadingGlobal.push.bind(chunkLoadingGlobal));
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module depends on other loaded chunks and execution need to be delayed
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/js/globals.js")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/maxauto.sass")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/components/header.sass")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/category.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/product.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/brands.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/infoPages.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/manufacturers.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/blog.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/success.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/about.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/profile.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/styleb2b.sass")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/contacts.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/login.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/layouts/pages/headline.scss")))
/******/ 	__webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/assets/css/components/footer.scss")))
/******/ 	var __webpack_exports__ = __webpack_require__.O(undefined, ["css/header","css/maxauto","css/product","css/category","css/app","css/footer","css/headline","css/login","css/contacts","css/styleb2b","css/profile","css/about","css/success","css/blog","css/manufacturers","css/infoPages","css/brands"], () => (__webpack_require__("./resources/css/app.css")))
/******/ 	__webpack_exports__ = __webpack_require__.O(__webpack_exports__);
/******/ 	
/******/ })()
;
=======
(()=>{var e,s={8454:()=>{function e(e){var s=new Date(e).getTime();setInterval((function(){var e=Math.floor((s-(new Date).getTime())/1e3),a=Math.floor(e/86400);e-=86400*a;var r=Math.floor(e/3600)%24;e-=3600*r;var o=Math.floor(e/60)%60,l=(e-=60*o)%60;$("#countdown-days").text(a),$("#countdown-hours").text(r),$("#countdown-minutes").text(o),$("#countdown-seconds").text(l)}),0)}$.ajaxSetup({headers:{"X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr("content")}}),$(document).ready((function(){$("#count-down-timer")&&e($("#count-down-timer").data("date"))})),$(document).ready((function(){var e=$("header").css("height");if($("main").css("padding-top",e),$(window).width()<567){$(".price-details.dynamic").css("margin-bottom","12rem"),$(".primary-btn.dynamic").css("bottom",e)}function s(){var e=!1,s=$("#call").attr("dir"),o=$("#person").val(),l=$("#sms").val(),t=Array(),n=$("#fast_email").val(),i=$("#fast_address").val(),d=$("#fast_quantity").val();$("#color").length>0&&t.push($("#color").val()),$("input.types").length>0&&$("input.types").each((function(){t.push($(this).val())})),""===o||null==o||"undefined"===o?(e=!0,$("#person").addClass("error")):$("#person").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#sms").addClass("error")):$("#sms").removeClass("error"),""===n||null==n||"undefined"===n?(e=!0,$("#fast_email").addClass("error")):$("#fast_email").removeClass("error"),""===i||null==i||"undefined"===i?(e=!0,$("#fast_address").addClass("error")):$("#fast_address").removeClass("error"),e?$("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Моля, корегирайте възникналите грешки!"):($("#smsresult").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(f+"Моля, изчакайте ..."),null==d||""==d||d<1?$("#fast_quantity").addClass("error"):$("#fast_quantity").removeClass("error"),$.ajax({url:g+"orders/fast",type:"POST",data:{id:s,person:o,number:l,email:n,address:i,quantity:d,options:JSON.stringify(t)},success:function(e){console.log(e),"success"===e?(window.location.href=$("#call").attr("data-route"),$("#person,#sms,#fast_email,#fast_address,#fast_quantity").val(""),fbq("track","Purchase",{content_ids:[s],content_type:"product",value:$("#price").val(),currency:"BGN"},$("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("success")),a("success",w,"Вашата поръка беше успешно приета!")):($("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error"),a("error",b,e.error)),$.fancybox.close(),setTimeout((function(){return r()}),1e4)},error:function(e){$("#smsresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error"),$.fancybox.update(),$.fancybox.close(),a("error",b,"Възникна проблем с изпращането на поръчката!"),setTimeout((function(){return r()}),1e4)}}))}function a(e,s,a){var r=$('<div class="js-toast-msg '.concat(e,'">').concat(s," ").concat(a,"</div>"));$("header").append(r)}function r(){$(".js-toast-msg").detach()}""!=$(".form-group input").val()?$(".form-group input").addClass("has-content"):$(".form-group input").removeClass("has-content"),$("#brand").on("change",(function(){""!=$("#brand").val()&&$(".select-container").removeClass("disabled")})),""!=$("textarea").val()?$("textarea").addClass("has-content"):$("textarea").removeClass("has-content"),$("#borica-form").length&&$("#borica-form").submit(),$((function(){$(".lazy").Lazy()})),$(".search-input input").keyup((function(){""!=$(this).val()?($(".autocomplete").addClass("show"),$(".search-input .search").addClass("active")):($(".autocomplete").removeClass("show"),$(".search-input .search").removeClass("active"))})),$(".form-group input, textarea").focusout((function(){""!=$(this).val()?$(this).addClass("has-content"):$(this).removeClass("has-content")})),$(".basket-btn").on("click",(function(){$(".basket").toggleClass("show")})),$(".basket-btn-m").on("click",(function(){$(".basket").toggleClass("show"),$("body").toggleClass("stop-scrolling"),$("html").toggleClass("stop-scrolling")})),$(".close").on("click",(function(){$(".basket").removeClass("show"),$("body").removeClass("open-dropdown-m")})),$(".loggedin-con").on("click",(function(){$(this).toggleClass("show")})),$(".loggedin").on("click",(function(){$(this).toggleClass("show")})),$(".burgur-menu").on("click",(function(){$("header").toggleClass("active"),$("nav").toggleClass("active"),$("body").toggleClass("stop-scrolling"),$("html").toggleClass("stop-scrolling")})),$(".cat-cont").on("click",(function(e){$(this).toggleClass("active")})),$(".close-category").on("click",(function(){$(".cat-cont.actite").removeClass("active")})),$(".category").on("click",(function(){$(this).toggleClass("active"),$(".cat-cont").toggleClass("active")})),$("#more").on("click",(function(){$(this).toggleClass("active"),$("#all.content").toggleClass("active")})),$("#scount").on("click",(function(){$("#content.content").toggleClass("active")})),$("#morecatdesc").on("click",(function(){$(".categorydescription").toggleClass("cut"),$(".hide-mes").toggleClass("hide"),$(".show-mes").toggleClass("show")})),$("#morebrands").on("click",(function(){$(".height.brands").toggleClass("cut"),$(".hide-m-b").toggleClass("hide"),$(".show-m-b").toggleClass("show")})),$("#moremanufacturer").on("click",(function(){$(".height.manu").toggleClass("cut"),$(".hide-ma-b").toggleClass("hide"),$(".show-ma-b").toggleClass("show")})),$("#moremodels").on("click",(function(){$(".height.models").toggleClass("cut"),$(".hide-m-m").toggleClass("hide"),$(".show-m-m").toggleClass("show")})),$("#morecategories").on("click",(function(){$(".height.category").toggleClass("cut"),$(".hide-m-c").toggleClass("hide"),$(".show-m-c").toggleClass("show")})),$(".showmore").on("click",(function(){$("ul.height.filter").toggleClass("sh"),$(".hide-f-f").toggleClass("hide"),$(".show-f-f").toggleClass("show")})),$(".height.filter").each((function(){$(this).height()>250?$(this).addClass("cut"):$(this).next().toggleClass("hide")})),$("#manu-cat").children().length<10?($("#manu-cat").addClass("fixed-height"),$("#moremanufacturer.cat").addClass("hide-btn")):$("#manu-cat").removeClass("fixed-height"),$("#cat-h").children().length<10?($("#cat-h").addClass("fixed-height"),$("#morecategories.cat").addClass("hide-btn")):$("#cat-h").removeClass("fixed-height"),$("#brand-cat").children().length<10?($("#brand-cat").addClass("fixed-height"),$("#morebrands.cat").addClass("hide-btn")):$("#brand-cat").removeClass("fixed-height"),$("a.filters").on("click",(function(){$("aside#filters").toggleClass("show")})),$("input[name=type]").change((function(){1==$("input[name=type]:checked").val()?$("#company, #vat").show():$("#company, #vat").hide()})),$(document).on("click","#addresend",(function(){$("#addresadd").is(":hidden")?$("#addresadd").animate({height:"toggle"}):document.getElementById("add-address-form").submit()})),$("a.remove").length>0&&$(document).on("click","a.remove",(function(){var e=$(this).attr("rev"),s=$(this).attr("rel");swal({title:"Сигурни ли сте?",text:"Няма да може да го възтановите след изтриването!",icon:"warning",showCancelButton:!0,confirmButtonColor:"#2bae21",confirmButtonText:"Да, сигурен съм!",cancelButtonText:"Не, сгреших!",closeOnConfirm:!1},(function(){$.ajax({url:g+"profil/adresi/delete/"+s+"/"+e,type:"POST",data:{operation:"delete",_method:"DELETE",id:e,type:s},success:function(e){"success"==e?window.location.reload(!0):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})}))})),$("#call").length>0&&($(document).on("click","#call",(function(){var e=!1;if($("#color").length>0){var a=$("#color").val();""==a||null==a||null==a||"undefined"==a||0==a||"0"==a?(e=!0,$("#cresult").css("color","#c30027")):$("#cresult").css("color","#000000")}$("input.types").length>0&&$("input.types").each((function(){var s="#name"+$(this).attr("data-id").replace("#",""),a=$(this).val();""==a||null==a||null==a||"undefined"==a||0==a||"0"==a?(e=!0,$(s).css("color","#c30027")):$(s).css("color","#000000")})),e?$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Моля, отстранете възникналите грешки!"):($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(f+"Моля изчакайте ..."),$.fancybox.open({src:'<div class="sms"><div class="title">Бърза поръчка</div>Въведете Вашите данни и финализирайте с бутона ПОРЪЧАЙ<br /><input type="text" id="person" placeholder="Вашето име" /><input type="text" id="sms" placeholder="Телефон за връзка" /><input type="email" id="fast_email" placeholder="Имейл»" /><input type="text" id="fast_address" placeholder="Данни за доставка" /><input type="number" id="fast_quantity" placeholder="Количество" value="" /><span id="smsresult"></span><a id="now" class="btn">Поръчай</a></div>',type:"html",opts:{afterLoad:function(){$("#result").removeClass("error").removeClass("loading").removeClass("success").html("")}}})),$("#sms").keypress((function(e){13===e.which&&s()}))})),$(document).on("click","#now",s)),$("a.forgot").length>0&&$(document).on("click","a.forgot",(function(){$("#forgot").is(":hidden")&&($("#forgot").animate({height:"toggle"}),$("a.forgot").animate({opacity:0}))})),$("a.forgot-b2b").length>0&&$(document).on("click","a.forgot-b2b",(function(){$("#forgot-b2b").is(":hidden")&&($("#forgot-b2b").animate({height:"toggle"}),$("a.forgot-b2b").animate({opacity:0}))})),$("a.regist").on("click",(function(){$("#registration").is(":hidden")&&$("#registration").animate({height:"toggle"}),$(this).toggleClass("hide"),$("a.acc").toggleClass("show")})),$("a.regist-b2b").on("click",(function(){$("#registration-b2b").is(":hidden")&&$("#registration-b2b").animate({height:"toggle"}),$(this).toggleClass("hide"),$("a.acc-b2b").toggleClass("show")})),$(".social-link").length>0&&$(".social-link").click((function(){return window.open($(this).data("link"),"_blank"),!1})),$("a.question").length>0&&$(document).on("click","a.question",(function(){$(this).hasClass("active")?$(this).removeClass("active").next().slideUp("normal"):$(this).addClass("active").next().slideDown("normal")}));var o=document.querySelector(".menu-btn"),l=!1;o.addEventListener("click",(function(){l?(o.classList.remove("open"),l=!1):(o.classList.add("open"),l=!0)}));var t=$(".container").css("margin-left");if($(".slogan-cont").css("left",t),$(".slider").ready((function(){$(".hero .slick-dots").css("left",t)})),$(document).on("click","body",(function(e){0===$(e.target).closest(".basket, .basket-btn-m, .basket-btn").length&&$(".basket").hasClass("show")&&($(".basket").removeClass("show"),$(window).width()<767&&$("body").toggleClass("open-dropdown-m")),0===$(e.target).closest(".autocomplete, .search-input").length&&$(".autocomplete").hasClass("show")&&$(".autocomplete").removeClass("show")})),$(document).on("click","body",(function(e){0===$(e.target).closest(".loggedin, .account-dropdown").length&&$(".loggedin").hasClass("show")&&$(".loggedin").removeClass("show")})),$("select, input").change((function(){""!=$(this).val()?$(this).parent().addClass("has-content"):$(this).removeClass("has-content")})),$(".hover-con-cat").hover((function(){$("body").toggleClass("open-dropdown"),$("html").toggleClass("open-dropdown")})),$(".basket").hover((function(){$(window).width()>767&&($("body").toggleClass("open-dropdown"),$("html").toggleClass("open-dropdown"))})),$("#theme").on("change",(function(){$("#theme").length>0&&$(".slct").removeClass("hide")})),$(".tabs").length>0){var n=$(".content").length>0?$(".content:first").attr("data-id"):"";n.length>0?$("#lastab").length>0?actualWidth>800&&$("#tabtn"+n).addClass("select"):$("#tabtn"+n).addClass("select"):$("#lastab").length>0?actualWidth>800&&$(".tabs a:first").addClass("select"):$(".tabs a:first").addClass("select"),$("#lastab").length>0?actualWidth>800&&$(".content:first").show():$(".content:first").show(),$(".tabs a").click((function(){return $(".tabs a").removeClass("select"),$(".content").hide(),$(this).addClass("select"),$($(this).attr("href")).fadeIn(),!1}))}var d=!0,c=!0,m=!0,u=!1,h=2e3,v=400;function C(e){for(i=0;i<=5;i++)i<=e?$("#s"+i).removeClass("null").addClass("full"):$("#s"+i).removeClass("full").addClass("null")}0!=$("#hero-slider").length&&(d=!!$("#hero-slider").data("arrows"),c=!!$("#hero-slider").data("pagination"),m=!!$("#hero-slider").data("autoplay"),u=!!$("#hero-slider").data("pause-on-hover"),h=$("#hero-slider").data("timeout"),v=$("#hero-slider").data("slide-speed")),$(".slider").slick({slidesToShow:1,slidesToScroll:1,arrows:d,speed:v,infinite:!0,autoplay:m,autoplaySpeed:h,fade:!0,dots:c,pauseOnHover:u,nextArrow:'<div class="arrow-con next"><i class="arrow right"></i> </div>',prevArrow:'<div class="arrow-con prev"><i class="arrow left"></i> </div>'}),$(".brands-carousel").slick({slidesToShow:3,slidesToScroll:3,dots:!0,arrows:!1,focusOnSelect:!0,responsive:[{breakpoint:1025,settings:{slidesToShow:2,slidesToScroll:2}},{breakpoint:769,settings:{slidesToShow:2,slidesToScroll:2}},{breakpoint:567,settings:{slidesToShow:1,slidesToScroll:1}}]}),$(".cars-carousel").slick({slidesToShow:9,slidesToScroll:3,arrows:!0,infinite:!1,centralMode:!0,nextArrow:'<div class="arrow-con next"><i class="arrow right"></i> </div>',prevArrow:'<div class="arrow-con prev"><i class="arrow left"></i> </div>',responsive:[{breakpoint:1024,settings:{slidesToShow:6,slidesToScroll:3}},{breakpoint:768,settings:{slidesToShow:6,slidesToScroll:3}},{breakpoint:567,settings:{slidesToShow:3,slidesToScroll:3}}]}),$(".js-slider-products").slick({infinite:!1,arrows:!0,slidesToShow:4,slidesToScroll:4,touchMove:!0,swipe:!0,prevArrow:'<button class="arrow-left">\n      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-short" viewBox="0 0 16 16">\n        <path fill-rule="evenodd" d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z"/>\n      </svg>\n    </button>',nextArrow:'<button class="arrow-right">\n          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-short" viewBox="0 0 16 16">\n            <path fill-rule="evenodd" d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z"/>\n          </svg>\n    </button>',responsive:[{breakpoint:1024,settings:{slidesToShow:3,slidesToScroll:3}},{breakpoint:700,settings:{slidesToShow:2,slidesToScroll:2}}]}),$("#lsend").length>0&&($(document).on("click","#lsend",k),$("#user, #pass").keypress((function(e){13==e.which&&k()}))),$("#lsend-b2b").length>0&&($(document).on("click","#lsend-b2b",x),$("#b2b-user, #b2b-pass").keypress((function(e){13==e.which&&x()}))),$("#psend").length>0&&$(document).on("click","#psend",(function(){"use strict";var e=$("#email").val();""===e||null==e||"undefined"===e?($("#email").removeClass("error").addClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, въведете вашият e-mail адрес!")):e.indexOf("@")<1||e.lastIndexOf(".")<e.indexOf("@")+2||e.lastIndexOf(".")+2>=e.length?($("#email").removeClass("error").addClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Въведете коректен e-mail адрес!")):($("#email").removeClass("error"),$("#fresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля, изчакайте ..."),$.ajax({url:g+"forgot-password",type:"POST",data:{mail:e},success:function(e){"success"===e?($("#email").val(""),$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(w+"Паролата Ви е сменена и изпратена успешно!")):$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))})),$("#psend-b2b").length>0&&$(document).on("click","#psend-b2b",(function(){"use strict";var e=$("#email-b2b").val();""===e||null==e||"undefined"===e?($("#email-b2b").removeClass("error").addClass("error"),$("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, въведете вашият e-mail адрес!")):e.indexOf("@")<1||e.lastIndexOf(".")<e.indexOf("@")+2||e.lastIndexOf(".")+2>=e.length?($("#email").removeClass("error").addClass("error"),$("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Въведете коректен e-mail адрес!")):($("#email-b2b").removeClass("error"),$("#fresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля, изчакайте ..."),$.ajax({url:g+"forgot-password",type:"POST",data:{mail:e,b2b:!0},success:function(e){"success"===e?($("#email").val(""),$("#fresult-b2b").removeClass("error-b2b").removeClass("loading").removeClass("success").addClass("success").html(w+"Ð˜Ð·Ð¿Ñ€Ð°Ñ‚ÐµÐ½ Ðµ Ð¸Ð¼ÐµÐ¹Ð» Ð·Ð° Ñ€ÐµÑÑ‚Ð°Ñ€Ñ‚Ð¸Ñ€Ð°Ð½Ðµ Ð½Ð° Ð¿Ð°Ñ€Ð¾Ð»Ð°Ñ‚Ð°!")):$("#fresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#fresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))})),$("div.sigin.b2b a.button").length>0&&($(document).on("click","div.sigin.b2b a.button.acc-b2b",O),$("#name, #mail, #phone, #password, #again").keypress((function(e){13==e.which&&O()}))),$("div.sigin a.button").length>0&&($(document).on("click","div.sigin a.button.acc",y),$("#name, #mail, #phone, #password, #again").keypress((function(e){13==e.which&&y()}))),$("#reviewsend").length>0&&($("div.add em").hover((function(){C($(this).attr("dir"))}),(function(){C($("#reating").val())})),$(document).on("click","div.add em",(function(){var e=$(this).attr("dir"),s=$(this).attr("title");C(e),$("#reating").val(e),$("#startxt").html(s)}))),$("a.reviews").length>0&&$(document).on("click","a.reviews",(function(){$("html, body").animate({scrollTop:$("#details").offset().top-200},"linear",(function(){$(".tabs a").removeClass("select"),$(".content").hide(),$("#tabtn5").addClass("select"),$("#tab5").fadeIn()}))}));var g=document.location.protocol+"//"+self.location.hostname+(location.port?":"+location.port+"/":"/"),f='<img src="'+g+'Images/Icons/load.gif" width="16px" height="16px"  alt="Зареждане ..." />',p='<img src="'+g+'Images/Icons/send.gif" width="16px" height="16px" alt="Зареждане ..." />',b='<img src="'+g+'images/error.png" width="18px" height="16px" alt="Грешка: " />',w='<img src="'+g+'images/success.png" width="18px" height="16px" alt="Успех: " />';function k(){var e=!1,s=$("#user").val(),a=$("#pass").val();""===s||null==s||"undefined"===s||s.indexOf("@")<1||s.lastIndexOf(".")<s.indexOf("@")+2||s.lastIndexOf(".")+2>=s.length?(e=!0,$("#user").addClass("error")):$("#user").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#pass").addClass("error")):$("#pass").removeClass("error"),e?$("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, коригирайте възникналите грешки!"):($("#lresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля изчакайте ..."),$.ajax({url:g+"login",type:"POST",data:{type:"Login",mail:s,pass:a},success:function(e){"success"==e?window.location.reload(!0):$("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#lresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))}function x(){var e=!1,s=$("#b2b-user").val(),a=$("#b2b-pass").val();""===s||null==s||"undefined"===s||s.indexOf("@")<1||s.lastIndexOf(".")<s.indexOf("@")+2||s.lastIndexOf(".")+2>=s.length?(e=!0,$("#b2b-user").addClass("error")):$("#b2b-user").removeClass("error"),""===a||null==a||"undefined"===a?(e=!0,$("#b2b-pass").addClass("error")):$("#b2b-pass").removeClass("error"),e?$("#lresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, коригирайте възникналите грешки!"):($("#lresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля изчакайте ..."),$.ajax({url:g+"b2b/login",type:"POST",data:{type:"Login",mail:s,pass:a},success:function(e){"success"==e?window.location.replace("/"):$("#lresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#lresult-b2b").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))}function y(){if($("#registration").is(":hidden"))$("#registration").animate({height:"toggle"}),$(this).html("Създай акаунт");else{var e=!1,s=$("#name").val(),a=$("#mail").val(),r=$("#phone").val(),o=$("#password").val(),l=$("#again").val();""===s||null==s||"undefined"===s?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===a||null==a||"undefined"===a||a.indexOf("@")<1||a.lastIndexOf(".")<a.indexOf("@")+2||a.lastIndexOf(".")+2>=a.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===r||null==r||"undefined"===r?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#password").addClass("error")):$("#password").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#again").addClass("error")):$("#again").removeClass("error"),o.length>0&&l.length>0&&(o!==l?(e=!0,$("#password").addClass("error"),$("#again").addClass("error")):($("#password").removeClass("error"),$("#again").removeClass("error"))),e?$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, коригирайте възникналите грешки!"):($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля изчакайте ..."),$.ajax({url:g+"register",type:"POST",data:{name:s,mail:a,phone:r,password:o,newsletter:$("#subscrib").is(":checked")?"add":""},success:function(e){"success"===e?(fbq("track","CompleteRegistration",{value:0,currency:"EUR",content_name:"Signup",status:"complete"}),window.location.reload(!0)):$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered"===e?b+"Вече имате създаден профил в нашия сайт!":b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))}$("#edit").length>0&&($(document).on("click","#edit",T),$("#name, #surname, #mail, #phone").keypress((function(e){13===e.which&&T()})))}function O(){if($("#registration-b2b").is(":hidden"))$("#registration-b2b").animate({height:"toggle"}),$(this).html("Създай акаунт");else{var e=!1,s=$("#name-b2b").val(),a=$("#mail-b2b").val(),r=$("#phone-b2b").val(),o=$("#password-b2b").val(),l=$("#again-b2b").val();""===s||null==s||"undefined"===s?(e=!0,$("#name-b2b").addClass("error")):$("#name-b2b").removeClass("error"),""===a||null==a||"undefined"===a||a.indexOf("@")<1||a.lastIndexOf(".")<a.indexOf("@")+2||a.lastIndexOf(".")+2>=a.length?(e=!0,$("#mail-b2b").addClass("error")):$("#mail-b2b").removeClass("error"),""===r||null==r||"undefined"===r?(e=!0,$("#phone-b2b").addClass("error")):$("#phone-b2b").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#password-b2b").addClass("error")):$("#password-b2b").removeClass("error"),""===l||null==l||"undefined"===l?(e=!0,$("#again-b2b").addClass("error")):$("#again-b2b").removeClass("error"),o.length>0&&l.length>0&&(o!==l?(e=!0,$("#password-b2b").addClass("error"),$("#again-b2b").addClass("error")):($("#password-b2b").removeClass("error"),$("#again-b2b").removeClass("error"))),e?$("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, коригирайте възникналите грешки!"):($("#sresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля изчакайте ..."),$.ajax({url:g+"register",type:"POST",data:{name:s,mail:a,phone:r,password:o,newsletter:$("#subscrib-b2b").is(":checked")?"add":""},success:function(e){"success"===e?(fbq("track","CompleteRegistration",{value:0,currency:"EUR",content_name:"Signup",status:"complete"}),window.location.reload(!0)):$("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html("registered"===e?b+"Вече имате създаден профил в нашия сайт!":b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#sresult-b2b").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))}$("#edit").length>0&&($(document).on("click","#edit",T),$("#name, #surname, #mail, #phone").keypress((function(e){13===e.which&&T()})))}function T(){"use strict";var e=!1,s=$("#name").val(),a=$("#surname").val(),r=$("#mail").val(),o=$("#phone").val();""===s||null==s||"undefined"===s?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===r||null==r||"undefined"===r||r.indexOf("@")<1||r.lastIndexOf(".")<r.indexOf("@")+2||r.lastIndexOf(".")+2>=r.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),e?$("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, корегирайте възникналите грешки!"):($("#cresult").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля, изчакайте ..."),$.ajax({url:g+"Functions/Requests/edit.php",type:"POST",data:{name:s,surname:a,mail:r,phone:o},success:function(e){"success"===e?$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(w+"Вашите данни са успешно редактирани!"):$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("registered"===e?b+"Въведеният e-mail се използва от друг потребител!":b+"Грешка, моля опитайте отново!")},error:function(){$("#cresult").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Грешка, моля опитайте отново!")}}))}function S(){"use strict";var e=!1,s=$("#newsletter").val();""===s&&null===s&&void 0===s&&"undefined"===s||s.indexOf("@")<1||s.lastIndexOf(".")<s.indexOf("@")+2||s.lastIndexOf(".")+2>=s.length?(e=!0,$("#newsletter").addClass("error")):$("#newsletter").removeClass("error"),e?$("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, корегирайте възникналите грешки!"):($("#nresults").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(p+"Моля, изчакайте ..."),$.ajax({url:g+"newsletter",type:"POST",data:{mail:s},success:function(e){"success"===e?($("#newsletter").val(""),$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("success").html(w+"Успешно записване за е-бюлетин!")):$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html("duplicate"===e?b+"Вече сте записан за е-бюлетин!":b+"Грешка, моля опитайте отново!")},error:function(){$("#nresults").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Грешка, моля опитайте отново!")}}))}function _(){var e=!1,s=$("#theme").val(),a=$("#subject").val(),r=$("#other").val(),o=$("#name").val(),l=($("#company").val(),$("#phone").val(),$("#email").val()),t=($("#state").val(),$("#city").val(),$("#zip").val(),$("#address").val(),$("#text").val());""===s||null==s||"undefined"===s?(e=!0,$("#theme").parent(".slct").addClass("error")):$("#theme").parent(".slct").removeClass("error"),""===a||null==a||"undefined"===a||0===a||"0"===a?(e=!0,$("#subject").parent(".slct").addClass("error")):$("#subject").parent(".slct").removeClass("error"),"other"===a&&(""===r||null==r||"undefined"===r||0===r||"0"===r?(e=!0,$("#other").addClass("error")):$("#other").removeClass("error")),""===o||null==o||"undefined"===o?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===l||null==l||"undefined"===l||l.indexOf("@")<1||l.lastIndexOf(".")<l.indexOf("@")+2||l.lastIndexOf(".")+2>=l.length?(e=!0,$("#email").addClass("error")):$("#email").removeClass("error"),""===t||null==t||"undefined"===t?(e=!0,$("#text").addClass("error")):$("#text").removeClass("error"),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),""==grecaptcha.getResponse()?(e=!0,$("#scode").css("color","#c30027")):$("#scode").css("color","#222222"),e?$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Моля коригирайте възникналите грешки!"):($("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("loading").html(p+"Моля изчакайте ..."),$("#contactform").submit())}function q(){var e=!1,s=$("input[name=reason]:checked").val(),a=$("#name").val(),r=$("#company").val(),o=$("#phone").val(),l=$("#mail").val(),t=$("#date").val(),n=$("#number").val(),i=$("#item").val(),d=$("#codenumber").val(),c=$("#text").val();""===s||null==s||"undefined"===s?(e=!0,$("#reason").css("color","#c30027")):$("#reason").css("color","#111111"),""===a||null==a||"undefined"===a?(e=!0,$("#name").addClass("error")):$("#name").removeClass("error"),""===o||null==o||"undefined"===o?(e=!0,$("#phone").addClass("error")):$("#phone").removeClass("error"),""===l||null==l||"undefined"===l||l.indexOf("@")<1||l.lastIndexOf(".")<l.indexOf("@")+2||l.lastIndexOf(".")+2>=l.length?(e=!0,$("#mail").addClass("error")):$("#mail").removeClass("error"),""===t||null==t||"undefined"===t?(e=!0,$("#date").addClass("error")):$("#date").removeClass("error"),""===n||null==n||"undefined"===n?(e=!0,$("#number").addClass("error")):$("#number").removeClass("error"),""===i||null==i||"undefined"===i?(e=!0,$("#item").addClass("error")):$("#item").removeClass("error"),""===d||null==d||"undefined"===d?(e=!0,$("#codenumber").addClass("error")):$("#codenumber").removeClass("error"),""===c||null==c||"undefined"===c?(e=!0,$("#text").addClass("error")):$("#text").removeClass("error"),$("#accept").is(":checked")?$("#accept").parent(".checkbox").removeClass("error"):(e=!0,$("#accept").parent(".checkbox").addClass("error")),""==grecaptcha.getResponse()?(e=!0,$("#captcha").css("color","#c30027")):$("#captcha").css("color","#222222"),e?$("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("error").html(b+"Моля, коригирайте възникналите грешки!"):($("#result").removeClass("error").removeClass("success").removeClass("loading").addClass("loading").html(f+"Моля, изчакайте ..."),$.ajax({url:g+"Functions/Requests/guaranty.php",type:"POST",data:{reason:s,name:a,company:r,phone:o,mail:l,date:t,number:n,item:i,code:d,text:c},success:function(e){$("#result").removeClass("error").removeClass("loading").removeClass("success"),"success"===e?($("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").removeClass("error").val(""),$("#accept").prop("checked",!1),$("#result").addClass("success").html(w+"Заявката за връщане на закупения продукт е изпратена успешно!")):$("result").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")},error:function(){$("#result").removeClass("error").removeClass("loading").removeClass("success").addClass("error").html(b+"Възникна грешка, моля опитайте отново!")}}))}$(document).on("click","a.like",(function(){var e=$(this).attr("rev"),s=$(this).attr("data-name");$(this).removeClass("yes").removeClass("no").html(f),$.ajax({url:g+"items/like",type:"POST",data:{id:e},success:function(a){"no"==a||"yes"==a?"yes"==a?($("a.like").removeClass("yes").removeClass("no").addClass(a).html("<em></em>Продуктът е харесан"),fbq("track","AddToWishlist",{content_name:s,content_ids:[e],content_type:"product"})):$("a.like").removeClass("yes").removeClass("no").addClass(a).html("<em></em>Харесай продукта"):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})})),$(document).on("click","a.like-b2b",(function(){var e=$(this).attr("rev"),s=$(this).attr("data-name");$(this).removeClass("yes").removeClass("no").html(f),$.ajax({url:g+"items/like",type:"POST",data:{id:e},success:function(a){"no"==a||"yes"==a?"yes"==a?($("a.like-b2b").removeClass("yes").removeClass("no").addClass(a).html('<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n                                </svg>\n                                ÐŸÑ€Ð¾Ð´ÑƒÐºÑ‚ÑŠÑ‚ Ðµ Ð´Ð¾Ð±Ð°Ð²ÐµÐ½ Ð² Ð¸Ð·Ð±Ñ€Ð°Ð½Ð¸'),fbq("track","AddToWishlist",{content_name:s,content_ids:[e],content_type:"product"})):$("a.like-b2b").removeClass("yes").removeClass("no").addClass(a).html('<svg id="Group_353" data-name="Group 353" xmlns="http://www.w3.org/2000/svg" width="13.542" height="13.518" viewBox="0 0 13.542 13.518">\n                                    <path id="Path_176" data-name="Path 176" d="M38.92-35.389a10.112,10.112,0,0,1,.962-1.119,3.354,3.354,0,0,1,4.944.6,3.361,3.361,0,0,1-1.019,4.856.507.507,0,0,0-.291.515c.014,1.228,0,2.457.012,3.685a.645.645,0,0,1-.434.673Q40.575-25.057,38.07-23.9a.752.752,0,0,1-.687,0q-2.52-1.16-5.051-2.3a.627.627,0,0,1-.414-.654q.013-2.99,0-5.98a.628.628,0,0,1,.414-.654q2.532-1.135,5.051-2.3a.723.723,0,0,1,.687,0C38.355-35.629,38.654-35.509,38.92-35.389Zm-1.706,10.33a.769.769,0,0,0,.021-.113c0-1.631,0-3.262.007-4.893,0-.19-.107-.234-.236-.293L33.162-32.1c-.079-.036-.161-.063-.273-.107v.3c0,1.54.005,3.081-.006,4.621a.371.371,0,0,0,.263.4c1.266.565,2.528,1.142,3.791,1.715C37.025-25.134,37.116-25.1,37.214-25.059Zm.991.015c.152-.064.253-.1.352-.149q1.536-.7,3.072-1.4c.3-.137.718-.208.866-.444s.057-.659.058-1c0-.843,0-1.685,0-2.508a7.633,7.633,0,0,1-1.187-.107,10.481,10.481,0,0,1-1.113-.44.42.42,0,0,0-.279.038c-.524.23-1.04.478-1.567.7A.3.3,0,0,0,38.2-30c.009.553,0,1.106,0,1.66Zm3.874-6.487a2.426,2.426,0,0,0,2.408-2.431,2.425,2.425,0,0,0-2.409-2.4,2.424,2.424,0,0,0-2.423,2.416A2.425,2.425,0,0,0,42.08-31.532ZM39.4-31.861a2.839,2.839,0,0,1-.685-1.827.876.876,0,0,0-.768-1.067.762.762,0,0,0-.442,0c-1.2.532-2.4,1.081-3.6,1.626-.086.039-.168.088-.255.134.027.038.035.06.05.067q1.947.888,3.9,1.769a.344.344,0,0,0,.25,0C38.356-31.382,38.857-31.614,39.4-31.861Z" transform="translate(-31.917 37.335)" fill="#717171"/>\n                                    <path id="Path_177" data-name="Path 177" d="M170.435-10.794c0,.293,0,.583,0,.873a.485.485,0,0,1-.484.536.486.486,0,0,1-.481-.539c-.005-.29,0-.58,0-.91-.307,0-.595,0-.883,0-.353,0-.567-.189-.566-.485s.211-.478.568-.482c.28,0,.56,0,.88,0,0-.307,0-.594,0-.882,0-.356.187-.566.484-.566s.479.213.483.568c0,.28,0,.56,0,.88.306,0,.594,0,.882,0,.354,0,.567.188.566.484s-.213.477-.568.483c-.271,0-.543.005-.814.008A.347.347,0,0,0,170.435-10.794Z" transform="translate(-159.796 14.704)" fill="#717171"/>\n                                </svg>\n                                Ð”Ð¾Ð±Ð°Ð²Ð¸ Ð² Ð¸Ð·Ð±Ñ€Ð°Ð½Ð¸'):swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})},error:function(){swal({title:"Грешка!",text:"Моля, опитайте отново.",type:"error",showCancelButton:!1,showConfirmButton:!1,allowOutsideClick:!0})}})})),$("#newsletter").keypress((function(e){13===e.which&&S()})),$(document).on("click","#nsend",S),$(document).on("click","#csend",_),$("#theme, #subject, #other, #name, #company, #phone, #email, #state, #city, #zip, #address").keypress((function(e){13==e.which&&_()})),$("#gsend").length>0&&($(document).on("click","#gsend",q),$("#name, #company, #phone, #mail, #date, #number, #item, #codenumber, #text").keypress((function(e){13==e.which&&q()})))})),$("#color").length>0&&$(document).on("click","div.color a",(function(){$("#color").val($(this).attr("dir")).attr("rel",$(this).attr("rev")>0?$(this).attr("rev"):0),$("#setcolor").html($(this).attr("rel")),$("div.color a").removeClass("active"),$(this).addClass("active")}))(window,document,"script","https://connect.facebook.net/en_US/fbevents.js"),fbq("init","872783643158228"),fbq("track","PageView"),$(document).ready((function(){$(".clever-link").click((function(){return window.open($(this).data("link"),"_blank")})),$("#cookieAlert")||$("main").removeClass("cookie"),$("#close-cookie").click((function(){$("#cookieAlert").removeClass("show"),setTimeout((function(){var e=$("header").css("height");if($("main").css("padding-top",e),$(window).width()<567){$(".price-details.dynamic").css("margin-bottom","2rem");$(".primary-btn.dynamic").css("bottom","8rem")}}),300)}))})),$(window).scroll((function(){$(this).scrollTop()>40?$(".cookiealert").removeClass("scroll"):$(".cookiealert").addClass("scroll")})),$(document).ready((function(){$("#count-down-timer")&&e($("#count-down-timer").data("date"))}))},1316:()=>{},116:()=>{},6815:()=>{},3334:()=>{},6087:()=>{},6091:()=>{},1415:()=>{},4838:()=>{},9107:()=>{},3053:()=>{},1761:()=>{},9010:()=>{},8130:()=>{},2441:()=>{},727:()=>{},6081:()=>{},2696:()=>{}},a={};function r(e){var o=a[e];if(void 0!==o)return o.exports;var l=a[e]={exports:{}};return s[e](l,l.exports,r),l.exports}r.m=s,e=[],r.O=(s,a,o,l)=>{if(!a){var t=1/0;for(d=0;d<e.length;d++){for(var[a,o,l]=e[d],n=!0,i=0;i<a.length;i++)(!1&l||t>=l)&&Object.keys(r.O).every((e=>r.O[e](a[i])))?a.splice(i--,1):(n=!1,l<t&&(t=l));n&&(e.splice(d--,1),s=o())}return s}l=l||0;for(var d=e.length;d>0&&e[d-1][2]>l;d--)e[d]=e[d-1];e[d]=[a,o,l]},r.o=(e,s)=>Object.prototype.hasOwnProperty.call(e,s),(()=>{var e={870:0,379:0,644:0,112:0,761:0,170:0,767:0,827:0,662:0,680:0,332:0,246:0,532:0,930:0,518:0,915:0,475:0,288:0};r.O.j=s=>0===e[s];var s=(s,a)=>{var o,l,[t,n,i]=a,d=0;for(o in n)r.o(n,o)&&(r.m[o]=n[o]);if(i)var c=i(r);for(s&&s(a);d<t.length;d++)l=t[d],r.o(e,l)&&e[l]&&e[l][0](),e[t[d]]=0;return r.O(c)},a=self.webpackChunk=self.webpackChunk||[];a.forEach(s.bind(null,0)),a.push=s.bind(null,a.push.bind(a))})(),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(8454))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(2441))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(727))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(6081))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(2696))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(1316))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(116))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(6815))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(3334))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(6087))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(6091))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(1415))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(4838))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(9107))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(3053))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(1761))),r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(9010)));var o=r.O(void 0,[379,644,112,761,170,767,827,662,680,332,246,532,930,518,915,475,288],(()=>r(8130)));o=r.O(o)})();
>>>>>>> 79e2382a39232b78d6aa822a58b0a2aed2cd74d3
