 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Booking</title>
  @yield('styles')
</head>
<body>
  <div class="container">
    <nav>
      <a href="/">Home</a> |
      <a href="/about">About</a> |
      <a href="/contact">Contact</a> |
      <a href="/booking">Booking</a>
    </nav>
    <hr>
    @yield('content')
  </div>

  @yield('scripts')
</body>
</html>
