<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'TraderNotes')</title>
  <link rel="stylesheet" href="{{ asset('css/main.css') }}">

</head>
<body>

<nav class="nav">
  <a href="{{ route('home') }}" class="logo">
  <img src="{{ asset('images/mifx.png') }}" alt="MFX Hedge Fund">
</a>

  <div class="menu">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
    <a href="{{ route('research.index') }}" class="{{ request()->routeIs('research.*') ? 'active' : '' }}">Research</a>
    <a href="{{ route('journal.index') }}" class="{{ request()->routeIs('journal.*') ? 'active' : '' }}">Journal</a>
    @auth
      <a href="{{ route('admin.research.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
      <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="background: none; border: none; color: #6b7280; cursor: pointer; font-size: 15px;">Logout</button>
      </form>
    @endauth
  </div>
</nav>

<main>
  @yield('content')
</main>

<footer>
  <p>For educational and documentation purposes only.</p>
</footer>

</body>
</html>
