$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    let datatable = initDatatable();

    $("#search_button").on("click", function (e) {
        e.preventDefault();
        toggleRemoveFiltersButton();
        datatable.draw();
    });

    $("#search_input").on("change", function (e) {
        datatable.draw();
    });

    $("#remove_filters").on("click", function (e) {
        datatable.destroy();
        e.preventDefault();
        $("#search_input").val(null);
        datatable = initDatatable();
    });

    const searchInput = document.getElementById("search_input");
    const removeFiltersButton = document.getElementById("remove_filters");

    searchInput.addEventListener("input", toggleRemoveFiltersButton);

    function toggleRemoveFiltersButton() {
        const anyFilterApplied = searchInput.value.trim() !== "";
        removeFiltersButton.style.display = anyFilterApplied
            ? "inline-block"
            : "none";
    }

    function initDatatable() {
        return $("#statuses_table").DataTable({
            processing: true,
            serverSide: true,
            pageLength: 10,
            ordering: false,
            ajax: {
                url: window.routes.statuses_datatable,
                type: "POST",
                data: function (d) {
                    d["name"] = $("#search_input").val();
                },
            },

            // Make the title of the first column a checkbox
            columns: [
                {
                    data: "DT_RowIndex",
                    width: "5%",
                },
                {
                    data: "name",
                    width: "30%",
                    "text-align": "center",
                },
                {
                    data: "badge",
                    width: "25%",
                    sortable: true,
                },
                {
                    data: "action",
                    width: "10px.",
                    className: "text-right",
                },
            ],
        });
    }
    datatable.on("draw", function () {
        toggleRemoveFiltersButton();
    });

    function fill_ids(list_id) {
        // Get the row data of the selected documents
        var rows = datatable
            .rows({
                selected: true,
            })
            .data();
        var ids_html = "";
        rows.each(function (row) {
            ids_html +=
                '<input name="statuses[]" type="hidden" value="' +
                row.id +
                '">';
        });
        return $(list_id).html(ids_html);
    }

    datatable.on("click", ".delete-resource", function (event) {
        event.preventDefault();

        let delete_route = $(this).data("delete-route");

        Swal.fire({
            title: "Сигурен ли си ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Изтрий",
            cancelButtonText: "Назад",
            customClass: {
                confirmButton: "btn",
                cancelButton: "btn btn-light",
            },
            confirmButtonColor: "#e3342f",
            reverseButtons: true,
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: delete_route,
                    type: "DELETE",
                })
                    .done(function (data) {
                        if (data.success) {
                            datatable.draw(false);
                            Swal.fire(data.msgTitle, data.message, "success");
                        } else {
                            Swal.fire("Опа", data.message, "error");
                        }
                    })
                    .fail(function (err) {
                        Swal.fire("Опа", "Възникна грешка!", "error");
                    })
                    .always(function () {
                        // console.log("complete");
                    });
            }
        });
    });

    datatable
        .on("select", function (e, dt, type, indexes) {
            var rowData = datatable.rows(indexes).data().toArray();
            var count = datatable
                .rows({
                    selected: true,
                })
                .count();

            $("#products-selected-count").html(count);

            if (count > 0) {
                $("#mass-action-wrapper").collapse("show");
            } else {
                $("#mass-action-wrapper").collapse("hide");
            }
        })
        .on("deselect", function (e, dt, type, indexes) {
            var rowData = datatable.rows(indexes).data().toArray();
            var count = datatable
                .rows({
                    selected: true,
                })
                .count();

            $("#products-selected-count").html(count);

            if (count > 0) {
                $("#mass-action-wrapper").collapse("show");
            } else {
                $("#mass-action-wrapper").collapse("hide");
            }
        });

    // Check/uncheck all functionality
    datatable.on("change", ".kt-group-checkable", function () {
        var set = $(this).closest("table").find("td:first-child .kt-checkable");
        var checked = $(this).is(":checked");

        $(set).each(function () {
            if (checked) {
                $(this).prop("checked", true);
                datatable.rows($(this).closest("tr")).select();
            } else {
                $(this).prop("checked", false);
                datatable.rows($(this).closest("tr")).deselect();
            }
        });
    });
    $("#remove-status-btn").click(function (e) {
        Swal.fire({
            title: "Сигурен ли си че искаш да изтриеш статусите?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Изтрий",
            cancelButtonText: "Назад",
            customClass: {
                confirmButton: "btn",
                cancelButton: "btn btn-light",
            },
            confirmButtonColor: "#e3342f",
            reverseButtons: true,
        }).then((result) => {
            if (result.value) {
                fill_ids(".product-list")
                    .promise()
                    .done(function () {
                        $("#statuses-remove").submit();
                    });
            }
        });
    });

    document.querySelectorAll(".select-badge").forEach(function (item) {
        item.addEventListener("click", function (e) {
            e.preventDefault();
            let value = this.getAttribute("data-value");
            let badgeHtml = this.innerHTML;

            document.getElementById("badgeDropdown").innerHTML = badgeHtml;

            document.getElementById("badge_value").value = value;
        });
    });
});
