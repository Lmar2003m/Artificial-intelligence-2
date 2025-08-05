<!DOCTYPE html>
<html>
<head>
  <title>Robot Arm Control Panel</title>
  <style>
    input[type=range] { width: 300px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .load-btn, .remove-btn { cursor: pointer; }
  </style>
</head>
<body>
  <h2>Robot Arm Control Panel</h2>
  <form action="save_pose.php" method="post">
    <?php
    for ($i = 1; $i <= 6; $i++) {
      echo "Motor $i: <input type='range' name='motor$i' min='0' max='180' value='90'><br>";
    }
    ?>
    <button type="submit" name="action" value="save">Save Pose</button>
    <button type="submit" name="action" value="run">Run</button>
    <button type="reset">Reset</button>
  </form>
  
  <hr>
  <h3>Saved Poses</h3>
  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>Motor 1</th>
        <th>Motor 2</th>
        <th>Motor 3</th>
        <th>Motor 4</th>
        <th>Motor 5</th>
        <th>Motor 6</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $conn = new mysqli("localhost", "root", "", "robot_arm");
      $result = $conn->query("SELECT * FROM poses");
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . $row['id'] . "</td>";
              echo "<td>" . $row['motor1'] . "</td>";
              echo "<td>" . $row['motor2'] . "</td>";
              echo "<td>" . $row['motor3'] . "</td>";
              echo "<td>" . $row['motor4'] . "</td>";
              echo "<td>" . $row['motor5'] . "</td>";
              echo "<td>" . $row['motor6'] . "</td>";
              echo "<td>";
              echo "<button class='load-btn' data-id='" . $row['id'] . "'>Load</button>";
              echo "<button class='remove-btn' data-id='" . $row['id'] . "'>Remove</button>";
              echo "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='8'>No poses saved.</td></tr>";
      }
      $conn->close();
      ?>
    </tbody>
  </table>

<script>
  document.querySelectorAll('.load-btn').forEach(button => {
    button.addEventListener('click', () => {
      const id = button.getAttribute('data-id');
      fetch(`load_pose.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
          if (data.status !== "error") {
            document.querySelector('input[name="motor1"]').value = data.motor1;
            document.querySelector('input[name="motor2"]').value = data.motor2;
            document.querySelector('input[name="motor3"]').value = data.motor3;
            document.querySelector('input[name="motor4"]').value = data.motor4;
            document.querySelector('input[name="motor5"]').value = data.motor5;
            document.querySelector('input[name="motor6"]').value = data.motor6;
          }
        });
    });
  });

  document.querySelectorAll('.remove-btn').forEach(button => {
    button.addEventListener('click', () => {
      const id = button.getAttribute('data-id');
      if (confirm('Are you sure you want to remove this pose?')) {
          fetch(`delete_pose.php?id=${id}`)
            .then(response => response.text())
            .then(result => {
              alert(result);
              location.reload();
            });
      }
    });
  });
</script>

</body>
</html>