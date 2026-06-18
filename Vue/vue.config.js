const { defineConfig } = require('@vue/cli-service');

//Development

module.exports = defineConfig({
  transpileDependencies: [],
  lintOnSave: false,
  devServer: {
    host: '0.0.0.0',
    proxy: {
      '/': {
        target: 'http://localhost', //'http://localhost'
        ws: false,
      }
    },
    port: 80
  }
})
