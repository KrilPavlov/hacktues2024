require('./bootstrap');

import Vue from 'vue';
import Vuex from 'vuex'

Vue.use(Vuex)

Vue.component('search', require('./components/Search').default);
Vue.component('search-by-car', require('./components/SearchByCar').default);
Vue.component('cart', require('./components/Cart').default)
Vue.component('checkout-cart', require('./components/CheckoutCart').default)

/*// import plugin
import VueToastr from "vue-toastr";
// use plugin
Vue.use(VueToastr, {
    /!* OverWrite Plugin Options if you need *!/
});*/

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
            this.$nextTick(() => {
                $('select#office').select2({
                    allowClear: true,
                    placeholder: 'Изберете офис',
                    language: "bg",
                    minimumInputLength: 3,
                    ajax: {
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        text: item.name,
                                        id: item.id,
                                        disabled: item.disabled
                                    }
                                })
                            };
                        },
                        delay: 500
                    },
                    /*language: {
                        inputTooShort: function () {
                            return "Въведете повече символи"
                        }, inputTooLong: function () {
                            return "Прекалено дълъг критери на търсене"
                        }, errorLoading: function () {
                            return "Грешка със зареждането на резултатите"
                        }, loadingMore: function () {
                            return "Зареждане на още резултати"
                        }, noResults: function () {
                            return "Няма открити резултати"
                        }, searching: function () {
                            return "Търсене..."
                        }, maximumSelected: function () {
                            return "Грешка със зареждането на резултатите"
                        }
                    }*/
                });

                $('select#office').on('select2:select', function(e) {
                    let data = e.params.data

                    $('#office-text').val(data.text)
                })
            })

            if (this.selected_delivery_method) {
                return _.find(this.all_delivery_methods, ['id', this.selected_delivery_method])
            }

            return {}
        },
        final_price: function() {
            let total = parseFloat(this.total);
            if (this.selected_delivery_method_object.hasOwnProperty('price')) {
                if ((this.free > 0 && total < this.free) || this.free == 0) {
                    total += parseFloat(this.selected_delivery_method_object.price);
                }
            }

            return total
        }
    },
    watch: {
        weight: function(newv, oldv) {
            this.getDeliveryMethods()
        }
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
    }
})
}
