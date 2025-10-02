<x-layout>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <x-nav></x-nav>
    <style>
        <style>
   table {

    border-collapse: collapse;
    margin: 20px 0;

    font-size: 16px;
    text-align: left;
}

table th, table td {
    padding: 12px 15px;
    border: 1px solid #ddd;
}

table th {
    background-color: #76d461; /* your theme green */
    color: #fff;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
}
.s1{
     margin-top: 100px;
}
.edit{
    text-decoration: none;
    color: #76d461;
    font-weight: bold;
}
.edit1{
    text-decoration: none;
    color: #c30606;
    font-weight: bold;
}
h1{
    margin-top: 150px;
}


</style>
    </style>

    <h1>store categories</h1>
    <section class="s1">
       @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
          
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <table>

        <tr>
            <th>Id</th>
            <th>Name</th>
        </tr>
         @foreach ($categories as $category )
        <tr>
            <td>{{$category->id }}</td>
             <td>{{$category->name}}</td>
           <td>
           </td>
                <td><a href="{{ route('deletecategorypage', $category->id) }}" class="edit1">Delete</a></td>
        </tr>
         @endforeach

    </table>

    </section>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</x-layout>
