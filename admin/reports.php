<?php include 'includes/admin_header.php'; ?>
<h2>Reports & Exports</h2>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                <h5>Student List PDF</h5>
                <a href="export_pdf.php" class="btn btn-danger" target="_blank">Download PDF</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                <h5>Student List Excel</h5>
                <a href="export_excel.php" class="btn btn-success">Download Excel</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow">
            <div class="card-body">
                <i class="fas fa-print fa-3x text-primary mb-3"></i>
                <h5>Printable Registration Card</h5>
                <a href="print_card.php" class="btn btn-primary">Generate Card</a>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/admin_footer.php'; ?>