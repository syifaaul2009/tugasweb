<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Keranjang Belanja</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Quicksand', sans-serif;
      background-color: #d8ddf4ff;
      color: #444;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #f9f9f9ff;
    }
    .cart-container {
      max-width: 800px;
      margin: 30px auto;
      background-color: #fff6fa;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 20px 30px;
    }
    ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    li {
      padding: 12px;
      margin-bottom: 12px;
      background-color: #ffe3eb;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }
    .item-name {
      font-weight: 600;
      color: #d36b9a;
    }
    .item-details {
      font-size: 14px;
      color: #666;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .qty-btn {
      background-color: #d36b9a;
      border: none;
      color: white;
      font-weight: 600;
      padding: 2px 8px;
      border-radius: 4px;
      cursor: pointer;
      user-select: none;
      transition: background-color 0.2s ease;
    }
    .qty-btn:hover {
      background-color: #b05877;
    }
    .qty-display {
      min-width: 24px;
      text-align: center;
      font-weight: 600;
      color: #d36b9a;
    }
    .empty-message {
      text-align: center;
      font-size: 18px;
      color: #999;
    }
    .total {
      text-align: right;
      font-size: 18px;
      margin-top: 20px;
      color: #d36b9a;
      font-weight: 600;
    }
    #checkout-btn {
      display: block;
      margin: 20px auto 0 auto;
      background-color: #d36b9a;
      color: white;
      font-weight: 600;
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      transition: background-color 0.3s ease;
    }
    #checkout-btn:disabled {
      background-color: rgba(207, 228, 248, 1);
      cursor: not-allowed;
    }
    #checkout-btn:hover:not(:disabled) {
      background-color: #b05877;
    }
  </style>
</head>
<body>

  <h1>Keranjang Belanja Anda</h1>

  <div class="cart-container" id="cart-container">
    <!-- Konten keranjang akan diisi lewat JavaScript -->
  </div>

  <button id="checkout-btn">Checkout</button>
  <a href="login.php"></a>

  <script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const container = document.getElementById('cart-container');
    const checkoutBtn = document.getElementById('checkout-btn');

    function renderCart() {
      if (cart.length === 0) {
        container.innerHTML = <p class="empty-message">Keranjang kosong. Ayo belanja dulu!</p>;
        checkoutBtn.disabled = true;
        return;
      }

      let total = 0;
      let html = "<ul>";

      cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;

        html += `
          <li>
            <div>
              <div class="item-name">${item.name}</div>
              <div class="item-details">
                Rp ${item.price.toLocaleString()} × 
                <button class="qty-btn" onclick="changeQuantity(${index}, -1)">-</button>
                <span class="qty-display">${item.quantity}</span>
              </div>
            </div>
            <div>Rp ${itemTotal.toLocaleString()}</div>
          </li>
        `;
      });

      html += "</ul>";
      html += <div class="total">Total: Rp ${total.toLocaleString()}</div>;
      container.innerHTML = html;

      checkoutBtn.disabled = cart.length === 0;
    }

    function changeQuantity(index, delta) {
      cart[index].quantity += delta;
      if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
      }
      localStorage.setItem('cart', JSON.stringify(cart));
      renderCart();
    }

    function isLoggedIn() {
      return localStorage.getItem('loggedIn') === 'true';
    }

    // Redirect ke log.php atau payment.php saat checkout
    checkoutBtn.addEventListener('click', () => {
      if (!isLoggedIn()) {
        window.location.href = 'login.php';
      } else {
        window.location.href = 'payment.php';
      }
    });

    // Tampilkan isi keranjang saat halaman dimuat
    renderCart();
  </script>
</body>
</html>