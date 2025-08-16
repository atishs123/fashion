
<div style="margin-left: 40px;margin-top:80px; padding: 30px;">
   <center><h1>Add Slider</h1></center>

<form action="<?= base_url() ?>admin/save_slider" method="post" enctype="multipart/form-data" style="margin: 40px; padding: 30px;">


  <div style="display: flex; gap: 20px; margin-bottom: 15px;">


    <div style="width: 50%;">

     Enter Title
      <input type="text" name="title" class="form-control" 
      style="width: 100%;">
    </div>
    <div style="width: 50%;">
     Enter Descriptione
      <input type="text" name="description" class="form-control" style="width: 100%;">
    </div>

 </div>

  <div style="display: flex; gap: 20px; margin-bottom: 15px;">
    
    <div style="width: 50%;">
     Upload slider Image
      <input type="file" name="image" class="form-control" style="width: 100%;">
    </div>
  </div>
<center>
  <button style="
    background-color: skyblue;
    color: black;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold; 
    margin-top: 10px;
  ">
    Save
  </button>
  </center>
</form>





 <style>
    table {
      border-collapse: collapse;
      width: 100%;
      margin-bottom: 20px;
      text-align: center;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 5px;
      text-align: left;
    }

    th {
      background-color: #f0f0f0;
    }

    td img {
      width: 100px;
      height: auto;
      margin: 5px;
    }

    table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

 </style>

<div style="margin-left:10px;margin-top: 80px;">
    <table border="1" width="100%">
      <tr>

      	<th>Action</th>
        <th>SrNo</th>
        <th>Title</th>
        <th>Description</th>
        <th>Slider Image</th>
      </tr>

     <?php
     
       foreach ($slider as $key => $row) { ?>

  <tr>
    <td>
      <a href="<?=site_url()?>/admin/edit/<?=$row['slider_id']?>">Edit</a>/
      <a href="<?=site_url()?>/admin/delete?id=<?=$row['slider_id']?>">Delete</a>
     
    </td>
    <td><?= $key + 1 ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['description'] ?></td>
    <td><img src="<?= base_url($row['image']) ?>" width="30px"></td>
  </tr>
<?php } ?>


    </table>
  </div>





</form>
</div>

