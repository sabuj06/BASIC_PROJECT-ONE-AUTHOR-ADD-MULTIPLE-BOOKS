<!DOCTYPE html>
<html lang="en">
<head>
  <title>Index Page</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <div class="d-flex justify-content-between">
       <a href="{{route('books.create')}}" class="btn btn-primary">
             Add Books
              </a>

          <a href="{{route('authors.index')}}" class="btn btn-primary">
        Add Author
        </a>
    </div>
      <h2 class="text-center">Book Table</h2>
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Author Name</th>
              <th>Publication Year</th>
              <th>Price</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($books as $book)
            <tr>
              <td>{{$book->id}}</td>
              <td>{{$book->title}}</td>
              <td>{{$book->author->name}}</td>
              <td>{{$book->publication_year}}</td>
              <td>{{$book->price}}</td>
              <td>
                <div class="d-flex gap-2">

    <a href="{{route('books.edit',$book)}}" class="btn btn-primary">
        Edit
    </a>

    <form action="{{route('books.destroy',$book)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"
            onclick="return confirm('Are You Sure To Delete?')">
            Delete
        </button>
    </form>
</div>  
             </td>
            </tr>
            @endforeach
          </tbody>
        </table>
    </div>
</body>
</html>