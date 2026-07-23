<?php if(!session_id()){ session_start(); }
$title = 'Edit State';
include('header.php');
$sid = $_GET['sid'];
$sql = $DB->query("SELECT * FROM tbl_state WHERE state_id=:id", array("id"=>"$sid"));
foreach($sql as $row){ ?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
   <section class="main">
	  <section class="tab-content">
	     <section class="tab-pane active fade in content" id="dashboard">
	        <div class="row">
	           <div class="col-xs-12 col-sm-12">
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <span><i class="fa fa-th-large" aria-hidden="true"></i> EDIT STATE</span>
                           <ol class="breadcrumb pull-right">
                               <li><a href="dashboard.php">Dashboard</a></li>
                               <li><a href="allbrand.php">States</a></li>
                               <li class="active">Edit</li>
                           </ol>
                        </div>
                    </div>
	           </div>
	           <div class="col-xs-12 col-sm-12">
                   <div class="panel panel-default">
                       <div class="panel-heading">
                          <div class="btn-group">
                               <a class="btn btn-primary" href="allstate.php"><i class="fa fa-list" aria-hidden="true"></i> State List</a>
                           </div>
                       </div>
                       <div class="panel-body">
                           <div class="form-sec">
                              <form id="update_state" class="row" method="post">
                                <input type="hidden" name="id" value="<?php echo $row['state_id']; ?>">
                                <div class="form-group col-md-6 col-md-offset-3">
                                  <label>State Name:</label>
                                  <input type="text" class="form-control" placeholder="Enter Name" name="state" value="<?php echo $row['state_name']; ?>">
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
