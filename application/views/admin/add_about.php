
  <div class="container my-5">
       <div class="card shadow-lg p-4 rounded">
        <h2 class="text-center mb-4 text-primary">Add About</h2>

        <form action="<?= base_url() ?>admin/save_about" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="about_title" class="form-label">Enter Title</label>
                    <input type="text" name="about_title" id="about_title" class="form-control" placeholder="Title" required>
                </div>
                <div class="col-md-6">
                    <label for="about_subtitle" class="form-label">Enter Description</label>
                    <input type="text" name="about_subtitle" id="about_subtitle" class="form-control" placeholder="Subtitle" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="about_image" class="form-label">Upload About Image</label>
                <input type="file" name="about_image" id="about_image" class="form-control" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4 py-2">Save</button>
            </div>
        </form>
    </div>
</div> 



  <div class="container my-5">
    <div class="card shadow-sm">
        <h4 class="mb-3 text-primary">About List</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Action</th>
                        <th>Sr.No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>About Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($about as $key => $row) { ?>
                        <tr>
                            <td class="text-center">
                                <a href="<?= site_url() ?>/admin/edit/<?= $row['about_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="<?= site_url() ?>/admin/delete?id=<?= $row['about_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                            </td>
                            <td class="text-center"><?= $key + 1 ?></td>
                            <td><?= $row['about_title'] ?></td>
                            <td><?= $row['about_subtitle'] ?></td>
                            <td class="text-center">
                                <img src="<?= base_url($row['about_image']) ?>" alt="About Image" class="img-thumbnail" style="width: 80px;">
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

