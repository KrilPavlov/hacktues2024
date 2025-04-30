<template>
    <div id="tbi_box" :class="tbiClass">
        <div class="modal-content">
            <div id="tbi_body" class="modal-body">
                <div class="tbi_PopUp_Detailed_v1" :style="addToCartLink">
                    <div class="tbi_Mask">
                        <div v-if="addToCartLink">
                            <button
                                type="button"
                                class="btn tbi-close-btn"
                                @click="closeTbiBox"
                            >
                            &#x00D7;
                            </button>
                            <div class="tbi-action-container">
                                <button
                                    type="button"
                                    class="btn tbi-continue-btn"
                                    @click="triggerAddToCart"
                                >
                                    Продължи
                                </button>
                            </div>
                        </div>
                        <iframe
                            id="tbiFrame"
                            :src="tbiIframeSrc"
                            ref="tbiFrame"
                            :style="{
                                width: '100%',
                                height: addToCartLink ? '100%' : '500px',
                                border: 'none'
                              }"
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        addToCartLink: {
            type: String,
            required: false,
        },
        itemId: {
            type: Number,
            required: false,
        },
        finalPrice: {
            required: true,
        },
        monthlyPayment: {
            type: Number,
            required: false,
        },
        isForm: {
            type: Boolean,
            required: false,
            default: true,
        },
        tbiClass: {
            type: String,
            required: false,
            default: "modal",
        },
    },
    data() {
        return {
            selectedMonth: 12,
            vnoska: 0,
            downPayment: "0.00",
            period_range: 0,
        };
    },
    created() {},
    computed: {
        tbiIframeSrc() {
            return `https://beta.tbibank.support/application/calculcator/?code=S894&key=maxauto24&amount=${this.finalPrice}`;
        },
    },
    methods: {
        triggerAddToCart() {
            const currentDomain = window.location.origin;
            const route = "/porachvane";
            const params = new URLSearchParams();
            params.append("bank_leasing", 'tbi');
            params.append("down_payment", 0);
            params.append("leasing_scheme", 12);
            const fullUrl = `${currentDomain}${route}?${params.toString()}`;

            this.$emit("add-to-cart", this.addToCartLink, fullUrl);
        },
        closeTbiBox() {
            this.$emit("close");
        },
        async sendTbiForm() {
            let dataToSend = {
                item_id: this.itemId,
                accessoriesId: null,
                itemPrice: this.finalPrice,
                downPayment: this.downPayment,
                characteristicId: null,
                month: this.selectedMonth,
            };
            try {
                let response = await axios.post(
                    "/product//tbi/form-submit",
                    dataToSend
                );
                if (response.data.success) {
                    window.location.href = response.data.link;
                }
            } catch (error) {
                console.error("Грешка при изпращането:", error);
            }
        },
    },
    mounted() {},
};
</script>

<style>
#tbi_box .modal-content {
    max-width: 780px;
}
.tbi_PopUp_Detailed_v1 {
    height: 100vh;
    height: 100svh;
}
</style>