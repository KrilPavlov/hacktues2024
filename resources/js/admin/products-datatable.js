$(document).ready(function() {
    $('#search').val(localStorage.getItem('admin_products_search'))
    $('#category').val(localStorage.getItem('admin_products_category'))
    $('#category').trigger('change')
    $('#published').val(localStorage.getItem('admin_products_published'))
    $('#manufacturer').val(localStorage.getItem('admin_products_manufacturer'))
    $('#manufacturer').trigger('change')

    function fill_datatable() {
        let route = $('#products_datatable').data('load-route')

        let search = $('#search').val()
        let category = $('#category').val()
        let published = $('#published').val()
        let manufacturer = $('#manufacturer').val()
        localStorage.setItem('admin_products_search', search)
        localStorage.setItem('admin_products_category', category)
        localStorage.setItem('admin_products_published', published)
        localStorage.setItem('admin_products_manufacturer', manufacturer)

        return $('#products_datatable').DataTable({
            processing: true,
            serverSide: true,
            lengthMenu: [[20, 50, 100, -1], [20, 50, 100, "All"]],
            ajax: {
                url: route,
                type: 'POST',
                data: {
                    search: search,
                    category: category,
                    published: published,
                    manufacturer: manufacturer
                }
            },
            // Selecting rows with checkboxes
            select: {
                style: 'multi',
                selector: 'td:first-child .kt-checkable',
            },
            // Make the title of the first column a checkbox
            headerCallback: function(thead, data, start, end, display) {
                thead.getElementsByTagName('th')[0].innerHTML = `
                <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">
                    <input type="checkbox" value="" class="kt-group-checkable">
                    <span></span>
                </label>`;
            },
            dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
            columnDefs: [
                // Make the first column a checkbox
                {
                    targets: 0,
                    orderable: false,
                    width: 20,
                    render: function(data, type, full, meta) {
                        return `
                            <label class="kt-checkbox kt-checkbox--single kt-checkbox--solid kt-checkbox--brand">
                                <input type="checkbox" value="`+data+`" class="kt-checkable">
                                <span></span>
                            </label>`;
                    },
                },
            ],
            columns: [
                {
                    data: "id",
                    name: "id",
                    width: 20
                },
                {
                    data: "name",
                    name: "name",
                    width: 120
                },
                {
                    data: "code",
                    name: "code",
                    width: 120
                },
                {
                    data: "promo",
                    name: "promo",
                    width: 120
                },
                {
                    data: "price",
                    name: "price",
                    width: 120
                },
                {
                    data: "promo_price",
                    name: "promo_price",
                    width: 120
                },
                {
                    data: "quantity",
                    name: "quantity",
                    width: 120
                },
                {
                    data: "manufacturer",
                    name: "manufacturer",
                    width: 120
                }
                /*{
                    data: "actions",
                    name: "actions",
                    className: "text-end",
                    orderable: false,
                    width: 150
                }*/
            ]
        })
    }
    var datatable = fill_datatable();

    // Search at the press of a button
    $('#search_button').on('click', function(e) {
        e.preventDefault();
        $('#products_datatable').DataTable().destroy();

        datatable = fill_datatable();
    });

    datatable
        .on('select', function ( e, dt, type, indexes ) {
            var rowData = datatable.rows( indexes ).data().toArray();
            var count = datatable.rows( { selected: true } ).count();

            $('#products-selected-count').html(count)

            if (count > 0) {
                $('#mass-action-wrapper').collapse('show');
            } else {
                $('#mass-action-wrapper').collapse('hide');
            }
        } )
        .on( 'deselect', function ( e, dt, type, indexes ) {
            var rowData = datatable.rows( indexes ).data().toArray();
            var count = datatable.rows( { selected: true } ).count();

            $('#products-selected-count').html(count)

            if (count > 0) {
                $('#mass-action-wrapper').collapse('show');
            } else {
                $('#mass-action-wrapper').collapse('hide');
            }
        } );

    // Check/uncheck all functionality
    datatable.on('change', '.kt-group-checkable', function() {
        var set = $(this).closest('table').find('td:first-child .kt-checkable');
        var checked = $(this).is(':checked');

        $(set).each(function() {
            if (checked) {
                $(this).prop('checked', true);
                datatable.rows($(this).closest('tr')).select();
            }
            else {
                $(this).prop('checked', false);
                datatable.rows($(this).closest('tr')).deselect();
            }
        });
    });

    function fill_ids (list_id) {
        // Get the row data of the selected documents
        var rows = datatable.rows( { selected: true } ).data();

        var ids_html = '';

        rows.each(function(row) {
            ids_html += '<input name="products[]" type="hidden" value="' + row.id + '">';
        })

        return $(list_id).html(ids_html)
    }

    $('#update-products-btn').click(function(e) {
        fill_ids('.product-list').promise().done(function() {
            $('#product-form').submit()
        })
    })

    $('#remove-promo-btn').click(function(e) {
        fill_ids('.product-list').promise().done(function() {
            $('#product-promo-form').submit()
        })
    })

    // Fast edit
    datatable.on('keyup', '.price-input', function() {
        let route = $(this).data('route')
        let price = $(this).val()

        $.ajax({
            url: route,
            method: 'POST',
            data: {
                _method: 'PUT',
                price: price
            }
        }).done(function(res) {
            if (res.success) {
                toastr.success(res.message, {
                    positionClass: "toastr-top-center"
                })
            }
        }).fail(function() {

        })
    })

    datatable.on('keyup', '.promo-input', function() {
        let route = $(this).data('route')
        let price = $(this).val()

        $.ajax({
            url: route,
            method: 'POST',
            data: {
                _method: 'PUT',
                promo: price
            }
        }).done(function(res) {
            if (res.success) {
                toastr.success(res.message, {
                    positionClass: "toastr-top-center"
                })
            }
        }).fail(function() {

        })
    })

    datatable.on('keyup', '.quantity-input', function() {
        let route = $(this).data('route')
        let quantity = $(this).val()

        $.ajax({
            url: route,
            method: 'POST',
            data: {
                _method: 'PUT',
                quantity: quantity
            }
        }).done(function(res) {
            if (res.success) {
                toastr.success(res.message, {
                    positionClass: "toastr-top-center"
                })
            }
        }).fail(function() {

        })
    })

    // Resource delete
    /*datatable.on('click', '.delete-resource', function(event) {
        event.preventDefault()

        let delete_route = $(this).data('delete-route')
        let row_id = $(this).data('row-id')

        deleteResource(delete_route, row_id)
    })*/
})
