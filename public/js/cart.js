document.addEventListener("DOMContentLoaded", () => {
    const cartCountElement = document.getElementById("cart-count");
    const cartAddButtons = document.querySelectorAll(".cart-add");
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;
    const toastElement = document.getElementById("cartToast");

    // Debug: Check if toast element exists
    if (!toastElement) {
        console.error("Toast element #cartToast not found in the DOM.");
        return;
    }

    const toastBody = toastElement.querySelector(".toast-body");
    const toast = new bootstrap.Toast(toastElement, {
        animation: true,
        autohide: true,
        delay: 3000,
    });

    // Debug: Log toast initialization
    console.log("Toast initialized:", toast);

    // Fetch cart count from server
    const fetchCartCount = async () => {
        try {
            const response = await fetch("/cart/count", {
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            });
            const data = await response.json();
            cartCountElement.textContent = data.count > 0 ? data.count : "";
            console.log("Cart count fetched:", data.count);
        } catch (error) {
            console.error("Error fetching cart count:", error);
            cartCountElement.textContent = "";
        }
    };

    // Show toast notification
    const showToast = (message, isError = false) => {
        if (!toastBody) {
            console.error("Toast body not found.");
            return;
        }
        toastBody.textContent = message;
        toastBody.classList.remove("bg-success", "bg-danger", "text-white");
        if (isError) {
            toastBody.classList.add("bg-danger", "text-white");
        } else {
            toastBody.classList.add("bg-success", "text-white");
        }
        console.log("Showing toast:", message, "isError:", isError);
        toast.show();
    };

    // Add item to cart
    const addToCart = async (productId) => {
        try {
            console.log("Adding to cart, product ID:", productId);
            const response = await fetch(`/cart/add/${productId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken,
                },
            });
            const data = await response.json();
            console.log("Add to cart response:", data);
            if (response.ok) {
                cartCountElement.textContent = data.count > 0 ? data.count : "";
                showToast(data.message || "Item added to cart!");
            } else {
                if (response.status === 401) {
                    showToast("Please log in to add items to the cart.", true);
                } else {
                    showToast(
                        data.message || "Failed to add item to cart.",
                        true
                    );
                }
            }
        } catch (error) {
            console.error("Error adding to cart:", error);
            showToast("Error adding to cart. Please try again.", true);
        }
    };

    // Attach click event to cart buttons
    cartAddButtons.forEach((button) => {
        button.addEventListener("click", () => {
            const productId = button.getAttribute("data-product-id");
            console.log("Cart button clicked, product ID:", productId);
            addToCart(productId);
        });
    });

    // Initial fetch
    fetchCartCount();

    // Refresh count periodically (every 10 seconds)
    setInterval(fetchCartCount, 10000);
});
