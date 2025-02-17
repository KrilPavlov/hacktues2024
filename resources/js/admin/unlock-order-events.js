const orderDetails = document.getElementById('order_number');
const orderNumber = orderDetails.getAttribute('data-order-number');

function unlockOrder() {
    fetch(`/api/admin/orders/${orderNumber}/unlock`, {
        method: 'POST',
        keepalive: true,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Error:', error));
}

function lockOrder() {
    fetch(`/api/admin/orders/${orderNumber}/lock`, {
        method: 'POST',
        keepalive: true,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Error:', error));
}

//Handle leaving page with a href event -- work
document.addEventListener('click', (event) => {
    const anchor = event.target.closest('.aside-menu a, .logo a');
    if (anchor) {
        unlockOrder();
    }
});

//Handle change tabs
let orderTimeout;
window.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
        orderTimeout = setTimeout(unlockOrder, 300000); // 300000 milliseconds = 5 minutes
    } else if (document.visibilityState === 'visible') {
        clearTimeout(orderTimeout);
        lockOrder();
    }
});

//Handle close tab event and prevent unlocking when reload the page
// let isReload = false;
// window.addEventListener('beforeunload', (event) => {
//     if (performance.getEntriesByType('navigation')[0].type === 'reload' || 'navigate') {
//         isReload = true;
//         return;
//     }
//     unlockOrder();
// });








//console.log('order unlocked');
