require('./bootstrap');

import Vue from 'vue';
import Vuex from 'vuex'

Vue.use(Vuex)

Vue.component('search', require('./components/Search').default);
Vue.component('search-by-car', require('./components/SearchByCar').default);
Vue.component('cart', require('./components/Cart').default)
Vue.component('checkout-cart', require('./components/CheckoutCart').default)

// import plugin
import VueToastr from "vue-toastr";
// use plugin
Vue.use(VueToastr, {
    /* OverWrite Plugin Options if you need */
});

import Swal from 'sweetalert2'

const store = new Vuex.Store({
    state: {
        products: [],
        total: 0,
        tax: 0,
        weight: 0,
        productsCount: 0
    },
    mutations: {
        products: function (state, products) {
            state.products = products
        },
        total: function (state, total) {
            state.total = total
        },
        tax: function (state, tax) {
            state.tax = tax
        },
        weight: function (state, weight) {
            state.weight = weight
        },
        productsCount: function (state, productsCount) {
            state.productsCount = productsCount
        }
    }
})

const header = new Vue({
    el: '#header',
    store: store
});

/*const searchByCar = new Vue({
    el: '#search-by-car'
});*/

if (document.getElementById('products-app')) {
    const products_app = new Vue({
        el: '#products-app',
        store: store,
        data: {
            types: [],
            color: null,
            errorTypes: false
        },
        created: function() {

        },
        methods: {
            setColor: function(color_id) {
                this.color = color_id
            },
            addToCart: function(route) {
                // Check if all types are selected
                let typesCount = document.getElementsByClassName('types').length

                let types = this.types.filter((type) => {
                    return type
                })

                if (types.length < typesCount) {
                    this.errorTypes = true;
                    return;
                }

                // Check if color is selected
                let colorCount = document.getElementById('color')

                if (colorCount && !this.color) {
                    this.errorTypes = true;
                    return;
                }

                axios.post(route, {
                    type: this.types,
                    color: this.color
                })
                    .then(res => {
                        this.$store.commit('products', res.data.products)
                        this.$store.commit('total', res.data.total)
                        this.$store.commit('productsCount', res.data.productsCount)
                        // TODO replace with sweet alert
                        Swal.fire({
                            title: 'Добавихте към количката продукт:',
                            text: res.data.addedProductName,
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: '<a href="/porachvane" style="color: white !important;">Към количката</a>',
                            cancelButtonText: 'Пазарувай още'
                        })
                        /*this.$toastr.Add({
                            name: 'add_to_cart_success',
                            title: 'Продуктът беше добавен в количката.',
                            msg: '',
                            position: 'toast-top-center',
                            type: 'success'
                        });*/

                        // this.$store.commit('open', true)
                    })
                    .catch(err => {
                        console.log(err)
                    })
            }
        }
    })
}

if (document.getElementById('checkout-form')) {

const checkout_cart = new Vue({
    el: '#checkout-form',
    store: store,
    data: {
        all_delivery_methods: [],
        delivery_methods: [],
        selected_delivery_method: null,
        invoice: null,
        postCode: '',
        postCode2: '',
        addr: '',
        addr2: '',
        place: '',
        place2: '',
        area: '',
        eik: '',
        comp: '',
        free: 0,
        office: null,
        office_code: null,
        city: null,
        delivery_price: null,
        delivery_method_object: null,
        region: null
    },
    computed: {
        total: function() {
            return this.$store.state.total
        },
        tax: function() {
            return this.$store.state.tax
        },
        weight: function() {
            return this.$store.state.weight
        },
        selected_delivery_method_object: function() {
            if (this.selected_delivery_method) {
                return _.find(this.all_delivery_methods, ['id', this.selected_delivery_method])
            }

            return {}
        },
        final_price: function() {
            let total = parseFloat(this.total);
            if (this.delivery_price) {
                if ((this.free > 0 && total < this.free) || this.free == 0) {
                    total += parseFloat(this.delivery_price);
                }
            }

            return total
        },
        is_delivery_to_address: function() {
            return this.selected_delivery_method_object.type == '0'
        },
        is_delivery_speedy_to_office: function() {
            return this.selected_delivery_method_object.type == '1' && this.selected_delivery_method_object.courier == '2'
        },
        is_delivery_speedy_to_address: function() {
            return this.is_delivery_to_address && this.selected_delivery_method_object.courier == '2'
        },
        is_delivery_econt_to_office: function() {
            return this.selected_delivery_method_object.type == '1' && this.selected_delivery_method_object.courier == '1'
        },
        is_delivery_econt_to_address: function() {
            return this.is_delivery_to_address && this.selected_delivery_method_object.courier == '1'
        },
        address_filled: function() {
            return (this.postCode != null && this.postCode != '') && (this.addr != null && this.addr != '') && (this.place != null && this.place != '')
        },
        address_string: function() {
            return this.postCode + ' ' + this.addr + ' ' + this.place
        }
    },
    watch: {
        weight: function(newv, oldv) {
            this.getDeliveryMethods()
        },
        office: function(newv, oldv) {
            if (this.is_delivery_econt_to_office) {
                this.calculateEcontOfficeDelivery(newv)
            } else if (this.is_delivery_speedy_to_office) {
                this.calculateSpeedyOfficeDelivery(newv)
            }
        },
        selected_delivery_method: function(newv, oldv) {
            this.delivery_price = null
            this.destroyOfficeSelect()
            this.destroyCitySelect()

            if (this.address_filled) {
                if (this.is_delivery_econt_to_address) {
                    this.calculateEcontAddressDelivery()
                } else if (this.is_delivery_speedy_to_address) {
                    this.calculateSpeedyAddressDelivery()
                }
            }
        },
        selected_delivery_method_object: function(newv, oldv) {
            this.delivery_method_object = newv
            this.office = null
            this.city = null

            this.$nextTick(() => {
                this.initOfficeSelect(this.city)
                this.initCitySelect()
            })
        },
        address_string: _.debounce(function() {
            if (this.address_filled) {
                if (this.is_delivery_econt_to_address) {
                    this.calculateEcontAddressDelivery()
                } else if (this.is_delivery_speedy_to_address) {
                    this.calculateSpeedyAddressDelivery()
                }
            }
        }, 500)
        /*selected_delivery_method_object: function(newv, oldv) {
            this.loadOffices(newv.courier)
        }*/
    },
    created: function() {
        this.getAllDeliveryMethods()
        this.setFreeDelivery()
    },
    methods: {
        setFreeDelivery: function() {
            this.free = document.getElementById('free_delivery').value
        },
        getAllDeliveryMethods: function() {
            axios.get('/deliveries')
                .then(res => {
                    this.all_delivery_methods = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        getDeliveryMethods: function() {
            axios.post('/porachvane/deliveries', {
                weight: this.weight
            })
                .then(res => {
                    this.delivery_methods = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        initOfficeSelect: function() {
            let app = this

            // this.destroyOfficeSelect()

            this.$nextTick(() => {
                console.log('init')
                $('select#office').select2({
                    allowClear: true,
                    placeholder: 'Избери офис',
                    language: "bg",
                    ajax: {
                        type: "POST",
                        data: function(params) {
                            return {
                                q: params.term
                            }
                        },
                        processResults: function (response) {
                            return {
                                results: response.data
                            };
                        },
                        delay: 500
                    },
                });

                $('select#office').on('select2:select', function(e) {
                    let data = e.params.data

                    $('#office-text').val(data.text)
                    app.office = data.id
                    if (data.code) {
                        app.office_code = data.code
                    }
                })
            })
        },
        destroyOfficeSelect: function() {
            if ($('select#office').data('select2')) {
                this.office = null
                $('select#office').select2('destroy');
                $('select#office').val('');
            }
        },
        initCitySelect: function() {
            let app = this

            $('select#city').select2({
                allowClear: true,
                placeholder: 'Изберете град',
                language: "bg",
                minimumInputLength: 2,
                ajax: {
                    type: "POST",
                    data: function (params) {
                        let region = null
                        if ($('#state option:selected').val()) {
                            region = $('#state option:selected').text()
                        }

                        var query = {
                            q: params.term,
                            region: region
                        }

                        // Query parameters will be ?search=[term]&type=public
                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data.data, function (item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    delay: 500
                },
                language: {
                    // You can find all of the options in the language files provided in the
                    // build. They all must be functions that return the string that should be
                    // displayed.
                    inputTooShort: function () {
                        return "Моля въведете 2 или повече символа";
                    }
                }
            });

            $('select#city').on('select2:select', function(e) {
                let data = e.params.data

                app.city = data.id
                app.place = data.text
                app.region = data.region
            })
        },
        destroyCitySelect: function() {
            if ($('select#city').data('select2')) {
                this.city = null

                this.$nextTick(function() {
                    $('select#city').val(null).trigger('change');
                    $('select#city').select2('destroy');
                })
            }
        },
        calculateEcontOfficeDelivery: function(office) {
            let app = this

            axios.post('/econt/delivery', {
                weight: this.weight,
                office: office,
                delivery_method: 'office'
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateSpeedyOfficeDelivery: function(office) {
            let app = this

            axios.post('/speedy/delivery', {
                weight: this.weight,
                office: office,
                amount: this.total,
                delivery_method: 'office'
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateEcontAddressDelivery: function() {
            let app = this

            axios.post('/econt/delivery', {
                weight: this.weight,
                delivery_method: 'address',
                city: this.place,
                post_code: this.postCode,
                other: this.addr
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateSpeedyAddressDelivery: function() {
            let app = this

            axios.post('/speedy/delivery', {
                weight: this.weight,
                delivery_method: 'address',
                site_id: this.city,
                post_code: this.postCode,
                other: this.addr,
                amount: this.total
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        }
    }
})
}
if (document.getElementById('checkout-form-b2b')) {

const checkout_cart = new Vue({
    el: '#checkout-form-b2b',
    store: store,
    data: {
        all_delivery_methods: [],
        delivery_methods: [],
        selected_delivery_method: null,
        invoice: null,
        postCode: '',
        postCode2: '',
        addr: '',
        addr2: '',
        place: '',
        place2: '',
        area: '',
        eik: '',
        comp: '',
        free: 0,
        office: null,
        office_code: null,
        city: null,
        delivery_price: null,
        delivery_method_object: null,
        region: null
    },
    computed: {
        total: function() {
            return this.$store.state.total
        },
        tax: function() {
            return this.$store.state.tax
        },
        weight: function() {
            return this.$store.state.weight
        },
        selected_delivery_method_object: function() {
            if (this.selected_delivery_method) {
                return _.find(this.all_delivery_methods, ['id', this.selected_delivery_method])
            }

            return {}
        },
        final_price: function() {
            let total = parseFloat(this.total);
            if (this.delivery_price) {
                if ((this.free > 0 && total < this.free) || this.free == 0) {
                    total += parseFloat(this.delivery_price);
                }
            }

            return total
        },
        is_delivery_to_address: function() {
            return this.selected_delivery_method_object.type == '0'
        },
        is_delivery_speedy_to_office: function() {
            return this.selected_delivery_method_object.type == '1' && this.selected_delivery_method_object.courier == '2'
        },
        is_delivery_speedy_to_address: function() {
            return this.is_delivery_to_address && this.selected_delivery_method_object.courier == '2'
        },
        is_delivery_econt_to_office: function() {
            return this.selected_delivery_method_object.type == '1' && this.selected_delivery_method_object.courier == '1'
        },
        is_delivery_econt_to_address: function() {
            return this.is_delivery_to_address && this.selected_delivery_method_object.courier == '1'
        },
        address_filled: function() {
            return (this.postCode != null && this.postCode != '') && (this.addr != null && this.addr != '') && (this.place != null && this.place != '')
        },
        address_string: function() {
            return this.postCode + ' ' + this.addr + ' ' + this.place
        }
    },
    watch: {
        weight: function(newv, oldv) {
            this.getDeliveryMethods()
        },
        office: function(newv, oldv) {
            if (this.is_delivery_econt_to_office) {
                this.calculateEcontOfficeDelivery(newv)
            } else if (this.is_delivery_speedy_to_office) {
                this.calculateSpeedyOfficeDelivery(newv)
            }
        },
        selected_delivery_method: function(newv, oldv) {
            this.delivery_price = null
            this.destroyOfficeSelect()
            this.destroyCitySelect()

            if (this.address_filled) {
                if (this.is_delivery_econt_to_address) {
                    this.calculateEcontAddressDelivery()
                } else if (this.is_delivery_speedy_to_address) {
                    this.calculateSpeedyAddressDelivery()
                }
            }
        },
        selected_delivery_method_object: function(newv, oldv) {
            this.delivery_method_object = newv
            this.office = null
            this.city = null

            this.$nextTick(() => {
                this.initOfficeSelect(this.city)
                this.initCitySelect()
            })
        },
        address_string: _.debounce(function() {
            if (this.address_filled) {
                if (this.is_delivery_econt_to_address) {
                    this.calculateEcontAddressDelivery()
                } else if (this.is_delivery_speedy_to_address) {
                    this.calculateSpeedyAddressDelivery()
                }
            }
        }, 500)
        /*selected_delivery_method_object: function(newv, oldv) {
            this.loadOffices(newv.courier)
        }*/
    },
    created: function() {
        this.getAllDeliveryMethods()
        this.setFreeDelivery()
    },
    methods: {
        setFreeDelivery: function() {
            this.free = document.getElementById('free_delivery').value
        },
        getAllDeliveryMethods: function() {
            axios.get('/deliveries')
                .then(res => {
                    this.all_delivery_methods = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        getDeliveryMethods: function() {
            axios.post('/porachvane/deliveries', {
                weight: this.weight
            })
                .then(res => {
                    this.delivery_methods = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        initOfficeSelect: function() {
            let app = this

            // this.destroyOfficeSelect()

            this.$nextTick(() => {
                console.log('init')
                $('select#office').select2({
                    allowClear: true,
                    placeholder: 'Избери офис',
                    language: "bg",
                    ajax: {
                        type: "POST",
                        data: function(params) {
                            return {
                                q: params.term
                            }
                        },
                        processResults: function (response) {
                            return {
                                results: response.data
                            };
                        },
                        delay: 500
                    },
                });

                $('select#office').on('select2:select', function(e) {
                    let data = e.params.data

                    $('#office-text').val(data.text)
                    app.office = data.id
                    if (data.code) {
                        app.office_code = data.code
                    }
                })
            })
        },
        destroyOfficeSelect: function() {
            if ($('select#office').data('select2')) {
                this.office = null
                $('select#office').select2('destroy');
                $('select#office').val('');
            }
        },
        initCitySelect: function() {
            let app = this

            $('select#city').select2({
                allowClear: true,
                placeholder: 'Изберете град',
                language: "bg",
                minimumInputLength: 2,
                ajax: {
                    type: "POST",
                    data: function (params) {
                        let region = null
                        if ($('#state option:selected').val()) {
                            region = $('#state option:selected').text()
                        }

                        var query = {
                            q: params.term,
                            region: region
                        }

                        // Query parameters will be ?search=[term]&type=public
                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data.data, function (item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    delay: 500
                },
                language: {
                    // You can find all of the options in the language files provided in the
                    // build. They all must be functions that return the string that should be
                    // displayed.
                    inputTooShort: function () {
                        return "Моля въведете 2 или повече символа";
                    }
                }
            });

            $('select#city').on('select2:select', function(e) {
                let data = e.params.data

                app.city = data.id
                app.place = data.text
                app.region = data.region
            })
        },
        destroyCitySelect: function() {
            if ($('select#city').data('select2')) {
                this.city = null

                this.$nextTick(function() {
                    $('select#city').val(null).trigger('change');
                    $('select#city').select2('destroy');
                })
            }
        },
        calculateEcontOfficeDelivery: function(office) {
            let app = this

            axios.post('/econt/delivery', {
                weight: this.weight,
                office: office,
                delivery_method: 'office'
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateSpeedyOfficeDelivery: function(office) {
            let app = this

            axios.post('/speedy/delivery', {
                weight: this.weight,
                office: office,
                amount: this.total,
                delivery_method: 'office'
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateEcontAddressDelivery: function() {
            let app = this

            axios.post('/econt/delivery', {
                weight: this.weight,
                delivery_method: 'address',
                city: this.place,
                post_code: this.postCode,
                other: this.addr
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        },
        calculateSpeedyAddressDelivery: function() {
            let app = this

            axios.post('/speedy/delivery', {
                weight: this.weight,
                delivery_method: 'address',
                site_id: this.city,
                post_code: this.postCode,
                other: this.addr,
                amount: this.total
            }).then(function (response) {
                if (response.data.success) {
                    app.delivery_price = parseFloat(response.data.price)
                    app.$set(app.delivery_method_object, 'price', parseFloat(response.data.price))
                } else {
                    app.$toastr.Add({
                        name: 'delivery_calc_fail',
                        title: response.data.message,
                        msg: '',
                        position: 'toast-top-center',
                        type: 'error'
                    });
                }
            }).catch(function (err) {
                console.log(err)
            })
        }
    }
})
}
