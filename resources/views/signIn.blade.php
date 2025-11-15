<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إنشاء حساب جديد</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fbc2eb, #a18cd1);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
      animation: fadeIn 1s ease-in;
    }

    .register-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      padding: 40px 50px;
      width: 380px;
      text-align: center;
      animation: slideUp 1s ease forwards;
      transform: translateY(50px);
      opacity: 0;
    }

    @keyframes slideUp {
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    h2 {
      margin-bottom: 20px;
      color: #444;
    }

    .input-box {
      position: relative;
      margin-bottom: 25px;
    }

    input {
      width: 100%;
      padding: 12px;
      border: none;
      border-bottom: 2px solid #ccc;
      outline: none;
      background: transparent;
      font-size: 16px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #a18cd1;
      box-shadow: 0 4px 8px rgba(161, 140, 209, 0.2);
    }

    label {
      position: absolute;
      top: 12px;
      left: 5px;
      color: #aaa;
      font-size: 16px;
      transition: 0.3s;
      pointer-events: none;
    }

    input:focus + label,
    input:not(:placeholder-shown) + label {
      top: -8px;
      left: 0;
      font-size: 13px;
      color: #a18cd1;
    }

    .btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: linear-gradient(45deg, #a18cd1, #fbc2eb);
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(161, 140, 209, 0.4);
    }

    .login-link {
      margin-top: 20px;
      display: inline-block;
      color: #a18cd1;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .login-link:hover {
      color: #7b68ee;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="register-container">
    <h2>إنشاء حساب جديد</h2>

    <form method="POST" action="{{ route('sign.store') }}">
        @csrf
      <div class="input-box">
        <input type="text" id="fname" name="fname" placeholder=" " required>
        <label for="fname">الاسم الأول</label>
      </div>

      <div class="input-box">
        <input type="text" id="lname" name="lname" placeholder=" " required>
        <label for="lname">الاسم الثاني</label>
      </div>

      <div class="input-box">
        <input type="email" id="email" name="email" placeholder=" " required>
        <label for="email">البريد الإلكتروني</label>
      </div>

      <div class="input-box">
        <input type="password" id="password" name="password" placeholder=" " required>
        <label for="password">كلمة المرور</label>
      </div>

      <button type="submit" class="btn">إنشاء الحساب</button>
    </form>

    <a href="{{ url('/login') }}" class="login-link">لديك حساب بالفعل؟ تسجيل الدخول</a>
  </div>

</body>
</html>
