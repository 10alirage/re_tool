<?php if(!session_id()){ session_start(); }
$title = 'Edit Brand';
include('header.php');
$bid = $_GET['bid'];
$sql = $DB->query("SELECT * FROM tbl_brand WHERE bid=:id", array("id"=>"$bid"));
if($sql > 0){
foreach($sql as $row1){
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
                          <span><i class="fa fa-th" aria-hidden="true"></i> EDIT BRAND</span>
                          <ol class="breadcrumb pull-right">
                               <li><a href="dashboard.php">Dashboard</a></li>
                               <li><a href="allbrand.php">Brands</a></li>
                               <li class="active">Edit</li>
                           </ol>
                        </div>
                   </div>
                </div>
                <div class="col-xs-12 col-sm-12">
                   <div class="panel panel-default">
                       <div class="panel-heading">
                           <div class="btn-group">
                               <a class="btn btn-primary" href="allcat.php"><i class="fa fa-list" aria-hidden="true"></i> Brand List</a>
                           </div>
                       </div>
                       <div class="panel-body">
                          <div class="form-sec">
                            <form id="update_brand" class="row" method="post" action="#">
                                <input type="hidden" name="b_id" value="<?php echo $row1['bid']; ?>">
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Brand Name:</label>
                                    <input type="text" class="form-control" placeholder="Enter Category Name" name="brand" value="<?php echo $row1['bname'];?>">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Category Name:</label>
                                    <?php
                                      $sql = "SELECT * FROM tbl_subcategory";
                                      $result = $DB->query($sql);
                                      if($result > 0){
                                    ?>
                                    <select class="form-control" name="cat">
                                        <option value="">Select Category</option>
                                        <?php foreach($result as $row){
                                           if($row1['bcat'] == $row['sid']){
                                                $select = 'SELECTED';
                                           }else{
                                                $select = '';
                                           }
                                        ?>
                                        <option <?php echo $select;?> value="<?php echo $row['sid'];?>"><?php echo $row['subcat_name'];?></option>
                                        <?php } ?>
                                    </select>
                                    <?php } ?>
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
         <section class="tab-pane fade" id="configuration">
            <nav class="subbar">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#access" data-toggle="tab"><i class="fa fa-code"></i> <span>System</span></a></li>
                    <li><a href="#roles" data-toggle="tab"><i class="fa fa-user"></i> <span>Roles</span></a></li>
                </ul>
            </nav>
         </section>
      </section>
   </section>
</article>
<?php include('footer.php');
}
}?>