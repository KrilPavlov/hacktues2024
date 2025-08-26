const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */
mix.sass('resources/assets/css/maxauto.sass', 'public/css')
mix.sass('resources/assets/css/quantity-discount.scss', 'public/css')
mix.sass('resources/assets/css/components/header.sass', 'public/css')
mix.sass('resources/assets/css/layouts/pages/category.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/product.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/brands.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/infoPages.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/manufacturers.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/blog.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/success.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/about.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/profile.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/styleb2b.sass', 'public/css')
mix.sass('resources/assets/css/layouts/pages/contacts.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/login.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/headline.scss', 'public/css')
mix.sass('resources/assets/css/components/footer.scss', 'public/css')


mix.js('resources/assets/js/globals.js', 'public/js')
    .js('resources/assets/js/jquery.flurry.js', 'public/js')
    .js('resources/assets/js/sliders.js', 'public/js')
    .js('resources/assets/js/old-js/functions.js', 'public/js')
    .js('resources/js/category.js', 'public/js')
    .js('resources/js/tbi-calculator.js', 'public/js')
    .js('resources/js/checkout-b2b.js', 'public/js')
    .js("resources/js/admin/products-datatable.js", "public/assets/js/weband/datatables")
    .js('resources/js/admin/banners-datatable.js', 'public/assets/js/weband/datatables')
    .js('resources/js/admin/sliders-datatable.js', 'public/assets/js/weband/datatables')
    .js('resources/js/admin/product-sliders-datatable.js', 'public/assets/js/weband/datatables')
    .js('resources/js/admin/product-select.js', 'public/assets/js/weband/')
    .js('resources/js/admin/unlock-order-events-edit-page.js', 'public/assets/js/weband/')
    .js('resources/js/admin/unlock-order-events-show-page.js', 'public/assets/js/weband/')
    .js('resources/js/admin/product-slider.js', 'public/assets/js/weband/')
    .js('resources/js/admin/products/compatability.js', 'public/assets/js/weband/')
    .js('resources/js/admin/black-friday-sort-categories.js', 'public/assets/js/weband/')
    .js('resources/js/admin/statuses.js', 'public/assets/js/weband/')

mix.js('resources/js/vue.js', 'public/js')

mix.js('resources/js/app.js', 'public/js')
    .vue();

mix.postCss('resources/css/app.css', 'public/css', [

]);

if (mix.inProduction()) {
    mix.version();
}
