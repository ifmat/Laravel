<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت با بوت‌استرپ</title>

    <link rel="stylesheet" href="{{asset('css/bootstrap.css')}}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse min-vh-100">
            <div class="position-sticky pt-3">
                <h5 class="text-white text-center">پنل ادمین</h5>
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="{{route('home')}}">داشبورد</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{'list_user'}}">مدیریت کاربران</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{route('product')}}">محصولات</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 bg-light">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">میز کار</h1>
                <button href="{{route('/')}}" class="btn btn-primary">خروج</button>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body">
                            <h5 class="card-title">تعداد کاربران</h5>
                            <p class="card-text">۱,۲۵۰ نفر</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card p-4">
                        <h5>آخرین فعالیت‌ها</h5>
                        <p>در این بخش می‌توانید گزارشات را نمایش دهید.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="{{asset('js/bootstrap')}}"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
