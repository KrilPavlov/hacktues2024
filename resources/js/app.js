require('./bootstrap');

import Vue from 'vue';
import Vuex from 'vuex'

Vue.use(Vuex)

Vue.component('search', require('./components/Search').default);
Vue.component('search-by-car', require('./components/SearchByCar').default);
Vue.component('cart', require('./components/Cart').default)

const store = new Vuex.Store({
    state: {
        products: [],
        total: 0
    },
    mutations: {
        products: function (state, products) {
            state.products = products
        },
        total: function (state, total) {
            state.total = total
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
