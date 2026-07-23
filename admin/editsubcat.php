<?php if(!session_id()){ session_start(); }
$title = 'Edit Sub Category';
include('header.php');
$sid = $_GET['sid'];
$sql = $DB->query("SELECT * FROM tbl_subcategory WHERE sid=:id", array("id"=>"$sid"));
if($sql > 0){
foreach($sql as $row){
$sub_cat = $row['subcat_name'];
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
                                <span><i class="fa fa-th" aria-hidden="true"></i> SUBCATEGORY</span>
                                <span class="pull-right">Home / Subcategory</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <div class="btn-group">
                                    <a class="btn btn-primary" href="allcat.php"><i class="fa fa-list" aria-hidden="true"></i> Subcategory List</a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="form-sec">
                                    <form id="update_subCategory" method="post" class="row">
                                        <input type="hidden" name="s_id" value="<?php echo $row['sid']; ?>">
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Subcategory Name:</label>
                                            <input type="text" class="form-control" name="subcat" value="<?php echo $sub_cat; ?>">
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Category Name:</label>
                                            <?php
                                                $sql = "SELECT * FROM tbl_category";
                                                $result = $DB->query($sql);
                                                if($result > 0){
                                            ?>
                                            <select class="form-control" name="cat">
                                                <option value="">Select Category</option>
                                                <?php foreach($result as $row1){
                                                    if($row['cat_id'] == $row1['cid']){
                                                        $select = 'SELECTED';
                                                    }else{
                                                        $select = '';
                                                    } ?>
                                                    <option <?php echo $select;?> value="<?php echo $row1['cid'];?>"><?php echo $row1['cat_name'];?></option>
                                                <?php } ?>
                                            </select>
                                            <?php }?>
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <?php
                                            $c_fields = explode(',',$row['cus_fields']);
                                            $result1 = $DB->query("SELECT * FROM tbl_custom_fields");
                                            if(isset($result1) && !empty($result1)){
                                                ?>
                                            <label for="">Add Custom Fields</label>
                                            <select class="form-control select2" name="fields[]" multiple="multiple">
                                              <?php foreach($result1 as $row2){ 
                                                if(in_array($row2['cfid'],$c_fields)){
                                                  $selected = 'selected';
                                                }else{
                                                  $selected = '';
                                                }?>
                                                    <option value="<?php echo $row2['cfid']; ?>" <?php echo $selected; ?>><?php echo $row2['cf_name']; ?>( type: <?php echo $row2['cf_type']; ?> )</option>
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
            <section class="tab-pane fade" id="users"></section>
            <section class="tab-pane fade" id="mail"></section>
        </section>
    </section>
</article>
<?php include('footer.php');
}
}
?>