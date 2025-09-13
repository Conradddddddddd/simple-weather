<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Weather Notification Bot</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">

<div class="container">
  <div class="card shadow p-4">
    <h2 class="mb-3">🌤 Weather Notification Bot</h2>
    <form method="POST" action="run_weather.php">
      <!-- City Dropdown -->
      <div class="mb-3">
        <label class="form-label">Select City</label>
        <select class="form-select" name="city" required>
          <option value="Tagum City,PH">Tagum City</option>
          <option value="Panabo City,PH">Panabo City</option>
          <option value="Davao City,PH">Davao City</option>
          <option value="Digos City,PH">Digos City</option>
          <option value="Mati City,PH">Mati City</option>
        </select>
      </div>

      <!-- Receiver Email -->
      <div class="mb-3">
        <label class="form-label">Receiver Gmail</label>
        <input type="email" class="form-control" name="receiver" placeholder="example@gmail.com" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Send Weather Email</button>
    </form>
  </div>
</div>

</body>
</html>
