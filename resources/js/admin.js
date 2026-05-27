const csrfToken =
document.querySelector('meta[name="csrf-token"]').content;

const menuList =
document.getElementById('menuList');

const totalMenu =
document.getElementById('totalMenu');

document.getElementById('addMenuBtn')
.addEventListener('click', async () => {

    const name =
    document.getElementById('menuName').value;

    const price =
    document.getElementById('menuPrice').value;

    if(name === '' || price === ''){
        alert('Isi semua field!');
        return;
    }

    const response = await fetch('/add-menu', {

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

    menuList.innerHTML += `

        <div class="bg-white rounded-3xl shadow-lg p-6">

            <h2 class="text-2xl font-black text-gray-800">
                ${data.name}
            </h2>

            <p class="mt-3 text-orange-500 font-bold text-xl">
                Rp ${parseInt(data.price).toLocaleString('id-ID')}
            </p>

        </div>

    `;

    totalMenu.innerText =
    parseInt(totalMenu.innerText) + 1;

    document.getElementById('menuName').value = '';
    document.getElementById('menuPrice').value = '';

});