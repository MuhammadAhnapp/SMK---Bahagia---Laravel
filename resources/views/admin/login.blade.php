<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Login Admin | {{ $setting('school_name', 'SMK Bahagia') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48.png') }}" />
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/ppdb.css') }}" rel="stylesheet" />
  </head>
  <body class="auth-body">
    <main class="auth-card card">
      <div class="card-body p-4">
        <h1 class="h4">Login Admin</h1>
        <p class="small text-muted">Khusus pengelola website sekolah.</p>
        @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('login.attempt') }}" novalidate>
          @csrf
          <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <input class="form-control" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus />
          </div>
          <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
              <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required />
              <button class="btn btn-outline-navy" type="button" id="togglePass" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" />
            <label class="form-check-label" for="remember">Ingat saya</label>
          </div>
          <button class="btn btn-navy w-100" type="submit">Masuk</button>
        </form>
        <p class="text-center mt-3 mb-0 small"><a href="{{ route('home') }}">Kembali ke website</a></p>
      </div>
    </main>
    <script>
      document.getElementById('togglePass').addEventListener('click', e => {
        const p = document.getElementById('password'), show = p.type === 'password';
        p.type = show ? 'text' : 'password';
        e.currentTarget.innerHTML = '<i class="bi bi-eye' + (show ? '-slash' : '') + '"></i>';
      });
    </script>
  </body>
</html>
