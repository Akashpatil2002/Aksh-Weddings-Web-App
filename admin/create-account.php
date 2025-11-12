<?php
include("./includes/config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);
  $confirm_password = trim($_POST['confirm_password']);
  $showAlert = false;

  if (empty($email) || empty($password) || empty($confirm_password)) {
    $_SESSION['status'] = "⚠️ All fields are required!";
    $_SESSION['status_code'] = "warning";
    $showAlert = true;
  } elseif ($password !== $confirm_password) {
    $_SESSION['status'] = "⚠️ Passwords do not match!";
    $_SESSION['status_code'] = "error";
    $showAlert = true;
  } else {
    $check = $conn->prepare("SELECT id FROM signup WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
      $_SESSION['status'] = "⚠️ Email already exists!";
      $_SESSION['status_code'] = "warning";
      $showAlert = true;
    } else {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO signup (email, password) VALUES (?, ?)");
      $stmt->bind_param("ss", $email, $hashed);

      if ($stmt->execute()) {
        $_SESSION['status'] = "🎉 Account created successfully!";
        $_SESSION['status_code'] = "success";
        $showAlert = true;
      } else {
        $_SESSION['status'] = "❌ Error: Could not register!";
        $_SESSION['status_code'] = "error";
        $showAlert = true;
      }

      $stmt->close();
    }
    $check->close();
  }
}
?>



<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create account - Windmill Dashboard</title>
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
  <div class="flex items-center min-h-screen p-6 bg-gray-50 dark:bg-gray-900">
    <div class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
      <div class="flex flex-col overflow-y-auto md:flex-row">
        <div class="h-32 md:h-auto md:w-1/2">
          <img
            aria-hidden="true"
            class="object-cover w-full h-full dark:hidden"
            src="./assets/img/create-account-office.jpeg"
            alt="Office" />
          <img
            aria-hidden="true"
            class="hidden object-cover w-full h-full dark:block"
            src="./assets/img/create-account-office-dark.jpeg"
            alt="Office" />
        </div>

        <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
          <div class="w-full">
            <form method="POST">
              <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">
                Create account
              </h1>

              <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Email</span>
                <input
                  name="email"
                  type="email"
                  required
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700
                       focus:border-purple-400 focus:outline-none focus:shadow-outline-purple
                       dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                  placeholder="you@example.com" />
              </label>

              <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Password</span>
                <input
                  name="password"
                  type="password"
                  required
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700
                       focus:border-purple-400 focus:outline-none focus:shadow-outline-purple
                       dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                  placeholder="***************" />
              </label>

              <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400">Confirm password</span>
                <input
                  name="confirm_password"
                  type="password"
                  required
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700
                       focus:border-purple-400 focus:outline-none focus:shadow-outline-purple
                       dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                  placeholder="***************" />
              </label>

              <div class="flex mt-6 text-sm">
                <label class="flex items-center dark:text-gray-400">
                  <input
                    type="checkbox"
                    required
                    class="text-purple-600 form-checkbox focus:border-purple-400 focus:outline-none
                         focus:shadow-outline-purple dark:focus:shadow-outline-gray" />
                  <span class="ml-2">
                    I agree to the
                    <span class="underline">privacy policy</span>
                  </span>
                </label>
              </div>

              <button
                type="submit"
                class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center
                     text-white transition-colors duration-150 bg-purple-600 border border-transparent
                     rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none
                     focus:shadow-outline-purple">
                Create account
              </button>

              <hr class="my-8" />

              <p class="mt-4">
                <a
                  class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline"
                  href="./login.php">
                  Already have an account? Login
                </a>
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>

<!-- Include SweetAlert in your HTML once -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (isset($showAlert) && $showAlert): ?>
  <script>
    Swal.fire({
      icon: '<?php echo $_SESSION['status_code']; ?>',
      title: '<?php echo $_SESSION['status']; ?>',
      showConfirmButton: true,
      timer: 2000
    }).then(() => {
      <?php if ($_SESSION['status_code'] === "success"): ?>
        window.location.href = 'login.php';
      <?php endif; ?>
    });
  </script>
<?php
  // Clear the session status after showing alert
  unset($_SESSION['status']);
  unset($_SESSION['status_code']);
endif;
?>