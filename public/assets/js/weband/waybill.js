// new Vue({
//     el: '#waybill_modal',
//     data: {
//         is_company: false,
//         delivery_method: null,
//         courier: null,
//         selected_city: null,

//     },
//     watch: {
//         courier: function (newv, oldv) {
//             //this.destroyCitySelect();
//             this.getCourierCities();
//         },
//     },

//     methods: {

//         checkIsCompany: function () {
//             // if($('#legal-person').val() == '1'){
//             // this.is_company = true;
//             //   }
//         },
//         getCourierCities: function () {
//             let url = null;
//             if (this.courier == 'speedy') {
//                 url = '/speedy/cities';
//             }
//             else if (this.courier == 'econt') {
//                 url = '/econt/cities';
//             }
//             var app = this;
//             this.$nextTick(() => {
//                 $('select#city').select2({
//                     allowClear: true,
//                     placeholder: 'Изберете населено място',
//                     // language: "bg",
//                     minimumInputLength: 2,
//                     ajax: {
//                         url: url,
//                         type: "POST",
//                         delay: 250,
//                         processResults: function (response) {
//                             return {
//                                 results: response.data
//                             };
//                         }
//                     }
//                 });

//                 $('select#city').on('select2:select', (e) => {
//                     app.selected_city = e.params.data.id;
//                     app.city_name = e.params.data.text;
//                 });

//                 $.ajaxSetup({
//                     headers: {
//                         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                     }
//                 });
//             })
//         },
//     },
//     mounted: function () {
//         this.checkIsCompany();
//     }
// })


$(document).ready(function() {
    $('input[type=radio][name=delivery_method]').change(function() {
        $(this).val()
        if ($(this).val() == 'office') {
            $('#waybill-address').hide()
            $('#waybill-office-wrapper').show()
        } else if ($(this).val() == 'address') {
            $('#waybill-office-wrapper').hide()
            $('#waybill-address').show()
        }
    })
 
    let selectedCity = $('select#waybill-city').val()
 
    $('select#waybill-city').select2({
        ajax: {
            type: "POST",
            delay: 250,
            dropdownParent: $('#waybill_modal'),
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
    $('select#waybill-city').on('select2:select', function (e) {
        selectedCity = e.params.data.id
    });
 
    $('select#waybill-office').select2({
        ajax: {
            type: "POST",
            delay: 250,
            dropdownParent: $('#waybill_modal'),
            data: function(params) {
                return {
                    q: params.term,
                    city_id: selectedCity
                }
            },
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
    /* $('select#waybill-office').on('select2:select', function (e) {
         app.office = e.params.data.text
         app.office_id = e.params.data.id
     });*/
    $('select#waybill-office').select2({
        ajax: {
            type: "POST",
            delay: 250,
            dropdownParent: $('#waybill_modal'),
            data: function(params) {
                return {
                    q: params.term,
                    city_id: selectedCity
                }
            },
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
    $('select#waybill-neighborhood').select2({
        ajax: {
            type: "POST",
            delay: 250,
            data: function(params) {
                return {
                    q: params.term,
                    city_id: selectedCity
                }
            },
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
    $('select#waybill-street').select2({
        ajax: {
            type: "POST",
            delay: 250,
            data: function(params) {
                return {
                    q: params.term,
                    city_id: selectedCity
                }
            },
            processResults: function (response) {
                return {
                    results: response.data
                };
            }
        }
    })
})