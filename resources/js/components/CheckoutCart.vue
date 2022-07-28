<template>
    <div class="basket">
        <div class="header-basket">
            <h4>Преглед на количката</h4>
        </div>
        <div class="items-container">
            <cart-item v-for="product in products" :key="product.rowId" :product="product"></cart-item>
        </div>
    </div>
</template>

<script>
import cartMixin from '../mixins/cartMixin'

export default {
    name: "CheckoutCart",
    mixins: [cartMixin],
    data: function () {
        return {

        }
    }
}
</script>

<style scoped>

</style>
