<template>
    <div class="single-item">
        <div class="image-container">
            <img :src="product.options.image" :alt="product.name" />
            <p>
                <strong>{{ product.options.code }}</strong>
            </p>
        </div>
        <div class="details">
            <p>{{ product.name }}</p>
            <span v-if="product.options.color"
                >Цвят: {{ product.options.color.name }}</span
            >
            <span v-for="type in product.options.types"
                >{{ type.value }}: {{ type.name }}</span
            >
            <div class="buttons">
                <div class="quantity">
                    <div>
                        <a href="javascript:;" @click.prevent="quantity--">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 20 20"
                            >
                                <g
                                    id="Group_252"
                                    data-name="Group 252"
                                    transform="translate(0 0.081)"
                                >
                                    <g id="Group_251" data-name="Group 251">
                                        <g id="Group_250" data-name="Group 250">
                                            <g
                                                id="Ellipse_4"
                                                data-name="Ellipse 4"
                                                transform="translate(0 -0.081)"
                                                fill="none"
                                                stroke="var(--primary)"
                                                stroke-width="1"
                                            >
                                                <circle
                                                    cx="10"
                                                    cy="10"
                                                    r="10"
                                                    stroke="none"
                                                />
                                                <circle
                                                    cx="10"
                                                    cy="10"
                                                    r="9.5"
                                                    fill="none"
                                                />
                                            </g>
                                            <rect
                                                id="Rectangle_11"
                                                data-name="Rectangle 11"
                                                width="1.306"
                                                height="8.708"
                                                transform="translate(5.646 10.653) rotate(-90)"
                                                fill="var(--primary)"
                                            />
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </a>
                        <input
                            v-model="quantity"
                            type="number"
                            tabindex="-1"
                            min="1"
                            max="10000"
                            autocomplete="off"
                            :name="'product-quantity-' + product.id"
                        />
                        <a href="javascript:;" @click.prevent="quantity++">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="20"
                                viewBox="0 0 20 20"
                            >
                                <g
                                    id="Group_253"
                                    data-name="Group 253"
                                    transform="translate(-164 -77.919)"
                                >
                                    <g
                                        id="Ellipse_5"
                                        data-name="Ellipse 5"
                                        transform="translate(164 77.919)"
                                        fill="#fff"
                                        stroke="var(--primary)"
                                        stroke-width="1"
                                    >
                                        <circle
                                            cx="10"
                                            cy="10"
                                            r="10"
                                            stroke="none"
                                        />
                                        <circle
                                            cx="10"
                                            cy="10"
                                            r="9.5"
                                            fill="none"
                                        />
                                    </g>
                                    <g
                                        id="Union_4"
                                        data-name="Union 4"
                                        transform="translate(5746.646 920)"
                                        fill="#fff"
                                    >
                                        <path
                                            d="M -5568.79150390625 -831.9282836914062 L -5572.146484375 -831.9282836914062 L -5572.6455078125 -831.9282836914062 L -5573.1455078125 -831.9282836914062 L -5576.50048828125 -831.9282836914062 L -5576.50048828125 -832.234130859375 L -5573.1455078125 -832.234130859375 L -5572.646484375 -832.234130859375 L -5572.146484375 -832.234130859375 L -5568.79150390625 -832.234130859375 L -5568.79150390625 -831.9282836914062 Z"
                                            stroke="none"
                                        />
                                        <path
                                            d="M -5572.146484375 -828.080322265625 L -5573.1455078125 -828.080322265625 L -5573.1455078125 -831.4282836914062 L -5577.00048828125 -831.4282836914062 L -5577.00048828125 -832.734130859375 L -5573.1455078125 -832.734130859375 L -5573.1455078125 -836.0806884765625 L -5572.146484375 -836.0806884765625 L -5572.146484375 -832.734130859375 L -5568.29150390625 -832.734130859375 L -5568.29150390625 -831.4282836914062 L -5572.146484375 -831.4282836914062 L -5572.146484375 -828.080322265625 Z"
                                            stroke="none"
                                            fill="var(--primary)"
                                        />
                                    </g>
                                </g>
                            </svg>
                        </a>
                    </div>
                    <div class="delete-btn">
                        <a
                            href="javascript:;"
                            @click.prevent="remove(product.rowId)"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="8"
                                height="12"
                                viewBox="0 0 15.19 22.484"
                            >
                                <g
                                    id="trash-can"
                                    transform="translate(-83.057)"
                                >
                                    <path
                                        id="XMLID_1089_"
                                        d="M98.22,92.5l-.49-1.47a.725.725,0,0,0-.687-.5H84.262a.725.725,0,0,0-.687.5l-.49,1.47a.514.514,0,0,0,.488.677h14.16a.514.514,0,0,0,.488-.677Z"
                                        transform="translate(0 -86.555)"
                                        fill="#fff"
                                    />
                                    <path
                                        id="XMLID_835_"
                                        d="M102.568,194.351a1,1,0,0,0,.993.889h8.507a1,1,0,0,0,.993-.889l1.518-13.661H101.05Z"
                                        transform="translate(-17.203 -172.755)"
                                        fill="#fff"
                                    />
                                    <path
                                        id="XMLID_831_"
                                        d="M197.207,1.888a.571.571,0,0,1,.571-.571h1.941a.571.571,0,0,1,.571.571v.77h1.317v-.77A1.89,1.89,0,0,0,199.719,0h-1.941a1.89,1.89,0,0,0-1.888,1.888v.77h1.317Z"
                                        transform="translate(-107.878)"
                                        fill="#fff"
                                    />
                                </g>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="price">
                <p>Цена:</p>
                <span>{{ convertToEur(product.price) }}</span>
            </div>
        </div>
    </div>
</template>

<script>
import cartMixin from "../mixins/cartMixin";

export default {
    name: "CartItem",
    mixins: [cartMixin],
    props: ["product", "currency", "currency_symbol", "rate"],
    data: function () {
        return {
            quantity: this.product.qty,
            latest_valid_quantity: this.product.qty,
        };
    },
    watch: {
        quantity: _.debounce(async function (newv, oldv) {
            if (newv > 10000) {
                this.quantity = this.latest_valid_quantity;
                return;
            }
            let $changeQuantityResponse = await this.changeQuantity(this.product.rowId, newv);
            console.log($changeQuantityResponse)
            if ($changeQuantityResponse) {
                this.quantity = newv;
            } else if($changeQuantityResponse.max_quantity) {
                this.quantity = $changeQuantityResponse.max_quantity;
            }
            else{
                this.quantity = this.latest_valid_quantity;
            }
        }, 500),
    },
    methods: {
        convertRate: function (price) {
            if (this.currency == "EUR") {
                let priceA = price / this.rate;
                return Math.round(priceA * 100) / 100;
            }

            return price;
        },
        convertToEur : function(price) {
            // Dual display: EUR / BGN
            const eurPrice = parseFloat(price);
            const bgnPrice = eurPrice * 1.95583;
            return eurPrice.toFixed(2) + ' € / ' + bgnPrice.toFixed(2) + ' лв.'
        }
    },
};
</script>

<style scoped></style>
