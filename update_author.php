<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Author</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">
  <div class="container mx-auto p-8">
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold text-gray-700 mb-4">Update Author</h2>
      <form method="POST" class="space-y-4">
        <input type="number" name="author_id" placeholder="Author ID" required class="w-full p-2 border rounded">
        <input type="text" name="name" placeholder="New Name" class="w-full p-2 border rounded">
        <input type="email" name="email" placeholder="New Email" class="w-full p-2 border rounded">
        <textarea name="bio" placeholder="New Bio" class="w-full p-2 border rounded"></textarea>
        <div class="flex justify-between">
          <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update Author</button>
          <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back to Dashboard</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE authors SET name=?, email=?, bio=? WHERE author_id=?");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['bio'], $_POST['author_id']]);
    echo "<p class='text-green-600 text-center mt-4'>Author updated successfully!</p>";
}
?>
