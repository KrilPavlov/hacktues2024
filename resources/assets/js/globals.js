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
  let $modal = $('.basket')
  $(document).mouseup(e => {
    if (!$modal.is(e.target)
    && $modal.has(e.target).length === 0)
    {
      $modal.removeClass('show');
   }
  });

})