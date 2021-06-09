$(document).ready( function() {

    // Form
    $("input").keyup(function(){
        if($(this).val() != ""){
            $('.autocomplete').addClass('show');
        }else{
            $('.autocomplete').removeClass('show');
        }
      })

})