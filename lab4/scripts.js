document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    let cartState = {}; 

    function updateCart() {
        checkboxes.forEach(function (checkbox) {
            const itemId = checkbox.value;

            if (checkbox.checked) {
                if (!cartState[itemId]) {
                    cartState[itemId] = 1; 
                }
            } else {
                delete cartState[itemId];
            }
        });

        sendCartData();
    }

    function sendCartData() {
        const data = `data=${JSON.stringify(cartState)}`;
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "calc_cart.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send(data);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText); 

                const errorBlock = document.getElementById("cart-error");
                if (response.error) {
                    errorBlock.textContent = response.error;
                    errorBlock.style.display = "block"; 
                }
                 else {
                    errorBlock.textContent = ""; 
                    errorBlock.style.display = "none"; 
                }

                if (response.cartHtml) {
                    document.getElementById("cart-items").innerHTML = response.cartHtml;
                    attachListeners();
                }
            }
        };
    }

    function attachListeners() {
        document.querySelectorAll('.cart-item-quantity').forEach(input => {
            input.addEventListener("change", function () {
                const itemId = input.dataset.id;
                const newQuantity = input.value;

                cartState[itemId] = newQuantity;

                sendCartData();
            });
        });
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener("change", updateCart);
    });
});