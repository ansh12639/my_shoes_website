document.addEventListener("DOMContentLoaded", () => {
  updateCartCount();
});

const urlParams = new URLSearchParams(window.location.search);
const productId = urlParams.get("product_id");

const loadingEl = document.getElementById("loading");
const errorEl = document.getElementById("error-message");
const container = document.getElementById("product-container");

function showLoading() {
  loadingEl.style.display = "block";
  errorEl.style.display = "none";
  container.style.display = "none";
}

function showError(message) {
  loadingEl.style.display = "none";
  errorEl.style.display = "block";
  errorEl.textContent = message;
  container.style.display = "none";
}

function showProduct(data) {
  loadingEl.style.display = "none";
  errorEl.style.display = "none";
  container.style.display = "flex";

  container.innerHTML = `
    <img src="${data.image_path}" alt="${data.product_name}">
    <div class="info">
        <h3>${data.product_name}</h3>
        <p><small>${data.product_info}</small></p>
        <p><strong>Description:</strong> ${data.product_description}</p>
        <p><strong>Price:</strong> Rs${data.product_price}</p>
        <br>
        <button id="add-to-cart" class="add-to-cart-button" data-id="${data.product_id}">Add to Cart</button>
    </div>
  `;

  const addToCartButton = document.getElementById("add-to-cart");
  addToCartButton.addEventListener("click", () => {
    const productId = addToCartButton.getAttribute("data-id");
    const quantity = 1;

    fetch("check_login.php")
      .then((response) => response.json())
      .then((result) => {
        if (result.loggedIn) {
          fetch("add_to_cart.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify({ product_id: productId, quantity: quantity }),
          })
            .then((response) => response.json())
            .then((result) => {
              if (result.success) {
                updateCartCount();
                setTimeout(() => {
                  window.location.href = `cart_onclick.php`;
                }, 500);
              } else {
                showToast("Failed to add product to cart.");
              }
            })
            .catch((error) => {
              console.error("Error adding to cart:", error);
              showToast("Error adding to cart.");
            });
        } else {
          window.location.href = "login.html";
        }
      })
      .catch((error) => {
        console.error("Error checking login status:", error);
        showToast("Error checking login status.");
      });
  });
}

function showToast(message) {
  let toast = document.createElement("div");
  toast.textContent = message;
  toast.style.position = "fixed";
  toast.style.bottom = "20px";
  toast.style.left = "50%";
  toast.style.transform = "translateX(-50%)";
  toast.style.backgroundColor = "#bb1e1e";
  toast.style.color = "white";
  toast.style.padding = "10px 20px";
  toast.style.borderRadius = "8px";
  toast.style.zIndex = "1000";
  toast.style.opacity = "0";
  toast.style.transition = "opacity 0.5s ease";

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = "1";
  }, 100);
  setTimeout(() => {
    toast.style.opacity = "0";
    setTimeout(() => {
      document.body.removeChild(toast);
    }, 500);
  }, 3000);
}

if (productId) {
  showLoading();
  fetch(`getProductById.php?product_id=${productId}`)
    .then((response) => response.json())
    .then((data) => {
      if (!data.error) {
        showProduct(data);
      } else {
        showError("Product not found.");
      }
    })
    .catch(() => {
      showError("Failed to load product details.");
    });
} else {
  showError("Product ID is missing.");
}

function updateCartCount() {
  fetch("get_cart_count.php")
    .then((response) => response.json())
    .then((data) => {
      const cartCountElement = document.querySelector(".cartcount");
      if (cartCountElement) {
        cartCountElement.textContent = data.count;
      }
    })
    .catch((error) => {
      console.error("Error fetching cart count:", error);
    });
}
