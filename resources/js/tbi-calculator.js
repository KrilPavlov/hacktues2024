require("./bootstrap");
import Vue from "vue";


const tbi_calculator = new Vue({
    el: "#tbi_body",
    data: {
        itemPrice: 0,
        months: 0,
        vnoska: 0,
        schemes: [],
    },
    computed: {
        downPayment: function () {
            return this.downPayment;
        },
    },
    watch: {
        payment: function (newv, oldv) {
            this.calculateDelivery();
        },
    },
    created: function () {
        this.initData();
    },
    methods: {
        getPaymentAmount: function () {
            
        },
        initData: function () {

        },
    },
});