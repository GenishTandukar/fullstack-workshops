<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require 'blade.php';

// Which course? The number comes from the address: edit.php?id=3
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the saved course
$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, LengthWeeks, LevelID, CourseImage
     FROM course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

// The levels for the drop-down list
$levels = $pdo->query('SELECT LevelID, LevelName FROM level ORDER BY LevelID')->fetchAll();

// Start with the saved values, so the form opens already filled in
$errors = [];
$title = $record['Title'];
$description = $record['Description'];
$length = $record['LengthWeeks'];
$levelId = $record['LevelID'];
$currentImage = $record['CourseImage'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Get what the user typed
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $length = trim($_POST['length'] ?? '');
    $levelId = trim($_POST['level'] ?? '');

    // 2. Check the text fields
    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required and must be 255 characters or fewer.';
    }
    // ctype_digit: are all the characters digits?
    if (!ctype_digit($length) || $length < 1 || $length > 52) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 52.';
    }
    // Does this level exist in the level table?
    $stmt = $pdo->prepare('SELECT LevelID FROM level WHERE LevelID = ?');
    $stmt->execute([$levelId]);
    if (!$stmt->fetch()) {
        $errors[] = 'Choose a level from the list.';
    }

    // 3. Check the image (from your Part 2 workshop). The image is optional.
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // 4. If there are no errors, save the changes
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE course
                 SET Title = :title, Description = :description,
                     LengthWeeks = :length, LevelID = :level,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'length' => $length,
                'level' => $levelId,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);

            // A new image was saved: remove the old file
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

echo $blade->run('edit', [
  'errors'       => $errors,
  'title'        => $title,
  'description'  => $description,
  'length'       => $length,
  'levelId'      => $levelId,
  'levels'       => $levels,
  'currentImage' => $currentImage,
]);
