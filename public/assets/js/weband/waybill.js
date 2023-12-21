$(document).ready(function () {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let delivery_method = null;
    let total_weight = null;
    let amount = null;
    let office = null;
    let selectedCity = null;
    let delivery_price = 0;


    $('input[type=radio][name=delivery_method]').change(function () {
        if ($(this).val() == 'office') {
            $('#waybill-address').hide()
            $('#waybill-office-wrapper').show()
            delivery_method = 'office';
            address = null;
        } else if ($(this).val() == 'address') {
            $('#waybill-office-wrapper').hide()
            $('#waybill-address').show()
            delivery_method = 'address';
            office = null;
        }
    })



    selectedCity = $('select#waybill-city').val();

    function getSpeedyDelivery() {

        fetch('/speedy/delivery', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                weight: $('input#weight').val(),
                office: office,
                amount: $('input#amount').val(),
                delivery_method: delivery_method,
                declared_value: $('input#declared_value').val(),
            }),
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('delivery_price').textContent = 'Доставка: ' + parseFloat(data.price) + ' лв.';
                    
                } else {
                    alert("Грешка при пресмятане на доставката.");
                }
            })
            .catch(error => {
                console.error(error);
            });
    }
    $('input#amount').on('change', function(){
        getSpeedyDelivery();
    })
    $('input#weight').on('change', function(){
        getSpeedyDelivery();
    })
    $('input#declared_value').on('change', function(){
        getSpeedyDelivery();
    })

    $("#example").select2();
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
            data: function (params) {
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
    $('select#waybill-office').on('select2:select', function (e) {
        office = e.params.data.id;
        address = null;
        getSpeedyDelivery();
    });
    /* $('select#waybill-office').on('select2:select', function (e) {
         app.office = e.params.data.text
         app.office_id = e.params.data.id
     });*/
    $('select#waybill-office').select2({
        ajax: {
            type: "POST",
            delay: 250,
            dropdownParent: $('#waybill_modal'),
            data: function (params) {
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
    // $('select#waybill-neighborhood').select2({
    //     ajax: {
    //         type: "POST",
    //         delay: 250,
    //         data: function(params) {
    //             return {
    //                 q: params.term,
    //                 city_id: selectedCity
    //             }
    //         },
    //         processResults: function (response) {
    //             return {
    //                 results: response.data
    //             };
    //         }
    //     }
    // })
    $('select#waybill-street').select2({
        ajax: {
            type: "POST",
            delay: 250,
            data: function (params) {
                return {
                    name: params.term,
                    siteId: selectedCity
                }
            },
            processResults: function (response) {
                return {
                    results: response.data,
                };
            }
        }
    })
})