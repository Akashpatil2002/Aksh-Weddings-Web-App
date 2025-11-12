<?php
session_start();

// Disable caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Check login
if (!isset($_SESSION['alogin'])) {
  header("Location: login.php?message=loginfirst");
  exit();
}


?>
<?php include('./includes/header.php') ?>
<?php include('./includes/sidebar.php') ?>

<main class="h-full pb-16 overflow-y-auto">
  <div class="container grid px-6 mx-auto">
    <h2
      class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
      Bookings Table
    </h2>



    <?php
    include './includes/config.php';

    // --- Pagination & Filters ---
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // --- SQL Query with Search ---
    $where = "";
    if (!empty($search)) {
      $search = $conn->real_escape_string($search);
      $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR message LIKE '%$search%'";
    }

    $totalQuery = "SELECT COUNT(*) AS total FROM bookings $where";
    $totalResult = $conn->query($totalQuery);
    $totalRows = $totalResult->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $limit);

    $sql = "SELECT * FROM bookings $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);
    ?>

    <!-- ===== Table Card ===== -->
    <div class="w-full overflow-hidden rounded-lg shadow-xs">
      <!-- 🔍 Search + Dropdown -->
      <div class="flex flex-col md:flex-row justify-between items-center px-4 py-3 bg-gray-50 dark:bg-gray-800 border-b dark:border-gray-700">
        <div class="px-4 sm:px-6 lg:px-8">

          <div class="px-4 sm:px-6 lg:px-8">
            <form method="GET" class="flex flex-col sm:flex-row sm:items-center sm:space-x-3 space-y-3 sm:space-y-0 w-full">
              <!-- Search Input -->
              <input
                type="text"
                name="search"
                placeholder="Search by name or email..."
                value="<?php echo htmlspecialchars($search); ?>"
                class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800 text-gray-700 dark:text-gray-400 w-full sm:w-auto flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring focus:border-purple-500" />

              <!-- Limit Dropdown -->
              <select
                name="limit"
                class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800 text-gray-700 dark:text-gray-400 w-full sm:w-auto px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring focus:border-purple-500"
                onchange="this.form.submit()">
                <?php
                $options = [5, 10, 50, 100, 200];
                foreach ($options as $opt) {
                  $selected = ($opt == $limit) ? 'selected' : '';
                  echo "<option value='$opt' $selected>$opt Records</option>";
                }
                ?>
              </select>

              <!-- Search Button -->
              <button
                type="submit"
                class="w-full sm:w-auto px-4 py-2 text-white bg-purple-600 rounded-md hover:bg-purple-700 focus:outline-none">
                Search
              </button>
            </form>
          </div>

        </div>
        <div class="mt-3 sm:mt-0 flex justify-end space-x-3">
          <div class="flex items-center mt-3 sm:mt-0 space-x-3" style="gap:5px; margin-right:3px;">
            <!-- Refresh Button -->
            <button type="button" onclick="location.reload()"
              class="flex items-center justify-center w-9 h-8 p-2 border border-gray-300 rounded-lg shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-purple-400
           bg-white text-gray-800 hover:bg-gray-50
           dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
              title="Refresh Table">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
              </svg>
            </button>
          </div>

          <!-- Excel Button -->
          <form action="export_excel_book.php" method="POST">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"
              class="px-4 py-2 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-400"
              style="background-color: #16a34a;">
              Excel
            </button>
          </form>
        </div>

        <?php if (!empty($search)) { ?>
          <a href="?limit=<?php echo $limit; ?>"
            class="mt-2 md:mt-0 text-sm text-red-600 hover:underline">Clear Search</a>
        <?php } ?>
      </div>

      <!-- ===== Table ===== -->
      <div class="w-full overflow-x-auto" data-aos="fade-up">
        <table class="w-full whitespace-no-wrap">
          <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3">Name</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3">Guests</th>
              <th class="px-4 py-3">Message</th>
              <th class="px-4 py-3">Date-Time</th>
              <th class="px-4 py-3 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
            <?php
            if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $json = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                echo "
        <tr class='text-gray-700 dark:text-gray-400'>
          <td class='px-4 py-3 text-sm'>{$row['id']}</td>
          <td class='px-4 py-3 text-sm'>" . htmlspecialchars($row['name']) . "</td>
          <td class='px-4 py-3 text-sm'>" . htmlspecialchars($row['email']) . "</td>
          <td class='px-4 py-3 text-sm'>" . htmlspecialchars($row['guests']) . "</td>
          <td class='px-4 py-3 text-sm'>" . htmlspecialchars($row['message']) . "</td>
          <td class='px-4 py-3 text-sm'>" . htmlspecialchars($row['created_at']) . "</td>
          <td class='px-4 py-3 text-center space-x-3'>
            <button onclick='openEditModal({$json})' class='text-purple-600 hover:text-purple-800' title='Edit'>✏️</button>
            <a href='#' onclick='confirmDelete({$row['id']})' class='text-red-600 hover:text-red-800' title='Delete'>🗑️</a>
          </td>
        </tr>";
              }
            } else {
              echo "<tr><td colspan='7' class='text-center py-4 text-gray-500'>No records found</td></tr>";
            }
            ?>
          </tbody>
        </table>

        <!-- SweetAlert2 Delete Confirmation -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
          function confirmDelete(id) {
            Swal.fire({
              title: "Are you sure?",
              text: "You won't be able to revert this!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "Yes, delete it!"
            }).then((result) => {
              if (result.isConfirmed) {
                // Redirect to delete script
                window.location.href = "delete_note.php?id=" + id;
              }
            });
          }
        </script>


      </div>

      <!-- Update Modal -->
      <div id="editModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-96 transform scale-95 opacity-0 transition-all duration-300 ease-in-out" id="modalContent">
          <h2 class="text-xl font-semibold mb-4 text-center text-purple-700">Update Booking</h2>

          <form id="updateForm" action="update_note.php" method="POST">
            <input type="hidden" id="edit_id" name="id">

            <label class="block mb-2 text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="edit_name" name="name" class="w-full border rounded-lg px-3 py-2 mb-3 focus:ring-2 focus:ring-purple-500" required>

            <label class="block mb-2 text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="edit_email" name="email" class="w-full border rounded-lg px-3 py-2 mb-3 focus:ring-2 focus:ring-purple-500" required>

            <label class="block mb-2 text-sm font-medium text-gray-700">Guests</label>
            <input type="text" id="edit_guests" name="guests" class="w-full border rounded-lg px-3 py-2 mb-3 focus:ring-2 focus:ring-purple-500">

            <label class="block mb-2 text-sm font-medium text-gray-700">Message</label>
            <textarea id="edit_message" name="message" class="w-full border rounded-lg px-3 py-2 mb-4 focus:ring-2 focus:ring-purple-500"></textarea>

            <div class="flex justify-between">
              <button type="button" onclick="closeEditModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">Cancel</button>
              <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">Update</button>
            </div>
          </form>
        </div>
      </div>

      <script>
        function openEditModal(row) {
          // Fill form values
          document.getElementById('edit_id').value = row.id;
          document.getElementById('edit_name').value = row.name;
          document.getElementById('edit_email').value = row.email;
          document.getElementById('edit_guests').value = row.guests;
          document.getElementById('edit_message').value = row.message;

          // Show modal
          const modal = document.getElementById('editModal');
          const modalContent = document.getElementById('modalContent');
          modal.classList.remove('hidden');
          setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
          }, 10);
        }

        function closeEditModal() {
          const modal = document.getElementById('editModal');
          const modalContent = document.getElementById('modalContent');
          modalContent.classList.remove('scale-100', 'opacity-100');
          modalContent.classList.add('scale-95', 'opacity-0');
          setTimeout(() => modal.classList.add('hidden'), 200);
        }
      </script>






      <!-- ===== Pagination ===== -->
      <div
        class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
        <span class="flex items-center col-span-3">
          Showing <?php echo ($offset + 1) . '-' . min($offset + $limit, $totalRows); ?> of <?php echo $totalRows; ?>
        </span>

        <span class="col-span-2"></span>

        <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
          <nav aria-label="Table navigation">
            <ul class="inline-flex items-center">
              <?php
              if ($page > 1) {
                echo '<li><a href="?page=' . ($page - 1) . '&limit=' . $limit . '&search=' . urlencode($search) . '" class="px-3 py-1 rounded-md bg-gray-200 hover:bg-purple-500 hover:text-white">&lt;</a></li>';
              }

              for ($i = 1; $i <= $totalPages; $i++) {
                $active = ($i == $page) ? 'bg-purple-600 text-white' : 'bg-gray-200 hover:bg-purple-500 hover:text-white';
                echo '<li><a href="?page=' . $i . '&limit=' . $limit . '&search=' . urlencode($search) . '" class="px-3 py-1 rounded-md mx-1 ' . $active . '">' . $i . '</a></li>';
              }

              if ($page < $totalPages) {
                echo '<li><a href="?page=' . ($page + 1) . '&limit=' . $limit . '&search=' . urlencode($search) . '" class="px-3 py-1 rounded-md bg-gray-200 hover:bg-purple-500 hover:text-white">&gt;</a></li>';
              }
              ?>
            </ul>
          </nav>
        </span>
      </div>
    </div>

    <?php $conn->close(); ?>

  </div>
</main>
<?php include('./includes/foolter.php') ?>

<script>
  window.addEventListener('pageshow', function(event) {
    if (event.persisted || (window.performance && window.performance.getEntriesByType("navigation")[0].type === "back_forward")) {
      // Page is loaded from cache → force reload
      window.location.reload();
    }
  });
</script>

<?php
// ✅ SweetAlert message after update/delete
if (isset($_SESSION['status']) && $_SESSION['status'] != ''):
?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    Swal.fire({
      icon: '<?php echo $_SESSION['status_code']; ?>',
      title: '<?php echo $_SESSION['status']; ?>',
      showConfirmButton: true,
      timer: 2000
    });
  </script>
<?php
  unset($_SESSION['status']);
  unset($_SESSION['status_code']);
endif;
?>