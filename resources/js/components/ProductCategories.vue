<template>
    <div>
        <div class="accordion" :id="'kt_accordion_' + type">
            <draggable
                class="list-group"
                tag="ul"
                v-model="products"
                v-bind="dragOptions"
                @start="drag = true"
                @end="onEnd"
            >
                <transition-group
                    type="transition"
                    :name="!drag ? 'flip-list' : null"
                >
                    <li
                        class="list-group-item"
                        v-for="(product, index) in products"
                        :key="product.product_id"
                    >
                        {{ product.product_name }} (ID:
                        {{ product.product_id }})
                    </li>
                </transition-group>
            </draggable>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import draggable from "vuedraggable";

export default {
    props: {
        type: {
            type: Number,
            required: true,
        },
    },
    components: {
        draggable,
    },
    data() {
        return {
            products: [],
            options: {
                handle: ".handle",
            },
            drag: false,
        };
    },
    computed: {
        dragOptions() {
            return {
                animation: 200,
                group: "description",
                disabled: false,
                ghostClass: "ghost",
            };
        },
    },
    created() {
        this.fetchCategories();
    },
    methods: {
        fetchCategories() {
            axios
                .get("admin/get-categories-products/" + this.type)
                .then((response) => {
                    if (response.data.success) {
                        this.products = response.data.data;
                    }
                })
                .catch((error) => {
                    console.error("Error fetching products:", error);
                });
        },
        onEnd(event) {
            this.drag = false;
            this.saveOrder();
        },
        saveOrder() {
            console.log('OK')
            axios.put("admin/save-products-order", {
                    products: this.products,
                })
                .then((response) => {
                    if (response.data.success) {
                        this.$toastr.Add({
                            name: "success",
                            msg:
                                "<strong>" +
                                response.data.message +
                                "</strong>",
                            type: "success",
                            style: { fontSize: "14px" },
                        });
                    }
                })
                .catch((error) => {
                    console.error("Error saving categories:", error);
                });
        },
    },
};
</script>

<style scoped>
.category-item {
    padding: 8px;
    margin: 4px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #f9f9f9;
}
.button {
    margin-top: 35px;
}

.flip-list-move {
    transition: transform 0.5s;
}

.no-move {
    transition: transform 0s;
}

.ghost {
    opacity: 0.5;
    background: #c8ebfb;
}

.list-group {
    min-height: 20px;
}

.list-group-item {
    cursor: move;
}

.list-group-item i {
    cursor: pointer;
}
</style>
