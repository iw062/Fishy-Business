const cartEl = document.querySelector("#cart");
const statusEl = document.querySelector("#catalogStatus");
const resultEl = document.querySelector("#checkoutResult");
const subtotalEl = document.querySelector("#subtotal");
const checkoutBtn = document.querySelector("#checkoutBtn");

let products = [];
let cart = [];

try {
    const saved = JSON.parse(localStorage.getItem("fishy_cart") || "[]");

    if (Array.isArray(saved)) {
        cart = saved.filter(item => Number.isInteger(item.id) && Number.isInteger(item.quantity) && item.quantity > 0);
    }
} catch {
    cart = [];
}

const money = value => "$" + Number(value).toFixed(2);

function saveCart() {
    localStorage.setItem("fishy_cart", JSON.stringify(cart));
}

function renderCart() {
    cartEl.replaceChildren();

    let estimated = 0;

    for (const item of cart) {
        const product = products.find(p => p.id === item.id);

        const row = document.createElement("div");
        row.className = "cart-row";

        const info = document.createElement("div");
        info.className = "product-info";

        const image = document.createElement("img");

        if (product && product.imagename) {
            image.src = "../" + product.imagename;
            image.alt = product.name;
            info.append(image);
        }

        const details = document.createElement("div");

        const name = document.createElement("span");
        name.textContent = product ? product.name : `Product #${item.id}`;

        const price = document.createElement("p");
        price.className = "product-price";

        if (product) {
            price.textContent = money(product.price) + " " + (product.priceunit || "");
        }

        details.append(name, price);
        info.append(details);

        const qty = document.createElement("input");
        qty.type = "number";
        qty.min = "0";
        qty.max = "20";
        qty.value = item.quantity;
        qty.setAttribute("aria-label", `Quantity for ${name.textContent}`);

        qty.addEventListener("change", () => {
            const n = Number(qty.value);

            if (!Number.isInteger(n) || n < 0 || n > 20) {
                renderCart();
                return;
            }

            if (n === 0) {
                cart = cart.filter(x => x.id !== item.id);
            } else {
                item.quantity = n;
            }

            saveCart();
            renderCart();
        });

        const total = document.createElement("span");
        total.className = "line-total";

        if (product) {
            total.textContent = money(Number(product.price) * item.quantity);
        }

        row.append(info, qty, total);
        cartEl.append(row);

        if (product) {
            estimated += Number(product.price) * item.quantity;
        }
    }

    if (cart.length === 0) {
        cartEl.textContent = "Your cart is empty.";
    }

    subtotalEl.textContent = `Estimated subtotal: ${money(estimated)}`;
}

async function checkout() {
    resultEl.className = "";
    resultEl.textContent = "Checking your cart...";
    checkoutBtn.disabled = true;

    try {
        const items = cart.map(item => ({
            id: item.id,
            quantity: item.quantity
        }));

        const response = await fetch("checkout.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({items: items})
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.error || "Checkout could not be verified.");
        }

        resultEl.className = "success";
        resultEl.replaceChildren();

        const heading = document.createElement("h3");
        heading.textContent = "Verified checkout summary";

        const summary = document.createElement("div");
        summary.className = "summary";

        for (const item of result.items) {
            const line = document.createElement("p");
            line.textContent = `${item.name} × ${item.quantity}: ${money(item.lineTotal)}`;
            summary.append(line);
        }

        const line = document.createElement("p");
        line.textContent = `Total: ${money(result.total)}`;
        summary.append(line);

        resultEl.append(heading, summary);

    } catch (error) {
        resultEl.className = "error";
        resultEl.textContent = error.message;

    } finally {
        checkoutBtn.disabled = false;
    }
}

async function loadProducts() {
    try {
        const response = await fetch("products.php", {cache: "no-store"});
        const data = await response.json();

        if (!response.ok || !data.success || !Array.isArray(data.products)) {
            throw new Error(data.error || "Catalog unavailable");
        }

        products = data.products;
        statusEl.textContent = "";
        renderCart();

    } catch (error) {
        statusEl.className = "error";
        statusEl.textContent = `Could not load products: ${error.message}`;
    }
}

checkoutBtn.addEventListener("click", checkout);

loadProducts();