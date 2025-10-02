

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .card-link {
    display: block;      /* makes the link behave like a div */
    text-decoration: none;
    color: inherit;      /* keeps text color unchanged if link ever wraps text */
}
.carousel-inner{
    width: 100%;

}

.carousel{
    margin-top: 70px;
}
 .d-block w-100{
        object-fit: cover;
    }
@media (max-width: 768px) {
    .carousel-control-prev,
    .carousel-control-next {
        width: 30px;   /* smaller width */
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-size: 30px 30px;  /* smaller arrows */
    }

}
.title h1 {
    position: relative; /* necessary for left/transform animation */
    color: #fca311;
    font-weight: bolder;
    white-space: nowrap; /* prevent line breaks */
    animation: slidacross 22s linear infinite;
}

.title h1 {
    position: relative;
    color: #fca311;
    font-weight: bolder;
    white-space: nowrap;
    animation: slidacross 8s ease-in-out infinite;
}
.title {
    position: relative;
    overflow: hidden;
    height: 50px;
}

.title h1 {
    position: absolute;
    color: #fca311;
    font-weight: bolder;
    white-space: nowrap;
    top: 0;
    left: 0;
    animation: slidacross 8s linear infinite;
}

@keyframes slidacross {
    0% {
        transform: translateX(-100%);
    }
    100% {
        transform: translateX(100vw);
    }
}

.card-link



</style>

<x-layout>
    <x-nav></x-nav>
    <section class="carousel">
<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="carousel/carouseliphone.jpg" alt="First slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100"  src="carousel/p.jpg" alt="Second slide">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="carousel/sam.jpg" alt="Third slide">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


</section>
<section class="img-section">
    <div class="title">
        <h1 >
    Featured Products
</h1>

    </div>
    <div class="product-cards-container">
    @foreach ($products as $product)
        <a href="{{ route('singleproductpage', $product->id) }}" class="card-link">
            <div class="card">
                <div class="card-image-container">
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}">
                </div>
                <div class="card-content">

                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->price . '$' }}</p>
                </div>
                <button type="button">View Product</button>
            </div>
        </a>
    @endforeach
</div>

</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-layout>
