<template>
    <div class="search-input">
        <input type="text" v-model="query" @keyup.enter="sendSearch()" />
        <i class="search" @click="sendSearch()"></i>
        <div v-if="query" class="autocomplete">
            <div v-for="item in items" class="autocomplete-item">
                <div class="image-container">
                    <img
                        :src="'/Images/Items/Small/' + item.image"
                        :alt="item.name"
                    />
                </div>
                <div class="details">
                    <a :href="item.url">{{ item.name }}</a>
                    <div>
                        <div>
                            <p>Категория:</p>
                            <span>{{ item.category }}</span>
                        </div>
                        <div>
                            <p>Продуктов №:</p>
                            <span>{{ item.code }}</span>
                        </div>
                    </div>
                </div>
                <div class="price-container">
                    <span v-html="convertToEur(item.price)"></span>
                </div>
                <a
                    v-if="!item.has_options && item.can_buy"
                    href="javascript:;"
                    @click="addToCart(item.add_to_cart_route)"
                    class="primary-btn outline"
                >
                    <svg
                        id="shopping-cart"
                        xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                    >
                        <path
                            id="Path_1"
                            data-name="Path 1"
                            d="M6,16a2,2,0,1,0,2,2A2.006,2.006,0,0,0,6,16ZM0,0V2H2L5.6,9.6,4.2,12A3.553,3.553,0,0,0,4,13a2.006,2.006,0,0,0,2,2H18V13H6.4a.215.215,0,0,1-.2-.2v-.1L7.1,11h7.4a1.824,1.824,0,0,0,1.7-1l3.6-6.5A.551.551,0,0,0,20,3a.945.945,0,0,0-1-1H4.2L3.3,0ZM16,16a2,2,0,1,0,2,2A2.006,2.006,0,0,0,16,16Z"
                            fill="#fff"
                        />
                    </svg>
                </a>
            </div>
            <a
                class="see-all primary-btn"
                href="javascript:;"
                @click="sendSearch()"
                >Виж всички</a
            >
        </div>
    </div>
</template>

<script>
import Swal from "sweetalert2";

export default {
    props: ["search", "currency", "currency_symbol", "rate"],
    data: function () {
        return {
            query: this.search,
            items: [],
        };
    },
    watch: {
        query: function (newv, oldv) {
            if (newv) {
                this.searchItems(newv);
            } else {
                this.items = [];
            }
        },
    },
    methods: {
        searchItems: _.debounce(function (query) {
            let search = encodeURIComponent(this.query);
            search = search.replace(/%20/g, "-_-");

            axios
                .get("/data/items/" + search)
                .then((res) => {
                    this.items = res.data.data.items;
                })
                .catch((err) => {
                    console.log(err);
                });
        }, 400),
        sendSearch: function () {
            let search = encodeURIComponent(this.query);
            search = search.replace(/%20/g, "-_-");
            if (typeof fbq !== "undefined") {
                fbq("track", "Search");
            }
            window.location.href = "/tarsene/" + search + "/";
        },
        addToCart: function (route) {
            axios
                .post(route, {
                    type: [],
                    color: [],
                })
                .then((res) => {
                    if (res.data.success) {
                        this.$store.commit("products", res.data.products);
                        this.$store.commit("total", res.data.total);
                        this.$store.commit(
                            "original_total",
                            res.data.original_total
                        );
                        this.$store.commit(
                            "productsCount",
                            res.data.productsCount
                        );
                        Swal.fire({
                            title: "Добавихте към количката продукт:",
                            text: res.data.addedProductName,
                            icon: "success",
                            showCancelButton: true,
                            confirmButtonText:
                                '<a href="/porachvane" style="color: white !important;">Към количката</a>',
                            cancelButtonText: "Пазарувай още",
                        });

                        if (this.trackFbq) {
                            fbq("track", "AddToCart", {
                                content_name: res.data.addedProductName,
                                content_category: res.data.addedProductCategory,
                                content_ids: res.data.addedProductId,
                                content_type: "product",
                                value: res.data.addedProductPrice,
                                currency: "EUR",
                            });
                        }

                        if (redirectUrl !== null) {
                            window.location.href = redirectUrl;
                        }
                    } else if (!res.data.success) {
                        this.$toastr.Add({
                            name: "add_to_cart_faild",
                            title: res.data.message,
                            msg: "",
                            position: "toast-top-center",
                            type: "error",
                        });
                    } else {
                        this.$toastr.Add({
                            name: "add_to_cart_faild",
                            title: "Този продукт не може да бъде добавен в количката, защото няма зададено тегло.",
                            msg: "",
                            position: "toast-top-center",
                            type: "error",
                        });
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        convertToEur : function(price) {
            // Dual display: EUR / BGN
            const eurPrice = Number(price);
            const bgnPrice = eurPrice * 1.95583;
            return eurPrice.toFixed(2) + ' € / ' + bgnPrice.toFixed(2) + ' лв.'
        }
    },
};
</script>
