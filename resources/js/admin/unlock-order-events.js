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

let initialUrl = window.location.href;

document.addEventListener('click', (event) => {
    // Check if clicking on an anchor tag
    const anchor = event.target.closest('a');
    if (anchor) {
        const newUrl = anchor.href;
        // Only trigger if it's a different URL and same origin
        if (newUrl !== initialUrl && anchor.origin === window.location.origin) {
            unlockOrder();
            initialUrl = newUrl;
        }
    }
});

//console.log('order unlocked');
