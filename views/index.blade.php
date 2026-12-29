@extends('layout')
@section('title', 'ZeNx-Learning | Work hard today for a brighter tomorrow!')
@section('content')

  <div class="page">

    <main>

      <section id="home">
        <h2>Welcome to ZeNX-Learning</h2>
        <p>ZeNX-Learning is a friendly platform where you can pick up new skills one small step at a time.</p>

        <figure>
          <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Victoria_Hall_Wolverhampton_%28Roger_Kidd%29.jpg" alt="University of Wolverhampton student residence tower seen from Railway Drive">
          <figcaption>University of Wolverhampton</figcaption>
        </figure>
      </section>

      <section id="courses">
        <h2>Popular Courses</h2>
        <p><a class="btn" href="add.php">Add Course</a></p>

        <form class="search-form" method="get" action="index.php#courses">
          <input type="search" name="q" placeholder="Search courses" value="{{ $search }}">
          <select name="filter">
            <option value="">All levels</option>
            @foreach ($levels as $level)
            <option value="{{ $level['LevelID'] }}" @if ($filter == $level['LevelID']) selected @endif>{{ $level['LevelName'] }}</option>
            @endforeach
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <div class="course-grid">
          @forelse ($courses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p class="empty-message">No courses match your search.</p>
          @endforelse
        </div>

        @if ($totalPages > 1)
        <nav class="pagination" aria-label="Course pages">
          @for ($i = 1; $i <= $totalPages; $i++)
            <a href="index.php?page={{ $i }}&amp;q={{ urlencode($search) }}&amp;filter={{ urlencode($filter) }}#courses" @if ($i == $page) class="current" aria-current="page" @endif>{{ $i }}</a>
          @endfor
        </nav>
        @endif

        <h2 class="sub-heading">Beginner Courses</h2>

        <div class="course-grid">
          @forelse ($beginnerCourses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p class="empty-message">No beginner courses match your search.</p>
          @endforelse
        </div>

        <h2 class="sub-heading">Course at a glance</h2>

        <ul>
          @forelse ($courseSummaries as $summary)
            <li>{{ $summary }}</li>
          @empty
            <li>No courses to show.</li>
          @endforelse
        </ul>

        <p><strong>Total study time: {{ formatDuration($totalWeeks) }}</strong></p>
      </section>

      <section id="tutorials">
        <h2>Latest Tutorials</h2>

        <div class="tutorial-list">
          <article>
            <h3>How to Create a Simple Web Page</h3>
            <p class="posted">Posted on 20 November 2026</p>
            <p>Follow these steps to write your first HTML file and open it in a browser.</p>
          </article>

          <article>
            <h3>Study Tips for Beginners</h3>
            <p class="posted">Posted on 15 November 2026</p>
            <p>Short, regular study sessions work better than long, rare ones.</p>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Video and Audio Lessons</h2>

        <h3>Video: Sample Clip</h3>
        <video controls preload="metadata">
          <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
          Your browser does not support the video element.
        </video>

        <h3>Audio: Sample Sound</h3>
        <audio controls preload="metadata">
          <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <p>Download for free to support your learning.</p>

        <ul class="resource-list">
          <li><a href="#">HTML cheat sheet (PDF)</a></li>
          <li><a href="#">CSS Flexbox and Grid guide (PDF)</a></li>
          <li><a href="#">Weekly study planner (PDF)</a></li>
        </ul>
      </section>

    </main>

    <aside>
      <h2>Quick Info</h2>

      <div class="info-card">
        <h3>Study Tips</h3>
        <ul class="check-list">
          <li>Believe in yourself and your goals.</li>
          <li>Make a daily study schedule.</li>
          <li>Give your mind time to relax.</li>
          <li>Work hard today for a brighter tomorrow!</li>
        </ul>
      </div>

      <div class="info-card links">
        <h3>Useful Links</h3>
        <ul class="link-list">
          <li><a href="#">Course Schedule</a></li>
          <li><a href="#">Student Forum</a></li>
          <li><a href="#">Help Center</a></li>
        </ul>
      </div>
    </aside>

  </div>

@endsection
