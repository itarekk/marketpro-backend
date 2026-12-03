<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Verify Password Reset OTP</title>
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/main.js') }}" defer></script>
  <style>
    .otp-container {
      display: flex;
      gap: 10px;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .otp-digit {
      width: 50px;
      height: 50px;
      text-align: center;
      font-size: 22px;
      font-weight: 700;
      border-radius: 12px;
      border: 2px solid #e5e5e5;
      background: #fafafa;
      color: #2c3e50;
      transition: all 0.3s ease;
      margin-bottom: 0 !important;
    }
    .otp-digit:focus {
      outline: none;
      border-color: #e74c3c;
      background: #fff;
      box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.1);
    }
    body.dark-mode .otp-digit {
      background: var(--input-bg);
      color: #ececec;
      border-color: var(--border-color);
    }
    body.dark-mode .otp-digit:focus {
      background: var(--card-bg);
      border-color: #e74c3c;
    }
  </style>
</head>

<body class="signup-bg">

  <div id="verifyResetOtpPage" class="page-container active">
    <!-- Header with title and dark mode toggle -->
    <div style="position:absolute; top:20px; left:25px; right:25px; display:flex; justify-content:space-between; align-items:center; z-index:10;">
      <div style="font-size:16px; color:#888; font-weight:500; letter-spacing:0.5px;">Market Pro</div>
      <button onclick="toggleDarkMode()" style="background:none; border:none; font-size:18px; cursor:pointer;" title="Toggle Dark Mode">🌓</button>
    </div>

    <div class="page">
      <div class="logo">
        <span class="dots">•••</span>
        <span class="red">Market</span>
        <span>Pro</span>
      </div>

      <div class="content">
        <!-- Verification Form -->
        <div class="form-box" style="max-width: 480px; margin: 0 auto;">
          <h1>Verify Reset Code</h1>
          <p>Please enter the 6-digit code sent to your email address.</p>

          <form action="{{ url('/verify-reset-otp') }}" method="POST">
            @if ($errors->any())
              <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <ul style="list-style: none; padding: 0; margin: 0;">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            @if (session('success'))
              <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
              </div>
            @endif
            @csrf

            <input type="hidden" name="email" value="{{ request('email', $email ?? '') }}" />
            
            <div style="margin-bottom: 18px;">
              <label style="font-weight: 600; font-size: 14px; margin-bottom: 8px; display: block;">Verification Code (OTP)</label>
              <div class="otp-container">
                <input type="text" class="otp-digit" maxlength="1" required />
                <input type="text" class="otp-digit" maxlength="1" required />
                <input type="text" class="otp-digit" maxlength="1" required />
                <input type="text" class="otp-digit" maxlength="1" required />
                <input type="text" class="otp-digit" maxlength="1" required />
                <input type="text" class="otp-digit" maxlength="1" required />
              </div>
              <input type="hidden" name="otp" id="combinedOtp" />
            </div>

            <button type="submit" class="btn">Verify Code</button>

            <div class="help-text">
              or<br />
              <a href="{{ route('login') }}">Back to Login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const digits = document.querySelectorAll('.otp-digit');
      const hiddenOtp = document.getElementById('combinedOtp');
      const form = document.querySelector('form');

      digits.forEach((digit, idx) => {
        // Only allow digit inputs
        digit.addEventListener('input', function(e) {
          digit.value = digit.value.replace(/[^0-9]/g, '');
          
          // Auto-focus next field
          if (digit.value.length === 1 && idx < digits.length - 1) {
            digits[idx + 1].focus();
          }
        });

        // Focus previous field on backspace
        digit.addEventListener('keydown', function(e) {
          if (e.key === 'Backspace' && digit.value.length === 0 && idx > 0) {
            digits[idx - 1].focus();
          }
        });
        
        // Clipboard copy-paste support
        digit.addEventListener('paste', function(e) {
          e.preventDefault();
          const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').substring(0, 6);
          
          for (let i = 0; i < pastedData.length && idx + i < digits.length; i++) {
            digits[idx + i].value = pastedData[i];
            if (idx + i < digits.length - 1) {
              digits[idx + i + 1].focus();
            }
          }
        });
      });

      // Merge inputs on form submit
      form.addEventListener('submit', function(e) {
        let otp = '';
        digits.forEach(digit => {
          otp += digit.value;
        });
        hiddenOtp.value = otp;
      });
    });
  </script>
</body>
</html>
