@extends('layouts.app')

@section('content')
<!-- Added h-[calc(100vh-120px)] to restrict the total height perfectly -->
<div class="h-[calc(100vh-140px)] flex gap-6">
    
    <!-- Left Side: Product Grid -->
    <div class="flex-1 bg-white rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col overflow-hidden">
        <div class="p-5 border-b border-[#FCE4EC] flex justify-between items-center bg-[#FFF5F8] shrink-0">
            <h2 class="text-[20px] font-bold text-[#4A244A] font-serif-custom">Create New Order</h2>
            <div class="flex items-center bg-white rounded-xl px-4 py-2 w-[300px] border border-[#FCE4EC]">
                <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
                <input type="text" id="searchBar" onkeyup="filterProducts()" placeholder="Search makeup..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto p-5 custom-scrollbar min-h-0">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="productGrid">
                @foreach($products as $product)
                <div class="product-card bg-white border border-[#FCE4EC] rounded-xl p-4 cursor-pointer hover:shadow-md hover:border-[#F06292] transition group relative" 
                     data-name="{{ strtolower($product->name) }}"
                     onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock_quantity }})">
                    
                    <div class="w-10 h-10 bg-[#FFF0F5] text-[#F06292] rounded-lg flex items-center justify-center mb-3">
                        <i class="fa-solid fa-box-open text-[16px]"></i>
                    </div>
                    <h3 class="text-[13px] font-bold text-[#4A244A] leading-tight mb-1">{{ $product->name }}</h3>
                    <p class="text-[#F06292] font-bold text-[14px]">₱{{ number_format($product->price, 2) }}</p>
                    <p class="text-[10px] text-[#8D758B] mt-1">Stock: {{ $product->stock_quantity }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Side: Cart -->
    <div class="w-[400px] bg-white rounded-2xl shadow-sm border border-[#FCE4EC] flex flex-col overflow-hidden">
        <div class="p-5 border-b border-[#FCE4EC] bg-[#FFF5F8] shrink-0">
            <h2 class="text-[20px] font-bold text-[#4A244A] font-serif-custom">Current Order</h2>
        </div>

        <form action="/pos/checkout" method="POST" id="checkoutForm" class="flex-1 flex flex-col min-h-0">
            @csrf
            <input type="hidden" name="cart_data" id="cartDataInput">
            
            <div class="p-4 border-b border-[#FCE4EC] shrink-0">
                <label class="block text-[11px] font-bold text-[#8D758B] mb-1 uppercase tracking-wider">Customer</label>
                <select name="customer_id" required class="w-full bg-[#FFF5F8] border border-[#FCE4EC] text-[#4A244A] rounded-xl px-3 py-2 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px] cursor-pointer mb-4">
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>

                <label class="block text-[11px] font-bold text-[#8D758B] mb-1 uppercase tracking-wider">Quick Add Product</label>
                <select onchange="addFromDropdown(this)" class="w-full bg-white border border-[#FCE4EC] text-[#4A244A] rounded-xl px-3 py-2 outline-none focus:ring-2 focus:ring-[#F06292] text-[13px] cursor-pointer">
                    <option value="">-- Select to add --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock_quantity }}">
                            {{ $product->name }} - ₱{{ number_format($product->price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 🚀 FIXED SCROLLING HERE with min-h-0 and flex-1 -->
            <div class="flex-1 overflow-y-auto p-4 custom-scrollbar space-y-3 min-h-0" id="cartItems">
                <div class="text-center text-[#8D758B] text-[13px] mt-10" id="emptyCartMsg">
                    <i class="fa-solid fa-cart-shopping text-3xl mb-3 text-[#FCE4EC]"></i><br>
                    Click products or use the dropdown
                </div>
            </div>

            <div class="p-5 border-t border-[#FCE4EC] bg-[#FFF5F8] shrink-0">
                <div class="flex justify-between items-center mb-1 text-[12px] font-bold text-[#8D758B]">
                    <span>Subtotal:</span>
                    <span id="subtotalText">₱0.00</span>
                </div>
                <div class="flex justify-between items-center mb-4 text-[12px] font-bold text-[#8D758B]">
                    <span>VAT (12%):</span>
                    <span id="vatText">₱0.00</span>
                </div>
                <div class="flex justify-between items-center mb-5">
                    <span class="text-[16px] font-bold text-[#4A244A]">Total:</span>
                    <span class="text-[24px] font-bold text-[#F06292] font-serif-custom" id="totalText">₱0.00</span>
                </div>
                <button type="submit" onclick="prepareCheckout(event)" class="w-full bg-[#F06292] hover:bg-[#D81B60] text-white py-3 rounded-xl text-[14px] font-bold transition shadow-md disabled:opacity-50 disabled:cursor-not-allowed" id="checkoutBtn" disabled>
                    Submit Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let cart = [];

    function addFromDropdown(select) {
        if (!select.value) return;
        const option = select.options[select.selectedIndex];
        const id = parseInt(select.value);
        const name = option.getAttribute('data-name');
        const price = parseFloat(option.getAttribute('data-price'));
        const stock = parseInt(option.getAttribute('data-stock'));
        
        addToCart(id, name, price, stock);
        select.value = ""; 
    }

    function addToCart(id, name, price, maxStock) {
        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            if (existingItem.qty < maxStock) {
                existingItem.qty++;
            } else {
                alert("Cannot add more. Reached maximum stock.");
            }
        } else {
            cart.push({ id, name, price, qty: 1, maxStock });
        }
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function updateQty(id, change) {
        const item = cart.find(item => item.id === id);
        if (item) {
            item.qty += change;
            if (item.qty <= 0) {
                removeFromCart(id);
            } else if (item.qty > item.maxStock) {
                item.qty = item.maxStock;
                alert("Reached maximum stock.");
            }
        }
        renderCart();
    }

    function renderCart() {
        const cartContainer = document.getElementById('cartItems');
        const checkoutBtn = document.getElementById('checkoutBtn');
        
        cartContainer.innerHTML = '';
        let subtotal = 0;

        if (cart.length === 0) {
            cartContainer.innerHTML = `<div class="text-center text-[#8D758B] text-[13px] mt-10">
                <i class="fa-solid fa-cart-shopping text-3xl mb-3 text-[#FCE4EC]"></i><br>Click products or use the dropdown
            </div>`;
            checkoutBtn.disabled = true;
        } else {
            checkoutBtn.disabled = false;
            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                
                cartContainer.innerHTML += `
                    <div class="flex justify-between items-center bg-[#FFF5F8] p-3 rounded-xl border border-[#FCE4EC]">
                        <div class="flex-1">
                            <p class="text-[12px] font-bold text-[#4A244A] leading-tight">${item.name}</p>
                            <p class="text-[11px] text-[#F06292] font-bold mt-1">₱${item.price.toFixed(2)}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 flex items-center justify-center bg-white rounded border border-[#FCE4EC] text-[#8D758B] hover:text-[#F06292]">-</button>
                            <span class="text-[12px] font-bold text-[#4A244A] w-4 text-center">${item.qty}</span>
                            <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 flex items-center justify-center bg-white rounded border border-[#FCE4EC] text-[#8D758B] hover:text-[#F06292]">+</button>
                        </div>
                    </div>
                `;
            });
        }

        const vat = subtotal * 0.12;
        const total = subtotal + vat;

        document.getElementById('subtotalText').innerText = `₱${subtotal.toFixed(2)}`;
        document.getElementById('vatText').innerText = `₱${vat.toFixed(2)}`;
        document.getElementById('totalText').innerText = `₱${total.toFixed(2)}`;
    }

    function prepareCheckout(e) {
        if (cart.length === 0) {
            e.preventDefault();
            return;
        }
        document.getElementById('cartDataInput').value = JSON.stringify(cart);
        const btn = document.getElementById('checkoutBtn');
        btn.innerHTML = '<div class="spinner" style="display:inline-block"></div> Processing...';
        btn.classList.add('opacity-75', 'cursor-wait');
    }

    function filterProducts() {
        const input = document.getElementById('searchBar').value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');
        
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(input)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endsection