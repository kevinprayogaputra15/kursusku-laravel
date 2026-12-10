<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            KursusKu
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('home')])
                       href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('registration.*')])
                       href="{{ route('registration.create') }}">Daftar Kursus</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('courses.*')])
                           href="{{ route('courses.index') }}">Course</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('participants.*')])
                           href="{{ route('participants.index') }}">Participant</a>
                    </li>
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('enrollments.*')])
                           href="{{ route('enrollments.index') }}">Enrollment</a>
                    </li>
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs('staff.*')])
                               href="{{ route('staff.index') }}">Akun Staf</a>
                        </li>
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs('admin.activity-logs.*')])
                               href="{{ route('admin.activity-logs.index') }}">Audit Log</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a @class(['nav-link', 'active' => request()->routeIs('dashboard')])
                           href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">
                            {{ strtoupper(auth()->user()->role) }}
                        </span>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                Keluar ({{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }})
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk Staf</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
