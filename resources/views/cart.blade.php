<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <!-- Google Fonts for a modern, clean look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* General body and typography styles for a clean foundation */
        :root {
            --primary-bg: #ffffff;
            --secondary-bg: #e9ecef;
            --tertiary-bg: #f8f9fa;
            --text-light: #343a40;
            --text-dark: #6c757d;
            --accent-color: #007bff;
            --accent-hover: #0056b3;
            --border-color: #ced4da;
            --input-bg: #f1f3f5;
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--tertiary-bg);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1000px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: var(--primary-bg);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            flex-grow: 1;
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            color: var(--text-light);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--secondary-bg);
            padding-bottom: 0.5rem;
        }

        /* Cart Table Styles */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }

        .cart-table th, .cart-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--secondary-bg);
        }

        .cart-table thead {
            background-color: var(--secondary-bg);
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Order Summary Section */
        .order-summary-details {
            border: 1px solid var(--secondary-bg);
            border-radius: 8px;
            padding: 1.5rem;
        }

        .order-summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .order-summary-item.total {
            font-size: 1.25rem;
            font-weight: 700;
            padding-top: 1rem;
            border-top: 1px dashed var(--border-color);
        }

        /* Action Buttons */
        .table-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 2rem;
            gap: 1rem;
        }

        .continue-shopping-btn, .checkout-btn {
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .continue-shopping-btn {
            background-color: var(--secondary-bg);
            color: var(--text-light);
        }

        .continue-shopping-btn:hover {
            background-color: var(--accent-color);
            color: var(--primary-bg);
        }

        .checkout-btn {
            background-color: var(--accent-color);
            color: var(--primary-bg);
            border: none;
            cursor: pointer;
        }

        .checkout-btn:hover {
            background-color: var(--accent-hover);
        }

        /* Responsive design for smaller screens */
        @media (max-width: 768px) {
            .container {
                margin: 2rem 1rem;
                padding: 1rem;
            }

            .cart-table {
                font-size: 0.9rem;
            }

            .cart-table th, .cart-table td {
                padding: 0.75rem;
            }

            .cart-item-image {
                width: 60px;
                height: 60px;
            }

            .table-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .continue-shopping-btn, .checkout-btn {
                width: 100%;
                text-align: center;
                margin-left: 0;
                margin-top: 1rem;
            }
            input{
                border:none;
                width:100%;
                font-size: medium;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="main-title">Your Shopping Cart</h2>

        <h3 class="section-title">Order Summary</h3>
        <table class="cart-table">
            <thead style="width: 100%">
                <tr>
                    
                    <th>Product</th>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sample cart items -->
                {{-- @dd($carts) --}}
                <form action="{{route('paypal')}}" method="POST">
                @csrf
                @foreach ($carts as $cart)
                    <tr>
                    <td><img src="https://placehold.co/80x80/f8f9fa/343a40?text=Headphones" alt="Headphones" class="cart-item-image"></td>
                    <td><input type="text" style="border: none;font-size: medium;
                padding: 10px;" placeholder="{{$cart['name']}}" readonly name="product[]" value="{{$cart['name']}}"></td>
                    <td><input type="text" style="border: none;font-size: medium;
                padding: 10px;" placeholder="{{$cart['quantity']}}" readonly name="quantity[]" value="{{$cart['quantity']}}"></td>
                    <td><input type="text" style="border: none;font-size: medium;
                padding: 10px;width:50%;" placeholder="{{$cart['price']}}" readonly name="price[]" value="{{$cart['price']}}"></td>
                    <td></td>
                   
                </tr>
                @endforeach

            </tbody>
        </table>
        <div class="order-summary-details">
            <div class="order-summary-item">
                <span>Subtotal:</span>

                <span>$
                    @php
                $sub_total=0;
                    foreach ($carts as $cart)
                     {
                    $sub_total=$sub_total+$cart['price'];
                    }
                echo $sub_total;
                @endphp

                </span>
            </div>
            <div class="order-summary-item">
                <span>Shipping:</span>
                <span>$15.00</span>
            </div>
            <div class="order-summary-item total">
                <span>Total:</span>
                @php
                $shipping=15;
                    $total=$sub_total+$shipping;
                @endphp
                <span> <input type="text" name="total_price" value="${{$total}}" style="border: none;padding:10px;font-size:large;width:50%;" readonly/></span>
            </div>
        </div>
        <div class="table-actions">
            <a href="#" class="continue-shopping-btn">Continue Shopping</a>
            
                <button class="checkout-btn" type="submit">Proceed to Checkout</button>
            </form>

        </div>
    </div>
</body>
</html>
