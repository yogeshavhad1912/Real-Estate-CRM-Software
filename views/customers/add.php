<div class="container mt-3">


  <h4 class="mb-3">
    <a href="index.php?page=customers&action=add" class="text-decoration-none">
      Add Customer
    </a>
    <span class="mx-2">></span>
    <a href="index.php?page=customers" class="text-decoration-none">
      Customer List
    </a>
  </h4>

  <form method="post">

    <div class="row mb-2">
      <div class="col-md-6">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
      </div>
    </div>

    <div class="mb-2">
      <label>Address</label>
      <input type="text" name="address" class="form-control">
    </div>

    <div class="row mb-2">
      <div class="col-md-6">
        <label>Interested In</label>
        <select name="interested" class="form-control">
          <option>1 BHK</option>
          <option>2 BHK</option>
          <option>3 BHK</option>
          <option>Shop</option>
        </select>
      </div>

      <div class="col-md-6">
        <label>Location</label>
        <select name="location" class="form-control">
          <option>Mumbai</option>
          <option>Pune</option>
          <option>Nashik</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-control">
        <option>New</option>
        <option>Follow-up</option>
        <option>Closed</option>
      </select>
    </div>

    <button name="save" class="btn btn-primary">
      Save Customer
    </button>

  </form>
</div>
