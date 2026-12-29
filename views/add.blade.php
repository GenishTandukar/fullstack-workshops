@extends('layout')
@section('title', 'Add Course | ZeNX-Learning')
@section('content')

  <div class="form-page">
    <section>
      <h2>Add Course</h2>
      @include('partials.course-form', ['buttonText' => 'Add', 'currentImage' => null])
    </section>
  </div>

@endsection
