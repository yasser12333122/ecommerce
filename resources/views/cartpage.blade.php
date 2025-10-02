<x-nav></x-nav>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
body {
    background: #ddd;
    min-height: 100vh;
    display: flex;
    font-family: sans-serif;
    font-size: 0.8rem;
    font-weight: bold;
}
.card {
    margin: auto;
    max-width: 950px;
    width: 90%;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.19);
    border-radius: 1rem;
    border: transparent;
}
.cart {
    background-color: #fff;
    padding: 4vh 5vh;
    border-bottom-left-radius: 1rem;
    border-top-left-radius: 1rem;
}
.summary {
    background-color: #ddd;
    border-top-right-radius: 1rem;
    border-bottom-right-radius: 1rem;
    padding: 4vh;
    color: #414141;
}
.row {
    margin: 0;
}
.title {
    margin-bottom: 5vh;
}
.title b {
    font-size: 1.5rem;
}
.main {
    margin: 0;
    padding: 2vh 0;
    width: 100%;
}
.col-2, .col {
    padding: 0 1vh;
}
a {
    padding: 0 1vh;
    color: black;
}
a:hover {
    text-decoration: none;
}
.close {
    margin-left: auto;
    font-size: 0.7rem;
}
.cart-product-image {
    width: 3.5rem;
    height: 3.5rem;
    object-fit: cover;
    border-radius: 4px;
}
.back-to-shop {
    margin-top: 4.5rem;
}
h5 {
    margin-top: 4vh;
}
hr {
    margin-top: 1.25rem;
}
form {
    padding: 2vh 0;
}
select, input {
    border: 1px solid rgba(0,0,0,.137);
    padding: 1vh;
    margin-bottom: 4vh;
    outline: none;
    width: 100%;
    background-color: #f7f7f7;
}
#code {
    background-image: linear-gradient(to left, rgba(255,255,255,.253), rgba(255,255,255,.185)), url("https://img.icons8.com/small/16/000000/long-arrow-right.png");
    background-repeat: no-repeat;
    background-position-x: 95%;
    background-position-y: center;
}
.btn {
    background-color: #000;
    border-color: #000;
    color: white;
    width: 100%;
    font-size: 0.7rem;
    margin-top: 4vh;
    padding: 1vh;
    border-radius: 0;
}
.btn:focus {
    outline: none;
    box-shadow: none;
}
.btn:hover {
    color: white;
}
.product-details {
    font-size: 0.75rem;
    color: #555;
}
.card{
    margin-top: 120px;
    font-size: 14px;
}

/* Responsive fixes */
@media (max-width: 768px) {
    .cart, .summary {
        padding: 2vh;
    }

    .main {
        text-align: center;
    }

    .cart-product-image {
      width: 100%;
      max-width: 40px;
    }

    .col-2, .col {
        padding: 1vh 0;
        text-align: center;
    }

    .product-details {
        font-size: 0.7rem;
    }

    .back-to-shop {
        margin-top: 2rem;
    }

}
.product-details{
    font-size: 14px;
}
.xx{
    font-size: 32px;
    color: red;
    cursor: pointer;

}
</style>
</head>
<body>

<div class="card">
    <div class="row">
        <div class="col-md-8 cart">
            <div class="title">
                <div class="row">
                    <div class="col"><h4><b>Shopping Cart</b></h4></div>
                    <br>
                    @if (session('success'))
    <div class="alert alert-success" style="margin-top: 20px;">
        {{ session('success') }}
    </div>
@endif
                    <div class="col align-self-center text-right text-muted">{{ count($cart) }} items</div>
                </div>
            </div>

            <!-- Loop through cart items -->
            @foreach ($cart as $id => $item)
            <div class="row border-top border-bottom py-3">
                <div class="row main align-items-center w-100">
                    <div class="col-2 text-center">
                        <img src="{{ asset('images/products/' . $item['image']) }}" alt="{{ $item['name'] }}" class="cart-product-image">
                    </div>
                    <div class="col">
                        <div class="row text-muted small">{{ $item['category'] ?? 'Product' }}</div>
                        <div class="row font-weight-bold">{{ $item['name'] }}</div>
                        <div class="row product-details">
                            Color: {{ $item['color'] }} | Storage: {{ $item['storage'] }}
                        </div>
                    </div>
                    <div class="col text-center">
                        <a href="#" class="decrease text-decoration-none">-</a>
                        <a href="#" class="border px-2 text-decoration-none">{{ $item['quantity'] }}</a>
                        <a href="#" class="increase text-decoration-none">+</a>
                    </div>
                    <div class="col text-right">
                        &dollar;{{ $item['price'] }}
                    </div>
                   <div class="xx">
    <form action="{{ route('removeproductfromcart', $id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="text-danger border-0 bg-transparent p-0" style="font-size: 32px; cursor: pointer;">&times;</button>
    </form>
</div>

                </div>
            </div>
            @endforeach

            <div class="back-to-shop mt-4">
                <a href="{{route('homepage')}}" class="text-decoration-none">&leftarrow;</a>
                 <a href="{{route('homepage')}}" class="text-decoration-none">  <span class="text-muted" style="font-size:22px; color:rgb(36, 184, 179)" >Back to shop</span></a>

            </div>
        </div>

        <!-- Summary -->
        <div class="col-md-4 summary">
            <div><h5><b>Summary</b></h5></div>
            <hr>
            <div class="row">
                <div class="col" style="padding-left:0;">ITEMS {{ count($cart) }}</div>
                <div class="col text-right">
                    &dollar;
                    @php
                        $total = 0;
                        foreach($cart as $item) {
                            $total += $item['price'] * $item['quantity'];
                        }
                        echo number_format($total, 2);
                    @endphp
                </div>
            </div>
            <form>
                <p>SHIPPING</p>
                <select class="form-control">
                    <option class="text-muted">Delivery to all lebanon- &dollar;4.00</option>
                </select>

            </form>
            <div class="row" style="border-top: 1px solid rgba(0,0,0,.1); padding: 2vh 0;">
                <div class="col">TOTAL PRICE</div>
                <div class="col text-right">
                    &euro;{{ number_format($total + 5, 2) }}
                </div>
            </div>
            <form action="{{ route('checkout') }}" method="get">
    @csrf
    <button type="submit" class="btn">CHECKOUT</button>
</form>

        </div>
    </div>
</div>

<!-- jQuery and Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Increase quantity
    $('.increase').on('click', function(e) {
        e.preventDefault();

        // Find the quantity display element
        const quantityElement = $(this).siblings('a.border');
        let currentQuantity = parseInt(quantityElement.text());

        // Update quantity
        currentQuantity += 1;
        quantityElement.text(currentQuantity);

        // Update the total price in summary
        updateCartSummary();
    });

    // Decrease quantity
    $('.decrease').on('click', function(e) {
        e.preventDefault();

        // Find the quantity display element
        const quantityElement = $(this).siblings('a.border');
        let currentQuantity = parseInt(quantityElement.text());

        // Don't allow quantity to go below 1
        if (currentQuantity > 1) {
            currentQuantity -= 1;
            quantityElement.text(currentQuantity);

            // Update the total price in summary
            updateCartSummary();
        }
    });

    // Function to update cart summary
    function updateCartSummary() {
        let itemCount = 0;
        let subtotal = 0;

        // Loop through each cart item
        $('.main').each(function() {
            const quantity = parseInt($(this).find('a.border').text());
            const priceText = $(this).find('.col.text-right').text();
            const price = parseFloat(priceText.replace('$', ''));

            itemCount += quantity;
            subtotal += price * quantity;
        });

        // Update item count
        $('.text-muted').first().text(itemCount + ' items');

        // Update subtotal
        $('.summary .row .col.text-right').first().html('&dollar;' + subtotal.toFixed(2));

        // Update total price (subtotal + shipping)
        const shipping = 5.00;
        const total = subtotal + shipping;
        $('.summary .row .col.text-right').last().html('&euro;' + total.toFixed(2));
    }
});
</script>
</body>
</html>
