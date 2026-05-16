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
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">🗑 Delete Author</h2>
      <form method="POST" class="space-y-4">
        <input type="number" name="author_id" placeholder="Author ID" required class="w-full p-2 border rounded">
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Delete Author</button>
        <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to Dashboard</a>
      </form>
    </div>
  </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("DELETE FROM authors WHERE author_id=?");
    $stmt->execute([$_POST['author_id']]);
    echo "<p class='text-red-600 text-center mt-4'>Author deleted successfully!</p>";
}
?>
