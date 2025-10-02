<x-layout>
<x-nav></x-nav>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
    body{
        margin-top: 150px;
    }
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


</style>
<body>
<h1>Users Page</h1>
<ul>
    <table>
    @foreach ( $users as $user )

    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Delete or Make admin</th>
    </tr>
    <tr>
        <td>{{$user->name}}</td>
         <td>{{$user->email}}</td>
         <td><a href="/admin/user/{{$user->id}}/delete">DELETE</a> <a href="/admin/user/{{$user->id}}/makeadmin">Make Admin</a></td>
    </tr>


    @endforeach
    </table>
     @if(session('success'))
      <div class="alert alert-success" role="alert">
        {{ session('success') }}
      </div>
    @endif

</div>
</ul>
</body>
</html>
</x-layout>
