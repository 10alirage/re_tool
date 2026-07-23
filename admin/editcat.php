<?php if(!session_id()){ session_start(); }
$title = 'Edit Category';
include('header.php');
    $id = $_GET['id'];
    $sql = $DB->query("SELECT * FROM tbl_category WHERE cid=:id", array("id"=>"$id"));
    if($sql > 0){
        foreach($sql as $row)
?>
<article class="wrapper toggled">
   <?php include('sidebar.php');?>
    <section class="main">
       <section class="tab-content">
           <section class="tab-pane active fade in content" id="dashboard">
               <div class="row">
                   <div class="col-xs-12 col-sm-12">
                       <div class="panel panel-primary">
                           <div class="panel-body">
                               <span><i class="fa fa-th-large" aria-hidden="true"></i> UPDATE CATEGORY</span>
                               <ol class="breadcrumb pull-right">
                                   <li><a href="dashboard.php">Dashboard</a></li>
                                   <li><a href="allcat.php">Categories</a></li>
                                   <li class="active">Edit</li>
                               </ol>
                           </div>
                       </div>
                   </div>
                   <div class="col-xs-12 col-sm-12">
                       <div class="panel panel-default">
                           <div class="panel-heading">
                              <div class="btn-group">
                                   <a class="btn btn-primary" href="allcat.php"><i class="fa fa-list" aria-hidden="true"></i> Category List</a>
                              </div>
                           </div>
                           <div class="panel-body">
                               <div class="form-sec">
                                   <form id="update_category" class="row" method="post" enctype="multipart/form-data">
                                           <input type="hidden" name="cat_id" value="<?php echo $row['cid']; ?>">
                                       <div class="form-group col-md-6 col-md-offset-3">
                                           <label>Category Name:</label>
                                           <input type="text" class="form-control"  placeholder="Enter Category Name" name="catname" value="<?php echo $row['cat_name']; ?>">
                                       </div>
                                       <div class="form-group col-md-6 col-md-offset-3">
                                           <label for="">Upload Image:</label>
                                           <input id="file" class="form-control" type="file" name="new-image" onchange="readURL(this);" >
                                           <?php if($row['cat_img'] == ''){ ?>
                                               <img  id="image" src="../images/cat-images/default.png" width="70px">
                                           <?php }else{ ?>
                                               <img  id="image" class="rounded-image" src="../images/cat-images/<?php echo $row['cat_img']; ?>" width="100">
                                           <?php } ?>
                                           <input type="hidden" name="old-image" value="<?php echo $row['cat_img']; ?>" class="old-image">
                                       </div>
                                       <div class="form-actions col-md-6 col-md-offset-3">
                                           <input type="submit" name="update" class="btn btn-success" value="Update">
                                       </div>
                                   </form>
                               </div>

                           </div>
                       </div>
                   </div>
               </div>
           </section>
       </section>
    </section>
</article>
<?php include('footer.php');
}
?>
