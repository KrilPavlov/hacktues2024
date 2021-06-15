require('./bootstrap');

import Vue from 'vue';

Vue.component('search', require('./components/Search').default);

const header = new Vue({
    el: '#header'
})
