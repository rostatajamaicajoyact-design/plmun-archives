<!DOCTYPE html>
<html>
<head>
    <title>Register - PLMun Archives</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e6ecf2;
            color: #222;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }

        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            padding: 34px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(13, 31, 54, 0.12);
        }

        .brand-title {
            margin: 0 0 18px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #142d4e;
        }

        .form-heading {
            margin: 0 0 16px;
            font-size: 0.95rem;
            font-weight: normal;
            color: #222;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        label {
            display: block;
            font-size: 0.88rem;
            color: #222;
            margin-bottom: 6px;
        }

        .label-row label {
            margin-bottom: 0;
        }

        .char-count {
            font-size: 0.78rem;
            color: #666;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #9aa5b1;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 0.9rem;
            color: #222;
            background: #fff;
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #8c96a2;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #142d4e;
            box-shadow: 0 0 0 2px rgba(20, 45, 78, 0.15);
        }

        .error-box {
            background: #fdecea;
            color: #b71c1c;
            border-left: 3px solid #c0392b;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 14px;
            font-size: 0.84rem;
        }

        .btn-register {
            width: 100%;
            background: #142d4e;
            color: #ffffff;
            padding: 11px 16px;
            border: none;
            border-radius: 2px;
            font-size: 0.85rem;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.2s;
        }

        .btn-register:hover {
            background: #0d1f36;
        }

        .auth-footer {
            margin-top: 16px;
            font-size: 0.88rem;
            color: #222;
        }

        .auth-footer a {
            color: #1a4b8c;
            text-decoration: underline;
        }

        .auth-footer a:hover {
            color: #0d1f36;
        }
    </style>
</head>

<body>

<div class="auth-card">
    <h1 class="brand-title">PLMun Archives</h1>
    <p class="form-heading">Create Your Account</p>

    @if ($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Enter your username" required autofocus>
        </div>

        <div class="form-group">
            <div class="label-row">
                <label for="student_number">Student Number</label>
                <span id="student-number-count" class="char-count">0 / 8</span>
            </div>
            <input id="student_number" type="text" name="student_number" value="{{ old('student_number') }}" placeholder="Max 8 characters" maxlength="8" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Enter password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm password" required>
        </div>

        <button type="submit" class="btn-register">Register</button>
    </form>

    <div class="auth-footer">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
</div>

<script>
    const studentNumberInput = document.getElementById('student_number');
    const charCount = document.getElementById('student-number-count');

    function updateCounter() {
        charCount.textContent = `${studentNumberInput.value.length} / 8`;
    }

    studentNumberInput.addEventListener('input', updateCounter);
    updateCounter();
</script>

</body>
</html>