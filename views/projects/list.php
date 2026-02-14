
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Project List</title>
<link rel="stylesheet" href="assets/css/list.css">
</head>
<body>

<div class="main-content">

  <div class="header">
    <h2>Project List</h2>
    <div class="actions">
      <input type="text" placeholder="Search..." class="search">
      <a href="index.php?page=projects&action=add" class="btn-add">+ Add Project</a>
    </div>
  </div>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Project Name</th>
          <th>Location</th>
          <th>Configurations</th>
          <th>Total Price</th>
          <th>Status</th>
          <th>Actions</th> 
        </tr>
      </thead>
      <tbody>

      <?php foreach($projects as $row): ?>
        <tr>
          <td><?= $row['project_name']; ?></td>
          <td><?= $row['location']; ?></td>
          <td><?= $row['configuration']; ?></td>
          <td>$<?= number_format($row['price']); ?></td>
          <td><?= $row['status']; ?></td>

          <td class="action-icons">
            <a href="index.php?page=projects&action=view&id=<?= $row['id']; ?>">👁</a>
            <a href="index.php?page=projects&action=edit&id=<?= $row['id']; ?>">✏</a>
            <a href="index.php?page=projects&action=delete&id=<?= $row['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this project?');">🗑</a>
          </td>
        </tr>
      <?php endforeach; ?>

      </tbody>
    </table>
  </div>

</div>

</body>
</html>

</body>
</html>
