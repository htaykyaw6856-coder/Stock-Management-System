<?php require_once 'includes/header1.php'; ?>

<div class="row">
	<div class="col-md-12">
		<div class="panel panel-default">
			<div class="panel-heading">
				<i class="glyphicon glyphicon-check"></i>	Order Report
			</div>
			<!-- /panel-heading -->
			<div class="panel-body">
				
				<form class="form-horizontal" action="php_action/getOrderReport.php" method="post" id="getOrderReportForm">
				  <div class="form-group">
				    <label for="startDate" class="col-sm-2 control-label">Start Date</label>
				    <div class="col-sm-10">
				      <input type="text" class="form-control" id="startDate" name="startDate" placeholder="Start Date" />
				    </div>
				  </div>
				  <div class="form-group">
				    <label for="endDate" class="col-sm-2 control-label">End Date</label>
				    <div class="col-sm-10">
				      <input type="text" class="form-control" id="endDate" name="endDate" placeholder="End Date" />
				    </div>
				  </div>
				  <div class="form-group">
				    <div class="col-sm-offset-2 col-sm-10">
				      <button type="submit" class="btn btn-success" id="generateReportBtn"> <i class="glyphicon glyphicon-ok-sign"></i> Generate Report</button>
				    </div>
				  </div>
				</form>

			</div>
			<!-- /panel-body -->
		</div>
	</div>
	<!-- /col-dm-12 -->
</div>
<!-- /row -->

<script src="custom/js/report.js"></script>

<?php require_once 'includes/footer.php'; ?>

<style>
	/* ==========================================
   ORDER REPORT FORM STYLING
   ========================================== */

/* Overall Page Layout Container */
body {
    background-color: #f4f6f9;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #333333;
}

.row {
    margin-top: 30px;
}

/* Card Outer Container (Replacing Bootstrap Panel) */
.panel.panel-default {
    background: #ffffff;
    border: none;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

/* Panel Header */
.panel-default > .panel-heading {
    background-color: #ffffff;
    border-bottom: 1px solid #edf2f7;
    padding: 20px 30px;
    font-size: 20px;
    font-weight: 600;
    color: #1a202c;
    display: flex;
    align-items: center;
}

/* Header Icon */
.panel-heading i.glyphicon-check {
    color: #2563eb;
    margin-right: 10px;
    font-size: 1.2rem;
}

/* Form Body Space */
.panel-body {
    padding: 30px;
}

/* Form Groups Layout */
.form-horizontal .form-group {
    margin-left: 0;
    margin-right: 0;
    margin-bottom: 22px;
}

/* Labels */
.form-horizontal .control-label {
    text-align: left;
    font-weight: 500;
    color: #4a5568;
    font-size: 15px;
    padding-top: 10px;
}

/* Input Text Fields */
.form-control {
    height: 44px;
    border-radius: 8px;
    border: 1px solid #cbd5e0;
    background-color: #f8fafc;
    padding: 10px 16px;
    font-size: 13px;
    color: #0d1626;
    box-shadow: none;
    transition: all 0.2s ease-in-out;
}

/* Input Focus State */
.form-control:focus {
    background-color: #ffffff;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    outline: none;
}

/* Input Placeholder */
.form-control::placeholder {
    color: #a0aec0;
}

/* Generate Report Button */
.btn-success {
    background-color: #2563eb !important; /* Modern Royal Blue Color */
    border-color: #2563eb !important;
    color: #ffffff;
    font-weight: 600;
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    transition: all 0.2s ease;
}

.btn-success:hover, 
.btn-success:focus {
    background-color: #1d4ed8 !important;
    border-color: #1d4ed8 !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.35);
}

.btn-success:active {
    transform: translateY(0);
}

.btn-success i.glyphicon-ok-sign {
    margin-right: 6px;
}
</style>