<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pharmacist Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { margin:0; min-height:100vh; display:flex; justify-content:center; align-items:center; background: linear-gradient(180deg, #0b2d57, #061a33); }
    .login-wrapper { width:100%; max-width:420px; padding:32px; border-radius:20px; background: linear-gradient(180deg, #153f73, #0d2a4f); box-shadow:0 20px 50px rgba(0,0,0,0.45);}
    h1,p,label { color:#fff; text-align:center;}
    p { color:#b8c7da; }
    .form-control { background:#0a2240; border:none; color:#fff; border-radius:10px;}
    .form-control::placeholder { color:#8fa9c9; }
    .login-btn { background:linear-gradient(90deg, #4da3ff, #4dff88); color:#0a2240; font-weight:600; border-radius:12px;}
    .back-btn { background:transparent; color:#cfe0f5; border:1px solid #4da3ff; border-radius:12px;}
    .footer-text { margin-top:18px; text-align:center; font-size:0.8rem; color:#9fb4d1;}
    .error-text { color:#ff6b6b; font-size:0.9rem; }
    .alert-session { margin-bottom:15px; font-size:0.95rem; text-align:center; }
  </style>
</head>
<body>

<div class="login-wrapper">
    <h1>Pharmacist Login</h1>
    <p>Access the pharmacist dashboard</p>

    @if(session('error'))
      <div class="alert alert-danger alert-session">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('pharmacist.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" placeholder="Enter full name" value="{{ old('full_name') }}" required>
            @error('full_name') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" value="{{ old('email') }}" required>
            @error('email') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">CNIC</label>
            <input type="text" name="cnic" class="form-control" placeholder="XXXXX-XXXXXXX-X" value="{{ old('cnic') }}" required pattern="\d{5}-\d{7}-\d{1}">
            @error('cnic') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn login-btn">Login</button>
            <button type="button" class="btn back-btn" onclick="window.location.href='{{ route('panel') }}'">← Back</button>
        </div>
    </form>

    <div class="footer-text">© 2025 Pharmacist Panel</div>
</div>

</body>
</html>
