import Vue from "vue";
import axios from 'axios';


const tbi_calculator = new Vue({
    el: "#tbi-calculator",
    name: 'TbiCalculator',
    data: {
        finalPrice: 0,
        selectedMonth: 12,
        vnoska: 0,
        schemes: [],
        itemId : null,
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
        async initData() {
            this.finalPrice = $('#item_price').val();
            this.itemId = $('#item_id').val();
            let dataToSend = {
                item_id: this.itemId,
                price: this.finalPrice
            };
            try {
                let response = await axios.post("/product/tbi-calculation", dataToSend);
                console.log(response.data.data)
                this.schemes = response.data;
            } catch (error) {
                console.error("Грешка при изпращането:", error);
                this.responseMessage = "Грешка!";
            }
        },
        getPaymentAmount: function () {
            
        },
    },
});