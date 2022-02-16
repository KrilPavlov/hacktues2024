<template>
    <div class="container">
        <h2>Потърсете всички налични <br> Части за вашата кола</h2>
        <div class="form-container">
            <form action="" method="GET">
                <div class="row row-col-padding">
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="select-container">
                            <select id="brand" name="brand" v-model="selectedBrand">
                                <option value="" selected disabled hidden></option>
                                <option v-for="brand in brands" :value="brand.url">{{ brand.name }}</option>
                            </select>
                            <label for="brand">Марка</label>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="select-container disabled">
                            <select id="model" name="model" v-model="selectedModel">
                                <option value="" selected disabled hidden></option>
                                <option v-for="model in models" :value="model.url">{{ model.name }}</option>
                            </select>
                            <label for="model">Модел</label>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="select-container disabled">
                            <select id="year" name="year" v-model="selectedYear">
                                <option value="" selected disabled hidden></option>
                                <option v-for="year in years" :value="year.url">{{ year.year }}</option>
                            </select>
                            <label for="year">Година</label>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <button type="submit" class="primary-btn" @click.prevent="submit">Търси</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
export default {
    name: "SearchByCar",
    data: function() {
        return {
            selectedBrand: null,
            brands: [],
            selectedModel: null,
            models: [],
            selectedYear: null,
            years: []
        }
    },
    watch: {
        selectedBrand: function(newv, oldv) {
            this.getModels(newv)
        },
        selectedModel: function(newv, oldv) {
            this.getYears(newv)
        }
    },
    created: function() {
        this.getBrands()
    },
    methods: {
        getBrands: function() {
            axios.get('/data/brands')
                .then(res => {
                    console.log(res.data)
                    this.brands = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        getModels: function(brand) {
            axios.get('/data/brands/'+brand+'/models')
                .then(res => {
                    this.models = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        getYears: function(model) {
            axios.get('/data/models/'+model+'/years')
                .then(res => {
                    this.years = res.data
                })
                .catch(err => {
                    console.log(err)
                })
        },
        submit: function() {
            let url = ''

            if (this.selectedBrand) {
                url += this.selectedBrand
            }

            if (this.selectedModel) {
                url += '/'+this.selectedModel
            }

            if (this.selectedYear) {
                url += '/'+this.selectedYear
            }

            window.location.href = '/savmestimost/'+url
        }
    }
}
</script>

<style scoped>

</style>
