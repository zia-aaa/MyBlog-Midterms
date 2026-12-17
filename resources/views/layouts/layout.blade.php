<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gossip Girl</title>

    <!-- link of google font used -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- link of bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- vite with quill editor CSS -->
    @vite('resources/js/app.js')

    <style>
        /*custom style for the app */
        body {
            background-color: #fff5f7;
            color: #493640;
            font-family: 'Nunito', sans-serif;
        }

        /* navigation */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #f0dce3;
            padding: 15px 0;
        }

        .navbar-brand {
            color: #a64d6b;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .navbar-brand:hover {
            color: #873b57;
        }

        .nav-link {
            color: #76515f;
            font-weight: 700;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #bd6685;
        }

        /* main content */
        .main-container {
            background-color: #ffffff;
            border: 1px solid #f1dfe5;
            border-radius: 12px;
            padding: 30px;
            margin-top: 35px;
            margin-bottom: 40px;
        }

        h1,
        h2,
        h3 {
            color: #784457;
            font-family: 'Playfair Display', serif;
        }

        /* buttons */
        .btn-pink {
            background-color: #bd6685;
            border-color: #bd6685;
            color: #ffffff;
            font-weight: 700;
        }

        .btn-pink:hover {
            background-color: #a64d6b;
            border-color: #a64d6b;
            color: #ffffff;
        }

        /* forms */
        .form-control,
        .form-select {
            border: 1px solid #ead3dc;
            border-radius: 7px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #d58ba5;
            box-shadow: 0 0 0 0.2rem rgba(189, 102, 133, 0.15);
        }

        .form-label {
            color: #76515f;
            font-weight: 700;
        }

        /* tables */
        .table thead th {
            background-color: #f8e8ed;
            color: #784457;
            border-bottom: 1px solid #efd5df;
        }

        .table td {
            color: #59434c;
            vertical-align: middle;
        }

        /* Success message */
        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border-color: #badbcc;
        }

        /* Small branding detail */
        .tagline {
            color: #a77b8c;
            font-size: 12px;
            font-style: italic;
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/users">
                Gossip Girl <span style="font-size: 16px;">✧</span>
                <div class="tagline">You know you want to know.</div>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('users') ? 'active' : '' }}"
                            href="/users">Users</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('blogs') ? 'active' : '' }}"
                            href="/blogs">Blogs</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('blogs/create') ? 'active' : '' }}"
                            href="/blogs/create">Write a Blog</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('trash') ? 'active' : '' }}"
                            href="{{ route('trash.index') }}">Trash</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- main page content -->
    <div class="container main-container">

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @yield('content')

    </div>

    <!-- bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>