require("./bootstrap");
import Vue from "vue";
import Vuex from "vuex";
import draggable from "vuedraggable";
import CategoryList from "./components/CategoryList.vue";
import ProductCategories from "./components/ProductCategories.vue";
import TBICalculator from "./components/TBICalculator.vue";

Vue.use(Vuex);

Vue.component("search", require("./components/Search").default);
Vue.component("search-b2b", require("./components/SearchB2b").default);
Vue.component("search-by-car", require("./components/SearchByCar").default);
Vue.component("cart", require("./components/Cart").default);
Vue.component("cart-item", require("./components/CartItem").default);
Vue.component("checkout-cart", require("./components/CheckoutCart").default);
Vue.component("categories-list", require("./components/CategoryList").default);
Vue.component(
    "product-category",
    require("./components/ProductCategories").default
);
Vue.component("tbi-calculator", require("./components/TBICalculator").default);

// import plugin
import VueToastr from "vue-toastr";
// use plugin
Vue.use(VueToastr, {
    /* OverWrite Plugin Options if you need */
});

import Swal from "sweetalert2";

const store = new Vuex.Store({
    state: {
        products: [],
        total: 0,
        original_total: 0,
        tax: 0,
        weight: 0,
        productsCount: 0,
        free: 0,
        quantityDiscount: 0,
        total_in_eur: 0,
    },
    mutations: {
        products(state, products) {
            state.products = products;
        },
        total(state, total) {
            state.total = total;
        },
        total_in_eur(state, value) {
            state.total_in_eur = value;
        },
        original_total(state, value) {
            state.original_total = value;
        },
        tax(state, value) {
            state.tax = value;
        },
        weight(state, value) {
            state.weight = value;
        },
        productsCount(state, value) {
            state.productsCount = value;
        },
        free(state, value) {
            state.free = value;
        },
        quantityDiscount(state, value) {
            state.quantityDiscount = value;
        },
    }
});

const header = new Vue({
    el: "#header",
    store: store,
});

/*const searchByCar = new Vue({
    el: '#search-by-car'
});*/

const categories_sort = new Vue({
    el: "#categories_sorting",
    components: {
        "categories-list": CategoryList,
    },
});
const product_sort = new Vue({
    el: "#products_sorting",
    components: {
        "product-category": ProductCategories,
    },
});

if (document.getElementById("products-app")) {
    const products_app = new Vue({
        el: "#products-app",
        store: store,
        components: {
            TBICalculator,
        },
        data: {
            quantity: 1,
            cartonQuantity: 0,
            types: [],
            color: null,
            errorTypes: false,
            trackFbq: true,
            showTbiCalculator: true,
            colorPrice: 0,
            typePrice: 0,
            itemFinalPrice: 0,
            finalPrice: 0,
            tbiMinPrice: 0,
            tbiMinPriceEuro: 0,
        },
        created: function () {
            this.checkTrack();
        },
        mounted() {
            this.itemFinalPrice = $("#item_final_price").val();
            this.finalPrice = this.itemFinalPrice;
        },
        watch: {
            finalPrice: function (newv, oldv) {
                if (parseFloat(newv) > 100 && parseFloat(newv) <= 30000) {
                    this.getTbiPrice(newv);
                }
            },
            typePrice: function (newv, oldv) {
                this.finalPrice =
                    parseFloat(newv) +
                    parseFloat(this.colorPrice) +
                    parseFloat(this.itemFinalPrice);
            },
            colorPrice: function (newv, oldv) {
                this.finalPrice =
                    parseFloat(newv) +
                    parseFloat(this.typePrice) +
                    parseFloat(this.itemFinalPrice);
            },
            cartonQuantity(newValue){
                if(newValue == 0) return

                this.quantity = 0;
            },
            quantity(newValue) {
                let currentPrice = this.itemPrice;
                let biggestDiscount = null;

                if(window.itemQuantityDiscounts){
                for (const discount of window.itemQuantityDiscounts) {
                    if (newValue >= discount.from && newValue <= discount.to) {
                        biggestDiscount = discount;
                        break;
                    }
                }
            }
                if (biggestDiscount) {
                    if (biggestDiscount.is_percent) {
                        currentPrice =
                            this.itemPrice -
                            (this.itemPrice * biggestDiscount.value) / 100;
                    } else {
                        currentPrice = this.itemPrice - biggestDiscount.value;
                    }
                }
                if(currentPrice){
                document.getElementById(
                    "p1"
                ).textContent = `${currentPrice.toFixed(2)} лв.`;
            }
            },
        },
        methods: {
            getTbiPrice(finalPrice) {
                axios
                    .get(`/get-tbi-price/${finalPrice}`)
                    .then((response) => {
                        if (response.data.success) {
                            console.log(
                                "Минимална вноска:",
                                response.data.price
                            );
                            this.tbiMinPrice = response.data.price;
                            this.tbiMinPriceEuro = response.data.price_euro;
                        }
                    })
                    .catch((error) => {
                        console.error("Грешка при заявката:", error);
                    });
            },
            openTbiBox: function () {
                this.showTbiCalculator = true;
                let tbiBox = document.getElementById("tbi_box");
                if(tbiBox){
                    tbiBox.style.display = "block";
                }
            },
            checkTrack: function () {
                this.trackFbq =
                    document
                        .querySelector('meta[name="track-fbq"]')
                        .getAttribute("content") == "1";
            },
            setColor: function (color_id, color_price = 0) {
                this.color = color_id;
                this.colorPrice = parseFloat(color_price);
            },
            setType(event, index) {
                let selected = JSON.parse(event.target.value);
                this.typePrice = parseFloat(selected.price);
            },

            addToCart: function (route, redirectUrl = null) {
                // Check if all types are selected
                let typesCount =
                    document.getElementsByClassName("types").length;

                let types = this.types
                    .map((type) => {
                        return JSON.parse(type);
                    })
                    .map((type) => {
                        return type.id;
                    });

                if (types.length < typesCount) {
                    this.errorTypes = true;
                    return;
                }

                // Check if color is selected
                let colorCount = document.getElementById("color");

                if (colorCount && !this.color) {
                    this.errorTypes = true;
                    return;
                }
                axios
                    .post(route, {
                        type: types,
                        color: this.color,
                        quantity: this.quantity,
                        cartonQuantity: this.cartonQuantity,
                    })
                    .then((res) => {
                        if (res.data.success) {
                            this.$store.commit("products", res.data.products);
                            this.$store.commit("total", res.data.total);
                            this.$store.commit(
                                "total_in_eur",
                                res.data.total_in_eur
                            );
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
                                    content_category:
                                        res.data.addedProductCategory,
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
                        /*this.$toastr.Add({
                            name: 'add_to_cart_success',
                            title: 'Продуктът беше добавен в количката.',
                            msg: '',
                            position: 'toast-top-center',
                            type: 'success'
                        });*/

                        // this.$store.commit('open', true)
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            },
        },
    });
}

if (document.getElementById("product-listing")) {
    const products_listing = new Vue({
        el: "#product-listing",
        store: store,
        data: {
            types: [],
            color: null,
            quantity: 1,
            cartonQuantity: 0,
            singleItemPrice: 0.00,
            singleItemPriceInEur: 0.00
        },
        methods: {
            addToCart: function (route, quantity = 1, cartonQuantity = 0) {
                axios
                    .post(route, {
                        type: this.types,
                        color: this.color,
                        quantity: quantity,
                        cartonQuantity: cartonQuantity,
                    })
                    .then((res) => {
                        if (res.data.success) {
                            this.$store.commit("products", res.data.products);
                            this.$store.commit("total", res.data.total);
                            this.$store.commit(
                                "total_in_eur",
                                res.data.total_in_eur
                            );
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
                                showCancelButton: false,
                            });
                        } else {
                            this.$toastr.Add({
                                name: "add_to_cart_faild",
                                title: res.data.message,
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
            fireModal: function (
                route,
                itemName,
                qtyCheckRoute,
                total,
                cartonPercent,
                hasCarton,
                itemsInCarton,
                cartonPrice
            ) {
                this.quantity = 1;
                this.cartonQuantity = 0;
                let cartonRow = "";
                let totalEuro = total; // Post-EUR: no conversion
                this.singleItemPrice = total;
                this.singleItemPriceInEur = this.singleItemPrice;

                if (hasCarton) {
                    cartonRow = `
                    <!-- Row 2: Кашон -->
                    <div class="action">
                        <div class="action-title-wrapper">
                            <p>К-во <span class="txt-gray">(Кашон)</span></p>
                            <p class="action-single-price">1 кашон включва ${itemsInCarton} броя</p>
                            <p class="action-single-price">Цена 1 бройка - ${parseFloat(cartonPrice).toFixed(2)} € / ${(parseFloat(cartonPrice) * 1.95583).toFixed(2)} лв. <span class="percent-red">(-${cartonPercent})</span></p>
                        </div>
                        <div class="input-cont">
                            <a class="btn btn-minus" id="qty2-minus"><span>&#8722;</span></a>
                            <input class="form-control quantity" id="swal-qty2" min="0" value="0" type="text">
                            <a class="btn btn-plus" id="qty2-plus"><span>&#43;</span></a>
                        </div>
                    </div>
                    `;
                }
                Swal.fire({
                    // text: 'Изберете количество за продукт:',
                    // title: `${itemName}`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Добави в количката",
                    cancelButtonText: "Отказ",
                    html: `
                    <div class="swal-title-container" style="position: absolute; top: 20px; left: 100px; width: calc(100% - 120px); text-align: left;">
                        <span style="font-size: 14px; color: #979BAE; font-size: 12px; display: block; margin-bottom: 5px;">Изберете количество за продукт: </span>
                        <p style="font-size: 18px; font-weight: bold;">${itemName}</p>
                    </div>
                    <!-- Row 1: Единична бройка -->
                    <div class="action" style="border-bottom: 1px solid #f2f2f2;margin-bottom:8px; padding-top: 90px">
                        <div class="action-title-wrapper">
                            <p>К-во <span class="txt-gray"></span></p>
                        </div>
                        <div class="input-cont">
                            <a class="btn btn-minus" id="qty1-minus"><span>&#8722;</span></a>
                            <input class="form-control quantity" id="swal-qty1" min="0" value="1" type="text">
                            <a class="btn btn-plus" id="qty1-plus"><span>&#43;</span></a>
                        </div>
                    </div>
                    ${cartonRow}
                    <!-- Summary -->
                    <div style="margin-top:1em; font-weight:bold; padding:10px; background:#f2f2f2; border-radius:4px; text-align: left;">
                        <div id="price-box">
                            ${parseFloat(total).toFixed(2)} € / ${(parseFloat(total) * 1.95583).toFixed(2)} лв.
                        </div>
                        <p id="single-item-price" class="action-single-price">
                            Цена 1 бройка - ${parseFloat(this.singleItemPrice).toFixed(2)} € / ${(parseFloat(this.singleItemPrice) * 1.95583).toFixed(2)} лв.
                            ${hasCarton ? `<span class="percent-red">(-${cartonPercent})</span>` : ""}
                        </p>
                    </div>
                    `,
                    customClass: {
                        popup: "custom-modal add-cart-popup",
                        confirmButton: "custom-confirm",
                        cancelButton: "custom-cancel",
                    },
                    didOpen: () => {
                        const qty1 = document.getElementById("swal-qty1");
                        const qty2 = document.getElementById("swal-qty2");
                        const priceBox = document.getElementById("price-box");
                        let val2 = 0.0;
                        let totalEurPrice = 0.0;
                        const self = this;

                        function updateSummary() {
                            const val1 = parseInt(qty1.value || "0", 10);
                            let totalQuantity = val1;

                            if (qty2 && itemsInCarton) {
                                val2 = parseInt(qty2.value || "0", 10);
                                totalQuantity += itemsInCarton * val2;
                            }
                            let totalPrice = 0;
                            if (itemsInCarton > 0 && (itemsInCarton <= totalQuantity)) {
                                totalPrice = totalQuantity * cartonPrice;
                                totalEurPrice = val1 * totalEuro;
                                self.singleItemPrice = cartonPrice;
                                self.singleItemPriceInEur = cartonPrice
                                document.getElementById("single-item-price").innerHTML =
                                `Цена 1 бройка - ${parseFloat(self.singleItemPrice).toFixed(2)} € / ${(parseFloat(self.singleItemPrice) * 1.95583).toFixed(2)} лв.
                                 <span class="percent-red">(-${cartonPercent})</span>`;
                            } else {
                                totalPrice = totalQuantity * total;
                                totalEurPrice = val1 * totalEuro;
                                self.singleItemPrice = total;
                                self.singleItemPriceInEur = total
                                document.getElementById("single-item-price").innerHTML =
                                `Цена 1 бройка - ${parseFloat(self.singleItemPrice).toFixed(2)} € / ${(parseFloat(self.singleItemPrice) * 1.95583).toFixed(2)} лв.
                                 ${hasCarton ? `<span class="percent-red"></span>` : ""}`;
                            }
                            priceBox.innerHTML = `${totalPrice.toFixed(2)} € / ${(totalPrice * 1.95583).toFixed(2)} лв.`;
                        }

                        document
                            .getElementById("qty1-minus")
                            .addEventListener("click", () => {
                                if (qty1.value > 0) {
                                    qty1.value--;
                                    this.quantity--;
                                }

                                updateSummary();
                            });
                        document
                            .getElementById("qty1-plus")
                            .addEventListener("click", () => {
                                qty1.value++;
                                this.quantity++;
                                updateSummary();
                            });
                        document
                            .getElementById("qty2-minus")
                            .addEventListener("click", () => {
                                if (qty2.value > 0) {
                                    this.cartonQuantity--;
                                    qty2.value--;
                                }
                                updateSummary();
                            });
                        document
                            .getElementById("qty2-plus")
                            .addEventListener("click", () => {
                                qty2.value++;
                                this.cartonQuantity++;
                                updateSummary();
                            });

                        qty1.addEventListener("input", updateSummary);
                        qty2.addEventListener("input", updateSummary);

                        updateSummary();
                    },

                    preConfirm: async (quantity) => {
                        if (quantity <= 0) {
                            Swal.showValidationMessage(
                                "Моля въведете валидно количество."
                            );
                            return false;
                        }
                        // Validate b2b quantity

                        let qty = await this.getItemB2bQuantity(qtyCheckRoute);

                        //console.log(qty);

                        //console.log(qty)
                        if (quantity > qty) {
                            Swal.showValidationMessage(
                                "Недостатъчно количество."
                            );
                            return false;
                        }

                        return quantity;
                    },
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        this.addToCart(
                            route,
                            this.quantity,
                            this.cartonQuantity
                        );
                    }
                });
            },
            getItemB2bQuantity: function (qtyCheckRoute) {
                return new Promise((resolve, reject) => {
                    axios
                        .post(qtyCheckRoute, {})
                        .then(function (response) {
                            resolve(response.data);
                        })
                        .catch(function (error) {
                            console.log(error);
                            reject(error);
                        });
                });
            },
        },
    });
}

if (document.getElementById("checkout-form")) {
    const checkout_cart = new Vue({
        el: "#checkout-form",
        store: store,
        data: {
            all_delivery_methods: [],
            delivery_methods: [],
            selected_delivery_method: null,
            invoice: null,
            postCode: "",
            postCode2: "",
            addr: "",
            addr2: "",
            place: "",
            place2: "",
            area: "",
            eik: "",
            comp: "",
            free: 0,
            office: null,
            office_code: null,
            city: null,
            delivery_price: null,
            delivery_method_object: null,
            region: null,
            promo_code_value: 0,
            inputted_promo_code: null,
            promo_code_message: "",
            promo_code_value_text: "",
            payment: null,
            has_free_delivery: false,
            downPayment: 0.0,
            selectedMonth: 0,
            showTbiCalculator: false,
            final_price_in_eur: "0.00 €",
            tax_in_eur: "0.00 €",
            delivery_price_in_eur: "0.00 €",
        },
        components: {
            TBICalculator,
        },
        computed: {
            total: function () {
                return this.$store.state.total;
            },
            quantity_discount: function () {
                return this.$store.state.quantityDiscount;
            },
            tax: function () {
                return this.$store.state.tax;
            },
            weight: function () {
                return this.$store.state.weight;
            },
            total_in_eur: function () {
                return this.$store.state.total_in_eur;
            },
            selected_delivery_method_object: function () {
                if (this.selected_delivery_method) {
                    return _.find(this.all_delivery_methods, [
                        "id",
                        this.selected_delivery_method,
                    ]);
                }
                return {};
            },
            final_price: function () {
                let total =
                    parseFloat(this.total) - parseFloat(this.promo_code_value);
                
                // Add delivery price if it exists and is valid (greater than 0)
                // If delivery_price is 0 or null, it means free delivery
                // The delivery_price value itself determines if delivery is free
                if (this.delivery_price != null) {
                    const deliveryPrice = parseFloat(this.delivery_price);
                    
                    if (!isNaN(deliveryPrice) && deliveryPrice > 0) {
                        // Always add delivery price if it's greater than 0
                        // The backend calculates delivery_price, so if it's > 0, it should be added
                        total += deliveryPrice;
                    } else {
                    }
                }
                return total;
            },
            is_delivery_to_address: function () {
                return this.selected_delivery_method_object.type == "0";
            },
            is_delivery_speedy_to_office: function () {
                return (
                    this.selected_delivery_method_object.type == "1" &&
                    this.selected_delivery_method_object.courier == "2"
                );
            },
            is_delivery_speedy_to_address: function () {
                return (
                    this.is_delivery_to_address &&
                    this.selected_delivery_method_object.courier == "2"
                );
            },
            is_delivery_econt_to_office: function () {
                return (
                    this.selected_delivery_method_object.type == "1" &&
                    this.selected_delivery_method_object.courier == "1"
                );
            },
            is_delivery_econt_to_address: function () {
                return (
                    this.is_delivery_to_address &&
                    this.selected_delivery_method_object.courier == "1"
                );
            },
            address_filled: function () {
                if (this.is_delivery_speedy_to_address) {
                    return this.place != null && this.place != "";
                }

                return (
                    this.postCode != null &&
                    this.postCode != "" &&
                    this.addr != null &&
                    this.addr != "" &&
                    this.place != null &&
                    this.place != ""
                );
            },
            address_string: function () {
                return this.postCode + " " + this.addr + " " + this.place;
            },
        },
        watch: {
            delivery_price: function (newv, oldv) {
                // Dual display: EUR / BGN
                const eurPrice = parseFloat(newv);
                const bgnPrice = eurPrice * 1.95583;
                this.delivery_price_in_eur = eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
            },
            tax: function (newv, oldv) {
                // Dual display: EUR / BGN
                const eurPrice = parseFloat(newv);
                const bgnPrice = eurPrice * 1.95583;
                this.tax_in_eur = eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
            },
            final_price: function (newv, oldv) {
                // Dual display: EUR / BGN
                const eurPrice = parseFloat(newv);
                const bgnPrice = eurPrice * 1.95583;
                this.final_price_in_eur = eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";

                if (newv < 100 || newv > 30000) {
                    this.showTbiCalculator = false;
                    let tbiBox = document.getElementById("tbi_box");
                    if(tbiBox){
                        tbiBox.style.display = "none";
                    }
                }
            },

            has_free_delivery: function (newv, oldv) {
                if (!newv) {
                    this.calculateDelivery();
                }
            },
            payment: function (newv, oldv) {
                this.calculateDelivery();
                this.showTbiCalculator = newv == 5 ? true : false;
            },
            promo_code_value: function (newv, oldv) {
                this.calculateDelivery();
            },
            total: function (newv, oldv) {
                this.calculateDelivery();
                this.hasProductWithFreeDelivery();
            },
            weight: function (newv, oldv) {
                this.getDeliveryMethods();
                if(!this.has_free_delivery){
                    this.hasProductWithFreeDelivery();
                }
            },
            office: function (newv, oldv) {
                if (this.is_delivery_econt_to_office) {
                    this.calculateEcontOfficeDelivery();
                } else if (this.is_delivery_speedy_to_office) {
                    this.calculateSpeedyOfficeDelivery();
                }
            },
            selected_delivery_method: function (newv, oldv) {
                this.delivery_price = null;
                this.destroyOfficeSelect();
                this.destroyCitySelect();
                this.destroyEcontCitySelect();
                this.destroySpeedyCitySelect();

                if (this.address_filled) {
                    if (this.is_delivery_econt_to_address) {
                        this.calculateEcontAddressDelivery();
                    } else if (this.is_delivery_speedy_to_address) {
                        this.calculateSpeedyAddressDelivery();
                    }
                }
            },
            selected_delivery_method_object: function (newv, oldv) {
                this.delivery_method_object = newv;
                this.office = null;
                this.city = null;

                this.$nextTick(() => {
                    this.initOfficeSelect(this.city);

                    if (newv.type == 0 && newv.courier == 1) {
                        this.initEcontCitySelect();
                    } else if (newv.type == 0 && newv.courier == 2) {
                        this.initSpeedyCitySelect();
                    }
                });
            },
            address_string: _.debounce(function () {
                if (this.address_filled) {
                    if (this.is_delivery_econt_to_address) {
                        this.calculateEcontAddressDelivery();
                    } else if (this.is_delivery_speedy_to_address) {
                        this.calculateSpeedyAddressDelivery();
                    }
                }
            }, 500),

            inputted_promo_code: function (newv, oldv) {
                if (newv) {
                    this.getPromoCode();
                }
            },
        },
        created: function () {
            this.getAllDeliveryMethods();
            this.setFreeDelivery();
            this.initPayment();
            // Initialize has_free_delivery from hidden input
            const hasFreeDeliveryValue = $("#has_free_delivery").val();
            this.has_free_delivery = hasFreeDeliveryValue === "1" || hasFreeDeliveryValue === "true";
        },
        methods: {
            convertToEur: function (price) {
                // Dual display: EUR / BGN
                const eurPrice = parseFloat(price);
                const bgnPrice = eurPrice * 1.95583;
                return eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
            },
            openTbiBox: function () {
                this.showTbiCalculator = true;
                let tbiBox = document.getElementById("tbi_box");
                if(tbiBox){
                    tbiBox.style.display = "block";
                }
            },
            calculateDelivery: function () {
                if (this.delivery_method_object) {
                    if (this.is_delivery_econt_to_office) {
                        this.calculateEcontOfficeDelivery();
                    } else if (this.is_delivery_speedy_to_office) {
                        this.calculateSpeedyOfficeDelivery();
                    } else if (this.is_delivery_speedy_to_address) {
                        this.calculateSpeedyAddressDelivery();
                    } else if (this.is_delivery_econt_to_address) {
                        this.calculateEcontAddressDelivery();
                    }
                }
            },
            getPaymentAmount: function () {
                let amount = 0;
                if (this.payment != 2 && this.payment != 4) {
                    amount = this.total;
                }
                if (this.promo_code_value > 0) {
                    amount -= this.promo_code_value;
                }

                return amount > 0 ? amount : 0;
            },
            setFreeDelivery: function () {
                this.free = document.getElementById("free_delivery").value;
            },
            hasProductWithFreeDelivery: function () {
                let app = this;
                $.ajax({
                    url: "/has-free-delivery-product",
                    type: "GET",
                    success: function (response) {
                        if (response.success) {
                            // Ensure boolean conversion - handle both boolean and string responses
                            app.has_free_delivery = response.data === true || response.data === "true" || response.data === 1 || response.data === "1";
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                    },
                });
            },
            getAllDeliveryMethods: function () {
                axios
                    .get("/deliveries")
                    .then((res) => {
                        this.all_delivery_methods = res.data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            },
            getDeliveryMethods: function () {
                axios
                    .post("/porachvane/deliveries", {
                        weight: this.weight,
                    })
                    .then((res) => {
                        this.delivery_methods = res.data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            },
            initOfficeSelect: function () {
                let app = this;

                // this.destroyOfficeSelect()

                this.$nextTick(() => {
                    $("select#office").select2({
                        allowClear: true,
                        placeholder: "Избери офис",
                        language: "bg",
                        ajax: {
                            type: "POST",
                            data: function (params) {
                                return {
                                    q: params.term,
                                };
                            },
                            processResults: function (response) {
                                return {
                                    results: response.data,
                                };
                            },
                            delay: 500,
                        },
                    });

                    $("select#office").on("select2:select", function (e) {
                        let data = e.params.data;

                        $("#office-text").val(data.text);
                        app.office = data.id;
                        if (data.code) {
                            app.office_code = data.code;
                        }
                    });
                });
            },
            destroyOfficeSelect: function () {
                if ($("select#office").data("select2")) {
                    this.office = null;
                    $("select#office").select2("destroy");
                    $("select#office").val("");
                }
            },
            initCitySelect: function () {
                let app = this;

                this.$nextTick(() => {
                    $("select.city").select2({
                        allowClear: true,
                        placeholder: "Изберете град",
                        // language: "bg",
                        minimumInputLength: 2,
                        ajax: {
                            type: "POST",
                            data: function (params) {
                                let region = null;
                                if ($("#state option:selected").val()) {
                                    region = $("#state option:selected").text();
                                }

                                var query = {
                                    q: params.term,
                                    region: region,
                                };

                                // Query parameters will be ?search=[term]&type=public
                                return query;
                            },
                            processResults: function (data) {
                                return {
                                    results: $.map(data.data, function (item) {
                                        return {
                                            text: item.text,
                                            id: item.id,
                                            post_code: item.post_code,
                                        };
                                    }),
                                };
                            },
                            delay: 500,
                        },
                        language: {
                            // You can find all of the options in the language files provided in the
                            // build. They all must be functions that return the string that should be
                            // displayed.
                            inputTooShort: function () {
                                return "Моля въведете 2 или повече символа";
                            },
                        },
                    });
                });

                $("select#city").on("select2:select", function (e) {
                    let data = e.params.data;

                    app.city = data.id;
                    app.place = data.text;
                    if (data.hasOwnProperty("region")) {
                        app.region = data.region;
                    }
                    if (data.hasOwnProperty("post_code")) {
                        app.postCode = data.post_code;
                    }
                });
            },
            initEcontCitySelect: function () {
                let app = this;

                this.$nextTick(() => {
                    $("select#econt-city").select2({
                        allowClear: true,
                        placeholder: "Изберете град",
                        // language: "bg",
                        minimumInputLength: 2,
                        ajax: {
                            url: "/econt/cities",
                            type: "POST",
                            data: function (params) {
                                let region = null;
                                if ($("#state option:selected").val()) {
                                    region = $("#state option:selected").text();
                                }

                                var query = {
                                    q: params.term,
                                    region: region,
                                };

                                // Query parameters will be ?search=[term]&type=public
                                return query;
                            },
                            processResults: function (data) {
                                return {
                                    results: $.map(data.data, function (item) {
                                        return {
                                            text: item.text,
                                            id: item.id,
                                            post_code: item.post_code,
                                            city_name: item.city_name,
                                        };
                                    }),
                                };
                            },
                            delay: 500,
                        },
                        language: {
                            // You can find all of the options in the language files provided in the
                            // build. They all must be functions that return the string that should be
                            // displayed.
                            inputTooShort: function () {
                                return "Моля въведете 2 или повече символа";
                            },
                        },
                    });
                });

                $("select#econt-city").on("select2:select", function (e) {
                    let data = e.params.data;

                    app.city = data.id;
                    app.place = data.city_name;
                    if (data.hasOwnProperty("region")) {
                        app.region = data.region;
                    }
                    if (data.hasOwnProperty("post_code")) {
                        app.postCode = data.post_code;
                    }
                });
            },
            initSpeedyCitySelect: function () {
                let app = this;

                this.$nextTick(() => {
                    $("select#speedy-city").select2({
                        allowClear: true,
                        placeholder: "Изберете град",
                        // language: "bg",
                        minimumInputLength: 2,
                        ajax: {
                            url: "/speedy/cities",
                            type: "POST",
                            data: function (params) {
                                let region = null;
                                if ($("#state option:selected").val()) {
                                    region = $("#state option:selected").text();
                                }

                                var query = {
                                    q: params.term,
                                    region: region,
                                };

                                // Query parameters will be ?search=[term]&type=public
                                return query;
                            },
                            processResults: function (data) {
                                return {
                                    results: $.map(data.data, function (item) {
                                        return {
                                            text: item.text,
                                            id: item.id,
                                            post_code: item.post_code,
                                        };
                                    }),
                                };
                            },
                            delay: 500,
                        },
                        language: {
                            // You can find all of the options in the language files provided in the
                            // build. They all must be functions that return the string that should be
                            // displayed.
                            inputTooShort: function () {
                                return "Моля въведете 2 или повече символа";
                            },
                        },
                    });
                });

                $("select#speedy-city").on("select2:select", function (e) {
                    let data = e.params.data;

                    app.city = data.id;
                    app.place = data.text;
                    if (data.hasOwnProperty("region")) {
                        app.region = data.region;
                    }
                    if (data.hasOwnProperty("post_code")) {
                        app.postCode = data.post_code;
                    }
                });
            },
            destroyCitySelect: function () {
                if ($("select#city").hasClass("select2-hidden-accessible")) {
                    this.city = null;

                    $("select#city").select2("destroy");
                    $("select#city").val(null).trigger("change");
                }
            },
            destroyEcontCitySelect: function () {
                if (
                    $("select#econt-city").hasClass("select2-hidden-accessible")
                ) {
                    this.city = null;

                    $("select#econt-city").val(null).trigger("change");
                    $("select#econt-city").select2("destroy");
                }
            },
            destroySpeedyCitySelect: function () {
                if (
                    $("select#speedy-city").hasClass(
                        "select2-hidden-accessible"
                    )
                ) {
                    this.city = null;

                    $("select#speedy-city").val(null).trigger("change");
                    $("select#speedy-city").select2("destroy");
                }
            },
            calculateEcontOfficeDelivery: function () {
                let app = this;
                let amount = this.getPaymentAmount();

                axios
                    .post("/econt/delivery", {
                        weight: this.weight,
                        office: this.office,
                        office_code: this.office_code,
                        delivery_method: "office",
                        amount: amount,
                    })
                    .then(function (response) {
                        if (response.data.success) {
                            app.delivery_price = parseFloat(
                                response.data.price
                            );
                            app.$set(
                                app.delivery_method_object,
                                "price",
                                parseFloat(response.data.price)
                            );
                        } else {
                            app.$toastr.Add({
                                name: "delivery_calc_fail",
                                title: response.data.message,
                                msg: "",
                                position: "toast-top-center",
                                type: "error",
                            });
                        }
                    })
                    .catch(function (err) {
                        console.log(err);
                    });
            },
            calculateSpeedyOfficeDelivery: function () {
                let app = this;
                let amount = this.getPaymentAmount();

                axios
                    .post("/speedy/delivery", {
                        weight: this.weight,
                        office: this.office,
                        amount: amount,
                        delivery_method: "office",
                    })
                    .then(function (response) {
                        if (response.data.success) {
                            app.delivery_price = parseFloat(
                                response.data.price
                            );
                            app.$set(
                                app.delivery_method_object,
                                "price",
                                parseFloat(response.data.price)
                            );
                        } else {
                            app.$toastr.Add({
                                name: "delivery_calc_fail",
                                title: response.data.message,
                                msg: "",
                                position: "toast-top-center",
                                type: "error",
                            });
                        }
                    })
                    .catch(function (err) {
                        console.log(err);
                    });
            },
            calculateEcontAddressDelivery: function () {
                let app = this;
                let amount = this.getPaymentAmount();
                axios
                    .post("/econt/delivery", {
                        weight: this.weight,
                        delivery_method: "address",
                        city: this.place,
                        post_code: this.postCode,
                        other: this.addr,
                        amount: amount,
                    })
                    .then(function (response) {
                        if (response.data.success) {
                            app.delivery_price = parseFloat(
                                response.data.price
                            );
                            app.$set(
                                app.delivery_method_object,
                                "price",
                                parseFloat(response.data.price)
                            );
                        } else {
                            app.$toastr.Add({
                                name: "delivery_calc_fail",
                                title: response.data.message,
                                msg: "",
                                position: "toast-top-center",
                                type: "error",
                            });
                        }
                    })
                    .catch(function (err) {
                        console.log(err);
                    });
            },
            calculateSpeedyAddressDelivery: function () {
                let app = this;
                let amount = this.getPaymentAmount();
                axios
                    .post("/speedy/delivery", {
                        weight: this.weight,
                        delivery_method: "address",
                        site_id: this.city,
                        post_code: this.postCode,
                        other: this.addr,
                        amount: amount,
                    })
                    .then(function (response) {
                        if (response.data.success) {
                            app.delivery_price = parseFloat(
                                response.data.price
                            );
                            app.$set(
                                app.delivery_method_object,
                                "price",
                                parseFloat(response.data.price)
                            );
                        } else {
                            app.$toastr.Add({
                                name: "delivery_calc_fail",
                                title: response.data.message,
                                msg: "",
                                position: "toast-top-center",
                                type: "error",
                            });
                        }
                    })
                    .catch(function (err) {
                        console.log(err);
                    });
            },
            submitForm: function () {
                if (!this.delivery_price) {
                    this.$toastr.Add({
                        name: "delivery_price_missing",
                        title: "Моля попълнете валиден адрес, за да се калкулира цена за доставка",
                        msg: "",
                        position: "toast-top-center",
                        type: "error",
                    });

                    return;
                }

                /*if ((this.free > 0 && total < this.free) || this.free == 0) {

            }*/

                if (
                    this.is_delivery_speedy_to_address ||
                    this.is_delivery_econt_to_address
                ) {
                    if (!this.address_filled) {
                        this.$toastr.Add({
                            name: "delivery_price_missing",
                            title: "Моля попълнете валиден адрес, за да се калкулира цена за доставка",
                            msg: "",
                            position: "toast-top-center",
                            type: "error",
                        });

                        return;
                    }
                } else {
                    if (!this.office) {
                        this.$toastr.Add({
                            name: "delivery_price_missing",
                            title: "Моля изберете офис, за да се калкулира цена за доставка",
                            msg: "",
                            position: "toast-top-center",
                            type: "error",
                        });

                        return;
                    }
                }
            },
            getPromoCode: function () {
                let app = this;

                $.ajax({
                    url: "/promocode-get",
                    type: "POST",
                    data: {
                        code: this.inputted_promo_code,
                        price: this.total,
                    },
                    success: function (response) {
                        if (response.success) {
                            app.promo_code_value = response.discount;
                            app.promo_code_message = null;
                            app.promo_code_value_text =
                                "Отстъпка в размер на: " +
                                app.convertToEur(response.discount);
                        } else {
                            app.promo_code_value_text = null;
                            app.promo_code_message = response.message;
                            app.promo_code_value = 0;
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                        app.promo_code_value = 0;
                        app.promo_code_value_text = null;
                    },
                });
            },
            initPayment: function () {
                let initPayment = $("#payment-method").val();
                if (initPayment && initPayment == "tbi") {
                    this.payment = 5;
                    this.downPayment = $("#down-payment").val();
                    this.selectedMonth = $("#leasing-scheme").val();
                    this.showTbiCalculator = true;
                }
            },
        },
    });
}
if (document.getElementById("checkout-form-b2b-old")) {
    const checkout_cart = new Vue({
        el: "#checkout-form-b2b-old",
        store: store,
        data: {
            all_delivery_methods: [
                {
                    courier: 1,
                    free: 0,
                    id: 1,
                    name: "До склад Димитровград",
                    price: 10,
                    time: "1-2",
                },
                {
                    courier: 2,
                    free: 0,
                    id: 2,
                    name: "С куриер на фирма ПАОЛО",
                    price: 50,
                    time: "1-2",
                },
                {
                    courier: 2,
                    free: 0,
                    id: 2,
                    name: "С куриерска фирма",
                    price: 100,
                    time: "1-2",
                },
                {
                    courier: 4,
                    free: 0,
                    id: 4,
                    name: "До склад София",
                    price: 200,
                    time: "1-2",
                },
            ],
            delivery_methods: [
                {
                    courier: 1,
                    free: 0,
                    id: 1,
                    name: "До склад Димитровград",
                    price: 10,
                    time: "1-2",
                },
                {
                    courier: 2,
                    free: 0,
                    id: 2,
                    name: "С куриер на фирма ПАОЛО",
                    price: 50,
                    time: "1-2",
                },
                {
                    courier: 3,
                    free: 0,
                    id: 3,
                    name: "С куриерска фирма",
                    price: 100,
                    time: "1-2",
                },
            ],
            selected_delivery_method: null,
            invoice: null,
            wantInvoice: false,
            postCode: "",
            postCode2: "",
            addr: "",
            addr2: "",
            place: "",
            place2: "",
            area: "",
            eik: "",
            comp: "",
            free: 0,
            office: null,
            office_code: null,
            city: null,
            delivery_price: null,
            delivery_method_object: null,
            region: null,
        },
        computed: {
            total: function () {
                return this.$store.state.total;
            },
            tax: function () {
                return this.$store.state.tax;
            },
            // weight: function() {
            //     return this.$store.state.weight
            // },
            selected_delivery_method_object: function () {
                if (this.selected_delivery_method) {
                    return _.find(this.all_delivery_methods, [
                        "id",
                        this.selected_delivery_method,
                    ]);
                }

                return {};
            },
            final_price: function () {
                let total = parseFloat(this.total);
                
                // Add delivery price if it exists and order doesn't qualify for free delivery
                if (this.delivery_price) {
                    // Check if order qualifies for free delivery based on threshold
                    const qualifiesForFreeDelivery = this.free > 0 && total >= this.free;
                    
                    // Add delivery price only if it doesn't qualify for free delivery
                    if (!qualifiesForFreeDelivery) {
                        total += parseFloat(this.delivery_price);
                    }
                }

                return total;
            },
        },
        watch: {
            // weight: function(newv, oldv) {
            //     this.getDeliveryMethods()
            // },
            office: function (newv, oldv) {
                if (this.is_delivery_econt_to_office) {
                    this.calculateEcontOfficeDelivery();
                } else if (this.is_delivery_speedy_to_office) {
                    this.calculateSpeedyOfficeDelivery();
                }
            },
            selected_delivery_method: function (newv, oldv) {
                this.delivery_price = null;

                if (this.address_filled) {
                    if (this.is_delivery_econt_to_address) {
                        this.calculateEcontAddressDelivery();
                    } else if (this.is_delivery_speedy_to_address) {
                        this.calculateSpeedyAddressDelivery();
                    }
                }
            },
            selected_delivery_method_object: function (newv, oldv) {
                this.delivery_method_object = newv;
                this.office = null;
                this.city = null;

                this.$nextTick(() => {
                    // this.initOfficeSelect(this.city)
                    // this.initCitySelect()
                });
            },
            address_string: _.debounce(function () {
                if (this.address_filled) {
                    if (this.is_delivery_econt_to_address) {
                        this.calculateEcontAddressDelivery();
                    } else if (this.is_delivery_speedy_to_address) {
                        this.calculateSpeedyAddressDelivery();
                    }
                }
            }, 500),
            /*selected_delivery_method_object: function(newv, oldv) {
            this.loadOffices(newv.courier)
        }*/
        },
        created: function () {
            // this.getAllDeliveryMethods()
            // this.setFreeDelivery()
        },
        methods: {
            // setFreeDelivery: function() {
            //     this.free = document.getElementById('free_delivery').value
            // },
            // getAllDeliveryMethods: function() {
            //     axios.get('/deliveries')
            //         .then(res => {
            //             this.all_delivery_methods = res.data
            //         })
            //         .catch(err => {
            //             console.log(err)
            //         })
            // },
            // getDeliveryMethods: function() {
            //     axios.post('/porachvane/deliveries', {
            //         weight: this.weight
            //     })
            //         .then(res => {
            //             this.delivery_methods = res.data
            //         })
            //         .catch(err => {
            //             console.log(err)
            //         })
            // },
        },
    });
}

if (document.getElementById("checkout-form-b2b")) {
    const checkout_b2b = new Vue({
        el: "#checkout-form-b2b",
        store: store,
        data: {
            delivery_methods: [
                {
                    id: 2,
                    requires_address: false,
                    name: "До склад Димитровград",
                    min_price: 25.56,
                },
                {
                    id: 3,
                    requires_address: false,
                    name: "До склад София",
                    min_price: 25.56,
                },
                {
                    id: 5,
                    requires_address: false,
                    name: "До склад Пловдив",
                    min_price: 25.56,
                },
                {
                    id: 1,
                    requires_address: true,
                    name: "С транспорт на фирма ПАОЛО",
                    min_price: 102.26,
                },
                {
                    id: 4,
                    requires_address: true,
                    name: "С Еконт/Спиди",
                    min_price: 40.90,
                },
            ],
            selected_delivery_method: null,
            city: null,
            addr: null,
            post_code: null,
            want_invoice: false,
            company: null,
            eik: null,
            billing_state: null,
            billing_city: null,
            billing_address: null,
            billing_post_code: null,
            shipping_state: null,
            shipping_city: null,
            shipping_address: null,
            shipping_post_code: null,
            shipping_details: null,
            invoice_details: null,
            eur_rate: 1, // Post-EUR: no conversion
        },
        computed: {
            total: function () {
                return this.$store.state.total;
            },
            original_total: function () {
                return this.$store.state.original_total;
            },
            original_total_eur: function () {
                // Post-EUR: no conversion needed
                return parseFloat(this.original_total).toFixed(2);
            },
            save_total: function () {
                return parseFloat(this.original_total - this.total).toFixed(2);
            },
            save_total_eur: function () {
                // Post-EUR: no conversion needed
                return parseFloat(this.save_total).toFixed(2);
            },
            tax: function () {
                return this.$store.state.tax;
            },
            tax_eur: function () {
                // Post-EUR: no conversion needed
                return parseFloat(this.tax).toFixed(2);
            },
            final_price: function () {
                return parseFloat(this.total);
            },
            final_price_eur: function () {
                // Post-EUR: no conversion needed
                return parseFloat(this.final_price).toFixed(2);
            },
            final_price_dual: function () {
                // Dual display: EUR / BGN
                const eur = parseFloat(this.final_price || 0);
                const bgn = (eur * 1.95583).toFixed(2);
                return eur.toFixed(2) + ' € / ' + bgn + ' лв.';
            },
            selected_delivery_method_object: function () {
                if (this.selected_delivery_method) {
                    return _.find(this.delivery_methods, [
                        "id",
                        this.selected_delivery_method,
                    ]);
                }

                return {};
            },
        },

        methods: {
            convertToEur: function (price) {
                // Dual display: EUR / BGN
                const eurPrice = parseFloat(price);
                const bgnPrice = eurPrice * 1.95583;
                return eurPrice.toFixed(2) + " € / " + bgnPrice.toFixed(2) + " лв.";
            },
        },
    });
}
