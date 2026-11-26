<div class="card-body">
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <div class="form-row">
        <div class="form-group col-md-6"><label>Supplier</label><select class="form-control" name="pemasok_id" required><option value="">Pilih supplier</option>@foreach ($list_supplier as $supplier)<option value="{{ $supplier->id }}" @selected(old('pemasok_id', $pembelian->pemasok_id ?? '') == $supplier->id)>{{ $supplier->kode }} — {{ $supplier->nama }}</option>@endforeach</select></div>
        <div class="form-group col-md-6"><label>Dicatat oleh</label><select class="form-control" name="pengguna_id" required><option value="">Pilih pengguna</option>@foreach ($list_pengguna as $pengguna)<option value="{{ $pengguna->id }}" @selected(old('pengguna_id', $pembelian->pengguna_id ?? '') == $pengguna->id)>{{ $pengguna->nama_pengguna }}</option>@endforeach</select></div>
        <div class="form-group col-md-6"><label>Nomor Faktur Supplier</label><input class="form-control" name="nomor_faktur_pemasok" maxlength="100" value="{{ old('nomor_faktur_pemasok', $pembelian->nomor_faktur_pemasok ?? '') }}"></div>
        <div class="form-group col-md-6"><label>Tanggal Pembelian</label><input type="datetime-local" class="form-control" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', isset($pembelian) ? $pembelian->tanggal_pembelian->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" required></div>
        <div class="form-group col-md-6"><label>Diskon Transaksi</label><input type="number" class="form-control" name="diskon" min="0" step="0.01" value="{{ old('diskon', $pembelian->diskon ?? 0) }}"></div>
        <div class="form-group col-md-6"><label>Biaya Pengiriman</label><input type="number" class="form-control" name="biaya_pengiriman" min="0" step="0.01" value="{{ old('biaya_pengiriman', $pembelian->biaya_pengiriman ?? 0) }}"></div>
    </div>
    <div class="form-group"><label>Keterangan</label><textarea class="form-control" name="keterangan" rows="2">{{ old('keterangan', $pembelian->keterangan ?? '') }}</textarea></div>

    <div class="d-flex justify-content-between align-items-center mb-2"><h5 class="mb-0">Produk Dibeli</h5><button type="button" class="btn btn-sm btn-outline-primary" onclick="addPurchaseRow()"><i class="fas fa-plus mr-1"></i> Tambah Baris</button></div>
    <div class="table-responsive"><table class="table table-bordered" id="purchase-items-table">
        <thead><tr><th style="width:34%">Produk</th><th>Jumlah</th><th>Harga Beli</th><th>Diskon Baris</th><th>Subtotal</th><th></th></tr></thead>
        <tbody id="purchase-items">
            @php($details = isset($pembelian) ? $pembelian->detailPembelian : collect())
            @forelse ($details as $index => $detail)
                <tr>
                    <td><select class="form-control product-select" name="items[{{ $index }}][produk_id]" required onchange="updatePurchaseRow(this)"><option value="">Pilih produk</option>@foreach ($list_produk as $produk)<option value="{{ $produk->id }}" data-price="{{ $produk->harga_beli }}" @selected($detail->produk_id === $produk->id)>{{ $produk->kode_produk }} — {{ $produk->nama }}</option>@endforeach</select></td>
                    <td><input type="number" class="form-control qty-input" name="items[{{ $index }}][jumlah]" min="0.001" step="0.001" value="{{ $detail->jumlah }}" required oninput="updatePurchaseRow(this)"></td>
                    <td><input type="number" class="form-control price-input" name="items[{{ $index }}][harga_beli]" min="0" step="0.01" value="{{ $detail->harga_beli }}" required oninput="updatePurchaseRow(this)"></td>
                    <td><input type="number" class="form-control discount-input" name="items[{{ $index }}][diskon]" min="0" step="0.01" value="{{ $detail->diskon }}" oninput="updatePurchaseRow(this)"></td>
                    <td class="line-total text-right">Rp 0</td><td><button type="button" class="btn btn-sm btn-danger" onclick="removePurchaseRow(this)"><i class="fas fa-trash"></i></button></td>
                </tr>
            @empty
                <tr>
                    <td><select class="form-control product-select" name="items[0][produk_id]" required onchange="updatePurchaseRow(this)"><option value="">Pilih produk</option>@foreach ($list_produk as $produk)<option value="{{ $produk->id }}" data-price="{{ $produk->harga_beli }}">{{ $produk->kode_produk }} — {{ $produk->nama }}</option>@endforeach</select></td>
                    <td><input type="number" class="form-control qty-input" name="items[0][jumlah]" min="0.001" step="0.001" value="1" required oninput="updatePurchaseRow(this)"></td>
                    <td><input type="number" class="form-control price-input" name="items[0][harga_beli]" min="0" step="0.01" value="0" required oninput="updatePurchaseRow(this)"></td>
                    <td><input type="number" class="form-control discount-input" name="items[0][diskon]" min="0" step="0.01" value="0" oninput="updatePurchaseRow(this)"></td>
                    <td class="line-total text-right">Rp 0</td><td><button type="button" class="btn btn-sm btn-danger" onclick="removePurchaseRow(this)"><i class="fas fa-trash"></i></button></td>
                </tr>
            @endforelse
        </tbody>
    </table></div>
</div>

<template id="purchase-row-template"><tr>
    <td><select class="form-control product-select" name="items[__INDEX__][produk_id]" required onchange="updatePurchaseRow(this)"><option value="">Pilih produk</option>@foreach ($list_produk as $produk)<option value="{{ $produk->id }}" data-price="{{ $produk->harga_beli }}">{{ $produk->kode_produk }} — {{ $produk->nama }}</option>@endforeach</select></td>
    <td><input type="number" class="form-control qty-input" name="items[__INDEX__][jumlah]" min="0.001" step="0.001" value="1" required oninput="updatePurchaseRow(this)"></td>
    <td><input type="number" class="form-control price-input" name="items[__INDEX__][harga_beli]" min="0" step="0.01" value="0" required oninput="updatePurchaseRow(this)"></td>
    <td><input type="number" class="form-control discount-input" name="items[__INDEX__][diskon]" min="0" step="0.01" value="0" oninput="updatePurchaseRow(this)"></td>
    <td class="line-total text-right">Rp 0</td><td><button type="button" class="btn btn-sm btn-danger" onclick="removePurchaseRow(this)"><i class="fas fa-trash"></i></button></td>
</tr></template>
<script>
    let purchaseRowIndex = {{ max(1, $details->count()) }};
    function updatePurchaseRow(element) {
        const row = element.closest('tr');
        if (element.classList.contains('product-select')) {
            const selected = element.options[element.selectedIndex];
            row.querySelector('.price-input').value = selected.dataset.price || 0;
        }
        const quantity = parseFloat(row.querySelector('.qty-input').value || 0);
        const price = parseFloat(row.querySelector('.price-input').value || 0);
        const discount = parseFloat(row.querySelector('.discount-input').value || 0);
        row.querySelector('.line-total').textContent = 'Rp ' + Math.max(0, quantity * price - discount).toLocaleString('id-ID');
    }
    function addPurchaseRow() {
        const html = document.getElementById('purchase-row-template').innerHTML.replaceAll('__INDEX__', purchaseRowIndex++);
        document.getElementById('purchase-items').insertAdjacentHTML('beforeend', html);
    }
    function removePurchaseRow(button) {
        const rows = document.querySelectorAll('#purchase-items tr');
        if (rows.length > 1) button.closest('tr').remove();
    }
    document.querySelectorAll('#purchase-items tr').forEach(row => updatePurchaseRow(row.querySelector('.qty-input')));
</script>
