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
mix.sass('resources/assets/css/components/header.sass', 'public/css')
mix.sass('resources/assets/css/layouts/pages/category.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/product.scss', 'public/css')
mix.sass('resources/assets/css/layouts/pages/headline.scss', 'public/css')
mix.sass('resources/assets/css/components/footer.scss', 'public/css')



mix.js('resources/assets/js/globals.js', 'public/js')
mix.js('resources/assets/js/category.js', 'public/js')

mix.js('resources/js/app.js', 'public/js')
    .vue();

mix.postCss('resources/css/app.css', 'public/css', [

]);

