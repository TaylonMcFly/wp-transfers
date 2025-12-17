// purge-elementor-css.js
const purgecss = require('@fullhuman/postcss-purgecss');
const glob = require('glob-all');

module.exports = {
  plugins: [
    purgecss({
      content: [
        './**/*.php',
        './**/*.js',
        './**/*.html'
      ],
      safelist: [
        /^elementor/,
        /^swiper/,
        /^booking/,
        'header',
        'footer',
        'main',
        'container'
      ],
      defaultExtractor: content => content.match(/[\w-/:]+(?<!:)/g) || []
    })
  ]
};