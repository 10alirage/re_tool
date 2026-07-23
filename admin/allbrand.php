<?php  if(!session_id()){ session_start(); }
$title = 'Brands';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
   <section class="main">
       <div class="row">
           <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th" aria-hidden="true"></i> BRAND</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">Brands</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="addbrand.php"><i class="fa fa-plus" aria-hidden="true"></i> Add Brand</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="widget stacked widget-table action-table">
                            <div class="widget-content">
                                <?php
                                    $query = "SELECT tbl_brand.bid,tbl_brand.bname,tbl_subcategory.subcat_name FROM tbl_brand LEFT JOIN tbl_subcategory ON tbl_brand.bcat =  tbl_subcategory.sid ORDER BY tbl_brand.bid DESC";
                                    $result = $DB->query($query." LIMIT ".$start.",".$limit);
                                ?>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <th>Brand Name</th>
                                            <th>Category Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php  if(!empty($result)){
                                        $i = $start;
                                        foreach($result as $row){ $i++; ?>
                                        <tr>
                                            <td><?php echo $i;?></td>
                                            <td><?php echo $row['bname'];?></td>
                                            <td><?php echo $row['subcat_name'];?></td>
                                            <td class="td-actions">
                                                <a href="editbrand.php?bid=<?php echo $row['bid'];?>" class="btn btn-small btn-primary">
                                                    <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                                </a>
                                                <a href="#" class="btn btn-small btn-danger deletebrand" data-id="<?php echo $row['bid'];?>">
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















