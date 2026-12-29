@extends('layout')
@section('title', 'Delete Course | ZeNX-Learning')
@section('content')

  <div class="form-page">
    <section>
      <h2>Delete Course</h2>
      @if ($error)
      <p class="error">{{ $error }}</p>
      @endif
      <p>Are you sure you want to delete <strong>{{ $title }}</strong>?</p>
      <form method="post">
        <button type="submit" class="danger-btn">Yes, delete</button>
        <a class="cancel-link" href="index.php">Cancel</a>
      </form>
    </section>
  </div>

@endsection
