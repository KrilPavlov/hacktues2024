/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./resources/js/admin/product-slider.js ***!
  \**********************************************/
$(document).ready(function () {
  function loadField(value) {
    if (value == 'category') {
      $('#category-wrapper').show();
    } else {
      $('#category-wrapper').hide();
    }

    if (value == 'custom') {
      $('#custom-wrapper').show();
    } else {
      $('#custom-wrapper').hide();
    }

    if (value == 'brand') {
      $('#brand-wrapper').show();
    } else {
      $('#brand-wrapper').hide();
    }
  }

  loadField($('#type').val());
  $('#type').change(function (e) {
    loadField(this.value);
  });
});
/******/ })()
;