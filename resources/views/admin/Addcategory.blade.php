<x-layout>
    <x-nav></x-nav>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ADD category to My Shop</title>
  <style>
      body {
      margin: 0;
      padding: 0;
      font-family: Arial, Helvetica, sans-serif;
      background-color: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background:#14213d;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      max-height: 600px;
      text-align: center;
    }

    .login-container h1 {
      margin-bottom: 20px;
      color: white;
    }

    .login-container input {
      width: 70%;
      padding: 12px;
      margin: 10px 0;
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      background-color:#fca311;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 18px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-btn:hover {
      background-color:#e5e5e5;
    }

    .login-container p {
      margin-top: 15px;
      font-size: 14px;
      color: #555;
    }


    .sel{
         width: 40%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      color: white;
      background-color:#fca311;
    }
    textarea {
  width: 70%;
  padding: 10px;          /
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 1rem;
  font-size: 16px;
  resize: vertical;
  transition: border 0.3s ease, box-shadow 0.3s ease;
    }
    .login-container{

        margin-top: 120px;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h1>Add catgory</h1>
    <form action="{{route('addcategory')}}" method="POST">
        @csrf
      <input type="name" name="name" placeholder="Enter your Category" required>
      <button type="submit" class="login-btn">ADD</button>
      <br>
    </form>
      @if(session('success'))
      <div class="alert alert-success" role="alert">
        {{ session('success') }}
      </div>
    @endif

  </div>

</body>
</html>
</x-layout>
