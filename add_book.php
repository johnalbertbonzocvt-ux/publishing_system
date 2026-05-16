<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Book</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="container mx-auto p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Add Book</h2>
      <form method="POST" class="space-y-4">
        <input type="number" name="author_id" placeholder="Author ID" required class="w-full p-2 border rounded">
        <input type="text" name="title" placeholder="Book Title" required class="w-full p-2 border rounded">
        <input type="text" name="genre" placeholder="Genre" class="w-full p-2 border rounded">
        <input type="date" name="publish_date" class="w-full p-2 border rounded">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save Book</button>
      </form>
    </div>
  </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO books (author_id, title, genre, publish_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['author_id'], $_POST['title'], $_POST['genre'], $_POST['publish_date']]);
    echo "<p class='text-green-600 text-center mt-4'>Book added successfully!</p>";
}
?>
