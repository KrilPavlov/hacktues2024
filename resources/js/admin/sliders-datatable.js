$(document).ready(function() {
    function fill_datatable() {
        let route = $('#sliders_datatable').data('load-route')

        return $('#sliders_datatable').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            ajax: {
                url: route,
                type: 'POST',
                data: {
                    search: $('#search').val()
                }
            },
            dom: "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>" +
                "<'row'<'col-sm-12'ti>><'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7 dataTables_pager'p>>",
            columns: [
                {
                    data: "name",
                    name: "name",
                    width: 120
                },
                {
                    data: "position",
                    name: "position",
                    width: 120
                },
                {
                    data: "actions",
                    name: "actions",
                    className: "text-end",
                    orderable: false,
                    width: 150
                }
            ]
        })
    }
    var datatable = fill_datatable();

    // Search at the press of a button
    $('#search_button').on('click', function(e) {
        e.preventDefault();
        $('#sliders_datatable').DataTable().destroy();

        datatable = fill_datatable();
    });

    $('#search').keypress(function(e) {
        if (e.which == 13) {
            $('#sliders_datatable').DataTable().destroy();

            datatable = fill_datatable();
            return false;
        }
    })

    // Resource delete
    datatable.on('click', '.delete-resource', function(event) {
        event.preventDefault()

        let delete_route = $(this).data('delete-route')
        let row_id = $(this).data('row-id')

        deleteResource(delete_route, row_id)
    })
})
