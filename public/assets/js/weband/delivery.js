var app = new Vue({
    el: '#delivery_vue',
    data: {
        product: 'test',
        courier: null,
        delivery_method: null,
        confirmation: false,
        courier_btn: '',
        delivery_btn: '',
        first_name: null,
        last_name: null,
        email: null,
        phone: null,
        uic: null,
        company: null,
        company_address: null,
        mol: null,
        profile: false,
        privacy_policy: false,
        enabled: true,
        invoice: false,
        city: null,
        city_id: null,
        post_code: null,
        street: null,
        street_id: null,
        address: null,
        office: null,
        office_id: null,
        delivery_price: null,
        total: 0,
        weight: 0,
        free_delivery: false,
        payment_method: 'cash_on_delivery',
        bnp_terms: false,
        bnp_privacy: false
    },

    computed: {
        address_filled: function () {
            if (this.courier !== null && this.delivery_method !== null) {
                if (this.delivery_method === 'office') {
                    return this.office != null
                } else {
                    return (this.city !== null && this.post_code !== null && this.street !== null && this.building !== null) && (this.city !== '' && this.post_code !== '' && this.street !== '' && this.building !== '')
                }
            }

            return false
        },
        address_string: function () {
            if (this.delivery_method === 'office') {
                return this.office
            }

            return this.city + ' ' + this.post_code + ' ' + this.street + ' ' + this.building
        },
        delivery_method_text: function () {
            let courierName = null
            if (this.courier == 'econt') {
                courierName = 'Еконт'
            } else if (this.courier == 'speedy') {
                courierName = 'Speedy'
            }

            let delivery_method = null
            if (this.delivery_method == 'office') {
                delivery_method = 'до офис'
            } else if (this.delivery_method == 'address') {
                delivery_method = 'до адрес'
            }

            return courierName + ' ' + delivery_method
        },
        final_price: function () {
            if (this.delivery_price) {
                return parseFloat(this.total) + parseFloat(this.delivery_price)
            }

            return parseFloat(this.total)
        },
        can_submit: function () {
            if (this.payment_method == 'bnp') {
                return (this.first_name && this.last_name && this.phone && this.email && this.address_filled && this.bnp_terms && this.bnp_privacy)
            }

            return (this.first_name && this.last_name && this.phone && this.email && this.address_filled)
        }
    },
    watch: {
        office: function (newv, oldv) {
            if (this.address_filled) {
                this.calculateDelivery()
            }
        },
        delivery_method: function (newv, oldv) {
            if (newv != 'office') {
                this.destroyOfficeSelect()
                this.initStreetSelect()
            } else {
                this.destroyStreetSelect()
                this.initOfficeSelect()
            }
        },
        courier: function () {
            this.destroyCitySelect()
            this.initCitySelect()
            this.destroyOfficeSelect()
            this.destroyStreetSelect()
        },
        city: function () {
            if (this.delivery_method != 'office') {
                this.destroyOfficeSelect()
                this.initStreetSelect()
            } else {
                this.destroyStreetSelect()
                this.initOfficeSelect()
            }
        }
    },
    created: function () {
        this.setOldInput()

        this.setTotal()
        this.setWeight()
        this.setFreeDelivery()

        this.setPaymentMethod()
    },
    methods: {
        setPaymentMethod: function () {
            let queryString = window.location.search;
            let urlParams = new URLSearchParams(queryString);

            let bank_leasing = urlParams.get('bank_leasing');

            if (bank_leasing == 'uni') {
                this.payment_method = 'unicredit'
            } else if (bank_leasing != null) {
                this.payment_method = bank_leasing
            }
        },
        /*setOldInput: function () {
            let old_input = JSON.parse($('#old-input').val())
            let old_inputs_keys = _.keys(old_input)

            for (let key of old_inputs_keys) {
                if (_.has(this, key)) {
                    this[key] = old_input[key]
                }
            }

            // set select 2 values
            this.city_id = old_input.city
            this.city = old_input.city_text
            this.office_id = old_input.office
            this.office = old_input.office_address
            this.street = old_input.street_text
            this.street_id = old_input.street
        },*/
        setTotal: function () {
            if (document.getElementById('cart-total')) {
                this.total = document.getElementById('cart-total').value
            }
        },
        setWeight: function () {
            if (document.getElementById('cart-weight')) {
                this.weight = document.getElementById('cart-weight').value
            }
        },
        setFreeDelivery: function () {
            if (document.getElementById('cart-free-delivery')) {
                this.free_delivery = document.getElementById('cart-free-delivery').value
            }
        },
        calculateDelivery: function () {
            if (this.free_delivery) {
                this.delivery_price = 0;
                return;
            }

            let url = null
            if (this.courier == 'econt') {
                url = '/data/econt/delivery'
            } else if (this.courier == 'speedy') {
                url = '/data/speedy/delivery'
            }

            let app = this

            axios.post(url, {
                delivery_method: this.delivery_method,
                courier: this.courier,
                city: this.city,
                city_id: this.city_id,
                post_code: this.post_code,
                street: this.street,
                street_id: this.street_id,
                building: this.building,
                office: this.office_id,
                total: this.total,
                weight: this.weight
            })
                .then(function (response) {
                    if (response.data.success) {
                        app.delivery_price = response.data.price
                    } else {
                        app.$toastr.e('Грешка', 'Възникна грешка с калкулирането на цената за доставка - '.response.data.message)
                    }
                })
                .catch(function (error) {
                    console.log(error);
                    app.$toastr.e('Грешка', 'Възникна грешка с калкулирането на цената за доставка')
                });
        },
        initCitySelect: function () {
            let app = this

            this.$nextTick(function () {
                let cityUrl = $('select#city').attr('data-url')
                $('select#city').select2({
                    placeholder: "п.р София",
                    ajax: {
                        url: cityUrl,
                        type: "POST",
                        delay: 250,
                        processResults: function (response) {
                            return {
                                results: response.data
                            };
                        }
                    }
                })
                $('select#city').on('select2:select', function (e) {
                    app.city = e.params.data.text
                    app.city_id = e.params.data.id
                });
            })
        },
        destroyCitySelect: function () {
            if ($('select#city').data('select2')) {
                this.city = null
                this.city_id = null

                this.$nextTick(function () {
                    $('select#city').val(null).trigger('change');
                    $('select#city').select2('destroy');
                })
            }
        },
        initStreetSelect: function () {
            let app = this

            this.$nextTick(function () {
                let streetUrl = $('select#street').attr('data-url')
                $('select#street').select2({
                    placeholder: "п.р Московска",
                    ajax: {
                        url: streetUrl,
                        type: "POST",
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term,
                                city_id: app.city_id
                            }
                        },
                        processResults: function (response) {
                            return {
                                results: response.data
                            };
                        }
                    }
                })
                $('select#street').on('select2:select', function (e) {
                    app.street = e.params.data.text
                    app.street_id = e.params.data.id
                });
            })
        },
        destroyStreetSelect: function () {
            if ($('select#street').data('select2')) {
                this.street = null
                this.street_id = null
                $('select#street').select2('destroy');
                $('select#street').val('');
            }
        },
        initOfficeSelect: function () {
            let app = this

            this.$nextTick(function () {
                let officeUrl = $('select#office').attr('data-url')
                console.log(officeUrl)
                $('select#office').select2({
                    placeholder: "Изберете офис",
                    ajax: {
                        url: officeUrl,
                        type: "POST",
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term,
                                city_id: app.city_id
                            }
                        },
                        processResults: function (response) {
                            return {
                                results: response.data
                            };
                        }
                    }
                })
                $('select#office').on('select2:select', function (e) {
                    app.office = e.params.data.text
                    app.office_id = e.params.data.id
                });
            })
        },
        destroyOfficeSelect: function () {
            if ($('select#office').data('select2')) {
                this.office = null
                this.office_id = null
                $('select#office').select2('destroy');
                $('select#office').val('');
            }
        }
    }
})