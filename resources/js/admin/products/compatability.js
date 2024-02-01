$(document).ready(function() {
    $('#compatibility_brands').select2({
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

    let compatibility_brands = $('#compatibility_brands').val()
    if (compatibility_brands) {
        loadsModels(compatibility_brands)
    }
    $('#compatibility_brands').on('select2:select', function (e) {
        loadsModels($(this).val())
    })
    $('#compatibility_brands').on('select2:unselect', function (e) {
        loadsModels($(this).val())
    })

    function loadsModels(brands) {
        $('#compatibility_models').select2({
            ajax: {
                type: "POST",
                delay: 250,
                data: function (params) {
                    var query = {
                        search: params.term,
                        brands: brands
                    }

                    return query;
                },
                processResults: function (response) {
                    return {
                        results: response.data
                    };
                }
            }
        })

        let compatibility_models = $('#compatibility_models').val()
        if (compatibility_models) {
            loadYears(compatibility_models)
        }
        $('#compatibility_models').on('select2:select', function (e) {
            loadYears($(this).val())
        })
        $('#compatibility_models').on('select2:unselect', function (e) {
            loadYears($(this).val())
        })
    }

        function loadYears(models) {
            $('#compatibility_years').select2({
                ajax: {
                    type: "POST",
                    delay: 250,
                    data: function (params) {
                        var query = {
                            search: params.term,
                            models: models
                        }

                        return query;
                    },
                    processResults: function (response) {
                        return {
                            results: response.data
                        };
                    }
                }
            })
        }
})
