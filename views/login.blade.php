@extends('layout')
@section('title', 'Login | ZeNX-Learning')
@section('content')

  <div class="form-page">
    <section>
      <h2>Login</h2>
      @if ($error)
        <p class="error">{{ $error }}</p>
      @endif
      <form method="post">
        <input type="text" name="username" placeholder="Username" value="{{ $typedUsername }}">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Login</button>
      </form>
      <p>No account? <a href="register.php">Register</a></p>
    </section>
  </div>

@endsection
