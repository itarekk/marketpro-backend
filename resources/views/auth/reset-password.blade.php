<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Market Pro - Reset Password</title>
  <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="login-bg">

  <div id="resetPasswordPage" class="page-container active">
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

      <div class="content" style="justify-content: center; align-items: center; min-height: calc(100vh - 120px);">
        <!-- Reset Password Card -->
        <div class="form-box" style="max-width: 480px; width: 100%; margin: 0 auto; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);">
          <h1>Reset Password</h1>
          <p>Please enter the OTP sent to your email and your new password.</p>

          <form id="resetPasswordForm" action="{{ route('password.update') }}" method="POST">
            @csrf

            <!-- Validation Errors -->
            @if($errors->any())
              <div style="background-color: #fceceb; color: #e74c3c; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 1px solid #f9d8d6; display: flex; align-items: center; gap: 8px;">
                <svg viewBox="0 0 24 24" style="width:20px; height:20px; flex-shrink:0; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round;">
                  <circle cx="12" cy="12" r="10"></circle>
                  <line x1="12" y1="8" x2="12" y2="12"></line>
                  <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>
                  @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                  @endforeach
                </span>
              </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
              <div style="background-color: #eafaf1; color: #2ecc71; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 1px solid #d4efdf; display: flex; align-items: center; gap: 8px;">
                <svg viewBox="0 0 24 24" style="width:20px; height:20px; flex-shrink:0; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; stroke-linejoin:round;">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
              </div>
            @endif

            <!-- Email Address (read-only as it is verified) -->
            <label for="email">E-mail Address</label>
            <input id="email" name="email" type="email" placeholder="Enter your email" required value="{{ old('email', $email ?? request('email')) }}" readonly style="background-color: #fafafa; color: #7f8c8d; cursor: not-allowed;" />

            <!-- Hidden Input for Verified OTP -->
            <input type="hidden" name="otp" value="{{ $otp ?? request('otp') }}" />

            <!-- New Password -->
            <label for="password">New Password</label>
            <input id="password" name="password" type="password" placeholder="Min. 8 chars, 1 letter, 1 number" required />

            <!-- Confirm Password -->
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm your new password" required />

            <button type="submit" class="btn">Reset Password</button>

            <div class="help-text">
              <a href="{{ route('login') }}">Back to Login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
