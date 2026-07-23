<?php  if(!session_id()){ session_start(); }
$title = 'Add State';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
    <div class="row">
        <div class="col-xs-12 col-sm-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-building-o" aria-hidden="true"></i> STATES</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="allstate.php">States</a></li>
                        <li class="active">Add New</li>
                    </ol>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="btn-group">
                        <a class="btn btn-primary" href="allstate.php"><i class="fa fa-list" aria-hidden="true"></i> State List</a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="form-sec">
                        <form id="add_state" class="row" method="post">
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>State Name:</label>
                                <input type="text" class="form-control" placeholder="Enter Name" name="state">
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





