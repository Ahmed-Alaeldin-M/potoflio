<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <script src="https://kit.fontawesome.com/6fb6c0df80.js" crossorigin="anonymous"></script>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/3.0.0/uicons-solid-rounded/css/uicons-solid-rounded.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body>
    <div class="container">
        <header class = "nav_bar">
            <dev class = "left">
                <h1 class="title">Ahmed A. Mohamed</h1>
            </dev>
            <dev class = "pages">
                <ul class = "list_of_contents">
                    <li><a href="#info">About</a></li>
                    <li><a href="#more_skills">Skills</a></li>
                    <li><a href="#certificates">Certificates</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </dev>
            <div class="box-icons">
                <p> <a href="https://github.com/Zao123456">
                        <i class="fa-brands fa-github"></i></p>
                </a>
                
                <p> <a href="https://www.instagram.com/999nggg9/">
                        <i class="fa-brands fa-instagram"></i>
                    </p>
                </a>
            </div>
        </header>
        @include('more-info');
        @include('skills');
        @include('certificates');
        @include('project');
        @include('contact');
        <footer class="footer">
            <p>&copy; 2023 Ahmed A. Mohamed. All rights reserved.</p>
        </footer>
    </div>
</html>