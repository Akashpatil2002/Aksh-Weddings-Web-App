<?php
session_start();
include './includes/config.php';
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
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Contact Table
        </h2>

        <?php
        // ===== Pagination + Search + Limit =====
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $offset = ($page - 1) * $limit;

        // ===== Build Query =====
        $where = "";
        if (!empty($search)) {
            $searchTerm = $conn->real_escape_string($search);
            $where = "WHERE name LIKE '%$searchTerm%' OR email LIKE '%$searchTerm%'";
        }

        // ===== Count total rows =====
        $countSql = "SELECT COUNT(*) as total FROM contact_messages $where";
        $countResult = $conn->query($countSql);
        $totalRows = $countResult->fetch_assoc()['total'];

        // ===== Fetch paginated data =====
        $sql = "SELECT * FROM contact_messages $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
        $result = $conn->query($sql);

        // ===== Calculate total pages =====
        $totalPages = ceil($totalRows / $limit);
        ?>

        <div class="w-full overflow-hidden rounded-lg shadow-xs">
            <!-- 🔍 Search + Dropdown -->
            <div class="flex flex-col md:flex-row justify-between items-center px-4 py-3 bg-gray-50 dark:bg-gray-800 border-b dark:border-gray-700">

                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="px-4 sm:px-6 lg:px-8 w-full flex flex-col sm:flex-row sm:justify-between sm:items-center">
                        <form method="GET" class="flex flex-col sm:flex-row sm:items-center sm:space-x-3 space-y-3 sm:space-y-0 w-full sm:w-auto">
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
                    <form action="export_excel.php" method="POST">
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
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Subject</th>
                            <th class="px-4 py-3">Message</th>
                            <th class="px-4 py-3">Date-Time</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '
                <tr class="text-gray-700 dark:text-gray-400">
                  <td class="px-4 py-3 text-sm">' . $row['id'] . '</td>
                  <td class="px-4 py-3 text-sm">' . htmlspecialchars($row['name']) . '</td>
                  <td class="px-4 py-3 text-sm">' . htmlspecialchars($row['email']) . '</td>
                  <td class="px-4 py-3 text-sm">' . htmlspecialchars($row['subject']) . '</td>
                  <td class="px-4 py-3 text-sm">' . htmlspecialchars($row['message']) . '</td>
                  <td class="px-4 py-3 text-sm">' . htmlspecialchars($row['created_at']) . '</td>
                  <td class="px-4 py-3 text-center">
                    <a href="edit.php?id=' . $row['id'] . '" class="text-purple-600 hover:text-purple-800" title="Edit">✏️</a>
                    <a href="delete.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure you want to delete this?\')" class="text-red-600 hover:text-red-800" title="Delete">🗑️</a>
                  </td>
                </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7" class="text-center py-4 text-gray-500">No records found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- ===== Pagination ===== -->
            <div
                class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Showing <?php echo ($totalRows > 0) ? ($offset + 1) . '-' . min($offset + $limit, $totalRows) : 0; ?> of <?php echo $totalRows; ?>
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