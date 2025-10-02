<x-layout>
    <x-nav></x-nav>

    <style>
        form {
            max-width: 700px;
            margin: 80px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            font-family: Arial, sans-serif;
        }

        form h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #444;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #0fb2e3;
            outline: none;
            box-shadow: 0 0 4px rgba(15, 178, 227, 0.4);
        }

        textarea {
            resize: none;
            min-height: 80px;
        }

        .btn {
            width: 100%;
            background: #0fb2e3;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #0a92bd;
        }

        /* Responsive */
        @media (max-width: 700px) {
            form {
                margin: 50px 15px;
                padding: 20px;
            }
        }

        .flex-row {
            display: flex;
            gap: 15px;
        }

        .flex-row .form-group {
            flex: 1;
        }
    </style>

    <form action="{{ route('checkoutproduct') }}" method="POST">
        @csrf
        <h2>Checkout</h2>

        <div class="flex-row">
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" name="first_name" id="first_name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" name="last_name" id="last_name" required>
            </div>
        </div>

        <div class="form-group">
            <label for="country">Country / Region *</label>
            <select name="country" id="country" required>
                <option value="Lebanon" selected>Lebanon</option>
            </select>
        </div>

        <div class="form-group">
            <label for="street_address">Street Address *</label>
            <input type="text" name="street_address" id="street_address" placeholder="House number and street name" required>
        </div>

        <div class="form-group">
            <label for="town_city">Town / City *</label>
            <input type="text" name="town_city" id="town_city" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="text" name="phone" id="phone" required>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
        </div>

        <button type="submit" class="btn">CHECKOUT</button>
    </form>
</x-layout>
