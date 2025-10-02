

<x-layout>
    <x-nav></x-nav>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    background-color: #f9f9f9;
    color: #333;
}


.sale {
    text-decoration: line-through;
    text-decoration-thickness: 2px;
    text-decoration-color: #e74c3c;
    text-decoration-skip-ink: none;
    color: #e74c3c;
}

.container1212 {
    margin-top: 140px;
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    padding: 0 20px;
}

.div22 {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.mainimage img {
    width: 100%;
    max-width: 400px;
    border-radius: 10px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.mainimage img:hover {
    transform: scale(1.02);
}


.thumbnails { display: flex;
    gap: 10px;
    overflow-x: auto;
     /* horizontal scroll */
      scroll-behavior: smooth;
     width: 100%;
         padding-bottom: 10px;
         -webkit-overflow-scrolling: touch;
       }

         .thumbnails::-webkit-scrollbar { height: 8px; }

         .thumbnails::-webkit-scrollbar-track { background: #f1f1f1;
            border-radius: 4px; }
         .thumbnails::-webkit-scrollbar-thumb { background: #d09809; border-radius: 4px; }

.thumbnails img {
    width: 90px;

    min-width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 6px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: transform 0.2s ease, border-color 0.3s ease;
}



/* Product Info */
.product-information {
    display: flex;
    flex-direction: column;
    gap: 20px;
    max-width: 400px;
}

.productname h1 {
    margin: 0;
    font-size: 2em;
    color: #e35d0f;
}

.product-price {
    display: flex;
    gap: 15px;
    align-items: center;
}

.product-price h2 {
    margin: 0;
    font-size: 1.5em;
    color: #333;
}


.product-desc {
    max-width: 350px;
    line-height: 1.6;
    color: #555;
}
.product-desc p{
    margin: 0px;
}


.product-seizes {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.product-storage{
    display: flex;
    gap: 10px;
    flex-wrap: wrap;

}

.product-storage button {
    padding: 10px 20px;
    border: 1px solid #333;
    border-radius: 8px;
    font-weight: bold;
    background-color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.product-seizes button {
    padding: 10px 20px;
    border: 1px solid #333;
    border-radius: 8px;
    font-weight: bold;
    background-color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}
.product-storag button:hover{
 transform: scale(1.1);
}
.product-seizes button:hover {
    transform: scale(1.1);
}

.tbn22.active {
    background-color:#f6bd60;
    color: white;
    border-color: #040f09;
}
.storgebutt.active{
    background-color: #ef476f;
    color: white;
    border-color: #010603;

}

.product-butt {
    display: flex;
    gap: 10px;
}

.product-butt button {
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    background-color: #0fb2e3;
    color: white;
    font-size: 1em;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.product-butt button:hover {
    background-color: #098db3;
    transform: translateY(-2px);
}



/* Responsive Design */
@media (max-width: 900px) {


    .thumbnails img{
        width: 50px;
        height: 50px;
    }

    .container1212 {
        flex-direction: column;
        align-items: center;
    }

    .product-information,
    .div22 {
        max-width: 90%;
    }

    .mainimage img {
        max-width: 100%;
    }
}
.product-add-suc{
    width: 100%;

}
.product-add-suc h3{
    margin: 0px;

}
.success-alert {
    background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
    color: #166534;
    padding: 18px 24px;
    border-radius: 12px;
    margin: 20px 0;
    border: none;
    box-shadow: 0 4px 20px rgba(34, 197, 94, 0.15);
    text-align: center;
    position: relative;
    overflow: hidden;
}

.success-alert::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 2s infinite;
}

.success-alert h3 {
    margin: 0;
    font-size: 1.4em;
   
    position: relative;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

    </style>
</head>
<body>
<div class="container1212">

    <div class="div22">
         <div class="product-add-suc">
 @if (session('success'))
        <div class="success-alert">
            <h3>Product added successfully!</h3>
        </div>
    @endif
    </div>
    <div class="mainimage">
        <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="mainProductImage">
        </div>
        <div class="thumbnails">
    @foreach ($product->images as $img)
        <img src="{{ asset('images/products/' . $img->image) }}"
             alt="thumbnail"
             onclick="changeImage(this)">
    @endforeach
</div>
</div>

    <div class="product-information">
        <div class="productname">
            <h1>{{$product->name}}</h1>
        </div>
        <div class="product-price">
             <h2 class="sale">{{$product->sale . "$"}}</h2>
            <h2>{{$product->price . "$"}}</h2>
        </div>
        <div class="product-desc" class="desc1">
             <p>{{$product->description}}</p>
        </div>
        <h2 style="margin: 0px">Color</h2>
        <div class="product-seizes">
           @php
    $colors = json_decode($product->color, true) ?? [];
@endphp

@foreach ($colors as $color)
    <button class="tbn22" onclick="changebackground(this)">{{ $color }}</button>
@endforeach


        </div>
          <h2 style="margin: 0px">Storage</h2>
           @php
    $st = json_decode($product->storage, true) ?? [];
@endphp
        <div class="product-storage">
@foreach ($st as $s)
    <button class="storgebutt" onclick="changebackgroundforstoragebutt(this)">{{$s}}</button>
@endforeach
        </div>


        <div class="product-butt">
            <div class="product-butt">
    <form action="{{ route('addproducttocart', $product->id) }}" method="POST">
    @csrf
    <input type="hidden" name="color" id="selectedColor">
    <input type="hidden" name="storage" id="selectedStorage">
     <input type="hidden" name="image" value="{{ asset('images/products/' . $product->image) }}">
    <button type="submit">ADD to cart</button>
</form>
    <button >Buy Now</button>
</div>
        </div>
    </div>
</div>
<script>
function changeImage(thumbnail) {
    const mainImage = document.querySelector('.mainProductImage');
    mainImage.src = thumbnail.src;
}
function changebackground(btn) {
  document.querySelectorAll('.tbn22').forEach(function(b) {
    b.classList.remove('active');
  });
  btn.classList.add('active');
   document.getElementById('selectedColor').value = btn.textContent;
}
function changebackgroundforstoragebutt(btnn){
      document.querySelectorAll('.storgebutt').forEach(function(bb){
        bb.classList.remove('active');
      })
      btnn.classList.add('active');
      document.getElementById('selectedStorage').value = btnn.textContent;

}

</script>

</x-layout>

