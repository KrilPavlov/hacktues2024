<template>
    <div>
        <div class="row">
            <div class="col-md-4">
                <draggable class="list-group" @end="onEnd">
                    <li class="list-group-item" v-for="category in categories" :key="category.category_id" >
                        {{ category.category_name }} (ID:
                        {{ category.category_id }})
                    </li>
                </draggable>
            </div>
        </div>

        <!-- <div v-for="(categoryGroup, type) in sortedCategories" :key="type">
            <draggable v-model="categoryGroup.categories" @end="onEnd">
                <div
                    v-for="category in categoryGroup.categories"
                    :key="category.category_id"
                    class="category-item"
                >
                    {{ category.category_name }}
                </div>
            </draggable>
        </div> -->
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
            categories: [],
            options: {
                handle: ".handle",
            },
        };
    },
    computed: {
        sortedCategories() {
            let sorted = {};
            Object.keys(this.categories)
                .sort()
                .forEach((key) => {
                    sorted[key] = this.categories[key];
                });
            return sorted;
        },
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
            console.log("Dragged item", event.item);
            console.log("New order", this.sortedCategories);
            this.saveOrder();
        },
        saveOrder() {
            // Implement logic to save the order of categories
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
</style>
