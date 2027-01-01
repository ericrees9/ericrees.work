const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');

// One entry: src/js/theme.js imports the SCSS. Out come build/theme.js and
// build/theme.css, which PHP prints inline (app/Front/Assets.php).
module.exports = {
  entry: { theme: './src/js/theme.js' },
  output: { path: path.resolve(__dirname, 'build'), filename: '[name].js', clean: true },
  target: ['web', 'es2020'],
  devtool: false,
  module: {
    rules: [
      {
        test: /\.scss$/,
        use: [MiniCssExtractPlugin.loader, { loader: 'css-loader', options: { url: false } }, 'sass-loader'],
      },
    ],
  },
  optimization: {
    minimizer: [
      '...', // Terser, for the JavaScript.
      // cssnano's calc step can't parse the tan(atan2()) in _masthead.scss.
      new CssMinimizerPlugin({ minimizerOptions: { preset: ['default', { calc: false }] } }),
    ],
  },
  plugins: [new MiniCssExtractPlugin({ filename: '[name].css' })],
};
