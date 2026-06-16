<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | FP Silva Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page">
    <form class="login-card" method="post" action="{{ route('login.store') }}">
        @csrf
        <h1>FP Silva Admin</h1>
        <p>Acesse o painel administrativo.</p>
        <div class="grid">
            <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="error">{{ $message }}</span>@enderror</label>
            <label>Senha<input type="password" name="password" required>@error('password')<span class="error">{{ $message }}</span>@enderror</label>
            <label><span><input type="checkbox" name="remember" value="1"> Manter conectado</span></label>
            <button class="button button-primary" type="submit">Entrar</button>
        </div>
    </form>
</body>
</html>
