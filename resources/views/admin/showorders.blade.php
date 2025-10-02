
<x-nav></x-nav>
<style>
.container21 {
    max-width: 1000px;
    margin: 150px auto;
    padding: 20px;
    font-family: 'Arial', sans-serif;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.table {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background-color: #fca311;
    color: #fff;
}

.table th, .table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.table th {
    font-weight: 600;
}



.table ul {
    padding-left: 15px;
    margin: 0;
}

.table ul li {
    list-style-type: disc;
    margin-bottom: 5px;
}

@media (max-width: 768px) {
    .table thead {
        display: none;
    }
    .table, .table tbody, .table tr, .table td {
        display: block;
        width: 100%;
    }
    .table tr {
        margin-bottom: 15px;
        border-bottom: 2px solid #f1f1f1;
    }
    .table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: 600;
    }
}
</style>


<div class="container21 mt-5">
    <h2>All Orders</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#ID</th>
                <th>Customer</th>
                <th>Number</th>
                <th>Total</th>
                <th>Items</th>
                <th>Placed At</th>
                <th>check order</th>
                <th>delete order</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->name }} <br> {{ $order->email }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>
                        <ul>
                           @foreach($order->items as $item)
    <li>
        {{ $item->product_name }}
        @if($item->color) - Color: {{ $item->color }}@endif
        @if($item->storage) - Storage: {{ $item->storage }}@endif
        (x{{ $item->quantity }}) - ${{ $item->price }}
    </li>
@endforeach

                        </ul>
                    </td>

                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                   <td>
    <button
        class="checked"
        onclick="toggleChecked({{ $order->id }}, this)"
        style="background-color: {{ $order->is_checked ? 'green' : '#fca311' }}; color:white;cursor:pointer;padding:10px; border:none; padding:5px 10px; border-radius:5px;">
        {{ $order->is_checked ? 'Checked' : 'Check' }}
    </button>
</td>

                </tr>
            @endforeach
        </tbody>
    </table>
    <script>
function toggleChecked(orderId, btn) {
    fetch(`/orders/${orderId}/check`, { //fetch() is a JavaScript function used to send HTTP requests without reloading the page
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({})//JSON.stringify({}) converts a JavaScript object into JSON text.
    })
    .then(response => response.json())
    .then(data => {
        if(data.success){
            btn.style.backgroundColor = data.is_checked ? 'green' : '#fca311';
            btn.textContent = data.is_checked ? 'Checked' : 'Check';
        }
    })
    .catch(err => console.error(err));
}
</script>

</div>

