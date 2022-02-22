<template>
    <div class="basket">
        <div class="header-basket">
            <h4>Преглед на количката</h4>
        </div>
        <div class="items-container">
            <div v-for="product in products" class="single-item">
                <div class="image-container">
                    <img :src="product.options.image" :alt="product.name">
                </div>
                <div class="details">
                    <p>{{ product.name }}</p>
                    <span v-if="product.options.color">Цвят: {{ product.options.color.name }}</span>
                    <span v-for="type in product.options.types">{{ type.value }}: {{ type.name }}</span>
                    <div class="buttons">
                        <div class="quantity">
                            <a href="javascript:;" @click.prevent="removeOne(product.rowId)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                    <g id="Group_252" data-name="Group 252" transform="translate(0 0.081)">
                                        <g id="Group_251" data-name="Group 251">
                                            <g id="Group_250" data-name="Group 250">
                                                <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(0 -0.081)" fill="none" stroke="#c30026" stroke-width="1">
                                                    <circle cx="10" cy="10" r="10" stroke="none" />
                                                    <circle cx="10" cy="10" r="9.5" fill="none" />
                                                </g>
                                                <rect id="Rectangle_11" data-name="Rectangle 11" width="1.306" height="8.708" transform="translate(5.646 10.653) rotate(-90)" fill="#c30026" />
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </a>
                            <span>{{ product.qty }}</span>
                            <a href="javascript:;" @click.prevent="addOne(product.rowId)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                    <g id="Group_253" data-name="Group 253" transform="translate(-164 -77.919)">
                                        <g id="Ellipse_5" data-name="Ellipse 5" transform="translate(164 77.919)" fill="#fff" stroke="#c30026" stroke-width="1">
                                            <circle cx="10" cy="10" r="10" stroke="none" />
                                            <circle cx="10" cy="10" r="9.5" fill="none" />
                                        </g>
                                        <g id="Union_4" data-name="Union 4" transform="translate(5746.646 920)" fill="#fff">
                                            <path d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z" stroke="none" />
                                            <path d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z" stroke="none" fill="#c30026" />
                                        </g>
                                    </g>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="price">
                        <p>Цена: </p><span>{{ product.price }}</span>
                    </div>
                </div>
            </div>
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
