<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Updates</title>
  <link rel="stylesheet" href="styles1.css">
</head>
<body>
  <div class="page-container">
    <div class="signup-card">
      <h1>🔔 Latest Updates from Admin</h1>
      <div id="updates"></div>
    </div>
  </div>

  <script>
    async function fetchUpdates() {
      const response = await fetch('fetch_updates.php');
      const data = await response.text();
      document.getElementById('updates').innerHTML = data || "<p>No updates yet.</p>";
    }
    fetchUpdates();
    setInterval(fetchUpdates, 5000);
  </script>
</body>
</html>