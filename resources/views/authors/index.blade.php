<!DOCTYPE html>
<html lang="en">
<head>
  <title>Author Table</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-5">

<div class="d-flex justify-content-between">
       <a href="{{route('books.index')}}" class="btn btn-primary">
             Back Home
              </a>

          <a href="{{route('authors.create')}}" class="btn btn-primary">
        Add Author
        </a>
    </div>

  <h2 class="text-center">Author Table</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>AUTHOR NAME</th>
        <th>Email</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($authors as $author)
      <tr>
        <td>{{$author->id}}</td>
        <td>{{$author->name}}</td>
        <td>{{$author->email}}</td>

        <td>
           <div class="d-flex gap-2">
        
          <a href="{{ route('authors.edit',$author) }}" 
                  class="btn btn-primary btn-sm">Edit
</a>

        <form action="{{route('authors.destroy',$author)}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" 
                class="btn btn-danger btn-sm"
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
