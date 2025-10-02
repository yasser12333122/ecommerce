<x-layout>
     <x-nav></x-nav>
    <!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - My Shop</title>

  <style>
   body {
      margin: 0;
      padding: 0;
      font-family: Arial, Helvetica, sans-serif;
      background-color:#e5e5e5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
     background-color:#14213d;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .login-container h1 {
      margin-bottom: 20px;
      color:#fca311;
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }

    .login-btn {
      width: 100%;
      padding: 12px;
      background-color: #fca311;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      color: rgb(20, 13, 13);
      font-size: 18px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-btn:hover {
      background-color: #e5e5e5;
    }

    .login-container p {
      margin-top: 15px;
      font-size: 14px;
      color:#fca311;
    }

    .login-container a {
      color:#ffffff;
      text-decoration: none;
      font-weight: bold;
    }

    .login-container a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h1>Register</h1>
    <form action="{{ route('register') }}" method="POST">
      @csrf
      <input type="text" name="name" placeholder="Enter your name" required>
        @error('name')
        <div class="alert alert-danger" role="alert">
    {{ $message }}
    </div>
    <br>

            @enderror
      <input type="email" name="email" placeholder="Enter your email" required>
      @error('email')
      <div class="alert alert-danger" role="alert">
  {{ $message }}
</div>
<br>

      @enderror
      <input type="password" name="password" placeholder="Enter your password" required>
      @error('password')
      <div class="alert alert-danger" role="alert">
  {{ $message }}
</div>
<br>

      @enderror
      <button type="submit" class="login-btn">Register</button>
    </form>
    <p>Already have an account? <a href="/login">Login here</a></p>
  </div>

</body>
</html>
</x-layout>
