<template>
    <div>
        <div class="accordion" :id="'kt_accordion_'+type">
        <draggable
            class="list-group"
            tag="ul"
            v-model="categories"
            v-bind="dragOptions"
            @start="drag = true"
            @end="onEnd"
        >

            <transition-group type="transition" :name="!drag ? 'flip-list' : null">

                    <div
                         class="list-group-item accordion-item"
                         v-for="(category, index) in categories"
                         :key="category.category_id"
                    >
                        <h2 class="accordion-header" :id="'kt_accordion_'+type+'_header_'+category.category_id">
                            <button :class="['accordion-button', 'fs-4', 'fw-bold', {collapsed: index > 0}]" type="button" data-bs-toggle="collapse" :data-bs-target="'#kt_accordion_'+type+'_body_'+category.category_id" aria-expanded="true" :aria-controls="'kt_accordion_'+type+'_body_'+category.category_id">
                                {{ category.category_name }}
                            </button>
                        </h2>
                        <div :id="'kt_accordion_'+type+'_body_'+category.category_id" :class="['accordion-collapse', 'collapse', {show: index == 0}]" :aria-labelledby="'kt_accordion_'+type+'_header_'+category.category_id" :data-bs-parent="'#kt_accordion_'+type">
                            <div class="accordion-body">
                                <subcategories-order :parent-category="category.category_id"></subcategories-order>
                            </div>
                        </div>
                    </div>
            </transition-group>
        </draggable>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import draggable from "vuedraggable";
import SubcategoriesOrder from "./SubcategoriesOrder.vue";

export default {
    props: {
        type: {
            type: Number,
            required: true,
        },
    },
    components: {
        draggable,
        SubcategoriesOrder
    },
    data() {
        return {
            categories: [],
            options: {
                handle: ".handle",
            },
            drag: false
        };
    },
    computed: {
        dragOptions() {
            return {
                animation: 200,
                group: "description",
                disabled: false,
                ghostClass: "ghost"
            };
        }
    },
    created() {
        this.fetchCategories();
    },
    methods: {
        fetchCategories() {
            axios
                .get("/admin/get-categories/" + this.type)
                .then((response) => {
                    if (response.data.success) {
                        this.categories = response.data.data;
                    }
                })
                .catch((error) => {
                    console.error("Error fetching categories:", error);
                });
        },
        onEnd(event) {
            this.drag = false
            this.saveOrder();
        },
        saveOrder() {
            // Implement logic to save the order of categories
            axios.put("/admin/save-categories-order", {
                categories: this.categories
            })
                .then((response) => {
                    if (response.data.success) {
                        this.$toastr.Add({
                            name: "success",
                            msg: '<strong>'+response.data.message+'</strong>',
                            type: "success",
                            style: { fontSize: "14px" }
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
