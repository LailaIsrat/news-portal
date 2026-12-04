<nav class="sb-topnav navbar navbar-expand navbar-dark align-items-center theme-gradient">

    {{-- <a class="text-black navbar-brand ps-3" href="{{ route('dashboard') }}"><strong>Social Hub</strong></a> --}}
    <a class="text-black navbar-brand ps-3" href="{{ route('dashboard') }}">
        {{-- <img src="{{ $logo_path }}" alt="website logo" style="width:25%"> --}}
        <x-logo />
    </a>
    <button class="order-1 btn btn-outline-success btn-sm order-lg-0 me-1 ms-4" id="sidebarToggle">
        <i class="fa-solid fa-bars-staggered"></i>
    </button>

    <!-- Navbar-->
    <div class="row align-items-center d-lg-flex d-done" style="width: calc(100% - 150px)">
        <div class="col-lg-4">
            <a href="{{ route('cache-clear') }}">
                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-eraser"></i> Clear Cache</button>
            </a>
            {{-- <aghi --}}
            {{-- <a href="{{ env('FRONTEND_URL') }}">
                <button class="btn btn-sm btn-outline-info"><i class="fa-solid fa-earth-oceania"></i> Visit
                    WebSite</button>
            </a> --}}
        </div>
        <div class="col-lg-4">

        </div>
        <div class="col-lg-4 text-end">
            <p class="text-theme me-4"><strong>{{ \Illuminate\Support\Facades\Auth::user()->name }}</strong></p>
        </div>
    </div>
    <ul class="navbar-nav ms-auto ms-md-auto me-3 me-lg-4" style="width: 75px">
        <li class="nav-item dropdown">
            <a class="dropdown-toggle text-theme" id="navbarDropdown" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
            <ul class="text-center dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="#!">Profile</a></li>
                <li><a class="dropdown-item" href="#!">Change Password</a></li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li>
                    {{ html()->form('POST', route('logout'))->class('dropdown-item')->open() }}
                    {{ html()->submit('<i class="fa-solid fa-power-off"></i> Logout')->class('btn btn-outline-danger btn-sm') }}
                    {{ html()->form()->close() }}
                </li>
            </ul>
        </li>
    </ul>
</nav>
