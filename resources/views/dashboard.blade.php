<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f3f3; }
        .navbar { background-color: #0d6efd; }
        .navbar .nav-link { color: white !important; font-weight: bold; }
        .content-box { max-width: 800px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="#">Dashboard</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                {{-- Home button --}}
                @if(in_array(1, $access_ids))
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                @endif

                {{-- Projects button --}}
                @if(in_array(2, $access_ids))
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>
                @endif

                {{-- Users button --}}
                @if(in_array(3, $access_ids))
                    <li class="nav-item">
                        <a class="nav-link" href="#users">Users</a>
                    </li>
                @endif

            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-white">Hello, {{ $username }}</span>
                </li>
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link text-white">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="content-box">
    <h3>Welcome, {{ $username }}</h3>
    <p>Your access IDs: {{ implode(', ', $access_ids) }}</p>

    {{-- Sections --}}
    @if(in_array(1, $access_ids))
        <div id="home">
            <h4>Home Section</h4>
            <p>You Have Home access.</p>
        </div>
    @endif

    @if(in_array(2, $access_ids))
        <div id="projects">
            <h4>Projects Section</h4>
            <p>You Have Projects access.</p>
        </div>
    @endif

    @if(in_array(3, $access_ids))
        <div id="users">
            <h4>Users Section</h4>
            <p>You Have Users access.</p>
        </div>
    @endif
</div>

</body>
</html>
