<?php
if(!session_id()){ session_start(); }
$title = 'Add Category'; 
include('header.php');?>
<article class="wrapper toggled">
    <?php include('sidebar.php');?>
    <section class="main">
        <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th-large" aria-hidden="true"></i> CATEGORIES</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="allcat.php">Categories</a></li>
                            <li class="active">Add New</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="allcat.php"><i class="fa fa-list" aria-hidden="true"></i> Category List</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="form-sec">
                            <form id ="add_category" class="row" method="post" enctype="multipart/form-data">
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Category Name:</label>
                                    <input type="text" class="form-control" placeholder="Enter Category Name" name="catname">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Upload Category Image:</label>
                                    <input type="file" class="form-control" onchange="readURL(this)" name="fileimg">
                                    <img src="../images/cat-images/default.png" id="image" width="100">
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
        </div>
    </section>
</article>

<?php include('footer.php');?>
