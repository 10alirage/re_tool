<?php  if(!session_id()){ session_start(); }
$title = 'Cities';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
    <div class="row">
        <div class="col-xs-12 col-sm-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-building-o" aria-hidden="true"></i> CITIES</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li class="active">Cities</li>
                    </ol>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="btn-group">
                        <a class="btn btn-primary" href="addcity.php"><i class="fa fa-plus" aria-hidden="true"></i> Add City</a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="widget stacked widget-table action-table">
                        <div class="widget-content">
                            <?php /*   $sql = "SELECT * FROM tbl_city";*/
                                $query = "SELECT tbl_city.city_id,tbl_city.city_name,tbl_state.state_name FROM  tbl_city LEFT JOIN tbl_state ON tbl_city.state_id =  tbl_state.state_id ORDER BY tbl_city.city_id DESC";
                                    $result = $DB->query($query." LIMIT ".$start.",".$limit);
                            ?>
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>City Name</th>
                                    <th>State Name</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php  if(!empty($result)){
                                $i = $start;
                                foreach($result as $row){ $i++; ?>
                                <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $row['city_name'];?></td>
                                    <td><?php echo $row['state_name'];?></td>
                                    <td class="td-actions">
                                        <a href="editcity.php?c_id=<?php echo $row['city_id'];?>" class="btn btn-small btn-primary">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a>
                                        <a href="#" class="btn btn-small btn-danger deletecity" data-id="<?php echo $row['city_id'];?>">
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                                <?php }else{
                                    echo '<tr><td colspan="4">No Data Available</td></tr>';
                                } ?>
                                </tbody>
                            </table>
                            <?php pagination($DB,$query,null,$limit);
                                $DB->closeConnection(); ?>
                        </div> <!-- /widget-content -->
                    </div> <!-- /widget -->
                </div>
            </div>
        </div>
    </div>
</section>
</article>
<?php include('footer.php');?>


















