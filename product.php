<?php require_once 'php_action/db_connect.php' ?>
<?php require_once 'includes/header.php'; ?>

<!-- Custom CSS for Modern Product Page UI -->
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
    /* Nav Tabs Styling for Edit Modal */
    .nav-tabs {
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 20px;
    }
    .nav-tabs > li > a {
        border-radius: 6px 6px 0 0;
        font-weight: 600;
        color: #6c757d;
    }
    .nav-tabs > li.active > a, 
    .nav-tabs > li.active > a:focus, 
    .nav-tabs > li.active > a:hover {
        border: 1px solid #dee2e6;
        border-bottom-color: transparent;
        color: #1e3c72;
    }
</style>

<div class="container-fluid main-container">
    <div class="row">
        <div class="col-md-12">

            <ol class="breadcrumb">
              <li><a href="dashboard.php"><i class="glyphicon glyphicon-home"></i> Home</a></li>       
              <li class="active">Product</li>
            </ol>

            <div class="panel panel-custom">
                <div class="panel-heading">
                    <div class="page-heading"> <i class="glyphicon glyphicon-tag"></i> Manage Product</div>
                </div> <!-- /panel-heading -->
                
                <div class="panel-body">

                    <div class="remove-messages"></div>

                    <div class="div-action pull pull-right" style="padding-bottom:20px;">
                        <button class="btn btn-custom-add" data-toggle="modal" id="addProductModalBtn" data-target="#addProductModal"> 
                            <i class="glyphicon glyphicon-plus-sign"></i> Add Product 
                        </button>
                    </div>          
                    
                    <table class="table table-hover" id="manageProductTable">
                        <thead>
                            <tr>
                                <th style="width:10%;">Photo</th>                           
                                <th>Product Name</th>
                                <th>Rate</th>                           
                                <th>Quantity</th>
                                <th>Brand</th>
                                <!-- <th>Branch</th> -->
                                <th>Category</th>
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

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">

    

        <form class="form-horizontal" id="submitProductForm" action="php_action/createProduct.php" method="POST" enctype="multipart/form-data">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-plus"></i> Add Product</h4>
          </div>

          <div class="modal-body" style="max-height:450px; overflow:auto; padding: 25px;">

            <div id="add-product-messages"></div>

            <div class="form-group">
                <label for="productImage" class="col-sm-3 control-label">Product Image: </label>
                <div class="col-sm-9">
                    <div id="kv-avatar-errors-1" class="center-block" style="display:none;"></div>                          
                    <div class="kv-avatar center-block">                            
                        <input type="file" class="form-control" id="productImage" placeholder="Product Name" name="productImage" class="file-loading" style="width:auto;"/>
                    </div>
                </div>
            </div> <!-- /form-group-->                             

            <div class="form-group">
                <label for="productName" class="col-sm-3 control-label">Product Name: </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="productName" placeholder="Product Name" name="productName" autocomplete="off">
                </div>
            </div> <!-- /form-group-->     
            
            <!-- Add Product Modal ၏ Form ထဲတွင် ထည့်ရန် -->
<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 1): ?>
    <!-- Global Admin ဖြစ်ပါက ဆိုင်ခွဲ ရွေးချယ်ခွင့် ပေးမည် -->
    <div class="form-group">
        <label for="branchName" class="col-sm-3 control-label">Branch: </label>
        <label class="col-sm-1 control-label">: </label>
        <div class="col-sm-8">
            <select class="form-control" id="branchName" name="branchName" required>
                <option value="">~~SELECT BRANCH~~</option>
                <?php 
                $branchSql = "SELECT branch_id, branch_name FROM branches WHERE branch_status = 1";
                $branchResult = $connect->query($branchSql);
                while($row = $branchResult->fetch_array()) {
                    echo "<option value='".$row[0]."'>".$row[1]."</option>";
                }
                ?>
            </select>
        </div>
    </div>
<?php else: ?>
    <!-- Staff ဖြစ်ပါက မိမိဆိုင်ခွဲ ID ကို Hidden ဖြင့် အလိုအလျောက် ပို့ပေးမည် -->
    <input type="hidden" name="branchName" id="branchName" value="<?php echo $_SESSION['branch_id']; ?>">
<?php endif; ?>

            <div class="form-group">
                <label for="quantity" class="col-sm-3 control-label">Quantity: </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="quantity" placeholder="Quantity" name="quantity" autocomplete="off">
                </div>
            </div> <!-- /form-group-->               

            <div class="form-group">
                <label for="rate" class="col-sm-3 control-label">Rate: </label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" id="rate" placeholder="Rate" name="rate" autocomplete="off">
                </div>
            </div> <!-- /form-group-->                  

            <div class="form-group">
                <label for="brandName" class="col-sm-3 control-label">Brand Name: </label>
                <div class="col-sm-9">
                  <select class="form-control" id="brandName" name="brandName">
                    <option value="">~~SELECT~~</option>
                    <?php 
                    $sql = "SELECT brand_id, brand_name, brand_active, brand_status FROM brands WHERE brand_status = 1 AND brand_active = 1";
                    $result = $connect->query($sql);

                    while($row = $result->fetch_array()) {
                        echo "<option value='".$row[0]."'>".$row[1]."</option>";
                    } 
                    ?>
                  </select>
                </div>
            </div> <!-- /form-group-->  

            <div class="form-group">
                <label for="categoryName" class="col-sm-3 control-label">Category Name: </label>
                <div class="col-sm-9">
                  <select class="form-control" id="categoryName" name="categoryName">
                    <option value="">~~SELECT~~</option>
                    <?php 
                    $sql = "SELECT categories_id, categories_name, categories_active, categories_status FROM categories WHERE categories_status = 1 AND categories_active = 1";
                    $result = $connect->query($sql);

                    while($row = $result->fetch_array()) {
                        echo "<option value='".$row[0]."'>".$row[1]."</option>";
                    } 
                    ?>
                  </select>
                </div>
            </div> <!-- /form-group-->                                                 

            <div class="form-group">
                <label for="productStatus" class="col-sm-3 control-label">Status: </label>
                <div class="col-sm-9">
                  <select class="form-control" id="productStatus" name="productStatus">
                    <option value="">~~SELECT~~</option>
                    <option value="1">Available</option>
                    <option value="2">Not Available</option>
                  </select>
                </div>
            </div> <!-- /form-group-->                      
          </div> <!-- /modal-body -->
          
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
            <button type="submit" class="btn btn-primary" id="createProductBtn" data-loading-text="Loading..." autocomplete="off"> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
          </div> <!-- /modal-footer -->       
        </form> <!-- /.form -->      
    </div> <!-- /modal-content -->    
  </div> <!-- /modal-dialog -->
</div> 
<!-- /Add Product Modal -->

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
                
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Product</h4>
          </div>
          <div class="modal-body" style="max-height:450px; overflow:auto; padding: 25px;">

            <div class="div-loading">
                <i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
                <span class="sr-only">Loading...</span>
            </div>

            <div class="div-result">

                  <!-- Nav tabs -->
                  <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active"><a href="#photo" aria-controls="home" role="tab" data-toggle="tab"><i class="glyphicon glyphicon-picture"></i> Photo</a></li>
                    <li role="presentation"><a href="#productInfo" aria-controls="profile" role="tab" data-toggle="tab"><i class="glyphicon glyphicon-info-sign"></i> Product Info</a></li>    
                  </ul>

                  <!-- Tab panes -->
                  <div class="tab-content">

                    <div role="tabpanel" class="tab-pane active" id="photo">
                        <form action="php_action/editProductImage.php" method="POST" id="updateProductImageForm" class="form-horizontal" enctype="multipart/form-data">

                        <br />
                        <div id="edit-productPhoto-messages"></div>

                        <div class="form-group">
                            <label for="editProductImage" class="col-sm-3 control-label">Current Image: </label>
                            <div class="col-sm-9">                                         
                              <img src="" id="getProductImage" class="thumbnail" style="width:200px; height:200px; object-fit: cover; border-radius: 8px;" />
                            </div>
                        </div> <!-- /form-group-->                            
                        
                        <div class="form-group">
                            <label for="editProductImage" class="col-sm-3 control-label">Select Photo: </label>
                            <div class="col-sm-9">
                                <div id="kv-avatar-errors-1" class="center-block" style="display:none;"></div>                          
                                <div class="kv-avatar center-block">                            
                                    <input type="file" class="form-control" id="editProductImage" name="editProductImage" class="file-loading" style="width:auto;"/>
                                </div>
                            </div>
                        </div> <!-- /form-group-->                            

                        <div class="modal-footer editProductPhotoFooter">
                            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
                            <button type="submit" class="btn btn-success" id="editProductImageBtn" data-loading-text="Loading..."> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
                        </div>
                        </form>
                    </div>
                    <!-- /product image -->

                    <div role="tabpanel" class="tab-pane" id="productInfo">
                        <form class="form-horizontal" id="editProductForm" action="php_action/editProduct.php" method="POST">                  
                        <br />

                        <div id="edit-product-messages"></div>

                        <div class="form-group">
                            <label for="editProductName" class="col-sm-3 control-label">Product Name: </label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" id="editProductName" placeholder="Product Name" name="editProductName" autocomplete="off">
                            </div>
                        </div> <!-- /form-group-->      

                        <div class="form-group">
                            <label for="editQuantity" class="col-sm-3 control-label">Quantity: </label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" id="editQuantity" placeholder="Quantity" name="editQuantity" autocomplete="off">
                            </div>
                        </div> <!-- /form-group-->               

                        <div class="form-group">
                            <label for="editRate" class="col-sm-3 control-label">Rate: </label>
                            <div class="col-sm-9">
                              <input type="text" class="form-control" id="editRate" placeholder="Rate" name="editRate" autocomplete="off">
                            </div>
                        </div> <!-- /form-group-->                  

                        <div class="form-group">
                            <label for="editBrandName" class="col-sm-3 control-label">Brand Name: </label>
                            <div class="col-sm-9">
                              <select class="form-control" id="editBrandName" name="editBrandName">
                                <option value="">~~SELECT~~</option>
                                <?php 
                                $sql = "SELECT brand_id, brand_name, brand_active, brand_status FROM brands WHERE brand_status = 1 AND brand_active = 1";
                                $result = $connect->query($sql);

                                while($row = $result->fetch_array()) {
                                    echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                } 
                                ?>
                              </select>
                            </div>
                        </div> <!-- /form-group-->  

                        <div class="form-group">
                            <label for="editCategoryName" class="col-sm-3 control-label">Category Name: </label>
                            <div class="col-sm-9">
                              <select class="form-control" id="editCategoryName" name="editCategoryName">
                                <option value="">~~SELECT~~</option>
                                <?php 
                                $sql = "SELECT categories_id, categories_name, categories_active, categories_status FROM categories WHERE categories_status = 1 AND categories_active = 1";
                                $result = $connect->query($sql);

                                while($row = $result->fetch_array()) {
                                    echo "<option value='".$row[0]."'>".$row[1]."</option>";
                                } 
                                ?>
                              </select>
                            </div>
                        </div> <!-- /form-group-->                                                 

                        <div class="form-group">
                            <label for="editProductStatus" class="col-sm-3 control-label">Status: </label>
                            <div class="col-sm-9">
                              <select class="form-control" id="editProductStatus" name="editProductStatus">
                                <option value="">~~SELECT~~</option>
                                <option value="1">Available</option>
                                <option value="2">Not Available</option>
                              </select>
                            </div>
                        </div> <!-- /form-group-->                      

                        <div class="modal-footer editProductFooter">
                            <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
                            <button type="submit" class="btn btn-success" id="editProductBtn" data-loading-text="Loading..."> <i class="glyphicon glyphicon-ok-sign"></i> Save Changes</button>
                        </div> <!-- /modal-footer -->                  
                        </form> <!-- /.form -->                     
                    </div>    
                    <!-- /product info -->
                  </div>

                </div>
            
          </div> <!-- /modal-body -->
    </div> <!-- /modal-content -->
  </div> <!-- /modal-dialog -->
</div>
<!-- /Edit Product Modal -->

<!-- Remove Product Modal -->
<div class="modal fade" tabindex="-1" role="dialog" id="removeProductModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="glyphicon glyphicon-trash"></i> Remove Product</h4>
      </div>
      <div class="modal-body">
        <div class="removeProductMessages"></div>
        <p>Do you really want to remove this product?</p>
      </div>
      <div class="modal-footer removeProductFooter">
        <button type="button" class="btn btn-default" data-dismiss="modal"> <i class="glyphicon glyphicon-remove-sign"></i> Close</button>
        <button type="button" class="btn btn-danger" id="removeProductBtn" data-loading-text="Loading..."> <i class="glyphicon glyphicon-ok-sign"></i> Save changes</button>
      </div>
    </div>
  </div>
</div>
<!-- /Remove Product Modal -->

<script src="custom/js/product.js"></script>

<?php require_once 'includes/footer.php'; ?>