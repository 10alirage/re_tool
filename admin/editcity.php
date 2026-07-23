<?php if(!session_id()){ session_start(); }
$title = 'Edit City';
include('header.php');
$c_id = $_GET['c_id'];
$sql = $DB->query("SELECT * FROM tbl_city WHERE city_id=:id", array("id"=>"$c_id"));
foreach($sql as $row1){ ?>

<article class="wrapper toggled">
<?php include('sidebar.php');?>
  <section class="main">
    <section class="tab-content">
      <section class="tab-pane active fade in content" id="dashboard">
        <div class="row">
          <div class="col-xs-12 col-sm-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-building-o" aria-hidden="true"></i> CITIES</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="allcity.php">Cities</a></li>
                        <li class="active">Edit</li>
                    </ol>
                </div>
            </div>
          </div>
          <div class="col-xs-12 col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <div class="btn-group">
                    <a class="btn btn-primary" href="allcity.php"><i class="fa fa-list" aria-hidden="true"></i> City List</a>
                </div>
              </div>
              <div class="panel-body">
                <div class="form-sec">
                    <form id="update_city" class="row" method="post">
                            <input type="hidden" name="id" value="<?php echo $row1['city_id']; ?>">
                        <div class="form-group col-md-6 col-md-offset-3">
                            <label>City Name:</label>
                            <input type="text" class="form-control" placeholder="Enter Name" name="city" value="<?php echo $row1['city_name'];?>">
                        </div>
                        <div class="form-group col-md-6 col-md-offset-3">
                            <label>State Name:</label>
                            <?php
                                $sql = "SELECT * FROM tbl_state";
                                $result = $DB->query($sql);
                                if($result > 0){
                            ?>
                            <select class="form-control" name="state">
                               <option value="">select state</option>
                               <?php
                                   foreach($result as $row){
                                   if($row1['state_id'] == $row['state_id']){
                                       $select = 'SELECTED';
                                   }else{
                                      $select = "";
                                   } ?>
                                    <option <?php echo $select; ?> value="<?php echo $row['state_id'];?>"><?php echo $row['state_name'];?></option>
                                <?php } ?>
                            </select>
                            <?php }?>
                        </div>
                        <div class="form-actions col-md-6 col-md-offset-3">
                            <input type="submit" name="update" class="btn btn-success update_city" value="Update">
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