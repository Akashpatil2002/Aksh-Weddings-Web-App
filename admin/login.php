<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Aksh Dashboard</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="./assets/css/tailwind.output.css" />
  <script
    src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"
    defer></script>
  <script src="./assets/js/init-alpine.js"></script>
</head>

<body>
  <?php
  session_start();
  ob_start();
  include('./includes/config.php');

  $showAlert = false;

  // 🔹 If redirected from logout or unauthorized access
  if (isset($_GET['message'])) {
    if ($_GET['message'] === 'loginfirst') {
      $_SESSION['status'] = "⚠️ Login First!";
      $_SESSION['status_code'] = "warning";
    }
  }


  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM signup WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
      $user = $res->fetch_assoc();
      if (password_verify($password, $user['password'])) {
        $_SESSION['alogin'] = $user['email'];
        $_SESSION['status'] = "🎉 Login Successful!";
        $_SESSION['status_code'] = "success";
        $showAlert = true;
      } else {
        $_SESSION['status'] = "⚠️ Invalid Password!";
        $_SESSION['status_code'] = "error";
      }
    } else {
      $_SESSION['status'] = "❌ No account found!";
      $_SESSION['status_code'] = "error";
    }
  }
  ob_end_flush();
  ?>

  <div class="flex items-center min-h-screen p-6">
    <div class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
      <div class="flex flex-col overflow-y-auto md:flex-row">
        <div class="h-32 md:h-auto md:w-1/2">
          <img aria-hidden="true" class="object-cover w-full h-full dark:hidden" src="./assets/img/login-office.jpeg" alt="Office" />
          <img aria-hidden="true" class="hidden object-cover w-full h-full dark:block" src="./assets/img/login-office-dark.jpeg" alt="Office" />
        </div>
        <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
          <div class="w-full">
            <form method="POST" action="">
              <div class="w-full">
                <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">Login</h1>

                <label class="block text-sm">
                  <span class="text-gray-700 dark:text-gray-400">Email</span>
                  <input
                    name="email"
                    type="email"
                    required
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400
                  focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    placeholder="example@email.com" />
                </label>

                <label class="block mt-4 text-sm">
                  <span class="text-gray-700 dark:text-gray-400">Password</span>
                  <input
                    name="password"
                    type="password"
                    required
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400
                  focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                    placeholder="***************" />
                </label>

                <button type="submit"
                  class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors
                duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700
                focus:outline-none focus:shadow-outline-purple">
                  Log in
                </button>

                <hr class="my-8" />

                <!-- <p class="mt-4">
                  <a class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline" href="./forgot-password.php">
                    Forgot your password?
                  </a>
                </p>
                <p class="mt-1">
                  <a class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline" href="./create-account.php">
                    Create account
                  </a>
                </p> -->
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>


  <?php
  if (isset($_SESSION['status']) && $_SESSION['status'] != ''):
  ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      Swal.fire({
        icon: '<?php echo $_SESSION['status_code']; ?>',
        title: '<?php echo $_SESSION['status']; ?>',
        showConfirmButton: true,
        timer: 2000
      }).then(() => {
        <?php if (isset($showAlert) && $showAlert): ?>
          window.location.href = 'index.php';
        <?php endif; ?>
      });
    </script>
  <?php
    unset($_SESSION['status']);
    unset($_SESSION['status_code']);
  endif;
  ?>
</body>

</html>
<script>
  // Prevent browser back navigation after logout
  if (window.history && window.history.pushState) {
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function() {
      window.history.pushState(null, "", window.location.href);
      window.location.href = "login.php"; // redirect again if user presses back
    };
  }
</script>