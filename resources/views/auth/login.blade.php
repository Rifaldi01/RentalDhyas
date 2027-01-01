@extends('layouts.auth')

@section('title', 'Masuk · Dhyas Rental')

@section('content')
<style>
.dhyas-auth-body{margin:0!important;min-width:320px;min-height:100vh;background:#f3f8fc;overflow-x:hidden}
.dhyas-login{min-height:100vh;min-height:100svh;width:100%;display:grid;grid-template-columns:minmax(420px,.88fr) minmax(0,1.12fr);background:#f3f8fc;font-family:'DM Sans',sans-serif;color:#0e2a43;overflow:hidden}
.dhyas-login *{box-sizing:border-box}.dhyas-login .login-side{display:flex;align-items:center;justify-content:center;min-width:0;padding:clamp(28px,5vw,76px);background:#fff}
.dhyas-login .login-inner{width:100%;max-width:420px}.dhyas-login .brand{display:flex;align-items:center;gap:13px;margin-bottom:58px}.dhyas-login .brand img{width:58px;height:58px;object-fit:contain}.dhyas-login .brand strong{display:block;font:800 22px Manrope,sans-serif;letter-spacing:.12em}.dhyas-login .brand small{display:block;color:#7d93a6;font-size:9px;letter-spacing:.16em;font-weight:800}
.dhyas-login .kicker{color:#2788cf;font-size:10px;letter-spacing:.2em;font-weight:800}.dhyas-login h1{font:800 34px Manrope,sans-serif;letter-spacing:-.04em;margin:10px 0;color:#0e2a43}.dhyas-login .intro{color:#71869a;font-size:14px;line-height:1.7;margin-bottom:30px}
.dhyas-login label{font-size:12px;font-weight:700;color:#36546d;margin-bottom:8px}.dhyas-login .form-control{border:1px solid #dce8f1;border-radius:11px;padding:13px 14px;height:auto;font-size:13px}.dhyas-login .form-control:focus{border-color:#59aafe;box-shadow:0 0 0 4px #59aafe20}.dhyas-login .auth-submit{width:100%;border:0;border-radius:11px;padding:14px;background:linear-gradient(100deg,#0e2a43,#17618e,#59aafe);color:white;font-weight:800;margin-top:20px;box-shadow:0 9px 20px #0e2a4320}.dhyas-login .auth-link{font-size:11px;color:#1683c9;text-decoration:none;font-weight:700}.dhyas-login .remember-row{display:flex;align-items:center;gap:8px;margin-top:14px;color:#6e8498;font-size:12px}.dhyas-login .secure{margin-top:30px;color:#91a1ae;font-size:11px;display:flex;gap:8px;align-items:center}
.dhyas-login .visual{position:relative;min-width:0;overflow:hidden;display:flex;align-items:flex-end;padding:clamp(36px,6vw,96px);background:linear-gradient(145deg,#0e2a43,#164e75 58%,#59aafe);color:white}.dhyas-login .visual:before{content:"";position:absolute;width:560px;height:560px;border:1px solid #ffffff30;border-radius:50%;top:-210px;right:-160px;box-shadow:0 0 0 50px #ffffff0b,0 0 0 105px #ffffff09}.dhyas-login .visual:after{content:"DHYAS";position:absolute;right:5%;top:13%;font:900 clamp(70px,12vw,170px) Manrope,sans-serif;letter-spacing:-.08em;color:#ffffff0d}.dhyas-login .visual-content{position:relative;z-index:1;max-width:560px}.dhyas-login .visual-tag{font-size:10px;letter-spacing:.25em;color:#b9e0ff;font-weight:800}.dhyas-login .visual h2{font:800 clamp(34px,4.5vw,58px) Manrope,sans-serif;line-height:1.08;margin:18px 0}.dhyas-login .visual p{color:#d9ecfa;line-height:1.8;max-width:480px}.dhyas-login .visual-points{display:flex;flex-wrap:wrap;gap:10px;margin-top:28px}.dhyas-login .visual-points span{border:1px solid #ffffff35;background:#ffffff12;padding:10px 13px;border-radius:30px;font-size:11px}
@media(max-width:980px){
 .dhyas-login{grid-template-columns:minmax(0,1fr)}
 .dhyas-login .visual{display:none}
 .dhyas-login .login-side{min-height:100vh;min-height:100svh;padding:clamp(28px,7vw,64px) 24px}
 .dhyas-login .login-inner{max-width:440px}
 .dhyas-login .brand{margin-bottom:clamp(30px,7vh,52px)}
}
@media(max-width:480px){
 .dhyas-login .login-side{padding:28px 20px}
 .dhyas-login .brand img{width:48px;height:48px}
 .dhyas-login .brand strong{font-size:19px}
 .dhyas-login h1{font-size:clamp(27px,8vw,34px)}
 .dhyas-login .intro{font-size:13px;margin-bottom:24px}
 .dhyas-login .form-control{min-height:48px;font-size:16px}
 .dhyas-login .auth-submit{min-height:48px}
 .dhyas-login .secure{margin-top:24px;line-height:1.5}
}
</style>
<div class="dhyas-login">
 <section class="login-side"><div class="login-inner">
  <div class="brand"><img src="{{ asset('logo/logo-dhyas.png') }}" alt="Dhyas"><span><strong>DHYAS</strong><small>RENTAL & ASSET OPERATIONS</small></span></div>
  <div class="kicker">YOUR ASSET CONTROL CENTER</div><h1>Selamat datang kembali.</h1><p class="intro">Masuk untuk mengelola inventaris, perlengkapan rental, dan aktivitas operasional Dhyas.</p>
  <form method="POST" action="{{ route('login') }}">@csrf
   <div class="mb-3"><label for="email">Alamat email</label><input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@perusahaan.com">@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   <div class="mb-2"><div class="d-flex justify-content-between"><label for="password">Password</label>@if(Route::has('password.request'))<a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>@endif</div><input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password">@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror</div>
   <label class="remember-row"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat perangkat ini</label>
   <button type="submit" class="auth-submit">Masuk ke workspace <i class="bi bi-arrow-right ms-2"></i></button>
  </form>
  <div class="secure"><i class="bi bi-shield-lock"></i> Akses sistem dilindungi autentikasi.</div>
 </div></section>
 <section class="visual"><div class="visual-content"><div class="visual-tag">DHYAS RENTAL · ASSET OPERATIONS</div><h2>Every asset.<br>In its right place.</h2><p>Ekosistem pengelolaan rental yang membantu tim bekerja lebih terukur, inventaris lebih tertata, dan pergerakan barang terlacak.</p><div class="visual-points"><span><i class="bi bi-check2-circle me-1"></i> Asset visibility</span><span><i class="bi bi-arrow-left-right me-1"></i> Stock movement</span><span><i class="bi bi-shield-check me-1"></i> Operational control</span></div></div></section>
</div>
@endsection
