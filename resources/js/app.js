require('./bootstrap');

import Vue from 'vue';
import Vuex from 'vuex'

Vue.use(Vuex)

Vue.component('search', require('./components/Search').default);
Vue.component('search-by-car', require('./components/SearchByCar').default);
Vue.component('cart', require('./components/Cart').default)
Vue.component('checkout-cart', require('./components/CheckoutCart').default)

const store = new Vuex.Store({
    state: {
        products: [],
        total: 0,
        tax: 0,
        weight: 0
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
        },
        created: function() {

        },
        methods: {
            addToCart: function(route) {
                axios.post(route)
                    .then(res => {
                        this.$store.commit('products', res.data.products)
                        this.$store.commit('total', res.data.total)
                        // this.$store.commit('open', true)
                    })
                    .catch(err => {
                        console.log(err)
                    })
            }
        }
    })
}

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
                    ajax: {
                        processResults: function (data) {
                            return {
                                results: $.map(data, function (item) {
                                    return {
                                        text: item.name,
                                        id: JSON.stringify(item),
                                        disabled: item.disabled
                                    }
                                })
                            };
                        }
                    }
                });
            })

            if (this.selected_delivery_method) {
                return _.find(this.all_delivery_methods, ['id', this.selected_delivery_method])
            }

            return {}
        },
        final_price: function() {
            if (this.selected_delivery_method_object.hasOwnProperty('price')) {
                return parseFloat(this.total) + parseFloat(this.selected_delivery_method_object.price)
            }

            return parseFloat(this.total)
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
    },
    methods: {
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
        loadSpeedyOffices: function() {

        }
    }
})

// $(document).ready(function() {
//     $('select#office').select2({
//         allowClear: true,
//         placeholder: 'Изберете офис',
//         language: "bg",
//         ajax: {
//             processResults: function (data) {
//                 return {
//                     results: $.map(data, function (item) {
//                         return {
//                             text: item.name,
//                             id: JSON.stringify(item),
//                             disabled: item.disabled
//                         }
//                     })
//                 };
//             }
//         }
//     });
// });
