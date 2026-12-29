<header class="site-header">
  <div>
    <h1><a href="index.php#home">ZeNX-<span>Learning</span></a></h1>
    <p class="tagline">It's now or never.</p>
  </div>
  <nav aria-label="Main navigation">
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add Course</a></li>
      <li><a href="index.php#tutorials">Tutorials</a></li>
      <li><a href="index.php#media">Media</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#contact">Contact</a></li>
      @if ($username)
      <li><a href="logout.php">Logout ({{ $username }})</a></li>
      @else
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
</header>
