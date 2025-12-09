<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Favicon untuk Tab Browser -->
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/proventa.jpg') }}  " type="image/x-icon">

    <title>{{ $title }}</title>


    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ asset('authen/css/style.css') }}">

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    {{-- Select2 --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 45px !important;
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding-top: 6px;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 45px;
            padding-left: 12px;

        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 8px;
            right: 5px;
        }

        .select2-container--bootstrap4.select2-container--focus .select2-selection {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .select2-container--bootstrap4 .select2-dropdown {
            border-color: #80bdff;
        }
    </style>
</head>

<body
    style="background-image: url('https://static.wixstatic.com/media/9144d7_74b2192df7f3477ab5a1207cbd10f62f~mv2.jpg');
           background-size: cover;
           background-position: center;
           background-repeat: no-repeat;">
    @yield('container')

    <script src="{{ asset('authen/js/jquery.min.js') }}"></script>
    <script src="{{ asset('authen/js/popper.js') }}"></script>
    <script src="{{ asset('authen/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('authen/js/main.js') }}"></script>
    
    <!-- Sweet Alert -->
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    {{-- Select2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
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
</body>

</html>
