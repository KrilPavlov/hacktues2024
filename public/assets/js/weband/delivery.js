$(document).ready(function(){
  $('select#city').select2({
    ajax: {
      url: 'http://127.0.0.1:8000/speedy/cities',
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },

    }
  })
})

new Vue({
  el: '#delivery_vue',
  data: {
    product: "text",
    delivery_method: null, 
  },
});