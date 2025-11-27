<ul class="nav">
    <!-- Profile -->
    <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
            <div class="nav-profile-image">
                <img src="{{ asset('assets/images/faces/face1.jpg')}}" alt="profile" />
                <span class="login-status online"></span>
            </div>
            <div class="nav-profile-text d-flex flex-column">
                <span class="font-weight-bold mb-2">David Grey. H</span>
                <span class="text-secondary text-small">Project Manager</span>
            </div>
            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
    </li>

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <span class="menu-title">Dashboard</span>
            <i class="mdi mdi-home menu-icon"></i>
        </a>
    </li>

    <!-- Barang -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('barang.index') }}">
            <span class="menu-title">Barang</span>
            <i class="mdi mdi-cube-outline menu-icon"></i>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('kasir.index') }}">
            <span class="menu-title">Kasir</span>
            <i class="mdi mdi-account-multiple menu-icon"></i>
        </a>
    </li>

    <!-- Jenis -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('jenis.index') }}">
            <span class="menu-title">Jenis</span>
            <i class="mdi mdi-tag-multiple menu-icon"></i>
        </a>
    </li>

    <!-- Pelanggan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pelanggan.index') }}">
            <span class="menu-title">Pelanggan</span>
            <i class="mdi mdi-account-multiple menu-icon"></i>
        </a>
    </li>



    <!-- Penjualan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('penjualan.index') }}">
            <span class="menu-title">Penjualan</span>
            <i class="mdi mdi-cart-outline menu-icon"></i>
        </a>
    </li>

    <!-- Logout -->
    <li class="nav-item">
        <a class="nav-link" href="#"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="menu-title">Logout</span>
            <i class="mdi mdi-logout menu-icon"></i>
        </a>

        <form action="{{ route('logout') }}"  id="logout-form" method="POST" style="display: none;">
            @csrf
                <button onclick="return confirm('Apakah kamu yakin ingin menghapus data ini?')"></button>
        </form>
    </li>
</ul>
