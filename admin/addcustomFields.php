<?php  if(!session_id()){ session_start(); }
$title = 'Add Custom Fields';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
    <div class="row">
        <div class="col-xs-12 col-sm-12">
            <div class="panel panel-primary">
                <div class="panel-body">
                    <span><i class="fa fa-th-large" aria-hidden="true"></i> Add Custom Field</span>
                    <ol class="breadcrumb pull-right">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="allcustomFields.php">Custom Fields</a></li>
                        <li class="active">Add New</li>
                    </ol>
                </div>
            </div>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="btn-group">
                        <a class="btn btn-primary" href="allcustomFields.php"><i class="fa fa-list" aria-hidden="true"></i> Custom Fields List</a>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="form-sec">
                        <form id="addCustom_field" class="row" method="post">
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>Name:</label>
                                <input type="text" class="form-control" name="field_name" placeholder="Field Name" >
                            </div>
                            <div class="form-group col-md-6 col-md-offset-3  field-type">
                                <label>Type:</label>
                                <select name="field_type" class="form-control">
                                    <option value="text" selected >Text</option>
                                    <option value="select">Select</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>Length:</label>
                                <input type="text" class="form-control" name="field_length" placeholder="Field Length" >
                            </div>
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>Default Value:</label>
                                <input type="text" class="form-control" name="field_def_value" placeholder="Default Value">
                            </div>
                            <div class="form-group col-md-6 col-md-offset-3">
                                <label>Required:</label>
                                <input type="checkbox" checked name="field_required">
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
