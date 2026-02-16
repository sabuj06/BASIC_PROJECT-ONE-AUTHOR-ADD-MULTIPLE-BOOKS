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
  <h2 class="text-center">Add Author</h2>
  <a href="{{route('authors.index')}}" class="btn btn-primary">Back To Home</a>

  {{-- 🔴 All Errors Show --}}
  @if ($errors->any())
      <div class="alert alert-danger mt-3">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form action="{{route('authors.store')}}" method="POST">
    @csrf

    {{-- Author Name --}}
    <div class="mb-3 mt-3">
      <label for="name">Author Name</label>
      <input type="text"
             class="form-control @error('name') is-invalid @enderror"
             id="name"
             placeholder="Enter name"
             name="name"
             value="{{ old('name', $authors->name ?? '') }}">

      @error('name')
          <div class="text-danger">{{ $message }}</div>
      @enderror
    </div>

    {{-- Author Email --}}
    <div class="mb-3 mt-3">
      <label for="email">Author Email</label>
      <input type="email"
             class="form-control @error('email') is-invalid @enderror"
             id="email"
             placeholder="Enter Author Email"
             name="email"
             value="{{ old('email', $authors->email ?? '') }}">

      @error('email')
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
