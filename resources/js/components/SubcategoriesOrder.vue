<template>
    <div>
        <draggable
            class="list-group"
            tag="ul"
            v-model="categories"
            v-bind="dragOptions"
            @start="drag = true"
            @end="onEnd"
        >
            <transition-group type="transition" :name="!drag ? 'flip-list' : null">
                <li
                    class="list-group-item"
                    v-for="element in categories"
                    :key="element.category_id"
                >
                    {{ element.category_name }} (ID: {{ element.category_id }})
                </li>
            </transition-group>
        </draggable>
    </div>
</template>

<script>
import axios from "axios";
import draggable from "vuedraggable";

export default {
    props: {
        parentCategory: {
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
                .get("/admin/get-subcategories/" + this.parentCategory)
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
