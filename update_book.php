<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Book</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="container mx-auto p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Update Book</h2>
      <form method="POST" class="space-y-4">
        <input type="number" name="book_id" placeholder="Book ID" required class="w-full p-2 border rounded">
        <input type="text" name="title" placeholder="New Title" class="w-full p-2 border rounded">
        <input type="text" name="genre" placeholder="New Genre" class="w-full p-2 border rounded">
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update Book</button>
      </form>
    </div>
  </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE books SET title=?, genre=? WHERE book_id=?");
    $stmt->execute([$_POST['title'], $_POST['genre'], $_POST['book_id']]);
    echo "<p class='text-green-600 text-center mt-4'>Book updated successfully!</p>";
}
?>
