<x-kasir>
    <div class="pos-container">
        <section class="pos-page-heading">
            <div>
                <span class="pos-eyebrow">POINT OF SALE</span>
                <h1>Kasir</h1>
                <p>Scan atau pilih produk, lalu selesaikan pembayaran pelanggan.</p>
            </div>
            <div class="pos-today-summary">
                <div class="pos-today-card">
                    <span class="pos-today-icon"><i class="icofont-wallet"></i></span>
                    <span><small>Penjualan hari ini</small><strong>Rp {{ number_format((float) $total_penjualan_hari_ini, 0, ',', '.') }}</strong></span>
                </div>
                <div class="pos-today-card">
                    <span class="pos-today-icon pos-today-icon-blue"><i class="icofont-receipt"></i></span>
                    <span><small>Transaksi selesai</small><strong>{{ number_format($jumlah_transaksi_hari_ini, 0, ',', '.') }} transaksi</strong></span>
                </div>
            </div>
        </section>

        @if (session('success'))
            <div class="alert alert-success pos-alert" role="status">
                <i class="icofont-check-circled mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger pos-alert" role="alert">
                <strong>Transaksi belum tersimpan.</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="pos-workspace">
            <section class="pos-panel pos-catalog-panel" aria-labelledby="catalog-title">
                <div class="pos-panel-heading">
                    <div>
                        <span class="pos-section-kicker">KATALOG TOKO</span>
                        <h2 id="catalog-title">Pilih produk</h2>
                    </div>
                    <span class="pos-product-count">{{ number_format($list_produk->count(), 0, ',', '.') }} produk</span>
                </div>

                <div class="pos-barcode-panel">
                    <span class="pos-barcode-icon"><i class="icofont-barcode" aria-hidden="true"></i></span>
                    <div class="pos-barcode-content">
                        <label for="barcode-input">Scan barcode produk</label>
                        <div class="pos-barcode-input-wrap">
                            <input id="barcode-input" type="text" inputmode="numeric" autocomplete="off" placeholder="Arahkan scanner atau ketik barcode">
                            <span>SCAN</span>
                        </div>
                        <small id="barcode-status" aria-live="polite">Tekan Enter setelah scan untuk menambahkan produk.</small>
                    </div>
                </div>

                <div class="pos-search-box">
                    <i class="icofont-search-2" aria-hidden="true"></i>
                    <input id="product-search" type="search" autocomplete="off" placeholder="Cari produk berdasarkan nama atau kode" aria-label="Cari produk">
                </div>
                <div class="pos-search-hint">Pencarian produk manual.</div>

                <div class="pos-category-list" id="category-filters" aria-label="Filter kategori">
                    <button type="button" class="pos-category-chip is-active" data-category-filter="all">Semua produk</button>
                    @foreach ($list_kategori as $kategori)
                        <button type="button" class="pos-category-chip" data-category-filter="{{ $kategori->id }}">{{ $kategori->nama }}</button>
                    @endforeach
                </div>

                @if ($list_produk->isNotEmpty())
                    <div class="pos-product-grid" id="product-grid">
                        @foreach ($list_produk as $produk)
                            @php
                                $stokProduk = (float) $produk->stok;
                                $stokMinimumProduk = (float) $produk->stok_minimum;
                            @endphp
                            <button
                                type="button"
                                class="pos-product-card"
                                data-product-id="{{ $produk->id }}"
                                data-product-name="{{ $produk->nama }}"
                                data-product-code="{{ $produk->kode_produk }}"
                                data-product-barcode="{{ $produk->barcode }}"
                                data-product-price="{{ $produk->harga_jual }}"
                                data-product-stock="{{ $produk->stok }}"
                                data-product-unit="{{ $produk->satuanProduk?->singkatan }}"
                                data-product-category="{{ $produk->kategori_produk_id }}"
                                @disabled($stokProduk <= 0)
                            >
                                <span class="pos-product-visual">
                                    @if ($produk->gambar)
                                        <img src="{{ url($produk->gambar) }}" alt="" loading="lazy" onerror="this.style.display='none'">
                                    @else
                                        <i class="icofont-cube" aria-hidden="true"></i>
                                    @endif
                                </span>
                                <span class="pos-product-category">{{ $produk->kategoriProduk?->nama ?? 'Produk' }}</span>
                                <strong class="pos-product-name">{{ $produk->nama }}</strong>
                                <span class="pos-product-code">{{ $produk->kode_produk }}</span>
                                <span class="pos-product-bottom">
                                    <span class="pos-product-price">Rp {{ number_format((float) $produk->harga_jual, 0, ',', '.') }}</span>
                                    <span class="pos-stock-badge {{ $stokProduk <= 0 ? 'is-empty' : ($stokProduk <= $stokMinimumProduk ? 'is-low' : '') }}">
                                        {{ $stokProduk <= 0 ? 'Habis' : 'Stok '.number_format($stokProduk, 3, ',', '.').' '.($produk->satuanProduk?->singkatan ?? '') }}
                                    </span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <div class="pos-no-results" id="product-no-results" hidden>
                        <i class="icofont-search-2" aria-hidden="true"></i>
                        <strong>Produk tidak ditemukan</strong>
                        <span>Coba kata kunci atau kategori yang lain.</span>
                    </div>
                @else
                    <div class="pos-catalog-empty">
                        <i class="icofont-cube" aria-hidden="true"></i>
                        <strong>Belum ada produk aktif</strong>
                        <span>Tambahkan produk aktif melalui menu Data Produk.</span>
                    </div>
                @endif
            </section>

            <aside class="pos-panel pos-checkout-panel" aria-labelledby="cart-title">
                <form id="checkout-form" action="{{ url('kasir/transaksi') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_redirect_to" value="kasir">
                    <input type="hidden" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', now()->format('Y-m-d\TH:i')) }}">

                    <div class="pos-cart-heading">
                        <div>
                            <span class="pos-section-kicker">TRANSAKSI BARU</span>
                            <h2 id="cart-title">Keranjang</h2>
                        </div>
                        <div class="pos-cart-tools">
                            <button type="button" id="clear-cart" class="pos-clear-cart">Kosongkan</button>
                            <span class="pos-cart-count" id="cart-count">0 item</span>
                        </div>
                    </div>

                    <div class="pos-cashier-field">
                        <label for="cashier-select">Kasir yang bertugas</label>
                        <select class="form-control" name="pengguna_id" id="cashier-select" required>
                            <option value="">Pilih pengguna</option>
                            @foreach ($list_pengguna as $pengguna)
                                <option value="{{ $pengguna->id }}" @selected(old('pengguna_id') === $pengguna->id)>{{ $pengguna->nama_pengguna }}</option>
                            @endforeach
                        </select>
                        @if ($list_pengguna->isEmpty())
                            <small class="text-danger d-block mt-1">Tambahkan pengguna terlebih dahulu agar transaksi dapat disimpan.</small>
                        @endif
                    </div>

                    <div class="pos-cart-lines" id="cart-lines" aria-live="polite">
                        <div class="pos-cart-empty" id="cart-empty">
                            <span class="pos-empty-icon"><i class="icofont-cart-alt" aria-hidden="true"></i></span>
                            <strong>Keranjang masih kosong</strong>
                            <span>Pilih produk dari katalog untuk memulai transaksi.</span>
                        </div>
                    </div>
                    <div id="cart-hidden-inputs"></div>

                    <div class="pos-summary">
                        <div class="pos-summary-row"><span>Subtotal</span><strong id="cart-subtotal">Rp 0</strong></div>
                        <div class="pos-discount-row">
                            <label for="transaction-discount">Diskon transaksi</label>
                            <div class="pos-currency-input"><span>Rp</span><input id="transaction-discount" type="number" name="diskon" value="{{ old('diskon', '0') }}" min="0" step="0.01" inputmode="decimal"></div>
                        </div>
                        <div class="pos-total-row"><span>Total bayar</span><strong id="cart-total">Rp 0</strong></div>
                    </div>

                    <div class="pos-payment-section">
                        <div class="pos-payment-title"><i class="icofont-credit-card" aria-hidden="true"></i><span>Pembayaran</span></div>
                        <div class="pos-payment-fields">
                            <div>
                                <label for="payment-method">Metode</label>
                                <select class="form-control" name="metode_pembayaran" id="payment-method" required>
                                    <option value="tunai" @selected(old('metode_pembayaran', 'tunai') === 'tunai')>Tunai</option>
                                    <option value="qris" @selected(old('metode_pembayaran') === 'qris')>QRIS</option>
                                    <option value="transfer" @selected(old('metode_pembayaran') === 'transfer')>Transfer</option>
                                </select>
                            </div>
                            <div>
                                <label for="paid-amount">Jumlah dibayar</label>
                                <div class="pos-currency-input"><span>Rp</span><input id="paid-amount" type="number" name="jumlah_dibayar" value="{{ old('jumlah_dibayar', '0') }}" min="0" step="0.01" inputmode="decimal" required></div>
                            </div>
                        </div>
                        <div class="pos-change-row"><span id="payment-result-label">Kembalian</span><strong id="payment-result">Rp 0</strong></div>
                    </div>

                    <button class="pos-submit-button" id="checkout-button" type="submit" disabled>
                        <i class="icofont-check-circled" aria-hidden="true"></i>
                        <span>Selesaikan transaksi</span>
                        <i class="icofont-arrow-right" aria-hidden="true"></i>
                    </button>
                    <p class="pos-secure-note"><i class="icofont-lock" aria-hidden="true"></i> Stok dan total dihitung ulang saat transaksi disimpan.</p>
                </form>
            </aside>
        </div>
    </div>

    <script>
        (() => {
            const productCards = Array.from(document.querySelectorAll('.pos-product-card'));
            const cart = new Map();
            const searchInput = document.getElementById('product-search');
            const barcodeInput = document.getElementById('barcode-input');
            const barcodeStatus = document.getElementById('barcode-status');
            const productGrid = document.getElementById('product-grid');
            const noResults = document.getElementById('product-no-results');
            const cartLines = document.getElementById('cart-lines');
            const cartEmpty = document.getElementById('cart-empty');
            const hiddenInputs = document.getElementById('cart-hidden-inputs');
            const discountInput = document.getElementById('transaction-discount');
            const paymentMethod = document.getElementById('payment-method');
            const paidAmount = document.getElementById('paid-amount');
            const checkoutForm = document.getElementById('checkout-form');
            const checkoutButton = document.getElementById('checkout-button');
            let selectedCategory = 'all';
            let transactionTotal = 0;

            const formatNumber = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
            const formatCurrency = (amount) => `Rp ${formatNumber.format(Math.max(0, Number(amount) || 0))}`;

            const readProduct = (card) => ({
                id: card.dataset.productId,
                name: card.dataset.productName,
                code: card.dataset.productCode,
                price: Number(card.dataset.productPrice || 0),
                stock: Number(card.dataset.productStock || 0),
                unit: card.dataset.productUnit || '',
                barcode: card.dataset.productBarcode || ''
            });

            const updateProductResults = () => {
                const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
                let visibleCount = 0;

                productCards.forEach((card) => {
                    const product = readProduct(card);
                    const matchesCategory = selectedCategory === 'all' || card.dataset.productCategory === selectedCategory;
                    const searchContent = `${product.name} ${product.code} ${product.barcode}`.toLocaleLowerCase('id-ID');
                    const matchesSearch = query === '' || searchContent.includes(query);
                    const isVisible = matchesCategory && matchesSearch;

                    card.hidden = !isVisible;
                    if (isVisible) {
                        visibleCount += 1;
                    }
                });

                if (productGrid && noResults) {
                    noResults.hidden = visibleCount !== 0;
                }
            };

            const updatePaymentSummary = () => {
                const amountPaid = Number(paidAmount.value || 0);
                const difference = amountPaid - transactionTotal;
                const resultLabel = document.getElementById('payment-result-label');
                const resultValue = document.getElementById('payment-result');

                if (difference < 0) {
                    resultLabel.textContent = 'Kurang bayar';
                    resultValue.textContent = formatCurrency(Math.abs(difference));
                    resultValue.classList.add('is-short');
                } else {
                    resultLabel.textContent = 'Kembalian';
                    resultValue.textContent = formatCurrency(difference);
                    resultValue.classList.remove('is-short');
                }
            };

            const addHiddenInput = (name, value) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                hiddenInputs.appendChild(input);
            };

            const renderCart = () => {
                cartLines.querySelectorAll('.pos-cart-line').forEach((line) => line.remove());
                hiddenInputs.replaceChildren();

                let subtotal = 0;
                let itemCount = 0;
                let index = 0;

                cart.forEach((product) => {
                    const lineSubtotal = product.price * product.quantity;
                    subtotal += lineSubtotal;
                    itemCount += product.quantity;

                    const line = document.createElement('article');
                    line.className = 'pos-cart-line';

                    const lineInfo = document.createElement('div');
                    lineInfo.className = 'pos-cart-line-info';
                    const name = document.createElement('strong');
                    name.textContent = product.name;
                    const price = document.createElement('span');
                    price.textContent = `${formatCurrency(product.price)} / ${product.unit || 'unit'}`;
                    lineInfo.append(name, price);

                    const lineBottom = document.createElement('div');
                    lineBottom.className = 'pos-cart-line-bottom';
                    const quantityControl = document.createElement('div');
                    quantityControl.className = 'pos-quantity-control';

                    const decreaseButton = document.createElement('button');
                    decreaseButton.type = 'button';
                    decreaseButton.setAttribute('aria-label', `Kurangi ${product.name}`);
                    decreaseButton.textContent = '−';
                    decreaseButton.addEventListener('click', () => {
                        product.quantity = Math.max(0, product.quantity - 1);
                        if (product.quantity === 0) {
                            cart.delete(product.id);
                        }
                        renderCart();
                    });

                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'number';
                    quantityInput.min = '0.001';
                    quantityInput.step = '0.001';
                    quantityInput.max = String(product.stock);
                    quantityInput.value = String(product.quantity);
                    quantityInput.setAttribute('aria-label', `Jumlah ${product.name}`);
                    quantityInput.addEventListener('change', () => {
                        const quantity = Number(quantityInput.value || 0);
                        product.quantity = Math.min(product.stock, Math.max(0, quantity));
                        if (product.quantity === 0) {
                            cart.delete(product.id);
                        }
                        renderCart();
                    });

                    const increaseButton = document.createElement('button');
                    increaseButton.type = 'button';
                    increaseButton.setAttribute('aria-label', `Tambah ${product.name}`);
                    increaseButton.textContent = '+';
                    increaseButton.disabled = product.quantity >= product.stock;
                    increaseButton.addEventListener('click', () => {
                        product.quantity = Math.min(product.stock, product.quantity + 1);
                        renderCart();
                    });

                    quantityControl.append(decreaseButton, quantityInput, increaseButton);

                    const lineActions = document.createElement('div');
                    lineActions.className = 'pos-cart-line-actions';
                    const lineTotal = document.createElement('strong');
                    lineTotal.textContent = formatCurrency(lineSubtotal);
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'pos-remove-item';
                    removeButton.textContent = 'Hapus';
                    removeButton.addEventListener('click', () => {
                        cart.delete(product.id);
                        renderCart();
                    });
                    lineActions.append(lineTotal, removeButton);

                    lineBottom.append(quantityControl, lineActions);
                    line.append(lineInfo, lineBottom);
                    cartLines.insertBefore(line, cartEmpty);

                    addHiddenInput(`items[${index}][produk_id]`, product.id);
                    addHiddenInput(`items[${index}][jumlah]`, product.quantity.toFixed(3));
                    addHiddenInput(`items[${index}][diskon]`, '0');
                    index += 1;
                });

                cartEmpty.hidden = cart.size !== 0;
                document.getElementById('cart-count').textContent = `${formatNumber.format(itemCount)} item`;
                document.getElementById('cart-subtotal').textContent = formatCurrency(subtotal);
                transactionTotal = Math.max(0, subtotal - Number(discountInput.value || 0));
                document.getElementById('cart-total').textContent = formatCurrency(transactionTotal);
                checkoutButton.disabled = cart.size === 0;

                if (paymentMethod.value !== 'tunai') {
                    paidAmount.value = transactionTotal.toFixed(2);
                }

                updatePaymentSummary();
            };

            const addProduct = (card, quantity = 1) => {
                if (!card || card.disabled) {
                    return false;
                }

                const product = readProduct(card);
                const current = cart.get(product.id);

                if (current) {
                    current.quantity = Math.min(product.stock, current.quantity + quantity);
                } else {
                    product.quantity = Math.min(product.stock, quantity);
                    cart.set(product.id, product);
                }

                renderCart();
                return true;
            };

            productCards.forEach((card) => card.addEventListener('click', () => addProduct(card)));

            document.querySelectorAll('[data-category-filter]').forEach((button) => {
                button.addEventListener('click', () => {
                    selectedCategory = button.dataset.categoryFilter;
                    document.querySelectorAll('[data-category-filter]').forEach((filter) => filter.classList.remove('is-active'));
                    button.classList.add('is-active');
                    updateProductResults();
                });
            });

            searchInput?.addEventListener('input', updateProductResults);
            searchInput?.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter') {
                    return;
                }

                event.preventDefault();
                const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
                if (query === '') {
                    return;
                }
                const exactProduct = productCards.find((card) => {
                    const product = readProduct(card);
                    return product.barcode.toLocaleLowerCase('id-ID') === query || product.code.toLocaleLowerCase('id-ID') === query;
                });
                const visibleProducts = productCards.filter((card) => !card.hidden && !card.disabled);
                const productToAdd = exactProduct || (visibleProducts.length === 1 ? visibleProducts[0] : null);

                if (productToAdd) {
                    addProduct(productToAdd);
                    searchInput.value = '';
                    updateProductResults();
                }
            });

            barcodeInput?.addEventListener('input', () => {
                barcodeStatus.classList.remove('is-error', 'is-success');
                barcodeStatus.textContent = 'Tekan Enter setelah scan untuk menambahkan produk.';
            });

            barcodeInput?.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter') {
                    return;
                }

                event.preventDefault();
                const scannedCode = barcodeInput.value.trim().toLocaleLowerCase('id-ID');
                if (scannedCode === '') {
                    barcodeStatus.classList.add('is-error');
                    barcodeStatus.textContent = 'Barcode belum diisi.';
                    return;
                }

                const matchingCard = productCards.find((card) => {
                    const product = readProduct(card);
                    return product.barcode.toLocaleLowerCase('id-ID') === scannedCode
                        || product.code.toLocaleLowerCase('id-ID') === scannedCode;
                });

                if (!matchingCard) {
                    barcodeStatus.classList.add('is-error');
                    barcodeStatus.textContent = 'Barcode tidak ditemukan di produk aktif.';
                    barcodeInput.select();
                    return;
                }

                if (!addProduct(matchingCard)) {
                    barcodeStatus.classList.add('is-error');
                    barcodeStatus.textContent = 'Stok produk ini sedang habis.';
                    return;
                }

                barcodeStatus.classList.add('is-success');
                barcodeStatus.textContent = `${readProduct(matchingCard).name} masuk ke keranjang.`;
                barcodeInput.value = '';
                barcodeInput.focus({ preventScroll: true });
            });

            discountInput.addEventListener('input', renderCart);
            paymentMethod.addEventListener('change', renderCart);
            paidAmount.addEventListener('input', () => {
                paidAmount.setCustomValidity('');
                updatePaymentSummary();
            });

            document.getElementById('clear-cart')?.addEventListener('click', () => {
                cart.clear();
                renderCart();
            });

            checkoutForm.addEventListener('submit', (event) => {
                if (cart.size === 0) {
                    event.preventDefault();
                    return;
                }

                if (Number(paidAmount.value || 0) < transactionTotal) {
                    event.preventDefault();
                    paidAmount.setCustomValidity('Jumlah dibayar belum mencukupi total transaksi.');
                    paidAmount.reportValidity();
                }
            });

            const oldItems = @json(old('items', []));
            if (Array.isArray(oldItems)) {
                oldItems.forEach((item) => {
                    const card = productCards.find((productCard) => productCard.dataset.productId === item.produk_id);
                    if (card && Number(item.jumlah) > 0) {
                        addProduct(card, Number(item.jumlah));
                    }
                });
            }

            renderCart();

            if (barcodeInput && window.matchMedia('(min-width: 768px)').matches && !document.querySelector('.pos-alert')) {
                barcodeInput.focus({ preventScroll: true });
            }
        })();
    </script>
</x-kasir>
