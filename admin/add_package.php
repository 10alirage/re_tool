<?php if(!session_id()){ session_start(); }
$title = 'Add Package'; 
include('header.php');?>
<article class="wrapper toggled">
    <?php include('sidebar.php');?>
    <section class="main">
        <div class="row">
            <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th-large" aria-hidden="true"></i> PACKAGES</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="packages.php">Packages</a></li>
                            <li class="active">Add New</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="packages.php"><i class="fa fa-list" aria-hidden="true"></i> Package List</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="form-sec">
                            <form id ="add_package" class="row" method="post">
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Package Title:</label>
                                    <input type="text" class="form-control" placeholder="Enter Package Name" name="packname">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Package Price:</label>
                                    <input type="number" class="form-control" placeholder="Enter Package Price" name="packprice">
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Package Duration:</label>
                                    <input type="number" class="form-control" placeholder="Enter Package Duration" name="packduration">
                                    <small>( Days )</small>
                                </div>
                                <div class="form-group col-md-6 col-md-offset-3">
                                    <label>Package Status:</label>
                                    <select name="packstatus" class="form-control">
                                        <option value="1" selected>Show</option>
                                        <option value="0" >Hide</option>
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
        </div>
    </section>
</article>

<?php include('footer.php');?>
