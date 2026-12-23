<?php require_once 'includes/header.php'; ?>

<!-- Custom CSS for Modern Categories Page UI -->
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
              <li class="active">Category</li>
            </ol>

            <div class="panel panel-custom">
                <div class="panel-heading">
                    <div class="page-heading"> <i class="glyphicon glyphicon-th-list"></i> Manage Categories</div>
                </div> <!-- /panel-heading -->
                
                <div class="panel-body">

                    <div class="remove-messages"></div>

                    <div class="div-action pull pull-right" style="padding-bottom:20px;">
                        <button class="btn btn-custom-add" data-toggle="modal" id="addCategoriesModalBtn" data-target="#addCategoriesModal"> 
                            <i class="glyphicon glyphicon-plus-sign"></i> Add Categories 
                        </button> 
                    </div>  
                    
                    <table class="table table-hover" id="manageCategoriesTable">
                        <thead>
                            <tr>                            
                                <th>Categories Name</th>
                                <th>Status</th>
                                <th style="width:15%;">Option</th>
                            </tr>
                        </thead>
                    </table>
                    <!-- /table -->

                </div> <!-- /panel-body -->
            </div> <!-- /panel -->      
        </div> <!-- /col-md-12 -->
    </div> <!-- /row -->
</div>

<!-- Add Categories Modal -->
<div class="modal fade" id="addCategoriesModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">

        <form class="form-horizontal" id="submitCategoriesForm" action="php_action/createCategories.php" method="POST">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-plus"></i> Add Categories</h4>
          </div>
          <div class="modal-body" style="padding: 25px;">

            <div id="add-categories-messages"></div>

            <div class="form-group">
                <label for="categoriesName" class="col-sm-4 control-label">Categories Name: </label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" id="categoriesName" placeholder="Categories Name" name="categoriesName" autocomplete="off">
                </div>
            </div> <!-- /form-group-->                      
            <div class="form-group">
                <label for="categoriesStatus" class="col-sm-4 control-label">Status: </label>
                <div class="col-sm-8">
                  <select class="form-control" id="categoriesStatus" name="categoriesStatus">
                    <option value="">~~SELECT~~</option>
                    <option value="1">Available</option>
                    <option value="2">Not Available</option>
                  </select>
                </div>
            </div> <!-- /form-group-->                      
          </div> <!-- /modal-body -->
          
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
            <button type="submit" class="btn btn-primary" id="createCategoriesBtn" data-loading-text="Loading..." autocomplete="off"> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
          </div> <!-- /modal-footer -->       
        </form> <!-- /.form -->      
    </div> <!-- /modal-content -->    
  </div> <!-- /modal-dialog -->
</div> 
<!-- /Add Categories Modal -->

<!-- Edit Categories Modal -->
<div class="modal fade" id="editCategoriesModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
        
        <form class="form-horizontal" id="editCategoriesForm" action="php_action/editCategories.php" method="POST">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Category</h4>
          </div>
          <div class="modal-body" style="padding: 25px;">

            <div id="edit-categories-messages"></div>

            <div class="modal-loading div-hide" style="width:50px; margin:auto;padding-top:50px; padding-bottom:50px;">
                <i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
                <span class="sr-only">Loading...</span>
            </div>

            <div class="edit-categories-result">
                <div class="form-group">
                    <label for="editCategoriesName" class="col-sm-4 control-label">Categories Name: </label>
                    <div class="col-sm-8">
                      <input type="text" class="form-control" id="editCategoriesName" placeholder="Categories Name" name="editCategoriesName" autocomplete="off">
                    </div>
                </div> <!-- /form-group-->                      
                <div class="form-group">
                    <label for="editCategoriesStatus" class="col-sm-4 control-label">Status: </label>
                    <div class="col-sm-8">
                      <select class="form-control" id="editCategoriesStatus" name="editCategoriesStatus">
                        <option value="">~~SELECT~~</option>
                        <option value="1">Available</option>
                        <option value="2">Not Available</option>
                      </select>
                    </div>
                </div> <!-- /form-group-->   
            </div>                    

          </div> <!-- /modal-body -->
          
          <div class="modal-footer editCategoriesFooter">
            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
            <button type="submit" class="btn btn-success" id="editCategoriesBtn" data-loading-text="Loading..." autocomplete="off"> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
          </div>
          <!-- /modal-footer -->
        </form>
    </div>
  </div>
</div>
<!-- /Edit Categories Modal -->

<!-- Remove Categories Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeCategoriesModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove Category</h4>
      </div>
      <div class="modal-body">
        <p>Do you really want to remove this category?</p>
      </div>
      <div class="modal-footer removeCategoriesFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
        <button type="button" class="btn btn-danger" id="removeCategoriesBtn" data-loading-text="Loading..."> <i class="glyphicon glyphicon-ok-sign"></i> Save changes</button>
      </div>
    </div>
  </div>
</div>
<!-- /Remove Categories Modal -->

<script src="custom/js/categories.js"></script>

<?php require_once 'includes/footer.php'; ?>