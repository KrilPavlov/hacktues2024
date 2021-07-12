$(document).ready(function () {

  $(function() {
    $('.lazy').Lazy();
  })

  // Form
  $("input").keyup(function () {
    if ($(this).val() != "") {
      $('.autocomplete').addClass('show');
    } else {
      $('.autocomplete').removeClass('show');
    }
  })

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
    $(".basket").toggleClass('show')
  })
  $(".basket-btn-m").on("click", function () {
    $(".basket").toggleClass('show')
    $('body').toggleClass('open-dropdown-m')
  })
  $(".close").on("click", function () {
    $(".basket").removeClass('show')
    $('body').removeClass('open-dropdown-m')
  })
  $(".loggedin-con").on("click", function () {
    $(this).toggleClass('show')
  })
  $(".loggedin").on("click", function () {
    $(this).toggleClass('show')
  })
  $(".burgur-menu").on("click", function () {
    $('nav').toggleClass('active')
  })
  $(".burgur-menu").on("click", function () {
    $('header').toggleClass('active')
    $('body').toggleClass('open-dropdown-m')
  })
  $(".cat-cont").on("click", function () {
    $(this).toggleClass('active')
  })
  $(".close-category").on("click", function () {
    $(".cat-cont").removeClass('active')
  })
  $(".category").on("click", function () {
    $(this).toggleClass('active')
  })
  $("#more").on("click", function () {
    $(this).toggleClass('active')
    $("#all.content").toggleClass('active')
  })
  $("#scount").on("click", function () {
    $("#content.content").toggleClass('active')
  })

// Aside filters listing page 
  $("#morecatdesc").on("click", function () {
    $(".categorydescription").toggleClass('cut')
    $('.hide-mes').toggleClass('hide')
    $('.show-mes').toggleClass('show')
  })
  $("#morebrands").on("click", function () {
    $('.height.brands').toggleClass('cut')
    $('.hide-m-b').toggleClass('hide')
    $('.show-m-b').toggleClass('show')
  })
  $("#moremodels").on("click", function () {
    $('.height.models').toggleClass('cut')
    $('.hide-m-m').toggleClass('hide')
    $('.show-m-m').toggleClass('show')
  })
  $("#morecategories").on("click", function () {
    $('.height.category').toggleClass('cut')
    $('.hide-m-c').toggleClass('hide')
    $('.show-m-c').toggleClass('show')
  })
  $("#showmore").on("click", function () {
    $(this).prev().toggleClass('cut')
    $(this).toggleClass('show')
  })

  // Dynamic filters 
  $(".height.filter").each(function() {
  if($(this).height() > 250) {
    $(this).addClass('cut')
  } else {
    $(this).next().toggleClass('hide')
  }
})
// Filter on mobile 
  $("a.filters").on("click", function () {
    $('aside#filters').toggleClass('show')
  })

// Profile address edit 
  $("#addresend").length > 0 && ($("input[name=type]").change(function () {
    1 == $("input[name=type]:checked").val() ? $("#company, #vat").show() : $("#company, #vat").hide()
  }), $(document).on("click", "#addresend", function () {
    $("#addresadd").is(":hidden") ? $("#addresadd").animate({ height: "toggle" }) : sendAddres()
  })),

  // Login 
  $("a.forgot").length > 0 && $(document).on("click", "a.forgot", function () {
    $("#forgot").is(":hidden") && ($("#forgot").animate({ height: "toggle" }), $("a.forgot").animate({ opacity: 0 }))
  })

  $("a.regist").on("click", function () {
    if ($("#registration").is(":hidden")) $("#registration").animate({ height: "toggle" })
    $(this).toggleClass('hide')
    $("a.acc").toggleClass('show')
  })

  // Social media links
  $(".social-link").length > 0 && $(".social-link").click(function () {
    return window.open($(this).data("link"), "_blank"), !1
  })

  // FAQ 
  $("a.question").length > 0 && $(document).on("click", "a.question", function () {
    $(this).hasClass("active") ? $(this).removeClass("active").next().slideUp("normal") : $(this).addClass("active").next().slideDown("normal")
  })

  // hamburger menu
  const menuBtn = document.querySelector('.menu-btn');
  let menuOpen = false;
  menuBtn.addEventListener('click', () => {
    if (!menuOpen) {
      menuBtn.classList.add('open');
      menuOpen = true;
    } else {
      menuBtn.classList.remove('open');
      menuOpen = false;
    }
  });
  // Dynamic margin 
  let container = $('.container');
  let containerMargin = container.css('margin-left')
  $(".slogan-cont").css("left", containerMargin);
  $('.slider').ready(function () {
    $(".hero .slick-dots").css("left", containerMargin);
  })

  // Close modal 
  $(document).on('click', 'body', function (e) {
    if ($(e.target).closest('.basket, .basket-btn-m, .basket-btn').length === 0) {
      if ($(".basket").hasClass('show')) {
        $(".basket").removeClass('show')
        if ($(window).width() < 767) {
          $('body').toggleClass('open-dropdown-m')
        }
      }
    }
    if ($(e.target).closest('.autocomplete, .search-input').length === 0) {
      if ($(".autocomplete").hasClass('show')) {
        $(".autocomplete").removeClass('show')
      }
    }
  });
  $(document).on('click', 'body', function (e) {
    if ($(e.target).closest('.loggedin, .account-dropdown').length === 0) {
      if ($(".loggedin").hasClass('show')) {
        $(".loggedin").removeClass('show')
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
  })
  $('.hover-con-cat').hover(function () {
    $('body').toggleClass('open-dropdown')
    $('html').toggleClass('open-dropdown')
  })

  $('.basket').hover(function () {
    if ($(window).width() > 767) {
      $('body').toggleClass('open-dropdown')
      $('html').toggleClass('open-dropdown')
    }
  })
  $( "#theme").on("change", function () {
    if($("#theme").length > 0) {
      $(".slct").removeClass("hide")
    }
  })
 
// Contact form - theme select 
$("#theme").on("change", function () {
  $("#subject").html('');
  $("#other").addClass("hide")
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
  })
  $("#subject").length > 0 && $(document).on("change", "#subject", function () {
    "other" === $(this).val() ? $("#other").removeClass("hide") : $("#other").addClass("hide")
  })

  // Tabs 
  if ($(".tabs").length > 0) {
    var b = $(".content").length > 0 ? $(".content:first").attr("data-id") : "";
    b.length > 0 ? $("#lastab").length > 0 ? actualWidth > 800 && $("#tabtn" + b).addClass("select") : $("#tabtn" + b).addClass("select") : $("#lastab").length > 0 ? actualWidth > 800 && $(".tabs a:first").addClass("select") : $(".tabs a:first").addClass("select"), $("#lastab").length > 0 ? actualWidth > 800 && $(".content:first").show() : $(".content:first").show(), $(".tabs a").click(function () {
      return $(".tabs a").removeClass("select"), $(".content").hide(), $(this).addClass("select"), $($(this).attr("href")).fadeIn(), !1
    })
  }

  //   Slider
  $('.slider-products').slick({
    nextArrow: '<div class="arrow-con next"><i class="arrow right"></i> </div>',
    prevArrow: '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
    dots: true
  });

  $('.slider').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    infinite: false,
    fade: true,
    dots: true,
    nextArrow: '<div class="arrow-con next"><i class="arrow right"></i> </div>',
    prevArrow: '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
  });

  $('.brands-carousel').slick({
    slidesToShow: 3,
    slidesToScroll: 3,
    dots: true,
    arrows: false,
    focusOnSelect: true,
    responsive: [
      {
        breakpoint: 1025,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
        }
      },
      {
        breakpoint: 769,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },
      {
        breakpoint: 567,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
    ]
  });

  $('.cars-carousel').slick({
    slidesToShow: 9,
    slidesToScroll: 3,
    arrows: true,
    infinite: false,
    centralMode: true,
    nextArrow: '<div class="arrow-con next"><i class="arrow right"></i> </div>',
    prevArrow: '<div class="arrow-con prev"><i class="arrow left"></i> </div>',
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 6,
          slidesToScroll: 3,
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 6,
          slidesToScroll: 3
        }
      },
      {
        breakpoint: 567,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3
        }
      }
    ]
  });
})