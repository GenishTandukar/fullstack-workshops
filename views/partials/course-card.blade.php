<article class="course-card">
  @if (!empty($course['CourseImage']))
  <img class="card-art" src="uploads/{{ $course['CourseImage'] }}" alt="{{ $course['AltText'] ?? $course['Title'] }}">
  @elseif (!empty($course['ImagePath']))
  <img class="card-art" src="{{ $course['ImagePath'] }}" alt="{{ $course['AltText'] ?? $course['Title'] }}">
  @endif
  <div class="course-body">
    <h3>{{ $course['Title'] }}</h3>
    <p>{{ $course['Description'] }}</p>
    <span class="level">{{ $course['LevelName'] }}</span>
    <a href="#" class="btn">Start course</a>
    <div class="card-actions">
      <a href="edit.php?id={{ $course['CourseID'] }}">Edit</a>
      <a class="danger" href="delete.php?id={{ $course['CourseID'] }}">Delete</a>
    </div>
  </div>
</article>
