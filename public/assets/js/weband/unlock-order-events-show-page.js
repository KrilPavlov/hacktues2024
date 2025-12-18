/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!*************************************************************!*\
  !*** ./resources/js/admin/unlock-order-events-show-page.js ***!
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
      document.getElementById('lock-order-notification').style.display = 'block';
      var holderName = data.lockedBy;
      document.querySelector('#lock-order-notification h4').textContent = "\u041A\u044A\u043C \u043C\u043E\u043C\u0435\u043D\u0442\u0430 \u043F\u043E\u0440\u044A\u0447\u043A\u0430\u0442\u0430 \u0441\u0435 \u0440\u0435\u0434\u0430\u043A\u0442\u0438\u0440\u0430 \u043E\u0442 ".concat(holderName);
      document.querySelectorAll('.locked-status').forEach(function (element) {
        element.classList.add('disabled');
        if (element.tagName === 'SELECT') {
          element.setAttribute('disabled', true);
        }
      });
    } else {
      document.getElementById('lock-order-notification').style.display = 'none';
      document.querySelectorAll('.locked-status').forEach(function (element) {
        element.classList.remove('disabled');
        if (element.tagName === 'SELECT') {
          element.removeAttribute('disabled');
        }
      });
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