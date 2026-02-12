<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cashier Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
*{font-family:Segoe UI, Tahoma}
body{
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:linear-gradient(180deg,#0b2d57,#061a33);
}
.login-wrapper{
  width:420px;
  padding:32px;
  border-radius:20px;
  background:linear-gradient(180deg,#153f73,#0d2a4f);
  box-shadow:0 20px 50px rgba(0,0,0,.45);
}
h1,p,label{color:#fff;text-align:center}
p{color:#b8c7da}
.form-control{
  background:#0a2240;
  color:#fff;
  border:none;
  border-radius:10px;
}
.form-control::placeholder{color:#8fa9c9}
.login-btn{
  background:linear-gradient(90deg,#4da3ff,#4dff88);
  color:#0a2240;
  font-weight:600;
  border-radius:12px;
}
.back-btn{
  background:transparent;
  border:1px solid #4da3ff;
  color:#cfe0f5;
  border-radius:12px;
}
.invalid{border:2px solid red!important}
#errorMsg{
  color:#ff6b6b;
  text-align:center;
  margin-top:10px;
  font-weight:600;
}
</style>
</head>

<body>

<div class="login-wrapper">
<h1>Cashier Login</h1>
<p>Access the cashier dashboard</p>

<form id="cashierForm" method="POST" action="{{ route('cashier.login.submit') }}">
@csrf

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="fullname" class="form-control" placeholder="Enter cashier name">
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" placeholder="Enter password">
</div>

<div class="d-grid gap-2">
<button type="submit" class="btn login-btn">Login</button>

<button type="button" class="btn back-btn"
onclick="window.location.href='{{ route('panel') }}'">
← Back
</button>
</div>
</form>

@if(session('error'))
<p id="errorMsg">{{ session('error') }}</p>
@endif

</div>

<script>
document.getElementById('cashierForm').addEventListener('submit',function(e){
  const name=document.querySelector('[name="fullname"]');
  const pass=document.querySelector('[name="password"]');

  name.classList.remove('invalid');
  pass.classList.remove('invalid');

  if(!name.value.trim() || !pass.value.trim()){
    e.preventDefault();
    if(!name.value.trim()) name.classList.add('invalid');
    if(!pass.value.trim()) pass.classList.add('invalid');
  }
});
</script>

</body>
</html>
