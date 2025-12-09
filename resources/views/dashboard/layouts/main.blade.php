<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>{{ $title }}</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/proventa.jpg') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: {
                families: ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>

    {{-- Select2 --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    {{-- Supaya Select 2 bisa terbuka --}}
    <style>
        .select2-container--open {
            z-index: 9999;
        }
    </style>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />


</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('dashboard.layouts.sidebar')
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="dark">
                        <a href="index.html" class="logo">
                            <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand"
                                class="navbar-brand" height="20" />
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
                <!-- Navbar Header -->
                @include('dashboard.layouts.topbar')
                <!-- End Navbar -->
            </div>
            {{-- Main Content --}}
            @yield('container')
            {{-- End of Main Content --}}
            {{-- Footer --}}
            @include('dashboard.layouts.footer')
            {{-- End Footer --}}

        </div>

    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- jQuery Vector Maps -->
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}

    {{-- Select 2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#SatuanSelect').select2({
                width: '100%',
                placeholder: '-- Pilih Satuan --',
                dropdownParent: $('#addRowModal'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#edit_satuan').select2({
                width: '100%',
                placeholder: '-- Pilih Satuan --',
                dropdownParent: $('#editBarangModal'), // Modal edit
                allowClear: true,
                minimumResultsForSearch: 0
            });

            $('#kategoriSelect').select2({
                width: '100%',
                placeholder: '-- Pilih Kategori --',
                dropdownParent: $('#addRowModal'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#edit_kategori').select2({
                width: '100%',
                placeholder: '-- Pilih Kategori --',
                dropdownParent: $('#editBarangModal'), // Modal edit
                allowClear: true,
                minimumResultsForSearch: 0
            });

            $('#supplierSelect').select2({
                width: '100%',
                placeholder: '-- Pilih Supplier --',
                dropdownParent: $('#addRowModal'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#edit_supplier').select2({
                width: '100%',
                placeholder: '-- Pilih Supplier --',
                dropdownParent: $('#editBarangModal'), // Modal edit
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#roleSelect').select2({
                width: '100%',
                placeholder: '-- Pilih Role --',
                dropdownParent: $('#addRowModal'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            // $('#edit_role').select2({
            //     width: '100%',
            //     placeholder: '-- Pilih Role --',
            //     dropdownParent: $('#editUserModal'), // Ini penting agar dropdown tidak terpotong
            //     allowClear: true,
            //     minimumResultsForSearch: 0
            // });
            $('#barangselect_masuk').select2({
                width: '100%',
                placeholder: '-- Pilih Barang --',
                dropdownParent: $('#modalTambahBarangMasuk'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#edit_barang').select2({
                width: '100%',
                placeholder: '-- Pilih Barang --',
                dropdownParent: $('#editBarangMasukModal'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $('#customer_id').select2({
                width: '100%',
                placeholder: '-- Pilih Customer --',
                dropdownParent: $('#modalTambah'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#barangselect_0`).select2({
                width: '100%',
                placeholder: '-- Pilih Barang --',
                dropdownParent: $('#modalTambah'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#edit_customer_id`).select2({
                width: '100%',
                placeholder: '-- Pilih Customer --',
                dropdownParent: $('#modalEdit'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgmasuk`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#myTabContent'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgmasuk2`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#month'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgkeluar_customer`).select2({
                width: '100%',
                placeholder: '-- Semua Customer --',
                dropdownParent: $('#myTabContent'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgkeluar_barang`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#myTabContent'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgkeluar_customer2`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#month'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanbrgkeluar_barang2`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#month'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });
            $(`#laporanstok`).select2({
                width: '100%',
                placeholder: '-- Semua Barang --',
                dropdownParent: $('#stokbarang'), // Ini penting agar dropdown tidak terpotong
                allowClear: true,
                minimumResultsForSearch: 0
            });

        });
    </script>
    {{-- Tombol Reset unutk Select --}}
    <script>
        $(document).ready(function() {
            // Handler untuk event reset pada form
            $('form').on('reset', function(e) {
                // Tunggu sampai proses reset default selesai
                setTimeout(function() {
                    // Reset semua Select2 yang ada di form
                    $('select.select2').val('').trigger('change');
                }, 10);
            });
        });
    </script>


    {{-- Script Table --}}
    <script>
        $(document).ready(function() {
            $("#basic-datatables").DataTable({});

            // Add Row
            $("#add-row").DataTable({
                pageLength: 5,
            });

            // Menampilkan kembali modal jika ada error validasi
            @if ($errors->any())
                $('#addRowModal').modal('show');
            @endif
        });
    </script>

    {{-- Script Sweet Alert --}}
    <script>
        //== Class definition
        var SweetAlert2Demo = (function() {
            //== Demos
            var initDemos = function() {
                // Sweet Alert jika data berhasil ditambahkan
                @if (session('success'))
                    swal("Berhasil!", "{{ session('success') }}", {
                        icon: "success",
                        buttons: {
                            confirm: {
                                className: "btn btn-success",
                            },
                        },
                    });
                @endif

                // Sweet Alert Jika data gagal ditambahkan
                @if (session('error'))
                    swal("Gagal!", "{{ session('error') }}", {
                        icon: "error",
                        buttons: {
                            confirm: {
                                className: "btn btn-danger",
                            },
                        },
                    });
                @endif

                // Sweet Alert Konfirmasi Delete
                $(document).on('click', '.btn-delete', function(e) {
                    e.preventDefault();

                    var supplierId = $(this).data('id');
                    var rowId = $(this).data('rowid'); // id row-nya
                    var deleteUrl = $(this).data('url');

                    swal({
                        title: "Apakah Anda yakin?",
                        text: "Data tidak bisa dikembalikan setelah dihapus!",
                        icon: "warning",
                        buttons: {
                            cancel: {
                                text: "Batal",
                                visible: true,
                                className: "btn btn-danger",
                                closeModal: true,
                            },
                            confirm: {
                                text: "Ya, hapus saja!",
                                className: "btn btn-success",
                                closeModal: false
                            }
                        }
                    }).then((willDelete) => {
                        if (willDelete) {
                            $.ajax({
                                url: deleteUrl,
                                type: 'POST',
                                data: {
                                    '_method': 'DELETE',
                                    '_token': '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    swal("Data berhasil dihapus!", {
                                        icon: "success",
                                        buttons: {
                                            confirm: {
                                                className: "btn btn-success",
                                            },
                                        },
                                    });

                                    // LANGSUNG HAPUS BARIS DI TABEL
                                    $('#' + rowId).fadeOut(500, function() {
                                        $(this).remove();
                                    });
                                },
                                error: function(xhr) {
                                    console.log(xhr.responseText);
                                    swal("Gagal menghapus data!", {
                                        icon: "error",
                                        buttons: {
                                            confirm: {
                                                className: "btn btn-danger",
                                            },
                                        },
                                    });
                                }
                            });
                        }
                    });
                });
            };

            return {
                //== Init
                init: function() {
                    initDemos();
                },
            };
        })();

        //== Class Initialization
        jQuery(document).ready(function() {
            SweetAlert2Demo.init();
        });
    </script>

    <!-- Tempat script custom -->
    @stack('scripts')

</body>

</html>
