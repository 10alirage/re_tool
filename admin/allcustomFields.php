<?php  if(!session_id()){ session_start(); }
$title = 'All Custom Fields';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
    <div class="row">
        <div class="col-xs-12 col-sm-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-th-large" aria-hidden="true"></i> Custom Fields</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li class="active">Custom Fields</li>
                    </ol>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="btn-group">
                        <a class="btn btn-primary" href="addcustomFields.php"><i class="fa fa-plus" aria-hidden="true"></i> Add Custom Field</a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="widget stacked widget-table action-table">
                        <div class="widget-content">
                            <?php
                                $query = "SELECT * FROM tbl_custom_fields ORDER BY tbl_custom_fields.cfid DESC";
                                $result = $DB->query($query." LIMIT ".$start.",".$limit);
                            ?>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($result)){
                                    $i = $start;
                                    foreach($result as $row){  $i++; ?>
                                    <tr>
                                        <td><?php echo $i;?></td>
                                        <td><?php echo $row['cf_name'];?></td>
                                        <td><?php echo $row['cf_type'];?></td>
                                        <td class="td-actions">
                                            <a href="editcustomFields.php?id=<?php echo $row['cfid'];?>" class="btn btn-primary">
                                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            </a>
                                            <a href="#" class="btn btn-danger deleteCustomField" data-id="<?php echo $row['cfid'];?>">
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
            <!-- Modal -->
            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                        </div>
                        <div class="modal-body">
                            <!-- <div class="form-group">
                                <?php  //if($result > 0){ ?>
                                    <input type="hidden" name="field_id" value="<?php //echo $result[0]['cfid']; ?>"/>
                                <?php //} ?>

                                <?php //$result1 = $DB->query("SELECT * FROM tbl_category");
                                //if($result1 > 0){ ?>
                                <label>Select Category</label>
                                <select name="category" class="form-control">
                                    <?php//foreach($result1 as $cat){ ?>
                                        <option value="<?php //echo $cat['cid']; ?>"><?php //echo $cat['cat_name']; ?></option>
                                    <?php //}
                                    //} ?>
                                </select>
                            </div> -->

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary addFieldto_cat">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</article>
<?php include('footer.php');?>

















