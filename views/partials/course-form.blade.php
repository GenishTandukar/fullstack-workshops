@if ($errors)
<ul class="errors">
  @foreach ($errors as $error)
  <li>{{ $error }}</li>
  @endforeach
</ul>
@endif

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100" value="{{ $title }}">

  <label for="description">Description</label>
  <input type="text" id="description" name="description" maxlength="255" value="{{ $description }}">

  <label for="length">Length (weeks)</label>
  <input type="number" id="length" name="length" min="1" max="52" value="{{ $length }}">

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    @foreach ($levels as $level)
    <option value="{{ $level['LevelID'] }}" @if ($levelId == $level['LevelID']) selected @endif>{{ $level['LevelName'] }}</option>
    @endforeach
  </select>

  @if (!empty($currentImage))
  <div class="current-image">
    <p>Current image (upload a new one to replace it):</p>
    <img src="uploads/{{ $currentImage }}" alt="Current course image">
  </div>
  @endif

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit">{{ $buttonText }}</button>
  <a class="cancel-link" href="index.php">Cancel</a>
</form>
