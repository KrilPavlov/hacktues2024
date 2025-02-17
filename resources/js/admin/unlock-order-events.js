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

function checkLockedOrderStatus() {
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

window.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
        lockOrder();
    }
});

//console.log('order unlocked');
