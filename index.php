<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Publishing Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="container mx-auto p-8">
    <h1 class="text-4xl font-bold text-blue-700 mb-8 text-center">Publishing Business Dashboard</h1>

    <!-- Authors Section -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-10">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold text-gray-800">Authors</h2>
        <a href="add_author.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Author</a>
      </div>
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
                        <a href='update_author.php?id={$author['author_id']}' class='bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600'>Edit</a>
                        <a href='delete_author.php?id={$author['author_id']}' class='bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700'>Delete</a>
                      </td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <!-- Books Section -->
    <div class="bg-white shadow-lg rounded-lg p-6">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold text-gray-800">Books</h2>
        <a href="add_book.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Add Book</a>
      </div>
      <table class="table-auto w-full border-collapse">
        <thead>
          <tr class="bg-green-100 text-gray-700">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Title</th>
            <th class="border px-4 py-2">Genre</th>
            <th class="border px-4 py-2">Author ID</th>
            <th class="border px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $books = $pdo->query("SELECT * FROM books")->fetchAll();
          foreach ($books as $book) {
              echo "<tr class='hover:bg-gray-50'>
                      <td class='border px-4 py-2'>{$book['book_id']}</td>
                      <td class='border px-4 py-2'>{$book['title']}</td>
                      <td class='border px-4 py-2'>{$book['genre']}</td>
                      <td class='border px-4 py-2'>{$book['author_id']}</td>
                      <td class='border px-4 py-2'>
                        <a href='update_book.php?id={$book['book_id']}' class='bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600'>Edit</a>
                        <a href='delete_book.php?id={$book['book_id']}' class='bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700'>Delete</a>
                      </td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
