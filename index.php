<?php
require 'session_config.php';
require_once __DIR__ . '/functions.php';
require __DIR__ . '/connect.php';
require 'blade.php';

// 1. What did the visitor ask for? (from the address: index.php?q=html&filter=1&page=2)
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');   // a LevelID, or empty for all levels
$page = (int) ($_GET['page'] ?? 1);
if ($page < 1) {
  $page = 1;
}
$perPage = 10;
$like = '%' . $search . '%';

// 2. Build the condition once. It is used by both queries below.
$condition = 'c.Title LIKE ?';
if ($filter !== '') {
  // add one more condition only when a level was chosen
  $condition = $condition . ' AND c.LevelID = ' . (int) $filter;
}

// 3. How many courses match? This gives the number of pages.
$stmt = $pdo->prepare("SELECT COUNT(*) FROM course c WHERE $condition");
$stmt->execute([$like]);
$totalCourses = $stmt->fetchColumn();
$totalPages = (int) ceil($totalCourses / $perPage);
if ($totalPages < 1) {
  $totalPages = 1;
}
if ($page > $totalPages) {
  $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

// 4. Get only the courses for this page.
//    $perPage and $offset are whole numbers made by our own code, so they are safe here.
$stmt = $pdo->prepare(
  "SELECT c.*, l.LevelName
   FROM course c
   INNER JOIN level l ON c.LevelID = l.LevelID
   WHERE $condition
   ORDER BY c.CourseID DESC
   LIMIT $perPage OFFSET $offset"
);
$stmt->execute([$like]);
$courses = $stmt->fetchAll();

// The levels for the filter drop-down
$levels = $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll();

// 5. Your Week 2 functions
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks      = getTotalWeeks($courses);

// 6. Send everything to the view
echo $blade->run('index', [
  'courses'         => $courses,
  'beginnerCourses' => $beginnerCourses,
  'courseSummaries' => $courseSummaries,
  'totalWeeks'      => $totalWeeks,
  'search'          => $search,
  'filter'          => $filter,
  'levels'          => $levels,
  'page'            => $page,
  'totalPages'      => $totalPages,
]);
