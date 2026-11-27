const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'public/js')
   .sass('resources/scss/app.scss', 'public/css', {
       sassOptions: { quietDeps: true }
   })
   .copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts')
   .options({ processCssUrls: false });