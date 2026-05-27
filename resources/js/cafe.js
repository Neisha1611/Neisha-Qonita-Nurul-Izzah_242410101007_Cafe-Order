const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const cartList = document.getElementById('cartList');
const totalText = document.getElementById('totalText');
const checkoutBtn = document.getElementById('checkoutBtn');

let cart = [];
let total = 0;

document.querySelectorAll('.addBtn').forEach(button => {

    button.addEventListener('click', async () => {

        const name = button.dataset.name;
        const price = button.dataset.price;

        const response = await fetch('/add-cart', {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({
                name: name,
                price: price
            })
        });

        const data = await response.json();

        cart.push(data);

        renderCart();

    });

});

function renderCart(){

    cartList.innerHTML = '';
    total = 0;

    cart.forEach((item, index) => {

        total += parseInt(item.price);

        cartList.innerHTML += `
            <div class="bg-gray-100 rounded-2xl p-4 flex justify-between items-center">

                <div>
                    <h3 class="font-black text-lg">
                        ${item.name}
                    </h3>

                    <p class="text-orange-500 font-bold mt-2">
                        Rp ${parseInt(item.price).toLocaleString('id-ID')}
                    </p>
                </div>

                <button
                    onclick="removeItem(${index})"
                    class="text-red-500 font-semibold"
                >
                    Hapus
                </button>

            </div>
        `;

    });

    if(cart.length === 0){

        cartList.innerHTML = `
            <p class="text-gray-400">
                Belum ada pesanan
            </p>
        `;

    }

    totalText.innerText =
    'Rp ' + total.toLocaleString('id-ID');

}

function removeItem(index){

    cart.splice(index, 1);

    renderCart();

}

checkoutBtn.addEventListener('click', async () => {

    if(cart.length === 0){
        alert('Cart masih kosong!');
        return;
    }

    const response = await fetch('/checkout', {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },

        body: JSON.stringify({
            items: cart
        })

    });

    const data = await response.json();

    alert(data.message);

    cart = [];

    renderCart();

});