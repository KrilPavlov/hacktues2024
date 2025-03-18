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
        downPayment: 0.00,
        monthlyPayment: "0.00"
    },
    computed: {
        // downPayment: function () {
        //     return this.downPayment;
        // },
    },
    watch: {
        payment: function (newv, oldv) {
            this.calculateDelivery();
        },
        selectedMonth: {
            handler(newv, oldv) {
                console.log("selectedMonth промяна:", newv);
            },
            immediate: true,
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
                this.schemes = response.data.data;
            } catch (error) {
                console.error("Грешка при изпращането:", error);
                this.responseMessage = "Грешка!";
            }
        },
        close_tbi_box: function () {
            document.getElementById('tbi_box').style.display = "none";
        },
        getPaymentAmount: function () {
            
        },
    },
});