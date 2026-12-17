
console.log("JavaScript API berhasil dimuat!");
async function loadBarang() {
    const container = document.getElementById('daftar-barang');

    container.textContent = 'Memuat data barang...';

    try {
        const response = await fetch(container.dataset.apiUrl);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();

        result.data.forEach((barang) => {
            const item = document.createElement('article');
            const nama = document.createElement('h3');
            const kategori = document.createElement('p');
            const harga = document.createElement('p');
            const stok = document.createElement('p');

            nama.textContent = barang.nama;
            kategori.textContent = 'Kategori: ' + barang.kategori;
            harga.textContent = 'Harga jual: Rp ' + barang.harga_jual;
            stok.textContent = 'Stok: ' + barang.stok;

            item.append(nama, kategori, harga, stok);
            container.appendChild(item);
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada data barang.';
        }

    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', loadBarang);


const formBarang = document.getElementById('form-barang');

if (formBarang) {
    formBarang.addEventListener('submit', async (event) => {
        event.preventDefault();

        const apiUrl = formBarang.dataset.apiUrl;
        const pesan = document.getElementById('pesan-api');

        const payload = {
            nama: document.getElementById('nama').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            harga_beli: document.getElementById('harga_beli').value,
            harga_jual: document.getElementById('harga_jual').value,
            stok: document.getElementById('stok').value
        };

        pesan.textContent = 'Mengirim data...';

        try {
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menyimpan data');
            }

            pesan.textContent = result.message;

            formBarang.reset();

            await loadBarang();

        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
            console.error(error);
        }
    });
}
