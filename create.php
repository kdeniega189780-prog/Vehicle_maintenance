
<?php require_once 'header.php'; ?>

<style>
 body {
  background: #4CAF50; /* green background */
  font-family: Arial, sans-serif;
}

.form-container {
  background: #fff;
  padding: 25px;
  width: 150px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2); 


  /* NEW: border around the form box */
  border: 3px solid #249249; /* blue border */
}

.form-container h2 {
  margin-bottom: 17px;
}

.form-label {
  font-weight: bold;
}

.form-control {
  border-radius: 6px;

  /* NEW: border styling for inputs */
  border: 2px solid #4CAF50; /* green border */
  padding: 8px;
}

.form-control:focus {
  border-color: #1c7c2c; /* blue highlight when focused */
  box-shadow: 0 0 5px rgba(24, 133, 51, 0.5);
}

.btn-primary {
  background-color: #1c7c2c; /* custom blue */
  border: none;
}

.btn-primary:hover {
  background-color: #1c7c2c;
}

.alert-danger {
  background-color: #f44336;
  color: #fff;
  border: none;
}


</style>

<div class="card" style="max-width: 550px;">
    <h2 class="text-center">Add Maintenance Record</h2>
    <?php
    require_once 'db.php';
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $vehicle = trim($_POST['vehicle_name']);
        $date = $_POST['service_date'];
        $desc = trim($_POST['description']);
        $cost = trim($_POST['cost']);

        if (empty($vehicle) || empty($date) || empty($cost)) {
            $error = "Vehicle, date and cost are required.";
        } elseif (!is_numeric($cost) || $cost <= 0) {
            $error = "Cost must be a positive number.";
        } else {
            $user_id = $_SESSION['user_id'];
            $stmt = $pdo->prepare("INSERT INTO maintenance_records (user_id, vehicle_name, service_date, description, cost) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $vehicle, $date, $desc, $cost])) {
                header("Location: index.php");
                exit();
            } else {
                $error = "Error adding record.";
            }
        }
    }
    ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" novalidate>
        <div class="mb-3">
            <label for="vehicle_name" class="form-label">Vehicle Name</label>
            <input type="text" class="form-control" id="vehicle_name" name="vehicle_name" required>
        </div>
        <div class="mb-3">
            <label for="service_date" class="form-label">Service Date</label>
            <input type="date" class="form-control" id="service_date" name="service_date" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="cost" class="form-label">Cost ($)</label>
            <input type="number" step="0.01" class="form-control" id="cost" name="cost" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Save</button>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>
<?php require_once 'footer.php'; ?>