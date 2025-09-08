<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>CSS Test</title>
    @vite(['resources/js/app.js', 'resources/sass/app.css', 'resources/css/app.css'])
</head>
<body>
    <div class="container">
        {{-- navigation --}}
        <div class="nav_wrapper">
            {{-- logo --}}
            <div class="col-2">
                <div class="logo">
                    Exclusive
                </div>
            </div>
            {{-- navigation --}}
            <div class="col-6">
                <div class="nav">
                    <ul class="_web">
                        <li>Home</li>
                        <li>Contact</li>
                        <li>About Us</li>
                        <li>Sign Up</li>
                    </ul>
                    <button><i class="fa-solid fa-list button"></i></button>
                </div>

            </div>
            {{-- search box --}}
            <div class="col">
                <div class="search">
                    <input type="text" placeholder="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <i class="fa-regular fa-heart"></i>
                    <i class="fa-solid fa-cart-plus"></i>
                </div>
            </div>
        </div>   
        <div class="banner">
            <div class="col-3 list">
               <ul class="li">Woman’s Fashion</ul>
               <ul class="li">Men’s Fashion</ul>
               <ul class="li">Electronics</ul>
               <ul class="li">Home & Lifestyle</ul>
               <ul class="li">Medicine</ul>
               <ul class="li">Sports & Outdoor</ul>
               <ul class="li">Baby’s & Toys</ul>
               <ul class="li">Groceries & Pets</ul>
               <ul class="li">Health & Beauty</ul>
            </div>
            <div class="col-4 text">
                <h1>Hello</h1>
            </div>
            <div class="col-5 image">
                <img src="{{ asset("assets/images/banner.png") }}" alt="banner_image">
            </div>
        </div>
    </div>
</body>
</html>