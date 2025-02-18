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
        .catch(error => console.error('Error:', error));
}

function checkLockedOrderStatus() {
    fetch(`/api/admin/orders/${orderNumber}/check-locked-status`, {
        method: 'GET',
    })
        .then(response => response.json())
        .then(data => {
            console.log(data)
            if (data.orderIsLocked && !data.lockedByAuth) {
                document.getElementById('lock-order-notification').style.display = 'block';
                const holderName = data.lockedBy;
                document.querySelector('#lock-order-notification h4').textContent =
                    `Към момента поръчката се редактира от ${holderName}`;

                document.querySelectorAll('.locked-status').forEach(element => {
                    element.classList.add('disabled');

                    if (element.tagName === 'SELECT') {
                        element.setAttribute('disabled', true);
                    }
                });
            } else {
                document.getElementById('lock-order-notification').style.display = 'none';

                document.querySelectorAll('.locked-status').forEach(element => {
                    element.classList.remove('disabled');
                    if (element.tagName === 'SELECT') {
                        element.removeAttribute('disabled');
                    }
                });
            }
        })
        .catch(error => console.error('Error:', error));
}

setInterval(checkLockedOrderStatus, 1000);

//Handle leaving page with a href event -- work
document.addEventListener('click', (event) => {
    const anchor = event.target.closest('.aside-menu a, .logo a');
    if (anchor) {
        unlockOrder();
    }
});

window.addEventListener('beforeunload', () => {
    unlockOrder();
});

window.addEventListener('unload', () => {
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
