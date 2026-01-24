
<script>
import Swal from "sweetalert2";
import SearchSvg from './icons/SearchSvg.vue'
import CartSvg from './icons/CartSvg.vue'
export default {
    components: { SearchSvg,CartSvg },
    props: ["search", "currency", "currency_symbol", "rate"],
    data: function () {
        return {
            query: this.search,
            isFocused: false,
            isLoading: false,
            isLoadingCategories: true,
            items: [],
            categories: [],
            popularCategories: [],
        };
    },
    mounted() {
        this.fetchPopularCategories();
        document.addEventListener('click', this.handleClickOutside);
    },
    beforeDestroy() {
        document.removeEventListener('click', this.handleClickOutside);
    },
    watch: {
        query: function (newv, oldv) {
            if (newv) {
                this.isLoading = true;
                this.searchItems(newv);
            } else {
                this.isLoading = false;
                this.items = [];
            }
        },
    },
    methods: {
        fetchPopularCategories() {
            axios
                .get("/data/categories/popular")
                .then((res) => {
                    this.popularCategories = res.data.data;
                })
                .catch((err) => {
                    console.log(err);
                    this.isLoadingCategories = false;
                })
                .finally(() => this.isLoadingCategories = false);
        },
        handleKeydown(e) {
            if (e.key === "Escape") {
                this.isFocused = false;
                if (this.$refs.searchInput) {
                    this.$refs.searchInput.blur();
                }
            }
        },
        handleClickOutside(event) {
            // Close dropdown if click is outside the search container
            if (this.isFocused && this.$refs.dropdown) {
                const searchContainer = this.$el;
                if (searchContainer && !searchContainer.contains(event.target)) {
                    this.isFocused = false;
                    if (this.$refs.searchInput) {
                        this.$refs.searchInput.blur();
                    }
                }
            }
        },
        searchItems: _.debounce(function (query) {
            let search = encodeURIComponent(this.query);
            search = search.replace(/%20/g, "-_-");

            axios
                .get("/data/items/" + search)
                .then((res) => {
                    this.items = res.data.data.items;
                    this.categories = res.data.data.categories;
                    this.isLoading = false
                })
                .catch((err) => {
                    console.log(err);
                    this.isLoading = false;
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

<template>
    <div class="search-container" >
        <input ref="searchInput" class="search-inputfield" type="search" tabindex="0" @focus="isFocused = true" @keydown="handleKeydown" placeholder="Потърси продукти по име или номер (пр. 3512341)" v-model="query" @keyup.enter="sendSearch()" />
        <button @click="sendSearch()" class="search-btn">
            <search-svg> </search-svg>
        </button>
        <div class="search-container__main" :class="{'show': isFocused , 'empty': !items.length}" @keydown="handleKeydown" ref="dropdown">
            <div v-if="isLoading" class="search-container__loading">
                <div class="search-container__loading-spinner">
                    <div class="loading-spinner-container">
                        <div class="loading-spinner">
                            <span class="ring ring-outer"></span>
                            <span class="ring ring-inner"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else>
                <div v-if="items.length" class="search-container__results">
                    <div v-for="item in items" class="search-container__results-item">
                        <div class="search-container__results-item-image-container">
                            <img
                                :src="'/Images/Items/Small/' + item.image"
                                alt="product img"
                            />
                        </div>
                        <div class="search-container__results-item-details">
                            <a class="search-container__results-item-details-title" :href="item.url">{{ item.name }}</a>
                            <div class="search-container__results-item-details-extras-wrapper">
                                <div class="search-container__results-item-details-extras">
                                    <p>Категория:</p>
                                    <span>{{ item.category }}</span>
                                </div>
                                <div class="search-container__results-item-details-extras">
                                    <p>Продуктов №:</p>
                                    <span>{{ item.code }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="price-container">
                            <span v-html="convertToEur(item.price)"></span>
                        </div>
                        <button
                            v-if="!item.has_options && item.can_buy"
                            @click="addToCart(item.add_to_cart_route)"
                            class="primary-btn outline"
                        >
                            <cart-svg> </cart-svg>
                        </button>
                    </div>
                </div>
                <div v-else-if="query && query.trim()" class="search-container__results--empty">
                    <search-svg> </search-svg>
                    <p>Няма намерени резултати с вашето търсене</p>
                </div>
            </div>
            <div v-if="items.length" class="search-container__see-all">
                <a
                    class="search-container__see-all-btn"
                    @click="sendSearch()"
                    href="javascript:;"
                    >Виж всички резултати
                </a>
            </div>
            <div v-if="items.length && categories.length" class="search-container__categories">
                <p class="search-container__categories-title">Категории</p>
                <div class="search-container__categories-list">
                    <a class="search-container__categories-item" v-for="(cat,index) in categories" :key="'category-'+index" :href="cat.href">{{cat.name}}</a>
                </div>
            </div>
            <div class="search-container__categories">
                <p class="search-container__categories-title">Популярни категории</p>
                <div v-if="isLoadingCategories" class="search-container__loading-spinner">
                    <div class="loading-spinner-container p-0">
                        <div class="loading-spinner">
                            <span class="ring ring-outer"></span>
                            <span class="ring ring-inner"></span>
                        </div>
                    </div>
                </div>
                <div v-else class="search-container__categories-list">
                    <a class="search-container__categories-item" v-for="(cat,index) in popularCategories" :key="'popular-category-'+index" :href="cat.href">{{cat.name}}</a>
                </div>
            </div>              
        </div>
    </div>
</template>
