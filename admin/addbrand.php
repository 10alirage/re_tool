<?php 
if(!session_id()){ session_start(); }
$title = 'Add Brand';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
    <section class="main">
        <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th" aria-hidden="true"></i> ADD BRAND</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="allbrand.php">Brands</a></li>
                            <li class="active">Add New</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="allcat.php"><i class="fa fa-list" aria-hidden="true"></i> Brand List</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="form-sec">
                            <form id="add_brand" method="post" class="row">
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Brand Name:</label>
                                    <input type="text" class="form-control" placeholder="Enter Category Name" name="brand">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Category Name:</label>
                                    <?php
                                        $sql = "SELECT * FROM tbl_subcategory";
                                        $result = $DB->query($sql);
                                        if($result> 0){
                                    ?>
                                    <select class="form-control" name="cat">
                                        <option value="" selected disabled>Select Category</option>
                                        <?php foreach($result as $row){ ?>
                                        <option value="<?php echo $row['sid'];?>"><?php echo $row['subcat_name'];?></option>
                                        <?php } ?>
                                    </select>
                                    <?php } ?>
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