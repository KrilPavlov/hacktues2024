<template>
    <div class="search-input d-none d-md-block">
        <input type="text" placeholder="Потърси (п.р Черни стелки)" v-model="query">
        <div v-if="query" class="autocomplete">
            <div class="autocomplete-item">
                <div class="image-container">
                    <img src="{{ asset('images/sm-img.jpg') }}" alt="">
                </div>
                <div class="details">
                    <a href="#">Гумена стелка за багажник Frogum - BMW e61 - (2004-2010)</a>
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
                    <span>29.99 лв.</span>
                    <a href="#"></a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data: function() {
            return {
                query: null,
                items: []
            }
        },
        watch: {

        },
        methods: {
            searchItems: function() {
                axios.get('/data/')
            }
        }
    }
</script>
