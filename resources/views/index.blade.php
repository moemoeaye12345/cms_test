<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>CSS Test</title>
    @vite(['resources/js/app.js', 'resources/sass/app.css'])
</head>
<body>
    @include('partials.nav.nav')
    <main>
        <div class="container bg-danger">
            hello
        </div>
    </main>
</body>
</html>