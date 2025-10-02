<style>
nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background-color:#fca311;
            z-index: 1000;
        }

        .content {
            margin-top: 100px;
        }

        .container{
            display: flex;
            justify-content: space-around;
            align-items: center;
            height: 100%;
        }

        .logo img {
            width: 100%;
            max-width: 160px;
        }

        .menu ul{
            display: flex;
            list-style: none;
        }

        .menu ul li a{
            margin: 0 10px;
            text-decoration: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .menu ul li a:hover{
            color: #333;
        }

        .search input{
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
        }

        .search button{
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            background-color: #333;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .shownavbar{
            display: none;
        }


@media (max-width: 1200px) {
    .menu ul  {
        display: none;

    }
    .search input{
            padding: 8px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
        }

.menu2 ul li {
    list-style: none;
}
.menu2 ul {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

}
.menu2 ul li a {
    text-decoration: none;
    color: white;
    font-weight: bold;
}
}
.search button{
     font-size: 13px;
     width: 80px;
  margin: 5px;
      padding: 4px 8px;


}

.menu-toggle{
    margin: 10px;
    display: none;
}
.shownavbar{
    display: none;
}


 @media (max-width: 1200px) {

.menu-toggle{
    margin: 10px;
    display: block;
    background-color: transparent;
    border: none;
}
.shownavbar {
    position: fixed;
    top: 99px;
    left: -250px;
    width: 250px;
    border-top-right-radius:15px;
    height: 100vh;
    background-color: #03092b;
    padding: 20px 0;
    transition: left 0.3s ease;
    z-index: 999;
    display: flex;
    flex-direction: column;
}

.shownavbar.active {
    left: 0;
}

.shownavbar ul {
    list-style: none;
    padding: 0;
    margin: 0;
    width: 100%;
    text-align: center;
}

.shownavbar ul li a {
    text-decoration: none;
    color: white;
    font-weight: bold;
    font-size: 18px;
    display: block;
    padding: 10px 0;
    transition: color 0.3s ease;
}

.shownavbar ul li a:hover {
    color: #fca311;
}
.navbutton{
    width: 50px;

}
 }










</style>


<nav>
    <div class="container">
          <button class="menu-toggle" onclick="toggleMenu()"><img class="navbutton" src="{{ asset('carousel/navigation.png') }}" alt="Menu"></button>
        <div class="logo">
          <img src="../images/logo3.png" alt="Logo">
        </div>
        <div class="search">
            <input type="text" placeholder="Search...">

        </div>

        <div class="menu">
            <ul>
                <li><a href="{{ route('homepage') }}">Home</a></li>
                <li class="dropdown">
                    <a href="#">Products</a>
                </li>

                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                @guest
 <li><a href="{{ route('login') }}">Log in</a></li>
                @endguest
                @auth
    <li><a href="{{ route('logout') }}">Log out</a></li>
                @endauth
                @guest
                     <li><a href="{{ route('register') }}">Register</a></li>
                @endguest

                <li><a href="{{ route('cartpage') }}">Cart</a></li>
                @auth
                 @if (auth()->user()->is_admin == 1)
                     <li><a href="{{route('adminpanel')}}">Admin Panel</a></li>
                     @endif
                @endauth



            </ul>
        </div>

    </div>
    <div class="shownavbar">
    <div class="menu2">
            <ul>
                <li><a href="{{ route('homepage') }}">Home</a></li>
                <li class="dropdown">
                    <a href="#">Products ▾</a>
                </li>

                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
                @guest
 <li><a href="{{ route('login') }}">Log in</a></li>
                @endguest
                @auth
    <li><a href="{{ route('logout') }}">Log out</a></li>
                @endauth
                @guest
                     <li><a href="{{ route('register') }}">Register</a></li>
                @endguest

                <li><a href="#">Cart</a></li>
                
                @auth
                 @if (auth()->user()->is_admin == 1)
                     <li><a href="{{route('adminpanel')}}">Admin Panel</a></li>
                     @endif
                @endauth



            </ul>
        </div>

</div>
</nav>

<script>
    function toggleMenu() {
    const shownavbar = document.querySelector('.shownavbar');
    shownavbar.classList.toggle('active');
}
</script>
