<?php  if(!session_id()){ session_start(); }
$title = 'Packages';
include('header.php'); ?>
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
                            <li class="active">Packages</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                        <a class="btn btn-primary" href="add_package.php" ><i class="fa fa-plus" aria-hidden="true"></i> Add Package</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="widget stacked widget-table action-table">
                            <div class="widget-content">
                                <?php
                                $query = "SELECT * FROM tbl_package ORDER BY tbl_package.id DESC";
                                $result = $DB->query($query." LIMIT ".$start.",".$limit);
                                ?>
                                <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Duration ( Days )</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  if(!empty($result)){
                                    $i = $start;
                                    foreach($result as $row){ $i++; ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $row['title'];?></td>
                                            <td><?php echo $row['price'];?></td>
                                            <td><?php echo $row['duration'];?></td>
                                            <td class="td-actions">
                                                <a href="editpackage.php?id=<?php echo $row['id'];?>" class="btn btn-small btn-primary">
                                                    <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                </a>
                                                <a href="#" class="btn btn-small btn-danger deletePackage" data-id="<?php echo $row['id'];?>">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php }
                                    }else{
                                        echo '<tr><td colspan="5">No Data Available</td></tr>';
                                    } ?>
                                </tbody>
                                </table>
                                <?php 
                                pagination($DB,$query,null,$limit);
                                $DB->closeConnection();
                            ?>
                            </div> <!-- /widget-content -->
                        </div> <!-- /widget -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</article>
<?php include('footer.php');?>
