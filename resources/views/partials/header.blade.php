<nav class="navbar navbar-expand navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand text-white" href="#">
            UNPAM - Sistem Informasi
        </a>

        <ul class="navbar-nav ms-auto flex-row gap-3">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link text-white">Home</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/profile') }}" class="nav-link text-white">Profile</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/project') }}" class="nav-link text-white">Project</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/about') }}" class="nav-link text-white">About</a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/admin') }}" class="nav-link text-white">Admin</a>
            </li>
        </ul>
    </div>
</nav>