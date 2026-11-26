<div class="card-body">
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="form-row">
        <div class="form-group col-md-6"><label>Kasir</label><select class="form-control" name="pengguna_id" required><option value="">Pilih pengguna</option>@foreach ($list_pengguna as $pengguna)<option value="{{ $pengguna->id }}">{{ $pengguna->nama_pengguna }}</option>@endforeach</select></div>
        <div class="form-group col-md-6"><label>Tanggal Penjualan</label><input type="datetime-local" class="form-control" name="tanggal_penjualan" value="{{ now()->format('Y-m-d\TH:i') }}" required></div>
        <div class="form-group col-md-4"><label>Diskon Transaksi</label><input id="sales-discount" type="number" class="form-control" name="diskon" value="0" min="0" step="0.01" oninput="updateSalesSummary()"></div>
        <div class="form-group col-md-4"><label>Metode Pembayaran</label><select class="form-control" name="metode_pembayaran" required><option value="tunai">Tunai</option><option value="qris">QRIS</option><option value="transfer">Transfer</option></select></div>
        <div class="form-group col-md-4"><label>Jumlah Dibayar</label><input id="sales-paid" type="number" class="form-control" name="jumlah_dibayar" value="0" min="0" step="0.01" required></div>
    </div>
    <div class="form-group"><label>Keterangan</label><textarea class="form-control" name="keterangan" rows="2"></textarea></div>
    <div class="d-flex justify-content-between align-items-center mb-2"><h5 class="mb-0">Produk</h5><button type="button" class="btn btn-sm btn-outline-primary" onclick="addSalesRow()"><i class="fas fa-plus mr-1"></i> Tambah Baris</button></div>
    <div class="table-responsive"><table class="table table-bordered"><thead><tr><th style="width:40%">Produk</th><th>Harga</th><th>Stok</th><th>Jumlah</th><th>Diskon Baris</th><th>Subtotal</th><th></th></tr></thead><tbody id="sales-items">
        <tr><td><select class="form-control sales-product" name="items[0][produk_id]" required onchange="updateSalesRow(this)"><option value="">Pilih produk</option>@foreach ($list_produk as $produk)<option value="{{ $produk->id }}" data-price="{{ $produk->harga_jual }}" data-stock="{{ $produk->stok }}">{{ $produk->kode_produk }} — {{ $produk->nama }}{{ $produk->satuanProduk?->singkatan ? ' ('.$produk->satuanProduk->singkatan.')' : '' }}</option>@endforeach</select></td><td class="sales-price">-</td><td class="sales-stock">-</td><td><input type="number" class="form-control sales-qty" name="items[0][jumlah]" value="1" min="0.001" step="0.001" required oninput="updateSalesRow(this)"></td><td><input type="number" class="form-control sales-line-discount" name="items[0][diskon]" value="0" min="0" step="0.01" oninput="updateSalesRow(this)"></td><td class="sales-subtotal">Rp 0</td><td><button type="button" class="btn btn-sm btn-danger" onclick="removeSalesRow(this)"><i class="fas fa-trash"></i></button></td></tr>
    </tbody></table></div>
    <div class="text-right"><strong>Total perkiraan: <span id="sales-total">Rp 0</span></strong></div>
</div>
<template id="sales-row-template"><tr><td><select class="form-control sales-product" name="items[__INDEX__][produk_id]" required onchange="updateSalesRow(this)"><option value="">Pilih produk</option>@foreach ($list_produk as $produk)<option value="{{ $produk->id }}" data-price="{{ $produk->harga_jual }}" data-stock="{{ $produk->stok }}">{{ $produk->kode_produk }} — {{ $produk->nama }}{{ $produk->satuanProduk?->singkatan ? ' ('.$produk->satuanProduk->singkatan.')' : '' }}</option>@endforeach</select></td><td class="sales-price">-</td><td class="sales-stock">-</td><td><input type="number" class="form-control sales-qty" name="items[__INDEX__][jumlah]" value="1" min="0.001" step="0.001" required oninput="updateSalesRow(this)"></td><td><input type="number" class="form-control sales-line-discount" name="items[__INDEX__][diskon]" value="0" min="0" step="0.01" oninput="updateSalesRow(this)"></td><td class="sales-subtotal">Rp 0</td><td><button type="button" class="btn btn-sm btn-danger" onclick="removeSalesRow(this)"><i class="fas fa-trash"></i></button></td></tr></template>
<script>
    let salesRowIndex = 1;
    function updateSalesRow(element) {
        const row = element.closest('tr');
        const select = row.querySelector('.sales-product');
        const option = select.options[select.selectedIndex];
        const price = parseFloat(option.dataset.price || 0);
        row.querySelector('.sales-price').textContent = option.value ? 'Rp ' + price.toLocaleString('id-ID') : '-';
        row.querySelector('.sales-stock').textContent = option.value ? parseFloat(option.dataset.stock || 0).toLocaleString('id-ID') : '-';
        const qty = parseFloat(row.querySelector('.sales-qty').value || 0);
        const discount = parseFloat(row.querySelector('.sales-line-discount').value || 0);
        row.dataset.subtotal = Math.max(0, qty * price - discount);
        row.querySelector('.sales-subtotal').textContent = 'Rp ' + Number(row.dataset.subtotal).toLocaleString('id-ID');
        updateSalesSummary();
    }
    function updateSalesSummary() {
        let subtotal = 0;
        document.querySelectorAll('#sales-items tr').forEach(row => subtotal += Number(row.dataset.subtotal || 0));
        const total = Math.max(0, subtotal - parseFloat(document.getElementById('sales-discount').value || 0));
        document.getElementById('sales-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    function addSalesRow() {
        const html = document.getElementById('sales-row-template').innerHTML.replaceAll('__INDEX__', salesRowIndex++);
        document.getElementById('sales-items').insertAdjacentHTML('beforeend', html);
    }
    function removeSalesRow(button) {
        if (document.querySelectorAll('#sales-items tr').length > 1) { button.closest('tr').remove(); updateSalesSummary(); }
    }
    updateSalesRow(document.querySelector('.sales-qty'));
</script>
