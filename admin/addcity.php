<?php
if(!session_id()){ session_start(); }
$title = 'Add City';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
    <div class="row">
        <div class="col-xs-12 col-md-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-building-o" aria-hidden="true"></i> CITIES</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="allcity.php">Cities</a></li>
                        <li class="active">Add New</li>
                    </ol>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="btn-group">
                        <a class="btn btn-primary" href="allcity.php"><i class="fa fa-list" aria-hidden="true"></i> City List</a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="form-sec">
                        <form id="add_city" class="row" method="post">
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>City Name:</label>
                                <input type="text" class="form-control" placeholder="Enter Name" name="city">
                            </div>
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>State Name:</label>
                                <?php
                                    $sql = "SELECT * FROM tbl_state";
                                    $result = $DB->query($sql);
                                    if($result > 0){
                                ?>
                                <select class="form-control" name="state">
                                    <option value="" selected disabled>Select State</option>
                                    <?php foreach($result as $row){ ?>
                                    <option value="<?php echo $row['state_id'];?>"><?php echo $row['state_name'];?></option>
                                    <?php } ?>
                                </select>
                                <?php }?>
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


                     

                 


