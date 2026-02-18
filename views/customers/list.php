<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Customer List</h4>
  <a href="index.php?page=customers&action=add" class="btn btn-primary">
    + Add Customer
  </a>
</div>

<table class="table table-bordered">
<thead>
<tr>
  <th>Name</th>
  <th>Address</th>
  <th>Interested</th>
  <th>Location</th>
  <th>Status</th>
  <th>Actions</th> 
</tr>
</thead>
<tbody>
<?php while ($row = $customers->fetch_assoc()) { ?>
<tr>
  <td><?= $row['name'] ?></td>
  <td><?= $row['address'] ?></td>
  <td><?= $row['interested'] ?></td>
  <td><?= $row['location'] ?></td>
  <td><?= $row['status'] ?></td>

  <td class="text-center">
    <!-- <a href="index.php?page=customers&action=view&id=<?= $row['id'] ?>" class="me-2">
      👁
    </a> -->
<a href="index.php?page=customers&action=history&id=<?= $row['id'] ?>" class="me-2">
  📜
</a>

    <a href="index.php?page=customers&action=edit&id=<?= $row['id'] ?>" class="me-2">
      ✏
    </a>

    <a href="index.php?page=customers&action=delete&id=<?= $row['id'] ?>"
       onclick="return confirm('Are you sure you want to delete?');">
      🗑
    </a>
  </td>
</tr>
<?php } ?>
</tbody>
</table>
    