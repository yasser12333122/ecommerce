<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            margin: 0px;
            padding: 0px;
            font-family: Arial, Helvetica, sans-serif;
        }



        .img-sec1tion img{
            margin-top: 100px;
            width: 100%;
            height: auto;
        }

        .container-content {
            background-image: url('../images/g4.png');
            background-size: cover;
            width: 100%;
            height: 100vh;
        }

        .con{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            height: 100vh;
            color: white;
            text-align: center;
        }

        .hero-btn{
            display: inline-block;
            padding: 10px 30px;
            font-size: 20px;
            color: white;
            background-color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        .dropdown-menu {
            display: flex;
            flex-direction:column;
            position:absolute;
            opacity: 0;
            visibility: hidden;
            border: 1px soolid #ccc;
            background-color:14213d;
            margin-top: 10px;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 1000;
            padding: 10px 0;
            font-size: 27px;
            border-radius:7px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .menu ul li.dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
        }

        /* Fixed card styles */
        .card {
            margin: 20px;
            width: 210px; /* Fixed width */
            height: 400px; /* Fixed height */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
background-color: white;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box; /* Include padding in width/height */
        }

     .card-image-container {
    width: 100%;
    aspect-ratio: 4 / 4; /* fixed width:height ratio */
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;

}

.card-image-container img {
    width: 90%;
    height: 90%;
    object-fit:contain;
}



        .card-content {

            display: flex;
            flex-direction: column;
            color:000000;
            gap: 10px;
            width: 100%;
            max-width: 200px;
              margin-top: 5px;

            text-align: center;
        }

        .card-content h3 {
    margin: 0;
    font-size: 18px;
    word-wrap: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

        .card-content h3{

            margin: 0px;
        }
        .card-content h4{
    margin: 0;
    font-size: 18px;
    word-wrap: break-word;      /* allow long words to wrap */
    overflow: hidden;
    text-overflow: ellipsis;    /* show "..." if too long */
    display: -webkit-box;
    -webkit-line-clamp: 2;      /* limit to 2 lines */
    -webkit-box-orient: vertical;
}

        .card h2, .card p {
            margin: 5px 0;
        }

        .product-cards-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }

        .card button {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            background-color:fca311;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
           margin-top: auto;
        }

        .card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateY(-7px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .img-section {
            background-color:14213d;
        }

        .card p {
            font-size: 19px;
            font-weight: bold;
        }
        .card{
            display: flex;
        }
    </style>
</head>
<body>
<x-nav></x-nav>

    {{ $slot }}





</body>
</html>
