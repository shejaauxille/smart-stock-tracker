<?php
  $page_title = 'All Images';
  require_once('includes/load.php');
  // Check user permission
  page_require_level(2);

  // Get all media from database
  $media_files = find_all('media');

  // Handle file upload
  if(isset($_POST['submit'])) {

    // Check if file was selected
    if (empty($_FILES['file_upload']['name'][0])) {
        $session->msg('d', 'Please select at least one image to upload.');
        redirect('media.php', false);
    }

    $photo = new Media();
    $photo->upload($_FILES['file_upload']);

    if($photo->process_media()){
        $session->msg('s','Photo(s) have been uploaded successfully.');
        redirect('media.php', false);  // This false is CRITICAL!
    } else {
        $session->msg('d', join('<br>', $photo->errors));
        redirect('media.php', false);  // This false is CRITICAL!
    }

  }

  include_once('layouts/header.php');
?>
<div class="row">
   <div class="col-md-12">
     <?php echo display_msg($msg); ?>
   </div>

   <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-camera"></span>
          <span>All Photos</span>
        </strong>
         <div class="pull-right">

           <!-- WORKING UPLOAD FORM (This is the most important part) -->
           <form class="form-inline" action="media.php" method="POST" enctype="multipart/form-data">
             <div class="form-group">
               <div class="input-group">
                 <label class="input-group-btn">
                   <span class="btn btn-primary">
                     Choose Image(s)… <input type="file" name="file_upload[]" multiple accept="image/*" style="display: none;">
                   </span>
                 </label>
                 <input type="text" class="form-control" readonly placeholder="No file selected">
                 <span class="input-group-btn">
                   <button type="submit" name="submit" class="btn btn-success">
                     <span class="glyphicon glyphicon-upload"></span> Upload
                   </button>
                 </span>
               </div>
             </div>
           </form>

         </div>
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th class="text-center">Photo</th>
              <th class="text-center">File Name</th>
              <th class="text-center">Type</th>
              <th class="text-center" style="width: 100px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $count = 1; foreach ($media_files as $media): ?>
            <tr>
              <td class="text-center"><?php echo $count++; ?></td>
              <td class="text-center">
                <img src="uploads/products/<?php echo remove_junk($media['file_name']); ?>" 
                     class="img-thumbnail" width="120" height="120" style="object-fit: cover;">
              </td>
              <td><?php echo remove_junk($media['file_name']); ?></td>
              <td class="text-center"><?php echo remove_junk($media['file_type']); ?></td>
              <td class="text-center">
                <a href="delete_media.php?id=<?php echo (int)$media['id'];?>" 
                   class="btn btn-danger btn-xs" title="Delete" 
                   onclick="return confirm('Are you sure you want to delete this image?');">
                  <span class="glyphicon glyphicon-trash"></span>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($media_files)): ?>
            <tr><td colspan="5" class="text-center">No images uploaded yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
   </div>
</div>

<!-- Show selected file names (nice touch) -->
<script>
$(document).on('change', 'input[type=file]', function() {
    var files = [];
    for (var i = 0; i < this.files.length; i++) {
        files.push(this.files[i].name);
    }
    var input = $(this).closest('.input-group').find('input[readonly]');
    input.val(files.length ? files.join(', ') : 'No file selected');
});
</script>

<?php include_once('layouts/footer.php'); ?>