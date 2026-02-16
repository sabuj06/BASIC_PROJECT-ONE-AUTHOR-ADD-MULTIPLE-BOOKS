<!DOCTYPE html>
<html lang="en">
<head>
  <title>Books Add</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">
  <h2 class="text-center">Add Books</h2>
  <a href="{{route('books.index')}}" class="btn btn-primary">Back To Home</a>

  {{-- 🔴 All Errors Top --}}
  @if ($errors->any())
      <div class="alert alert-danger mt-3">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form action="{{route('books.store')}}" method="POST">
       @csrf

    {{-- Title --}}
    <div class="mb-3 mt-3">
      <label for="title">Title</label>
      <input type="text"
             class="form-control @error('title') is-invalid @enderror"
             id="title"
             placeholder="Enter title"
             name="title"
             value="{{ old('title') }}">

      @error('title')
          <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Author Dropdown --}}
    <div class="mb-3 mt-3">
        <select class="form-select @error('author_id') is-invalid @enderror"
                name="author_id">

            <option value="">Select Author</option>

            @foreach($authors as $author)
                <option value="{{ $author->id }}"
                    {{ old('author_id') == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>

        @error('author_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    {{-- Publication Year --}}
    <div class="mb-3 mt-3">
      <label for="publication_year">Publication Year</label>
      <input type="number"
             class="form-control @error('publication_year') is-invalid @enderror"
             id="publication_year"
             placeholder="Enter publication year"
             name="publication_year"
             value="{{ old('publication_year') }}">

      @error('publication_year')
          <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Price --}}
    <div class="mb-3 mt-3">
      <label for="price">Price:</label>
      <input type="number"
             step="0.01"
             class="form-control @error('price') is-invalid @enderror"
             id="price"
             placeholder="Enter Price"
             name="price"
             value="{{ old('price') }}">

      @error('price')
          <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-success">Submit</button>
    </div>
  </form>
</div>

</body>
</html>
