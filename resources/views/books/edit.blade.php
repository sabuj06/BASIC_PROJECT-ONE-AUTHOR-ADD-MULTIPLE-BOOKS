<!DOCTYPE html>
<html lang="en">
<head>
  <title>Edit Book</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center">Edit Book</h2>
  <a href="{{route('books.index')}}" class="btn btn-primary">Back To Home</a>

  <form action="{{route('books.update', $book->id)}}" method="POST">
       @csrf
       @method('PUT')

    <!-- Title -->
    <div class="mb-3 mt-3">
      <label>Title</label>
      <input type="text" class="form-control" name="title"
             value="{{ $book->title }}">
    </div>

    <!-- Author -->
    <div class="mb-3 mt-3">
      <select class="form-select" name="author_id">
        <option value="">Select Author</option>
        @foreach($authors as $author)
          <option value="{{ $author->id }}"
            {{ $author->id == $book->author_id ? 'selected' : '' }}>
            {{ $author->name }}
          </option>
        @endforeach
      </select>
    </div>

    <!-- Publication Year -->
    <div class="mb-3 mt-3">
      <label>Publication Year</label>
      <input type="number" class="form-control" name="publication_year"
             value="{{ $book->publication_year }}">
    </div>

    <!-- Price -->
    <div class="mb-3 mt-3">
      <label>Price</label>
      <input type="number" class="form-control" name="price"
             value="{{ $book->price }}">
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-success">Update</button>
    </div>

  </form>
</div>

</body>
</html>
