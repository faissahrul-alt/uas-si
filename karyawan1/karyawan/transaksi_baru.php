
<?php
include_once(__DIR__ . "/../config.php");

// Mengambil produk aktif yang stoknya tersedia
$query_produk = mysqli_query($conn, "
    SELECT id_produk, kode_produk, nama_produk, harga, stok
    FROM produk
    WHERE status_produk = 1
    AND stok > 0
    ORDER BY nama_produk ASC
");

$produk_list = [];

while ($produk = mysqli_fetch_assoc($query_produk)) {
    $produk_list[] = $produk;
}
?>

<style>
    .transaksi-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 12px;
        padding: 25px;
        margin-top: 20px;
    }

    .transaksi-container label {
        font-weight: 500;
    }

    .transaksi-container input,
    .transaksi-container select,
    .transaksi-container textarea {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
    }

    .tabel-produk {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .tabel-produk th,
    .tabel-produk td {
        border: 1px solid #ddd;
        padding: 10px;
    }

    .tabel-produk th {
        background: #f2f2f2;
    }

    .tabel-produk select {
        width: 100%;
        min-width: 180px;
    }

    .tabel-produk input {
        width: 100%;
    }

    .btn-tambah {
        background: #198754;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 15px;
    }

    .btn-hapus {
        background: #dc3545;
        color: white;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-simpan {
        background: #198754;
        color: white;
        padding: 11px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-kembali {
        display: inline-block;
        padding: 11px 20px;
        background: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    /* Metode pembayaran */
    .metode-pembayaran {
        margin-top: 22px;
    }

    .metode-pembayaran select {
        width: 250px;
        max-width: 100%;
        margin-top: 8px;
    }

    /* Total belanja lebih ringkas */
    .total-box {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 25px;
        margin-top: 22px;
        padding: 15px 5px;
        border-top: 1px solid #ddd;
    }

    .total-box p {
        margin: 0;
        color: #555;
        font-weight: 600;
    }

    .total-box h2 {
        margin: 0;
        color: #198754;
        font-size: 22px;
    }

    /* Tombol transaksi */
    .aksi-transaksi {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 10px;
    }

    @media (max-width: 700px) {
        .transaksi-container {
            overflow-x: auto;
            padding: 15px;
        }

        .tabel-produk {
            min-width: 700px;
        }

        .total-box {
            gap: 15px;
        }

        .aksi-transaksi {
            flex-wrap: wrap;
        }
    }
</style>

<h1>Transaksi Baru</h1>
<p>Masukkan produk yang dibeli pelanggan.</p>

<div class="transaksi-container">

    <form action="proses/penjualan_proses.php"
          method="POST"
          id="form_penjualan">

        <h3>Detail Produk</h3>

        <table class="tabel-produk">

            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="daftar_produk">
            </tbody>

        </table>

        <button type="button"
                class="btn-tambah"
                onclick="tambahProduk()">
            + Tambah Produk
        </button>

        <div class="metode-pembayaran">

            <label>Metode Pembayaran</label>
            <br>

            <select name="metode_pembayaran" required>
                <option value="">Pilih Metode Pembayaran</option>
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
                <option value="Transfer">Transfer</option>
            </select>

        </div>

        <div class="total-box">

            <p>Total Belanja</p>

            <h2 id="total_belanja">Rp 0</h2>

        </div>

        <div class="aksi-transaksi">

            <a href="index.php?page=penjualan"
               class="btn-kembali">
                Kembali
            </a>

            <button type="submit"
                    name="simpan"
                    class="btn-simpan">
                Simpan Transaksi
            </button>

        </div>

    </form>

</div>

<script>

// Data produk dari database
const produkData = <?php echo json_encode(
    $produk_list,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
); ?>;


// Format Rupiah
function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}


// Menambahkan baris produk
function tambahProduk() {

    const tbody = document.getElementById('daftar_produk');

    const row = document.createElement('tr');

    let pilihanProduk = `
        <option value="">Pilih Produk</option>
    `;

    produkData.forEach(function(produk) {

        pilihanProduk += `
            <option value="${produk.id_produk}">
                ${produk.kode_produk} - ${produk.nama_produk}
            </option>
        `;

    });

    row.innerHTML = `
        <td>
            <select name="id_produk[]" class="pilih-produk"
                    onchange="ubahProduk(this)" required>
                ${pilihanProduk}
            </select>
        </td>

        <td class="stok-produk">-</td>

        <td class="harga-produk">Rp 0</td>

        <td>
            <input type="number" name="jumlah[]" min="1"
                   value="1" class="input-jumlah"
                   onchange="hitungSubtotal(this)"
                   oninput="hitungSubtotal(this)" required>
        </td>

        <td class="subtotal-produk">Rp 0</td>

        <td>
            <button type="button" class="btn-hapus"
                    onclick="hapusProduk(this)">
                Hapus
            </button>
        </td>
    `;

    tbody.appendChild(row);

}


// Ketika produk dipilih
function ubahProduk(select) {

    const row = select.closest('tr');

    const id = select.value;

    const produk = produkData.find(function(item) {
        return item.id_produk == id;
    });

    if (!produk) {

        row.querySelector('.stok-produk').textContent = '-';
        row.querySelector('.harga-produk').textContent = 'Rp 0';
        row.querySelector('.subtotal-produk').textContent = 'Rp 0';

        row.dataset.harga = 0;
        row.dataset.stok = 0;

        hitungTotal();

        return;
    }

    row.dataset.harga = produk.harga;
    row.dataset.stok = produk.stok;

    row.querySelector('.stok-produk').textContent = produk.stok;

    row.querySelector('.harga-produk').textContent =
        formatRupiah(produk.harga);

    const inputJumlah = row.querySelector('.input-jumlah');

    inputJumlah.max = produk.stok;
    inputJumlah.value = 1;

    hitungSubtotal(inputJumlah);

}


// Menghitung subtotal produk
function hitungSubtotal(input) {

    const row = input.closest('tr');

    const harga = Number(row.dataset.harga || 0);
    const stok = Number(row.dataset.stok || 0);

    let jumlah = Number(input.value);

    if (jumlah < 1) {
        jumlah = 1;
        input.value = 1;
    }

    if (stok > 0 && jumlah > stok) {
        jumlah = stok;
        input.value = stok;
    }

    const subtotal = harga * jumlah;

    row.querySelector('.subtotal-produk').textContent =
        formatRupiah(subtotal);

    hitungTotal();

}


// Menghitung total belanja
function hitungTotal() {

    let total = 0;

    const baris = document.querySelectorAll('#daftar_produk tr');

    baris.forEach(function(row) {

        const harga = Number(row.dataset.harga || 0);

        const jumlah = Number(
            row.querySelector('.input-jumlah').value || 0
        );

        total += harga * jumlah;

    });

    document.getElementById('total_belanja').textContent =
        formatRupiah(total);

}


// Menghapus baris produk
function hapusProduk(button) {

    button.closest('tr').remove();

    hitungTotal();

}


// Tambahkan baris pertama otomatis
tambahProduk();

</script>
