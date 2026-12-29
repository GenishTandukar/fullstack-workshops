@extends('layout')
@section('title', 'Edit Course | ZeNX-Learning')
@section('content')

  <div class="form-page">
    <section>
      <h2>Edit Course</h2>
      @include('partials.course-form', ['buttonText' => 'Save changes'])
    </section>
  </div>

@endsection
