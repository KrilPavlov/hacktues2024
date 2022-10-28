<template>
    <div class="basket">
        <div class="header-basket">
            <h4>Преглед на количката</h4>
        </div>
        <div class="items-container">
            <cart-item v-for="product in products" :key="product.rowId" :product="product" :currency="currency" :currency_symbol="currency_symbol" :rate="rate"></cart-item>
        </div>
    </div>
</template>

<script>
import cartMixin from '../mixins/cartMixin'

export default {
    name: "CheckoutCart",
    props: ['currency', 'currency_symbol', 'rate'],
    mixins: [cartMixin],
    data: function () {
        return {

        }
    }
}
</script>

<style scoped>

</style>
