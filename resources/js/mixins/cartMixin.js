export default {
    computed: {
        products: function () {
            return this.$store.state.products;
        },
        total: function () {
            return this.$store.state.total;
        },
        original_total: function () {
            return this.$store.state.original_total;
        },
        productsCount: function () {
            return this.$store.state.productsCount;
        },
        free: function () {
            return this.$store.state.free;
        },
        quantityDiscount: function () {
            return this.$store.state.quantityDiscount;
        },
    },
    /*watch: {
        products: function(newv, oldv) {
            this.$emit('products', newv)
        },
        total: function(newv, oldv) {
            this.$emit('total', newv)
        },
        productsCount: function(newv, oldv) {
            this.$emit('productsCount', newv)
        }
    },*/
    created: function () {
        this.getCart();
    },
    methods: {
        getCart: function () {
            axios
                .get("/cart")
                .then((res) => {
                    this.updateStore(res);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        remove: function (row_id) {
            axios
                .delete("/cart/remove", {
                    data: {
                        row_id: row_id,
                    },
                })
                .then((res) => {
                    this.updateStore(res);
                })
                .catch((err) => {
                    console.log(err);
                    // Refresh cart if item doesn't exist
                    this.getCart();
                });
        },
        removeOne: function (row_id) {
            axios
                .put("/cart/remove-quantity", {
                    row_id: row_id,
                })
                .then((res) => {
                    this.updateStore(res);
                })
                .catch((err) => {
                    console.log(err);
                    // Refresh cart if item doesn't exist
                    this.getCart();
                });
        },
        addOne: async function (row_id) {
            try {
                const res = await axios.put("/cart/add-quantity", {
                    row_id: row_id,
                });
                if (res.data.success) {
                    this.updateStore(res);
                    return true;
                }
                return false;
            } catch (err) {
                console.log(err);
                // Refresh cart if item doesn't exist
                this.getCart();
                return false;
            }
        },
        changeQuantity: async function (row_id, quantity) {
            try {
                const res = await axios.put("/cart/update-quantity", {
                    row_id: row_id,
                    quantity: quantity,
                });

                if (!res.data.success) {
                    return res.data;
                }

                this.updateStore(res);
                return true;
            } catch (err) {
                console.log(err);
                // Refresh cart if item doesn't exist
                this.getCart();
                return false;
            }
        },
        updateStore: function (res) {
            this.$store.commit("products", res.data.products);
            this.$store.commit("total", res.data.total);
            this.$store.commit("total_in_eur", res.data.total_in_eur);
            this.$store.commit("original_total", res.data.original_total);
            this.$store.commit("tax", res.data.tax);
            this.$store.commit("weight", res.data.weight);
            this.$store.commit("productsCount", res.data.productsCount);
            this.$store.commit("free", res.data.free);
            this.$store.commit("quantityDiscount", res.data.quantityDiscount);
        },
    },
};
