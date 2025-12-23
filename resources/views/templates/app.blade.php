<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Quizku</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Titan+One&display=swap" rel="stylesheet">
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    {{-- JQuery CDN --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <style>

    .text-gradient-primary {
        background: linear-gradient(135deg, #00c6ff, #0072ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container" style="height: 70px;">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="">
                <div class="d-flex align-items-center">
                    <div>
                        <div class="text-gradient-primary fw-bold fs-3" style="font-family: 'Titan One', sans-serif; line-height: 1;">
                            Quizku
                        </div>
                    </div>
                </div>
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <!-- Left links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    {{-- jika sudah login (check) dan rolenya admin (user()->role) --}}
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item position-relative">
                            <a class="nav-link fw-semibold px-3 py-2 d-flex align-items-center"
                            href="{{ route('admin.dashboard')}}"
                            style="border-radius: 8px; transition: all 0.3s ease;">
                                <i class="fas fa-home me-2"></i>
                                <span>Dashboard</span>
                                <span class="position-absolute start-0 top-0 w-100 h-100 bg-primary bg-opacity-10 rounded"
                                    style="opacity: 0; transform: scale(0.95); transition: all 0.3s ease;"></span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" aria-expanded="false">Data Master</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.index')}}">Data Petugas</a>
                                    <a class="dropdown-item" href="{{route('admin.historys.index')}}">Data History</a>
                                </li>
                            </ul>
                        </li>

                    @elseif (Auth::check() && Auth::user()->role == 'user')
                        <li class="nav-item position-relative">
                            <a class="nav-link fw-semibold px-3 py-2 d-flex align-items-center"
                            href="{{ route('user.dashboard')}}"
                            style="border-radius: 8px; transition: all 0.3s ease;">
                                <i class="fas fa-home me-2"></i>
                                <span>Beranda</span>
                                <span class="position-absolute start-0 top-0 w-100 h-100 bg-primary bg-opacity-10 rounded"
                                    style="opacity: 0; transform: scale(0.95); transition: all 0.3s ease;"></span>
                            </a>
                        </li>

                    @else
                    {{-- jika bukan admin/belum login muncul ini ! --}}
                    @endif
                </ul>
                <!-- Left links -->

                <div class="d-flex align-items-center">
                    {{-- Auth::check() :mengecek udah login / belum login --}}
                    @if (Auth::check())
                        <a href="{{ route('logout')}}" class="btn btn-danger">Logout</a>
                    @else

                    @endif
                </div>
            </div>
            <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->
    </nav>
    <!-- Navbar -->
@yield('content')

    {{-- chartjs CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

    <!-- MDB (kalo pake js )-->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

    {{-- Konten Dinamis JS --}}
    @stack('script')
</body>

</html>


