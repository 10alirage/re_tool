<?php  if(!session_id()){ session_start(); }
$title = 'Sub Category';
include('header.php');?>
<article class="wrapper toggled">
   <?php include('sidebar.php');?>
   <section class="main">
       <div class="row">
           <div class="col-xs-12 col-sm-12">
                <div class="panel panel-primary">
                    <div class="panel-body">
                        <span><i class="fa fa-th" aria-hidden="true"></i> SUBCATEGORY</span>
                        <ol class="breadcrumb pull-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li class="active">All Subcategories</li>
                        </ol>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <a class="btn btn-primary" href="addsubcat.php"><i class="fa fa-plus" aria-hidden="true"></i> Add Subcategory</a>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="widget stacked widget-table action-table">
                            <div class="widget-content">
                            <?php
                                $query = "SELECT tbl_subcategory.sid,tbl_subcategory.subcat_name,tbl_subcategory.show_in_header,tbl_subcategory.show_in_footer,tbl_category.cat_name FROM  tbl_subcategory LEFT JOIN tbl_category ON tbl_subcategory.cat_id =  tbl_category.cid ORDER BY tbl_subcategory.sid DESC";
                                $result = $DB->query($query." LIMIT ".$start.",".$limit);
                            ?>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Subcategory Name</th>
                                        <th>Category Name</th>
                                        <th>Show in Header</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  if(!empty($result)){
                                    $i = $start;
                                    foreach($result as $row){ $i++; ?>
                                    <tr>
                                        <td><?php echo $i;?></td>
                                        <td><?php echo $row['subcat_name'];?></td>
                                        <td><?php echo $row['cat_name'];?></td>
                                        <td>
                                            <?php $checked = ($row['show_in_header'] == '1') ? 'checked' : ''; ?>
                                            <div class="checkbox">
                                            <input type="checkbox" data-id="<?php echo $row['sid']; ?>" class="inheader" id="checkboxh<?php echo $row['sid']; ?>" <?php echo $checked; ?>>
                                            <label for="checkboxh<?php echo $row['sid']; ?>"></label>
                                            </div>
                                        </td>
                                       
                                        <td class="td-actions">
                                            <a href="editsubcat.php?sid=<?php echo $row['sid'];?>" class="btn btn-small btn-primary">
                                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            </a>
                                            <a href="#" class="btn btn-small btn-danger deleteSubCat" data-id="<?php echo $row['sid'];?>">
                                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php }
                                    }else{
                                        echo '<tr><td colspan="6">No Data Available</td></tr>';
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