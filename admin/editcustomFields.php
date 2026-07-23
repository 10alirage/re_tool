<?php if(!session_id()){ session_start(); }
$title = 'Edit Custom Field';
include('header.php');
$id = $_GET['id'];
$result = $DB->query("SELECT * FROM tbl_custom_fields WHERE cfid=:id",array("id"=>"$id"));
?>
<article class="wrapper toggled">
    <?php include('sidebar.php');?>
    <section class="main">
        <section class="tab-content">
            <section class="tab-pane active fade in content" id="dashboard">
                <div class="row">
                    <div class="col-xs-12 col-sm-12">
                        <div class="panel panel-primary">
                            <div class="panel-body">
                                <span><i class="fa fa-th-large" aria-hidden="true"></i> EDIT CUSTOM FIELD</span>
                                <ol class="breadcrumb pull-right">
                                    <li><a href="dashboard.php">Dashboard</a></li>
                                    <li><a href="allcustomFields.php">Custom Fields</a></li>
                                    <li class="active">Edit</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <div class="btn-group">
                                    <a class="btn btn-primary" href="allcustomFields.php"><i class="fa fa-list" aria-hidden="true"></i> Custom Fields List</a>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="form-sec">
                                    <?php foreach($result as $row){ ?>
                                    <form id="updateCustom_field" class="row" method="post">
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Name:</label>
                                            <input type="hidden" name="id" value="<?php echo $row['cfid']; ?>" >
                                            <input type="text" class="form-control" name="field_name" placeholder="Field Name" value="<?php echo $row['cf_name']; ?>" >
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Type:</label>
                                            <select name="field_type" class="form-control">
                                                <option <?php if($row['cf_type'] == 'text') echo 'selected'; ?> value="text" selected >Text</option>
                                                <option <?php if($row['cf_type'] == 'select') echo 'selected'; ?> value="select">Select</option>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group option-input col-md-6 col-md-offset-3">
                                            <label>Add Options</label>
                                            <input type="text" class="form-control" name="type-options" />
                                            <?php
                                                $options = array_filter(explode(',',$row['cf_options']));
                                                if(count($options) > 0){ ?>
                                                <div class="tags">
                                                    <label>Options : </label>
                                                    <?php for($i=0;$i<count($options);$i++){ ?>
                                                        <span class="tag"><?php echo $options[$i]; ?><i class="fa fa-remove"></i></span>
                                                    <?php } ?>
                                                </div>
                                                <?php } ?>
                                            <input type="hidden" class="form-control" name="options" value="<?php echo $row['cf_options']; ?>"/>
                                        </div>

                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Length:</label>
                                            <input type="text" class="form-control" name="field_length" placeholder="Field Length" value="<?php echo $row['cf_length'] ?>" >
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Default Value:</label>
                                            <input type="text" class="form-control" name="field_def_value" placeholder="Default Value" value="<?php echo $row['cf_default'] ?>">
                                        </div>
                                        <div class="form-group col-md-6 col-md-offset-3">
                                            <label>Required:</label>
                                            <input <?php if($row['cf_required'] == '1') echo 'checked="checked"'; ?> type="checkbox"  name="field_required">
                                        </div>
                                        <div class="form-actions col-md-6 col-md-offset-3">
                                            <input type="submit" name="update" class="btn btn-success" value="Modify">
                                        </div>
                                    </form>
                                <?php } ?>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php

                    $DB->closeConnection();
                    /*    $conn->close();*/
                    ?>

                </div>

            </section>


        </section>

    </section>

    </article>

    <?php include('footer.php'); ?>
