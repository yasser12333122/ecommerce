<style>
/* Container margin */
.yaso {
    margin-top: 150px;
    list-style: none; /* Remove default bullets */
    padding: 0;
    width: 250px; /* Optional: set a fixed width */
    font-family: Arial, sans-serif;
}

/* List items */
.yaso li {
    margin-bottom: 15px;
}

/* Links */
.yaso li a {
    display: block;
    padding: 12px 20px;
    background-color: #1a73e8;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Hover effect */
.yaso li a:hover {
    background-color: #1558b0;
    transform: translateX(5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
</style>

<x-layout>
    <x-nav></x-nav>
    <ul class="yaso">
        <li><a href="/admin/users">Users Page</a></li>
        <li><a href="/admin/category/page">Add Category Page</a></li>
          <li><a href="/admin/Allcategories/page">Categories Page</a></li>
        <li><a href="/admin/product/page">Add Product Page</a></li>
        <li><a href="/admin/Allproduct/page">Products Page</a></li>
         <li><a href="/admin/Allorders/page">Orders Page</a></li>

    </ul>
</x-layout>
