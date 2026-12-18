<!doctype html>
<html lang="ar" dir="rtl" data-bs-theme="auto">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>تسجيل الدخول</title>
    <link href="{{ asset('assets/dist/css/bootstrap.rtl.min.css') }}" rel="stylesheet" />
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            align-items: center;
            padding-top: 40px;
            padding-bottom: 40px;
            background-color: #f5f5f5;
        }

        .form-signin {
            max-width: 380px;
            padding: 15px;
        }
    </style>
</head>

<body class="text-center">
    <main class="form-signin w-100 m-auto">
        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-3 text-white fw-bold fs-2"
                style="width: 72px; height: 57px; background-color: #712cf9;">
                B
            </div>

            <h1 class="h3 mb-3 fw-normal">تسجيل الدخول</h1>

            @if ($errors->any())
                <div class="alert alert-danger text-start py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="form-floating mb-2">
                <input type="email" name="email" class="form-control" id="floatingInput" value="{{ old('email') }}"
                    placeholder="name@example.com" required autofocus>
                <label for="floatingInput">البريد الإلكتروني</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control" id="floatingPassword"
                    placeholder="كلمة المرور" required>
                <label for="floatingPassword">كلمة المرور</label>
            </div>

            <div class="form-check text-start my-3">
                <input class="form-check-input" type="checkbox" name="remember" value="1" id="checkDefault">
                <label class="form-check-label" for="checkDefault">تذكرني</label>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit">تسجيل الدخول</button>
            <p class="mt-5 mb-3 text-body-secondary">&copy; {{ date('Y') }}</p>
        </form>
    </main>
</body>

</html>
