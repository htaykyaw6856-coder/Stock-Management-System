<?php require_once 'includes/header.php'; ?>

<!-- Custom CSS for Modern Brand Page UI -->
<style type="text/css">
    body {
        background-color: #f4f6f9;
    }
    .main-container {
        padding: 25px 15px;
    }
    .breadcrumb {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        padding: 12px 20px;
        margin-bottom: 25px;
    }
    .panel-custom {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: #ffffff;
        overflow: hidden;
    }
    .panel-custom .panel-heading {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: #ffffff !important;
        border: none;
        padding: 18px 25px;
    }
    .panel-custom .page-heading {
        font-size: 18px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .panel-custom .panel-body {
        padding: 25px;
    }
    .btn-custom-add {
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: #fff !important;
        border: none;
        border-radius: 8px;
        padding: 9px 20px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(56, 239, 125, 0.3);
        transition: all 0.3s ease;
    }
    .btn-custom-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(56, 239, 125, 0.4);
    }
    .table {
        margin-top: 10px;
    }
    .table > thead > tr > th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
        padding: 14px;
    }
    .table > tbody > tr > td {
        padding: 14px;
        vertical-align: middle;
    }
    /* Modal Modernization */
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header {
        background: #f8f9fa;
        border-bottom: 1px solid #eee;
        padding: 18px 25px;
    }
    .modal-title {
        font-weight: 700;
        color: #333;
    }
    .form-control {
        border-radius: 6px;
        box-shadow: none;
        border: 1px solid #ced4da;
        height: 40px;
    }
    .form-control:focus {
        border-color: #2a5298;
        box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.15);
    }
</style>

<div class="container-fluid main-container">
    <div class="row">
        <div class="col-md-12">

            <ol class="breadcrumb">
              <li><a href="dashboard.php"><i class="glyphicon glyphicon-home"></i> Home</a></li>       
              <li class="active">Brand</li>
            </ol>

            <div class="panel panel-custom">
                <div class="panel-heading">
                    <div class="page-heading"> <i class="glyphicon glyphicon-tags"></i> Manage Brand</div>
                </div> <!-- /panel-heading -->
                
                <div class="panel-body">

                    <div class="remove-messages"></div>

                    <div class="div-action pull pull-right" style="padding-bottom:20px;">
                        <button class="btn btn-custom-add" data-toggle="modal" data-target="#addBrandModel"> 
                            <i class="glyphicon glyphicon-plus-sign"></i> Add Brand 
                        </button>
                    </div>          
                    
                    <table class="table table-hover" id="manageBrandTable">
                        <thead>
                            <tr>                            
                                <th>Brand Name</th>
                                <th>Status</th>
                                <th style="width:15%">Option</th>
                            </tr>
                        </thead>
                    </table>
                    <!-- /table -->

                </div> <!-- /panel-body -->
            </div> <!-- /panel -->      
        </div> <!-- /col-md-12 -->
    </div> <!-- /row -->
</div>

<!-- add brand modal -->
<div class="modal fade" id="addBrandModel" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
        
        <form class="form-horizontal" id="submitBrandForm" action="php_action/createBrand.php" method="POST">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-plus"></i> Add Brand</h4>
          </div>
          <div class="modal-body" style="padding: 25px;">

            <div id="add-brand-messages"></div>

            <div class="form-group">
                <label for="brandName" class="col-sm-3 control-label">Brand Name: </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="brandName" placeholder="Brand Name" name="brandName" autocomplete="off">
                </div>
            </div> <!-- /form-group-->                      
            <div class="form-group">
                <label for="brandStatus" class="col-sm-3 control-label">Status: </label>
                <div class="col-sm-9">
                  <select class="form-control" id="brandStatus" name="brandStatus">
                    <option value="">~~SELECT~~</option>
                    <option value="1">Available</option>
                    <option value="2">Not Available</option>
                  </select>
                </div>
            </div> <!-- /form-group-->                      

          </div> <!-- /modal-body -->
          
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="createBrandBtn" data-loading-text="Loading..." autocomplete="off">Save Changes</button>
          </div>
          <!-- /modal-footer -->
        </form>
         <!-- /.form -->
    </div>
    <!-- /modal-content -->
  </div>
  <!-- /modal-dailog -->
</div>
<!-- / add modal -->

<!-- edit brand modal -->
<div class="modal fade" id="editBrandModel" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
        
        <form class="form-horizontal" id="editBrandForm" action="php_action/editBrand.php" method="POST">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Brand</h4>
          </div>
          <div class="modal-body" style="padding: 25px;">

            <div id="edit-brand-messages"></div>

            <div class="modal-loading div-hide" style="width:50px; margin:auto;padding-top:50px; padding-bottom:50px;">
                <i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
                <span class="sr-only">Loading...</span>
            </div>

            <div class="edit-brand-result">
                <div class="form-group">
                    <label for="editBrandName" class="col-sm-3 control-label">Brand Name: </label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="editBrandName" placeholder="Brand Name" name="editBrandName" autocomplete="off">
                    </div>
                </div> <!-- /form-group-->                      
                <div class="form-group">
                    <label for="editBrandStatus" class="col-sm-3 control-label">Status: </label>
                    <div class="col-sm-9">
                      <select class="form-control" id="editBrandStatus" name="editBrandStatus">
                        <option value="">~~SELECT~~</option>
                        <option value="1">Available</option>
                        <option value="2">Not Available</option>
                      </select>
                    </div>
                </div> <!-- /form-group-->  
            </div>                    
            <!-- /edit brand result -->

          </div> <!-- /modal-body -->
          
          <div class="modal-footer editBrandFooter">
            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
            <button type="submit" class="btn btn-success" id="editBrandBtn" data-loading-text="Loading..." autocomplete="off"> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
          </div>
          <!-- /modal-footer -->
        </form>
         <!-- /.form -->
    </div>
    <!-- /modal-content -->
  </div>
  <!-- /modal-dailog -->
</div>
<!-- /edit brand modal -->

<!-- remove brand modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeMemberModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove Brand</h4>
      </div>
      <div class="modal-body">
        <p>Do you really want to remove this brand?</p>
      </div>
      <div class="modal-footer removeBrandFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
        <button type="button" class="btn btn-danger" id="removeBrandBtn" data-loading-text="Loading..."> <i class="glyphicon glyphicon-ok-sign"></i> Save changes</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- /remove brand modal -->

<script src="custom/js/brand.js"></script>

<?php require_once 'includes/footer.php'; ?>