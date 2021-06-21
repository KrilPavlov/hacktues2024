require('./bootstrap');

import Vue from 'vue';

Vue.component('search', require('./components/Search').default);
Vue.component('search-by-car', require('./components/SearchByCar').default);

const header = new Vue({
    el: '#header'
});

const searchByCar = new Vue({
    el: '#search-by-car'
});
