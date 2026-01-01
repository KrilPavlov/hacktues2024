/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!*************************************************************!*\
  !*** ./resources/js/admin/unlock-order-events-edit-page.js ***!
  \*************************************************************/
var orderDetails = document.getElementById('order_number');
var orderNumber = orderDetails.getAttribute('data-order-number');
function unlockOrder() {
  fetch("/api/admin/orders/".concat(orderNumber, "/unlock"), {
    method: 'POST',
    keepalive: true,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  }).then(function (response) {
    return response.json();
  })["catch"](function (error) {
    return console.error('Error:', error);
  });
}
function lockOrder() {
  fetch("/api/admin/orders/".concat(orderNumber, "/lock"), {
    method: 'POST',
    keepalive: true,
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
  }).then(function (response) {
    return response.json();
  })["catch"](function (error) {
    return console.error('Error:', error);
  });
}
function checkLockedOrderStatus() {
  fetch("/api/admin/orders/".concat(orderNumber, "/check-locked-status"), {
    method: 'GET'
  }).then(function (response) {
    return response.json();
  }).then(function (data) {
    if (data.orderIsLocked && !data.lockedByAuth) {
      window.location.href = "/admin/orders/".concat(orderNumber);
    }
  })["catch"](function (error) {
    return console.error('Error:', error);
  });
}
setInterval(checkLockedOrderStatus, 1000);

//Handle leaving page with a href event -- work
document.addEventListener('click', function (event) {
  var anchor = event.target.closest('.aside-menu a, .logo a');
  if (anchor) {
    unlockOrder();
  }
});
window.addEventListener('beforeunload', function () {
  unlockOrder();
});
function checkVisibility() {
  if (document.visibilityState === 'visible') {
    lockOrder();
  }
}
setInterval(checkVisibility, 15000);
function initializePage() {
  checkLockedOrderStatus();
  checkVisibility();
}
document.addEventListener('DOMContentLoaded', initializePage);
/******/ })()
;