
<div class="col-md-10 p-4">

<h4 class="mb-3">
    <a href="index.php?page=projects&action=add" class="text-decoration-none">
      Add Projects
    </a>
    <span class="mx-2">></span>
    <a href="index.php?page=projects" class="text-decoration-none">
      Projects List
    </a>
  </h4>
<div class="card shadow p-4">
<form method="post" enctype="multipart/form-data">

<div class="row mb-3">
    <div class="col-md-6">
        <label>Project Name</label>
        <input type="text" name="project_name" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label>Location</label>
            <input type="text" name="location" class="form-control" required>

            <!-- <input type="text" name="location" class="form-control" required> -->
    </div>
</div>

<div class="mb-3">
  <label>Available Configuration</label><br>
  <input type="checkbox" name="config[]" value="1BHK 2000sqft"> 1 BHK (2000 sqft)
  <input type="checkbox" name="config[]" value="2BHK 1500sqft"> 2 BHK (1500 sqft)
  <input type="checkbox" name="config[]" value="3BHK 1800sqft"> 3 BHK (1800 sqft)
  <input type="checkbox" name="config[]" value="Shop 500sqft"> Shop (500 sqft)
</div>


<div class="row mb-3">
    <div class="col-md-6">
        <label>Price</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <div class="col-md-6">
        <label>Upload Document</label>
        <input type="file" name="document" class="form-control">
    </div>
</div>
<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control" required>
        <option value="">Select Status</option>
        <option value="Available">Available</option>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
    </select>
</div>
<div class="text-end">
    <button class="btn btn-primary" name="save">Save Project</button>
    <button type="reset" class="btn btn-secondary">Cancel</button>
</div>

</form>
</div>

</div>
</div>
</div>

</body>
</html>