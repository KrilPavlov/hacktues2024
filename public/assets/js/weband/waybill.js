$(document).ready(function () {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let delivery_method = $('#controller_delivery_method').val();
    let total_weight = null;
    let amount = null;
    let office = $('#controller_office_id').val();
    let office_code = null;
    let selectedCity = $('#controller_city_id').val();
    let delivery_price = 0;
    let courier = $('#controller_courier').val();
    //let post_code = $('#controller_post_code').val();

    initData();
    function initData() {
        if (delivery_method && courier) {

            if (delivery_method == "office") {
                initOffices();
            } else {
                initCities();

            }
        }
    }


    $('input[type=radio][name=delivery_method]').change(function () {
        delivery_method = $(this).val();
        console.log("куриер: " + courier)
        console.log("доставка: " + delivery_method)
        destroyCities();
        $('#waybill-street').val(null);
        destroyOffices();
        // $('#waybill-city').hide()
        // $('#waybill-address').hide()
        // $('#waybill-office-wrapper').hide()

        if (courier && delivery_method == "office") {
            $('#waybill-office-wrapper').show()
            initOffices();
        }
        else if (courier && delivery_method == "address") {
            $('#waybill-address').show()
            initCities();
        }
    })

    $('input[type=radio][name=courier]').change(function () {
        courier = $(this).val();
        console.log("куриер: " + courier)
        console.log("доставка: " + delivery_method)
        destroyCities();
        destroyOffices();
        if (courier == 'speedy' && delivery_method == "office") {
            $('#waybill-office-wrapper').show()
            initOffices();
        } else if (courier == 'speedy' && delivery_method == "address") {
            $('#waybill-address').show()
            initCities();
        }
        else if (courier == 'econt' && delivery_method == "office") {
            $('#waybill-office-wrapper').show()
            initOffices();
        }
        else if (courier == 'econt' && delivery_method == "address") {
            $('#waybill-address').show()
            initCities();
        }
    })

    function destroyOffices() {
        if ($('select#waybill-office').data('select2')) {
            $('select#waybill-office').select2('destroy');
        }
        $('select#waybill-office').val(null);
        $('#waybill-office-wrapper').hide();
    }

    function destroyCities() {
        if ($('select#waybill-city').data('select2')) {
            $('select#waybill-city').select2('destroy');
        }
        $('select#waybill-city').val(null);
        $('#waybill-address').hide();
        // selectedCity = null; 
    }

    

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
                site_id: $('select#waybill-city').val(),
                // post_code: post_code
            }),
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('delivery_price').textContent = 'Доставка: ' + parseFloat(data.price) + ' лв.';

                } else {
                    Swal.fire({
                        title: "Грешка",
                        text: data.message,
                        icon: "error",
                        showCancelButton: true,
                        confirmButtonText: "OK",
                    });
                }
            })
            .catch(error => {
                //console.error(error);
            });
    }

    function getEcontDelivery() {
        fetch('/econt/delivery', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                weight: $('input#weight').val(),
                office: office,
                office_code: office_code,
                amount: $('input#amount').val(),
                delivery_method: delivery_method,
                //declared_value: $('input#declared_value').val(),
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

    function getDeliveryPrice() {
        if (courier == "speedy") {
            getSpeedyDelivery();
        }
        getEcontDelivery();
    }

    // $('input#amount').on('change', function(){
    // getSpeedyDelivery();
    // })
    // $('input#weight').on('change', function(){
    // getSpeedyDelivery();
    // })
    // $('input#declared_value').on('change', function(){
    // getSpeedyDelivery();
    // })

    function getCityURL() {
        if (courier == 'speedy') {
            return $('select#waybill-city').data('ajax-speedy')
        }
        return $('select#waybill-city').data('ajax-econt')
    }

    function initCities() {
        $('select#waybill-city').select2({
            dropdownParent: $('#waybill_modal'),
            dropdownParent: $('#waybill_modal'),
            ajax: {
                url: getCityURL(),
                type: "POST",
                delay: 250,
                processResults: function (response) {
                    return {
                        results: response.data
                    };
                }
            }
        })
    }

    $('select#waybill-city').on('select2:select', function (e) {
        selectedCity = e.params.data.id
        // post_code = e.params.data.post_code
        if (delivery_method == "office") {
            initOffices();
        } else {
            //initStreets();
        }

    });

    // function initStreets() {
    //     $('select#waybill-street').select2({
    //         ajax: {
    //             url: getStreetURL(),
    //             type: "POST",
    //             delay: 250,
    //             data: function (params) {
    //                 return {
    //                     name: params.term,
    //                     siteId: selectedCity
    //                 }
    //             },
    //             processResults: function (response) {
    //                 return {
    //                     results: response.data,
    //                 };
    //             }
    //         },
    //         templateResult: function (data) {
    //             // Използваме text свойството като текст в списъка
    //             return data.text;
    //         },
    //         templateSelection: function (data, container) {
    //             // Използваме text свойството като избран текст
    //             return data.text;
    //         },
    //     })
    // }

    function getStreetURL() {
        if (courier == 'speedy') {
            return $('select#waybill-street').data('ajax-speedy')
        }
        return $('select#waybill-street').data('ajax-econt')
    }
    function getOfficeURL() {
        if (courier == 'speedy') {
            return $('select#waybill-office').data('ajax-speedy')
        }
        return $('select#waybill-office').data('ajax-econt')
    }

    function initOffices() {
        $('select#waybill-office').select2({
            dropdownParent: $('#waybill_modal'),
            ajax: {
                url: getOfficeURL(),
                type: "POST",
                delay: 250,

                data: function (params) {
                    return {
                        q: params.term,
                    }
                },
                processResults: function (response) {
                    console.log(response.data);
                    return {
                        results: response.data
                    };
                }
            }
        })
    }


    $('select#waybill-office').on('select2:select', function (e) {
        office = e.params.data.id;
        office_code = e.params.data.code
        address = null;
        if (courier == "econt") {
            $('input#office_code').val(office_code)
        }
        //getDeliveryPrice();
    });
    /* $('select#waybill-office').on('select2:select', function (e) {
         app.office = e.params.data.text
         app.office_id = e.params.data.id
     });*/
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

    $('select#waybill-street').on('select2:select', function (e) {
        const text = e.params.data.text
        console.log(text);
        $('select#waybill-street').val(text);
        console.log($('select#waybill-street').val());
        //getDeliveryPrice();
    });
})
