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
                    <span v-html="item.price + ' ' + currency_symbol + ' / ' + convertToEur(item.price)"></span>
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
                    this.items = res.data.data;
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
                    this.$store.commit("products", res.data.products);
                    this.$store.commit("total", res.data.total);
                    // this.$store.commit('open', true)
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        convertToEur : function(price) {
            return (Number(price) / Number(this.rate)).toFixed(2) + ' €'
        }
    },
};
</script>
