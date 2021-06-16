<template>
    <div class="search-input">
        <input type="text" placeholder="Потърси (п.р Черни стелки)" v-model="query">
        <i class="search"></i>
        <div v-if="query" class="autocomplete">
            <div v-for="item in items" class="autocomplete-item">
                <div class="image-container">
                    <img src="images/sm-img.jpg" :alt="item.name">
                </div>
                <div class="details">
                    <a :href="item.url">{{ item.name }}</a>
                    <div>
                        <div>
                            <p>Категория:</p>
                            <span>Стелки</span>
                        </div>
                        <div>
                            <p>Продуктов №:</p>
                            <span>75006</span>
                        </div>
                    </div>
                </div>
                <div class="price-container">
                    <span v-html="item.price + ' лв.'"></span>
                    <a href="#"></a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
// TODO optimizations
    export default {
        data: function() {
            return {
                query: null,
                items: []
            }
        },
        watch: {
            query: function(newv, oldv) {
                this.searchItems(newv)
            } 
        },
        methods: {
            searchItems: function(query) {
                axios.get('/data/items/'+query)
                .then(res => {с
                    this.items = res.data.data
                })
                .catch(err => {
                    console.log(err)
                })
            }
        }
    }
</script>
 