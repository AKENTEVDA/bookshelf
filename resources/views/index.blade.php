<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Книжная полка</title>
</head>

<body>
  <h1>Авторы</h1>
  <a href="/admin/login">Admin panel</a>
  @foreach($users as $key => $user)
  <ul><b><a href='author.php?id = {{$user -> id}}'>{{$user -> firstName }} {{ $user -> lastName }}</a></b>
    @foreach ($user->books as $book)
    <li>{{ $book->name }}</li>
    @endforeach

  </ul>
  @endforeach
</body>

</html>