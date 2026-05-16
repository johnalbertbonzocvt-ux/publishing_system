<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Author</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="container mx-auto p-8">
    <div class="bg-white shadow-lg rounded-lg p-6">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">🗑 Delete Author</h2>
      <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 mb-4 inline-block">Back to Dashboard</a>

      <table class="table-auto w-full border-collapse">
        <thead>
          <tr class="bg-blue-100 text-gray-700">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Email</th>
            <th class="border px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $authors = $pdo->query("SELECT * FROM authors")->fetchAll();
          foreach ($authors as $author) {
              echo "<tr class='hover:bg-gray-50'>
                      <td class='border px-4 py-2'>{$author['author_id']}</td>
                      <td class='border px-4 py-2'>{$author['name']}</td>
                      <td class='border px-4 py-2'>{$author['email']}</td>
                      <td class='border px-4 py-2'>
                        <a href='delete_author.php?delete_id={$author['author_id']}' 
                           class='bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700'
                           onclick=\"return confirm('Delete this author?');\">Delete</a>
                      </td>
                    </tr>";
          }

          // Handle deletion
          if (isset($_GET['delete_id'])) {
              $stmt = $pdo->prepare("DELETE FROM authors WHERE author_id=?");
              $stmt->execute([$_GET['delete_id']]);
              echo "<p class='text-red-600 text-center mt-4'>Author deleted successfully!</p>";
              echo "<meta http-equiv='refresh' content='1;url=delete_author.php'>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
