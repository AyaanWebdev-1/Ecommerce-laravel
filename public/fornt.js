   <script>
        // Navbar fixed on scroll logic
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) { // Adjust this value as needed
                navbar.classList.add('navbar-fixed');
            } else {
                navbar.classList.remove('navbar-fixed');
            }
        });

        // Mobile menu toggle
        const menuButton = document.getElementById('menu-button');
        const navLinks = document.getElementById('nav-links');

        menuButton.addEventListener('click', () => {
            navLinks.classList.toggle('hidden');
            navLinks.classList.toggle('flex');
            navLinks.classList.toggle('flex-col');
        });

        // Cart functionality
        const cart = new Map(); // Stores { productId: { name, price, quantity } }
        const cartQuantityElement = document.getElementById('cart-quantity');
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        const cartLink = document.getElementById('cart-link');
        const cartForm = document.getElementById('cart-form');

        // Function to update the cart quantity display in the navbar
        function updateCartDisplay() {
            let totalItemsInCart = 0;
            for (const item of cart.values()) {
                totalItemsInCart += item.quantity;
            }
            cartQuantityElement.textContent = totalItemsInCart;
        }

        addToCartButtons.forEach(button => {
            button.addEventListener('click', () => {
                const productId = button.dataset.productId;
                const productName = button.dataset.productName;
                const productPrice = parseFloat(button.dataset.productPrice);

                if (cart.has(productId)) {
                    const existingProduct = cart.get(productId);
                    existingProduct.quantity++;
                    cart.set(productId, existingProduct);
                } else {
                    cart.set(productId, {
                        name: productName,
                        price: productPrice,
                        quantity: 1
                    });
                }

                updateCartDisplay();
                console.log('Current Cart:', Array.from(cart.values()));
            });
        });

        // Event listener for the cart icon to submit the form
        cartLink.addEventListener('click', (event) => {
            event.preventDefault();

            cartForm.innerHTML = ''; // Clear any existing hidden inputs

            cart.forEach((product, productId) => {
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `cartItems[${productId}][id]`;
                idInput.value = productId;
                cartForm.appendChild(idInput);

                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = `cartItems[${productId}][name]`;
                nameInput.value = product.name;
                cartForm.appendChild(nameInput);

                const priceInput = document.createElement('input');
                priceInput.type = 'hidden';
                priceInput.name = `cartItems[${productId}][price]`;
                priceInput.value = product.price;
                cartForm.appendChild(priceInput);

                const quantityInput = document.createElement('input');
                quantityInput.type = 'hidden';
                quantityInput.name = `cartItems[${productId}][quantity]`;
                quantityInput.value = product.quantity;
                cartForm.appendChild(quantityInput);
            });

            const formData = new FormData(cartForm);
            console.log('Form submitted with cart data:', formData);

            // Ajax code to send data
            $.ajax({
                type: "POST",
                // IMPORTANT: Replace 'YOUR_LARAVEL_CART_SUBMIT_ROUTE' with your actual Laravel route name or URL.
                // The original code `{{route('/cart-submit')}}` is Laravel Blade syntax and won't work directly in plain HTML.
                url: "{{route('/cart-submit')}}",
                data: formData,
                headers: {
                    // IMPORTANT: Replace 'YOUR_LARAVEL_CSRF_TOKEN_HERE' with the actual CSRF token from Laravel.
                    // The original code `{{csrf_token()}}` is Laravel Blade syntax.
                    'X-CSRF-TOKEN': "{{csrf_token()}}"
                },
                processData: false,
                contentType: false,
                success: function (response) {
                    console.log('Cart submission successful:', response);
                    // Add your success handling here (e.g., show a success message)
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error('Cart submission failed:', textStatus, errorThrown, jqXHR.responseJSON);
                    // Add your error handling here (e.g., show an error message)
                }
            });
        });

        // Initialize cart display on load
        updateCartDisplay();
    </script>
