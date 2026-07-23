<?php if(!session_id()){ session_start(); }
$title = 'Edit Package';
include('header.php');
    $id = $_GET['id'];
    $sql = $DB->query("SELECT * FROM tbl_package WHERE id=:id", array("id"=>"$id"));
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
                               <span><i class="fa fa-th-large" aria-hidden="true"></i> UPDATE PACKAGE</span>
                               <ol class="breadcrumb pull-right">
                                   <li><a href="dashboard.php">Dashboard</a></li>
                                   <li><a href="packages.php">Packages</a></li>
                                   <li class="active">Edit</li>
                               </ol>
                           </div>
                       </div>
                   </div>
                   <div class="col-xs-12 col-sm-12">
                       <div class="panel panel-default">
                           <div class="panel-heading">
                              <div class="btn-group">
                                   <a class="btn btn-primary" href="packages.php"><i class="fa fa-list" aria-hidden="true"></i> Packages List</a>
                              </div>
                           </div>
                           <div class="panel-body">
                               <div class="form-sec">
                                   <form id="update_package" class="row" method="post">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Package Title:</label>
                                            <input type="text" class="form-control" placeholder="Enter Package Name" value="<?php echo $row['title']; ?>" name="packname">
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Package Price:</label>
                                            <input type="number" class="form-control" placeholder="Enter Package Price" value="<?php echo $row['price']; ?>" name="packprice">
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Package Duration:</label>
                                            <input type="number" class="form-control" placeholder="Enter Package Duration" value="<?php echo $row['duration']; ?>" name="packduration">
                                            <small>( Days )</small>
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Package Status:</label>
                                            <select name="packstatus" class="form-control">
                                                <option value="1" <?php echo ($row['status'] == '1' || $row['status'] == '') ? 'selected' : ''; ?>>Show</option>
                                                <option value="0" <?php echo ($row['status'] == '0') ? 'selected' : ''; ?>>Hide</option>
                                            </select>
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
