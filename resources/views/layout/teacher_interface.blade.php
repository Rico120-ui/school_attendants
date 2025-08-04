<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SETEC Institute Dashboard</title>
  <link rel="stylesheet" href="{{ URL::asset('css/teacher.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="layout-container">
    <div class="sidebar">
      <div class="logo-setec">
        <a href="{{ route('teacher.teacher_dashboard') }}">
            <img class="logo" src="{{ asset('images/setec-logo.png') }}" alt="SETEC Logo">
        </a>
      </div>
      
      <h2>SETEC INSTITUTE</h2>

      <div class="menu-section">
        <div class="menu-title">
          <i class="fa-solid fa-user"></i>
          <a href="{{ route('teacher.teacher_dashboard') }}" class="menu-link"> Profile</a>
        </div>
        <div class="submenu">
          <a href="{{ route('teacher.teacher_information') }}">User Information</a>
          <a href="{{ route('teacher.teacher_edit_profile') }}">Edit Profile</a>
        </div>
      </div>

      <div class="menu-section">
        <div class="menu-title"> <i class="fa-solid fa-people-group"></i> Student Information</div>
        <div class="submenu">
          <a href="#">Attendance Report</a>
          <a href="#">Student Profile</a>
        </div>
      </div>

      <div class="menu-section">
        <div class="menu-title"> <i class="fa-solid fa-qrcode"></i>QR Code</div>
        <div class="submenu">
          <a href="#">Generate QR Code</a>
          <a href="#">QR Code Report</a>
        </div>
      </div>

      <div class="menu-section">
        <div class="menu-title" href="#"> <i class="fa-solid fa-square-pen"></i>REGISTER</div>
      </div>

      <button class="logout"><a href="{{ route('login') }}">Log out</a></button>
    </div>

    <div class="main">
      <div class="header" id="main-header">
        <div>@yield('toolbar')</div>
      </div>
      <div class="welcome">
        <h1>@yield('rightTitle')</h1>
        <div>@yield('content')</div>
      </div>
    </div>
  </div> <!-- END layout-container -->

  <script>
    const header = document.getElementById('main-header');
    window.addEventListener('scroll', function () {
      if (window.scrollY > 10) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  </script>
</body>
</html>
