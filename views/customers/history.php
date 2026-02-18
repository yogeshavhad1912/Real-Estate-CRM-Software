<h3 class="mb-3">Customer History</h3>

<div class="card mb-4">
  <div class="card-header bg-primary text-white">Customer Details</div>

  <div class="card-body">
    <div class="row g-3">

      <div class="col-12 col-md-4">
        <label class="fw-bold"></label>
        <div ><?= htmlspecialchars($customer['name']) ?></div>
      </div>

      <div class="col-12 col-md-4">
        <label class="fw-bold"></label>
        <div ><?= htmlspecialchars($customer['phone']) ?></div>
      </div>

      <div class="col-12 col-md-4">
        <label class="fw-bold"></label>
        <div ><?= htmlspecialchars($customer['id']) ?></div>
      </div>

    </div>
  </div>
</div>


<!-- ADD FOLLOW UP FORM -->
<div class="card">
  <div class="card-header bg-primary text-white">Add Follow Up</div>

  <div class="card-body">
    <form method="post" action="index.php?page=customers">

      <input type="hidden" name="customer_id" value="<?= $customer['id'] ?>">
    <input type="hidden" name="customer_id" value="<?= $customer['id'] ?>">
  <input type="hidden" name="user_id" value="<?= $_SESSION['user']['id'] ?? 1 ?>">
      <div class="row g-3">

        <!-- Comment -->
        <div class="col-12">
          <label class="form-label">Comment</label>
          <textarea name="comment" class="form-control" rows="3" placeholder="Enter comment" required></textarea>
        </div>

        <!-- Status -->
        <div class="col-12 col-md-6">
          <label class="form-label">Status</label>
          <select name="customer_status" class="form-control" required>
            <option value="">Select Status</option>
            <option value="Interested">Interested</option>
            <option value="Pending">Pending</option>
            <option value="Closed">Closed</option>
            <option value="Not Interested">Not Interested</option>
          </select>
        </div>

        <!-- Follow Date -->
        <div class="col-12 col-md-6">
          <label class="form-label">Follow Up Date</label>
          <input type="date" name="follow_up_date" class="form-control" required>
        </div>

        <!-- Button -->
        <div class="col-12 text-end">
          <button type="submit" name="saveHistory" class="btn btn-primary px-4">
            Save Follow Up
          </button>
        </div>

      </div>

    </form>
  </div>
</div>
