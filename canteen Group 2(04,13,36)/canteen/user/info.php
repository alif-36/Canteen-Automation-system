<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Info</title>
</head>
<body>
    <div class="text-center">
        <h2>Your Profile</h2>
      <table class="table table-bordered mt-4">
        <tr>
          <th>Username</th>
          <td><?php echo htmlspecialchars($user_data['Name']); ?></td>
        </tr>
        <tr>
          <th>Student ID</th>
          <td><?php echo htmlspecialchars($user_data['Student_ID']); ?></td>
        </tr>
        <tr>
          <th>Mobile</th>
          <td><?php echo htmlspecialchars($user_data['mobile']); ?></td>
        </tr>
        <tr>
          <th>Registered IP</th>
          <td><?php echo htmlspecialchars($user_data['user_ip']); ?></td>
        </tr>
      </table>
    </div>
</body>
</html>