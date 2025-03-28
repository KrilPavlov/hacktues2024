<template>
    <div id="tbi_box" :class="tbiClass">
        <div class="modal-content">
            <div id="tbi_body" class="modal-body">
                <div class="tbi_PopUp_Detailed_v1">
                    <div class="tbi_Mask">
                        <iframe
                            id="tbiFrame"
                            :src="tbiIframeSrc"
                            ref="tbiFrame"
                            style="width: 100%; height: 500px; border: none"
                        ></iframe>
                        =
                    </div>
                </div>
            </div>
            <div class="modal-footer" v-if="addToCartLink">
                <button
                    type="button"
                    class="btn btn-secondary"
                    @click="closeTbiBox"
                >
                    Затвори
                </button>
                <button
                    type="button"
                    class="btn btn-primary"
                    @click="triggerAddToCart"
                >
                    Продължи
                </button>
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
            type: String,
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
            this.$emit("add-to-cart", this.addToCartLink);

            const currentDomain = window.location.origin;
            const route = "/porachvane";
            const params = new URLSearchParams();
            params.append("bank_leasing", 'tbi');
            params.append("down_payment", 0);
            params.append("leasing_scheme", 12);
            const fullUrl = `${currentDomain}${route}?${params.toString()}`;

            window.location.href = fullUrl;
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
