
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Login Sistem Informasi Inventaris Kantor">
    <meta name="author" content="">

    <title>Login - Sistem Inventaris</title>

    <!-- Custom fonts for this template-->
    <link href="/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="/sbadmin/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom Login Design -->
    <style>

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #2449a8 0%, #426bd1 50%, #6b8bea 100%);
            min-height: 100vh;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.18);
            background: #ffffff;
        }

        .login-left {
            background: linear-gradient(145deg, #f8faff, #edf2ff);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            padding: 40px;
        }

        .login-logo {
            width: 75%;
            max-width: 260px;
            height: auto;
            object-fit: contain;
            margin-bottom: 35px;
        }

        .left-title {
            color: #294da9;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .left-description {
            color: #7b8496;
            font-size: 14px;
            line-height: 1.8;
            max-width: 340px;
        }

        .login-right {
            padding: 55px 50px;
            background: #ffffff;
        }

        .login-title {
            font-size: 28px;
            font-weight: 800;
            color: #303b50;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #9299a8;
            font-size: 14px;
            margin-bottom: 35px;
            line-height: 1.7;
        }

        .form-label {
            color: #465166;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control-user {
            height: 52px;
            border-radius: 10px !important;
            border: 1px solid #e1e5ed;
            padding: 10px 18px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control-user:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.12);
        }

        .form-group {
            margin-bottom: 22px;
        }

        .btn-login {
            height: 52px;
            border-radius: 10px !important;
            border: none;
            background: linear-gradient(135deg, #4169d2, #3154b6);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #3154b6, #24449b);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(49, 84, 182, 0.25);
        }

        .login-footer {
            text-align: center;
            color: #a0a6b2;
            font-size: 12px;
            margin-top: 28px;
            line-height: 1.8;
        }

        .login-divider {
            border-top: 1px solid #eeeeee;
            margin-top: 25px;
        }

        @media (max-width: 991px) {

            .login-left {
                display: none;
            }

            .login-right {
                padding: 45px 35px;
            }

        }

        @media (max-width: 576px) {

            .login-right {
                padding: 35px 25px;
            }

            .login-title {
                font-size: 24px;
            }

        }

    </style>

</head>

<body>

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center w-100">

            <div class="col-xl-10 col-lg-11 col-md-10">

                <div class="card login-card my-5">

                    <div class="card-body p-0">

                        <!-- Nested Row within Card Body -->
                        <div class="row no-gutters">

                            <!-- LEFT PANEL -->
                            <div class="col-lg-6 login-left">

                                <img
                                    src="/sbadmin/logo.png"
                                    class="login-logo"
                                    alt="Logo Inventaris">

                                <h4 class="left-title">
                                    SISTEM INFORMASI INVENTARIS
                                </h4>

                                <p class="left-description">
                                    Pengelolaan inventaris kantor secara
                                    terstruktur, efektif, dan mudah diakses
                                    untuk mendukung kegiatan operasional perusahaan.
                                </p>

                            </div>

                            <!-- RIGHT PANEL -->
                            <div class="col-lg-6">

                                <div class="login-right">

                                    <div class="text-center">

                                        <h1 class="login-title">
                                            LOGIN INVENTARIS
                                        </h1>

                                        <p class="login-subtitle">
                                            Silakan masuk untuk mengakses
                                            sistem inventaris kantor.
                                        </p>

                                    </div>

                                    {{-- form login --}}
                                    <form class="user" action="/login" method="POST">

                                        @csrf

                                        <!-- Username -->
                                        <div class="form-group">

                                            <label class="form-label">
                                                Username
                                            </label>

                                            <input
                                                type="text"
                                                name="username"
                                                class="form-control form-control-user"
                                                placeholder="Masukkan username"
                                                required>

                                        </div>

                                        <!-- Password -->
                                        <div class="form-group">

                                            <label class="form-label">
                                                Password
                                            </label>

                                            <input
                                                type="password"
                                                name="password"
                                                class="form-control form-control-user"
                                                placeholder="Masukkan password"
                                                required>

                                        </div>

                                        <!-- Login Button -->
                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-user btn-block btn-login">

                                            <i class="fas fa-sign-in-alt mr-2"></i>
                                            Login

                                        </button>

                                    </form>
                                    {{-- --------------------------- --}}

                                    <hr class="login-divider">

                                    <div class="login-footer">

                                        <p class="mb-1">
                                            Sistem Informasi Inventaris Kantor
                                        </p>

                                        <p class="mb-0">
                                            &copy; 2026 All Rights Reserved
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="/sbadmin/vendor/jquery/jquery.min.js"></script>
    <script src="/sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="/sbadmin/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="/sbadmin/js/sb-admin-2.min.js"></script>

</body>

</html>
