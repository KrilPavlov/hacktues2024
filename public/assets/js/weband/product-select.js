/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./resources/js/admin/product-select.js ***!
  \**********************************************/
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});
$(document).ready(function () {
  $('#products').select2({
    ajax: {
      type: "POST",
      delay: 250,
      processResults: function processResults(response) {
        return {
          results: response.data
        };
      }
    }
  });
});
/******/ })()
;