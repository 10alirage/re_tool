<?php  if(!session_id()){ session_start(); }
$title = 'Add Sub Category';
include('header.php');?>
<article class="wrapper toggled">
    <?php include('sidebar.php');?>
    <section class="main">
        <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th" aria-hidden="true"></i> SUBCATEGORY</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="allsubcat.php">All Subcategories</a></li>
                            <li class="active">Add New</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="allsubcat.php"><i class="fa fa-list" aria-hidden="true"></i> Subcategory List</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="form-sec">
                            <form id="add_subCategory" method="post" class="row">
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Subcategory Name:</label>
                                    <input type="text" class="form-control" placeholder="Enter Subcategory Name" name="subcat">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Category Name:</label>
                                    <?php $result = $DB->query("SELECT * FROM tbl_category"); ?>
                                    <select class="form-control" name="cat">
                                        <?php if(isset($result) && !empty($result)){ ?>
                                            <option value="" selected disabled>Select Category</option>
                                        <?php foreach($result as $row){ ?>
                                            <option value="<?php echo $row['cid']; ?>" ><?php echo $row['cat_name']; ?></option>
                                        <?php } ?>
                                        <?php }else{ ?>
                                            <option value="" selected disabled>No Categories Found</option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <?php $result1 = $DB->query("SELECT * FROM tbl_custom_fields"); ?>
                                    <label for="">Add Custom Fields</label>
                                    <select class="form-control select2" name="fields[]" multiple="multiple">
                                        <?php if(isset($result1) && !empty($result1)){ ?>
                                        <?php foreach($result1 as $row1){ ?>
                                            <option value="<?php echo $row1['cfid']; ?>" ><?php echo $row1['cf_name']; ?>( type: <?php echo $row1['cf_type']; ?> )</option>
                                        <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-actions col-md-6 col-md-offset-3">
                                    <input type="submit" name="create" class="btn btn-success" value="Submit">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</article>
<?php include('footer.php');?>