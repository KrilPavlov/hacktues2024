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
        open: false
    },
    mutations: {
        products: function (state, products) {
            state.products = products
        },
        open: function (state, open) {
            state.open = open
        }
    }
})

const header = new Vue({
    el: '#header'
});

const searchByCar = new Vue({
    el: '#search-by-car'
});
