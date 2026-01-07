<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Page</title>
  <?php include 'bootstrap.html'; ?>
  <link rel="stylesheet" href="styles_welcome.css">
</head>

<body style="margin-top: 140px;">

  <header>
    <?php include 'welcome_navbar.php'; ?>
  </header>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var homeLink = document.querySelector('a[href="#home"]');
      if (homeLink) {
        homeLink.addEventListener("click", function(event) {
          event.preventDefault();
          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          });
        });
      }
    });
  </script>

  <section>
    <?php include 'welcome_display.php'; ?>
  </section>

  <section id="services">
    <?php include 'services.php'; ?>
  </section>

  <section id="departments">
    <?php include 'departments.php'; ?>
  </section>

  <section id="doctors">
    <?php include 'doctors.php'; ?>
  </section>

  <section id="appointments"></section>
  <?php include 'appointments_welcome_page.php'; ?>

  <footer>
    <?php include 'footer_welcome.php'; ?>
  </footer>


</body>

</html>