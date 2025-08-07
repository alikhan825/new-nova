let mix = require('laravel-mix')

mix
  .setPublicPath('dist')
  .js('resources/js/card.js', 'js')
  .vue({ version: 2 })
  .css('resources/css/card.css', 'css')
  .version()
