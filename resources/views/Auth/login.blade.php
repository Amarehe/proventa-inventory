@extends('Auth.layouts.main')

<link rel="shortcut icon" href="{{ asset('assets/img/kaiadmin/proventa.jpg') }}" type="image/x-icon">

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
        </div>
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="wrap">
                    <div style="background-color: #009A00; padding: 20px; font-family: Arial, sans-serif;">
                        <div style="display: flex; align-items: center; justify-content: left; width: 100%;">
                            <img src="{{ asset('assets/img/kaiadmin/proventa.jpg') }}"
                                alt="Logo Proventa" style="height: 50;">
                            <div style="display: flex; flex-direction: column; margin-left:18px;">
                                <span style="color: white; font-size: 18px; text-align: center;"><b>SISTEM INVENTORY</b></span>
                                <span style="color: white; font-size: 18px; text-align: center;"><b>PT. PROVENTA PERSADA PROTEKSI</b></span>

                            </div>
                        </div>
                    </div>
                    <div class="login-wrap p-4 p-md-5">
                        <div class="d-flex">
                            <div class="w-100">
                                <h3 class="mb-4 text-center"><b>LOGIN</b></h3>
                            </div>
                        </div>
                        <form action="/login" class="signin-form" method="POST">
                            @csrf
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="username" value="{{ old('username') }}"
                                    required autofocus>
                                <label class="form-control-placeholder" for="username">Username</label>
                            </div>
                            <div class="form-group">
                                <input id="password-field" type="password" name="password" class="form-control"
                                    required>
                                <label class="form-control-placeholder" for="password">Password</label>
                                <span toggle="#password-field"
                                    class="fa fa-fw fa-eye field-icon toggle-password"></span>
                            </div>
                            <div class="form-group">
                                <button type="submit" style="background-color: #009A00" class=" btn btn-info rounded w-100 px-3">Login</button>
                            </div>
                            <div class="form-group d-md-flex">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="rememberMe" value="option1">
                                    <label class="form-check-label text-success" for="rememberMe">Remember Me</label>
                                </div>
                            </div>
                        </form>
                        {{-- <p class="text-center">Belum punya akun? <a class="text-info" href="/register">Register</a></p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
