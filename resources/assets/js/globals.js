$(document).ready( function() {

    // Form
    $("input").keyup(function(){
        if($(this).val() != ""){
            $('.autocomplete').addClass('show');
        }else{
            $('.autocomplete').removeClass('show');
        }
      })

    // Toggle classes
  $(".basket-btn").on( "click", function() {
    $(".basket").toggleClass('show')
  })
  $(".basket-btn-m").on( "click", function() {
    $(".basket").toggleClass('show')
  })
  $(".close").on( "click", function() {
    $(".basket").removeClass('show')
  })
  $(".loggedin-con").on( "click", function() {
    $(this).toggleClass('show')
  })
  $(".loggedin").on( "click", function() {
    $(this).toggleClass('show')
  })
  $(".burgur-menu").on( "click", function() {
    $('nav').toggleClass('active')
  })
  $(".cat-cont").on( "click", function() {
    $(this).toggleClass('active')
  })
  $(".close-category").on( "click", function() {
    $(".cat-cont").removeClass('active')
  })
  $(".category").on( "click", function() {
    $(this).toggleClass('active')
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

    // Close modal 
  $(document).on('click', 'body', function(e) {
    if ( $(e.target).closest('.basket, .basket-btn-m, .basket-btn').length === 0 ) {
      if ($(".basket").hasClass('show')) {
        $(".basket").removeClass('show')
      }
    }
  });
  $(document).on('click', 'body', function(e) {
    if ( $(e.target).closest('.loggedin, .account-dropdown').length === 0 ) {
      if ($(".loggedin").hasClass('show')) {
        $(".loggedin").removeClass('show')
      }
    }
  });

})