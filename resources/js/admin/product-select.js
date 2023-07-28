$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function() {
    $('#products').select2({
        ajax: {
            type: "POST",
            delay: 250,
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
})
