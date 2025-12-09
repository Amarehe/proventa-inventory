<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="/dashboard" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/kaiadmin/proventa.jpg') }}" alt="navbar brand" class="navbar-brand me-2"
                    height="25" />
                <span class="navbar-brand text-white mt-3"
                    style="font-size: 16px; font-weight: 600; line-height: 20px;">PT. Proventa Persada <br> Proteksi
                    (Inventory)</span>
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <!-- Dashboard - Visible to all roles -->
                <li class="nav-item {{ Request::is('/dashboard') ? 'active' : '' }}">
                    <a href="/dashboard" aria-expanded="false">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Data Section - Only visible to Administrator -->
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Data</h4>
                </li>
                @if (auth()->user()->role->role === 'Administrator')
                    <li class="nav-item {{ Request::is('dashboard/user') ? 'active' : '' }}">
                        <a href="/dashboard/user">
                            <i class="fas fa-users"></i>
                            <p>Pengguna</p>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('dashboard/role') ? 'active' : '' }}">
                        <a href="/dashboard/role">
                            <i class="fas fa-users-cog"></i>
                            <p>Role Pengguna</p>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('dashboard/supplier') ? 'active' : '' }}">
                        <a href="/dashboard/supplier">
                            <i class="fas fa-boxes"></i>
                            <p>Supplier</p>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('dashboard/customer') ? 'active' : '' }}">
                        <a href="/dashboard/customer">
                            <i class="fas fa-people-carry"></i>
                            <p>Customer</p>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('dashboard/satuan') ? 'active' : '' }}">
                        <a href="/dashboard/satuan">
                            <i class="fas fa-list-ul"></i>
                            <p>Satuan</p>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('dashboard/kategori') ? 'active' : '' }}">
                        <a href="/dashboard/kategori">
                            <i class="fas fa-layer-group"></i>
                            <p>Kategori Barang</p>
                        </a>
                    </li>
                @endif
                    <li class="nav-item {{ Request::is('dashboard/barang') ? 'active' : '' }}">
                        <a href="/dashboard/barang">
                            <i class="fas fa-box-open"></i>
                            <p>Barang</p>
                        </a>
                    </li>
                    @if (in_array(auth()->user()->role->role, ['Administrator', 'Admin Support']))
                        <!-- Transaksi Section - Visible to Administrator and Admin Support -->
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">Transaksi</h4>
                        </li>
                        <li class="nav-item {{ Request::is('dashboard/barangMasuk') ? 'active' : '' }}">
                            <a href="/dashboard/barangMasuk">
                                <i class="fas fa-arrow-right"></i>
                                <p>Barang Masuk</p>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('dashboard/barangkeluar') ? 'active' : '' }}">
                            <a href="/dashboard/barangkeluar">
                                <i class="fas fa-arrow-left"></i>
                                <p>Barang Keluar</p>
                            </a>
                        </li>
                    @endif

                    <!-- Laporan Section - Visible to all roles -->
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Laporan</h4>
                    </li>
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#laporan">
                            <i class="fas fa-file"></i>
                            <p>Laporan</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="laporan">
                            <ul class="nav nav-collapse">
                                <li class="nav-item {{ Request::is('dashboard/laporanbarangmasuk') ? 'active' : '' }}">
                                    <a href="/dashboard/laporanbarangmasuk">
                                        <span class="sub-item">Laporan Barang Masuk</span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('dashboard/laporanbarangkeluar') ? 'active' : '' }}">
                                    <a href="/dashboard/laporanbarangkeluar">
                                        <span class="sub-item">Laporan Barang Keluar</span>
                                    </a>
                                </li>
                                <li class="nav-item {{ Request::is('dashboard/laporanstokbarang') ? 'active' : '' }}">
                                    <a href="/dashboard/laporanstokbarang">
                                        <span class="sub-item">Laporan Stok Barang</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
            </ul>
        </div>
    </div>
</div>
