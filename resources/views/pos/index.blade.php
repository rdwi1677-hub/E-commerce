{{-- resources/views/pos/index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>POS Dreams - Bootstrap Edition</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        :root {
            --bs-primary: #5d5dff;
            --bs-success: #ff6f61;
        }
        .pos-container { display: flex; flex-direction: column; min-height: 100vh; }
        .top-navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); padding: 10px 20px; }
        .main-content { flex: 1; display: flex; min-height: calc(100vh - 60px); }
        .left-panel { background-color: #f8f9fa; overflow-y: auto; }
        .right-panel { background-color: white; border-left: 1px solid #dee2e6; display:flex; flex-direction:column; padding:15px; height: calc(100vh - 60px); }
        .logo { font-size: 1.5rem; font-weight: bold; color: var(--bs-primary); }
        .time { background-color: #e9ecef; padding: 5px 10px; border-radius: .25rem; }
        .category-item { width: 100px; cursor: pointer; transition: all .2s; flex-shrink:0; border: 1px solid var(--bs-border-color) !important; }
        .category-item:hover { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075); }
        .category-item.active { border-color: var(--bs-primary) !important; border-width:2px !important; box-shadow: 0 0 5px rgba(93,93,255,0.5); }
        .product-card { cursor: pointer; transition: border .2s; }
        .product-card:hover { border-color: var(--bs-primary) !important; }
        .order-items-container { flex-grow: 1; overflow-y: auto; }
        .product-image-box { height: 100px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        .product-image-box img { width:100%; height:100%; object-fit:contain; }
    </style>
</head>
<body>
    <div class="pos-container">

        {{-- Header --}}
        <header class="top-navbar d-flex justify-content-between align-items-center">
            <div class="logo">POS <strong>dreams</strong></div>
            <div class="time badge bg-secondary text-dark" id="clock">--:--:--</div>
            <div class="nav-actions d-flex align-items-center gap-3">
                <button class="btn btn-primary btn-sm"><i class="fas fa-tachometer-alt"></i> Dashboard</button>
                <span class="text-muted">Freshmart</span>
                <i class="fas fa-bell text-secondary"></i>
                <i class="fas fa-ellipsis-v text-secondary"></i>
                <img src="{{ asset('img/placeholder-user.png') }}" alt="User" class="user-avatar rounded-circle" style="width:30px;height:30px;">
            </div>
        </header>

        {{-- Konten Utama --}}
        <main class="main-content container-fluid p-0">
            <div class="row g-0 flex-grow-1">

                {{-- Kiri: Kategori & Produk --}}
                <section class="left-panel col-md-8 p-3">
                    <div class="main-actions d-flex gap-2 mb-4">
                        <button class="btn btn-primary"><i class="fas fa-eye"></i> View Orders</button>
                        <button class="btn btn-outline-secondary" onclick="resetFilters()"><i class="fas fa-redo-alt"></i> Reset</button>
                        <button class="btn btn-danger"><i class="fas fa-receipt"></i> Transaction</button>
                    </div>

                    <h5 class="text-muted mb-2">Categories</h5>
                    <div class="category-list d-flex gap-2 mb-4 overflow-auto py-2" id="category-filter-list">
                        <a href="{{ route('pos.index') }}" class="card category-item text-center p-2 {{ (request('category_id') === null || request('category_id') == 0) ? 'active' : '' }}" data-category-id="0">
                            <p class="m-0 small">ALL Categories</p>
                            <span class="text-muted small">All Items</span>
                        </a>

                        @foreach($kategoris as $category)
                            <a href="{{ route('pos.index', ['category_id' => $category->id]) }}"
                                class="card category-item text-center p-2 {{ request('category_id') == $category->id ? 'active' : '' }}"
                                data-category-id="{{ $category->id }}">
                                <p class="m-0 small">{{ $category->name }}</p>
                                <span class="text-muted small">{{ $category->item_count ?? 0 }} Items</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="products-section">
                        <div class="products-header d-flex justify-content-between align-items-center mb-3">
                            <h5 class="m-0">Products</h5>
                            <div class="input-group w-auto">
                                <input type="text" class="form-control" placeholder="Search Product" id="productSearch" style="width:200px;" oninput="searchProducts()">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                        </div>

                        <div class="row row-cols-md-4 row-cols-lg-5 g-3" id="products-grid-container">
                            {{-- Jika Anda menggunakan $products dari backend, render disini --}}
                            @foreach($products as $product)
                                <div class="col" data-product-id="{{ $product->id }}">
                                    <div class="card product-card h-100 border-2"
                                         onclick="tambahKeKeranjang('{{ $product->id }}', '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->image ? asset($product->image) : asset('img/placeholder-default.png') }}')">
                                        <div class="card-body p-3">
                                            <div class="product-image-box bg-light mb-2 rounded">
                                                @if ($product->image)
                                                    <img src="{{ asset($product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                                @else
                                                    <i class="fas fa-image text-muted fa-3x"></i>
                                                @endif
                                            </div>
                                            <p class="card-text text-muted small m-0">{{ $product->category ?? '-' }}</p>
                                            <h6 class="card-title fw-bold">{{ $product->name }}</h6>
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <span class="badge bg-secondary-subtle text-dark">{{ $product->stock ?? 0 }} Pcs</span>
                                                <span class="text-primary fw-bold">Rp{{ number_format($product->price ?? 0, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            {{-- Jika produk dinamis dari JS, script akan mengisi #products-grid-container --}}
                        </div>
                    </div>
                </section>

                {{-- Kanan: Order List --}}
                <aside class="right-panel col-md-4">
                    <div class="order-list-header d-flex justify-content-between align-items-center pb-2 border-bottom">
                        <h4 class="m-0">Order List</h4>
                        <span class="text-muted small">ID: #65565</span>
                        <i class="fas fa-trash-alt text-danger cursor-pointer" onclick="clearAllItems()"></i>
                    </div>

                    <div class="customer-info my-3">
                        <h6 class="text-muted small mb-2">Customer Information</h6>
                        <input type="text" class="form-control form-control-sm" id="customerNameInput" placeholder="Name customer">
                    </div>

                    <div class="product-added-section d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                        <h6 class="m-0">Product Added <i class="fas fa-exclamation-circle text-warning small"></i></h6>
                        <span class="text-danger small cursor-pointer" onclick="clearAllItems()">❌ Clear all</span>
                    </div>

                    <div class="order-items-container list-group list-group-flush" id="orderItemsContainer">
                        <div class="text-center text-muted p-3">Loading order from Local Storage...</div>
                    </div>

                    {{-- Detail Pembayaran/Ringkasan (Dinamis) --}}
                    <div class="order-summary mt-3 pt-3 border-top">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Payment Method</span>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm w-auto" id="paymentMethod" onchange="handlePaymentChange()">
                                    <option value="">Select Payment</option>
                                    <option value="cash">💵 Cash</option>
                                    <option value="bca">🏦 BCA</option>
                                    <option value="mandiri">🏦 Mandiri</option>
                                    <option value="bri">🏦 BRI</option>
                                    <option value="bni">🏦 BNI</option>
                                    <option value="gopay">📱 GoPay</option>
                                    <option value="ovo">📱 OVO</option>
                                    <option value="dana">📱 DANA</option>
                                    <option value="shopee">🛍 ShopeePay</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-medium">Discount</span>
                            <div class="input-group input-group-sm w-auto">
                                <input type="number" class="form-control" value="0" style="width:60px;" id="discountInput" oninput="calculateTotal()">
                                <select class="form-select w-auto" id="discountType" onchange="calculateTotal()">
                                    <option value="percent" selected>%</option>
                                    <option value="rupiah" selected>Rp</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                            <h5 class="m-0">Total Amount</h5>
                            <h4 class="text-primary fw-bold m-0" id="totalAmountDisplay">Rp0</h4>
                        </div>

                        <button class="btn btn-success w-100 py-3 fw-bold" id="checkoutButton">
                            Checkout (Rp0)
                        </button>
                    </div>
                </aside>
            </div>
        </main>
    </div>

    {{-- Hidden checkout form (dikirim ke server) --}}
    <form id="checkoutForm" action="{{ route('transaksi.store') }}" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="nama_customer" id="inputNamaCustomer">
        <input type="hidden" name="grand_total" id="inputGrandTotal">
        <input type="hidden" name="discount" id="inputDiscount">
        <input type="hidden" name="jenis_discount" id="inputJenisDiscount">
        <input type="hidden" name="before_discount" id="inputBeforeDiscount">
        <input type="hidden" name="payment_method" id="inputPaymentMethod">
        <input type="hidden" name="cart_json" id="inputCartJson">
    </form>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @php
    $allProducts = $products->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'image' => $p->image ? asset($p->image) : null,
            'stock' => $p->stock ?? 0,
            'category' => $p->category ? $p->category->name : '',
            'category_id' => $p->category_id ?? 0,
        ];
    })->toArray();
@endphp

   <script>
    // --- Data produk dari backend (flat object) ---
      const ALL_PRODUCTS = @json($allProducts);

    // default tax (jika tidak ada fitur pajak saat ini)
    const taxValue = 0;

    // --- helper & DOM refs (tetap sama) ---
    const orderItemsContainer = document.getElementById('orderItemsContainer');
    const totalAmountDisplay = document.getElementById('totalAmountDisplay');
    const checkoutButton = document.getElementById('checkoutButton');
    const discountInput = document.getElementById('discountInput');
    const discountType = document.getElementById('discountType');

    let currentTotalNumber = 0;

    function formatRupiah(amount) {
        const rounded = Math.round(amount);
        return 'Rp' + (rounded).toLocaleString('id-ID');
    }

    function calculateTotal() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let subtotal = cart.reduce((sum, item) => sum + (Number(item.harga || item.price || 0) * Number(item.qty || 0)), 0);

        const discountValue = parseFloat(discountInput.value) || 0;
        const isDiscountPercent = discountType.value === 'percent';
        let totalDiscount = isDiscountPercent ? subtotal * (discountValue / 100) : discountValue;

        let totalTax = subtotal * (taxValue / 100);

        let totalAmount = subtotal - totalDiscount + totalTax;
        if (totalAmount < 0) totalAmount = 0;

        currentTotalNumber = Math.round(totalAmount);

        totalAmountDisplay.textContent = formatRupiah(currentTotalNumber);
        checkoutButton.textContent = `Checkout (${formatRupiah(currentTotalNumber)})`;
    }

    // --- render produk menjadi card (client-side) ---
    function renderProductCard(product) {
        const formattedPrice = formatRupiah(product.price || 0);
        const imageTag = product.image
            ? `<img src="${product.image}" class="img-fluid" alt="${product.name}">`
            : `<i class="fas fa-image text-muted fa-3x"></i>`;

        return `
            <div class="col" data-product-id="${product.id}">
                <div class="card product-card h-100 border-2"
                  onclick="tambahKeKeranjang('${product.id}', '${(product.name ?? '').replace(/'/g, "\\'")}', ${product.price}, '${product.image || ''}')">
                    <div class="card-body p-3">
                        <div class="product-image-box bg-light mb-2 rounded">
                            ${imageTag}
                        </div>
                        <p class="card-text text-muted small m-0">${product.category || '-'}</p>
                        <h6 class="card-title fw-bold">${product.name}</h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="badge bg-secondary-subtle text-dark">${product.stock} Pcs</span>
                            <span class="text-primary fw-bold">${formattedPrice}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // --- filter berdasarkan category_id menggunakan ALL_PRODUCTS ---
    function filterProducts(categoryId, clickedElement) {
        document.querySelectorAll('.category-item').forEach(item => item.classList.remove('active'));
        if (clickedElement) clickedElement.classList.add('active');

        const targetId = Number(categoryId || 0);
        const productGrid = document.getElementById('products-grid-container');
        const filteredProducts = targetId === 0 ? ALL_PRODUCTS : ALL_PRODUCTS.filter(p => Number(p.category_id) === targetId);

        productGrid.innerHTML = '';
        filteredProducts.forEach(p => productGrid.insertAdjacentHTML('beforeend', renderProductCard(p)));
    }

    function resetFilters() {
        document.getElementById('productSearch').value = '';
        filterProducts(0, document.querySelector('.category-item[data-category-id="0"]'));
    }

    function searchProducts() {
        const q = (document.getElementById('productSearch').value || '').toLowerCase();
        const productGrid = document.getElementById('products-grid-container');
        const filtered = ALL_PRODUCTS.filter(p => (p.name || '').toLowerCase().includes(q) || (p.category || '').toLowerCase().includes(q));
        productGrid.innerHTML = '';
        filtered.forEach(p => productGrid.insertAdjacentHTML('beforeend', renderProductCard(p)));
    }

    // --- order list / cart (sama seperti sebelumnya) ---
    function renderOrderList() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        orderItemsContainer.innerHTML = '';

        if (cart.length === 0) {
            orderItemsContainer.innerHTML = '<div class="text-center text-muted p-3">Keranjang kosong. Tambahkan produk!</div>';
            calculateTotal();
            return;
        }

        cart.forEach(item => {
            const imagePath = item.img || "{{ asset('img/placeholder-default.png') }}";
            const itemHtml = `
                <div class="list-group-item d-flex justify-content-between align-items-center px-0" data-id="${item.id}">
                    <div class="item-details d-flex align-items-center">
                        <img src="${imagePath}" alt="Product" class="rounded me-2" style="width:40px;height:40px;">
                        <div>
                            <span class="d-block small text-muted">${item.id}</span>
                            <p class="m-0 fw-bold small">${item.nama}</p>
                            <span class="text-primary fw-bold small">${formatRupiah(Number(item.harga || item.price || 0))}</span>
                        </div>
                    </div>
                    <div class="item-actions d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center small text-muted">
                            <i class="fas fa-minus-circle text-primary cursor-pointer me-1" onclick="updateQuantity('${item.id}', -1)"></i>
                            <span id="qty-${item.id}">${item.qty}</span>
                            <i class="fas fa-plus-circle text-primary cursor-pointer ms-1" onclick="updateQuantity('${item.id}', 1)"></i>
                        </div>
                        <i class="fas fa-pencil-alt text-secondary small cursor-pointer"></i>
                        <i class="fas fa-trash-alt text-danger small cursor-pointer" onclick="removeItem('${item.id}')"></i>
                    </div>
                </div>
            `;
            orderItemsContainer.insertAdjacentHTML('beforeend', itemHtml);
        });

        calculateTotal();
    }

    // --- cart operations (sama) ---
    window.tambahKeKeranjang = function(id, nama, harga, img) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let existing = cart.find(item => item.id == id);

        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id:id, nama:nama, harga: Number(harga), img: img, qty: 1 });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        renderOrderList();
        orderItemsContainer.scrollTop = orderItemsContainer.scrollHeight;
    };

    function updateQuantity(id, change) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let item = cart.find(i => i.id == id);
        if (item) {
            item.qty = Number(item.qty) + Number(change);
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id != id);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            renderOrderList();
        }
    }

    function removeItem(id) {
        if (confirm("Hapus item ini dari keranjang?")) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(i => i.id != id);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderOrderList();
        }
    }

    function clearAllItems() {
        if (confirm("Yakin ingin menghapus semua item dari keranjang?")) {
            localStorage.removeItem('cart');
            renderOrderList();
        }
    }

    // --- checkout submit (sama) ---
    checkoutButton.addEventListener('click', function () {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (cart.length === 0) {
            alert("Keranjang masih kosong!");
            return;
        }

        const namaCustomer = document.getElementById('customerNameInput').value || 'Umum';
        const discountValue = document.getElementById('discountInput').value || 0;
        const discountTypeValue = document.getElementById('discountType').value || 'percent';
        const paymentMethod = document.getElementById('paymentMethod').value || 'cash';

        const beforeDiscount = cart.reduce((sum, item) => sum + (Number(item.harga || item.price || 0) * Number(item.qty || 0)), 0);

        document.getElementById('inputNamaCustomer').value = namaCustomer;
        document.getElementById('inputGrandTotal').value = currentTotalNumber;
        document.getElementById('inputDiscount').value = discountValue;
        document.getElementById('inputJenisDiscount').value = discountTypeValue === 'percent' ? 'persen' : 'rupiah';
        document.getElementById('inputBeforeDiscount').value = beforeDiscount;
        document.getElementById('inputPaymentMethod').value = paymentMethod;
        document.getElementById('inputCartJson').value = JSON.stringify(cart);

        document.getElementById('checkoutForm').submit();
    });

    // --- inisialisasi halaman ---
    document.addEventListener('DOMContentLoaded', () => {
        renderOrderList();

        // jika ingin client-side render seluruh produk, uncomment baris di bawah ini
        // filterProducts(0, document.querySelector('.category-item[data-category-id="0"]'));

        // jika kamu tetap ingin menampilkan server-side loop saat pertama load,
        // cukup gunakan fungsi filter/search saat user interaksi (sudah siap).
    });
</script>
</body>
</html>
