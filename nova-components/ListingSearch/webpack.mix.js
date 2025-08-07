const mix = require('laravel-mix');

mix.js('src/js/tool.js', 'dist/js')
   .sass('src/sass/tool.scss', 'dist/css')
   .webpackConfig({
       externals: {
           vue: 'Vue',
       },
       output: {
           uniqueName: 'd4a/listing-search',
       },
   }); 