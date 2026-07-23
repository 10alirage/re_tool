<?php if(!session_id()){ session_start(); }
$title = 'Banner Settings';
include('header.php');?>
<article class="wrapper toggled">
<?php include('sidebar.php');?>
<section class="main">
   <section class="tab-content">
      <section class="tab-pane active fade in content" id="dashboard">
          <div class="row">
              <div class="col-xs-12 col-sm-12">
                  <div class="panel panel-primary">
                         <div class="panel-body">
                             <span><i class="fa fa-cog" aria-hidden="true"></i> BANNER SETTINGS</span>
                             <ol class="breadcrumb pull-right">
                                 <li><a href="dashboard.php">Dashboard</a></li>
                                 <li class="active">Banner Settings</li>
                             </ol>
                         </div>
                     </div>
              </div>
              <div class="col-xs-12 col-sm-12">
                  <div class="panel panel-default">
                      <div class="panel-body">
                         <?php
                         $sql = "SELECT * FROM tbl_banner";
                         $result = $DB->query($sql);
                         //print_r($result);
                         if($result > 0){
                            
                         ?>
                         <div class="form-sec">
                            <form id="modify_banner" class="row" method="post" enctype="multipart/form-data">
                              <div class="banner-slides">
                                <?php $i = 0; foreach($result as $row){ $i++; ?>
                                <div class="col-md-12 slide-content">
                                  <h4>Banner Slide <?php echo $i; ?></h4>
                                  <button type="button" class="remove-slide" data-id="<?php echo $row['id']; ?>" data-image="<?php echo $row['image']; ?>"><i class="fa fa-times"></i></button>
                                  <br>
                                  <div class="form-group">
                                    <label>Banner Image :</label>
                                    <input type="file" name="images[]" onchange="readURL(this);" >
                                    <?php if($row['image'] != ''){ ?>
                                      <img src="../images/banner-images/<?php echo $row['image']; ?>" id="image"  height="150px">
                                    <?php }else{ ?>
                                      <img src="../images/banner-images/default.png" id="image" width="100%" height="150px">
                                    <?php } ?>
                                    
                                    <!-- <div class="input-images"></div> -->
                                    <input type="hidden" name="old-images[]" value="<?php echo $row['image']; ?>" />
                                    <input type="hidden" name="id[]" value="<?php echo $row['id']; ?>" />
                                  </div>
                                   <div class="form-group">
                                        <label>Banner Heading</label>
                                        <input type="text" class="form-control" placeholder="Enter Heading" name="title[]" value="<?php echo $row['title']; ?>">
                                   </div>
                                   <div class="form-group">
                                        <label>Banner Description</label>
                                        <input type="text" class="form-control"  placeholder="Enter Description" name="desc[]" value="<?php echo $row['descr']; ?>" >
                                   </div>
                                   <div class="form-group">
                                        <label>Alignment</label>
                                        <select name="align[]" class="form-control">
                                          <option value="left" <?php echo ($row['align'] == 'left') ? 'selected' : '';  ?>>Left</option>
                                          <option value="right" <?php echo ($row['align'] == 'right') ? 'selected' : '';  ?>>Right</option>
                                          <option value="center" <?php echo ($row['align'] == 'center') ? 'selected' : '';  ?>>Center</option>
                                        </select>
                                   </div>
                                </div>
                                 <?php } ?>
                              </div>
                             
                              <div class="col-md-6">
                                <button type="button" class="btn btn-primary add-more-text">Add More..</button>
                              </div>
                              <div class="col-md-6">
                                <input type="submit" class="btn btn-success pull-right" value="Update" name="update">
                              </div>
                            </form>
                        </div>
                      <?php } ?>
                      </div>
                  </div>
              </div>
          </div>
      </section>
      <?php $DB->closeConnection(); ?>
   </section>
</section>
</article>
<?php include('footer.php');?>





