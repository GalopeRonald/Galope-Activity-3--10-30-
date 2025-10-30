
const themeButton = document.getElementById("themeButton");
if (themeButton) {
  const currentTheme = localStorage.getItem("theme");
  if (currentTheme === "dark") {
    document.body.classList.add("dark-mode");
    themeButton.textContent = "☀️";
  }
  themeButton.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");
    const isDark = document.body.classList.contains("dark-mode");
    themeButton.textContent = isDark ? "☀️" : "🌙";
    localStorage.setItem("theme", isDark ? "dark" : "light");
  });
}
 

let cart = JSON.parse(localStorage.getItem("cart")) || [];
 

const addCartButtons = document.querySelectorAll(".add-cart");
if (addCartButtons) {
  addCartButtons.forEach(button => {
    button.addEventListener("click", () => {
      const name = button.getAttribute("data-product");
      const price = parseFloat(button.getAttribute("data-price"));
      cart.push({ name, price });
      localStorage.setItem("cart", JSON.stringify(cart));
      alert(`${name} added to cart!`);
    });
  });
}
 
function displayCart() {
  const cartItems = document.getElementById("cartItems");
  const cartTotal = document.getElementById("cartTotal");
  const cartMessage = document.getElementById("cartMessage");
 
  if (!cartItems || !cartTotal) return;
 
  cartItems.innerHTML = "";
  let total = 0;
 
  if (cart.length === 0) {
    cartMessage.textContent = "Your cart is empty.";
    cartTotal.textContent = "₱0";
    return;
  }
 
  cart.forEach(item => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${item.name}</td>
      <td>₱${item.price.toLocaleString()}</td>
    `;
    cartItems.appendChild(row);
    total += item.price;
  });
 
  cartTotal.textContent = "₱" + total.toLocaleString();
  cartMessage.textContent = "";
}
 

const clearCartBtn = document.getElementById("clearCartBtn");
if (clearCartBtn) {
  clearCartBtn.addEventListener("click", () => {
    localStorage.removeItem("cart");
    cart = [];
    displayCart();
    alert("Cart cleared!");
  });
}
 

displayCart();
 

const loginForm = document.getElementById("loginForm");
const loginMessage = document.getElementById("loginMessage");
 
if (loginForm) {
  loginForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();
    if (username === "admin" && password === "1234") {
      loginMessage.style.color = "green";
      loginMessage.textContent = "✅ Login successful! Welcome, Admin.";
    } else {
      loginMessage.style.color = "red";
      loginMessage.textContent = "❌ Invalid username or password.";
    }
    loginForm.reset();
  });
}