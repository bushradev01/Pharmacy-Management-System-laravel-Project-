<!DOCTYPE html>
<html>
<head>
<title>Cashier Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;background:#f4f6f9;font-family:Segoe UI}
.sidebar{width:260px;height:100vh;position:fixed;background:#101d45;color:white;padding:20px}
.sidebar button{width:100%;margin-bottom:10px}
.content{margin-left:260px;padding:30px}
.section{display:none}
.section.active{display:block}
input[readonly]{background:#e9ecef}
</style>
</head>
<body>

<div class="sidebar">
<h3>Cashier Panel</h3>

<button onclick="show('addCustomer')">➕ Add Customer</button>
<button onclick="show('viewCustomers')">📋 View Customers</button>
<button onclick="show('viewBatches')">💊 Medicine Batches</button>
<button onclick="show('viewCategories')">📂 View Categories</button>
<button onclick="show('addCategory')">➕ Add Category</button>
<button onclick="show('addBatch')">➕ Add Medicine Batch</button>

<form method="POST" action="{{ route('cashier.logout') }}">
@csrf
<button class="btn btn-danger mt-5 w-100">Logout</button>
</form>
</div>

<div class="content">

<!-- FLASH MESSAGES -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
{{ session('success') }}
<button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
{{ session('error') }}
<button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- ================= ADD CUSTOMER ================= -->
<div id="addCustomer" class="section active">
<h3>Add Customer & Generate Bill</h3>
<form method="POST" action="{{ route('cashier.store') }}">
@csrf

<input class="form-control mb-2" name="Customer_name" placeholder="Customer Name" required>
<input class="form-control mb-2" name="Phone_number" placeholder="Phone Number" required>
<input class="form-control mb-2" name="CNIC" placeholder="CNIC" required>

<select class="form-control mb-2" name="Payment_method" required>
<option value="">-- Payment Method --</option>
<option value="Cash">Cash</option>
<option value="Card">Card</option>
</select>

<input class="form-control mb-2" name="Medicine_bought" placeholder="Medicine Name" required>

<input class="form-control mb-2" id="qty" name="Quantity_bought" type="number" min="1" placeholder="Quantity" required>
<input class="form-control mb-2" id="price" name="Unit_price" type="number" step="0.01" placeholder="Unit Price" required>

<input class="form-control mb-2" id="net" name="Net_amount" readonly placeholder="Net Amount">
<input class="form-control mb-2" id="gstp" name="GST_percentage" value="17" required>
<input class="form-control mb-2" id="gsta" name="GST_amount" readonly placeholder="GST Amount">
<input class="form-control mb-2" id="total" name="Total_amount_paid" readonly placeholder="Total Amount">

<button class="btn btn-success w-100">Save & Generate Bill</button>
</form>
</div>

<!-- ================= VIEW CUSTOMERS ================= -->
<div id="viewCustomers" class="section">
<h3>Customer Purchase History</h3>
<table class="table table-bordered bg-white">
<thead class="table-dark">
<tr>
<th>Name</th><th>Phone</th><th>CNIC</th><th>Payment</th>
<th>Medicine</th><th>Qty</th><th>Unit</th>
<th>Net</th><th>GST%</th><th>GST</th><th>Total</th><th>Date</th>
</tr>
</thead>
<tbody>
@foreach($customers as $c)
<tr>
<td>{{ $c->Customer_name }}</td>
<td>{{ $c->Phone_number }}</td>
<td>{{ $c->CNIC }}</td>
<td>{{ $c->Payment_method }}</td>
<td>{{ $c->Medicine_bought }}</td>
<td>{{ $c->Quantity_bought }}</td>
<td>{{ $c->Unit_price }}</td>
<td>{{ $c->Net_amount }}</td>
<td>{{ $c->GST_percentage }}</td>
<td>{{ $c->GST_amount }}</td>
<td>{{ $c->Total_amount_paid }}</td>
<td>{{ $c->Purchase_date }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<!-- ================= VIEW BATCHES ================= -->
<div id="viewBatches" class="section">
<h3>Medicine Batches</h3>
<table class="table table-bordered bg-white">
<thead class="table-dark">
<tr>
<th>Medicine</th><th>Category</th><th>Batch</th><th>Expiry</th>
<th>Purchase</th><th>Selling</th><th>GST%</th><th>Qty</th><th>Status</th>
</tr>
</thead>
<tbody>
@foreach($batches as $b)
<tr>
<td>{{ $b->Medicine_name }}</td>
<td>{{ $b->Category }}</td>
<td>{{ $b->Batch_number }}</td>
<td>{{ $b->Expiry_date }}</td>
<td>{{ $b->Purchase_price }}</td>
<td>{{ $b->Selling_price }}</td>
<td>{{ $b->Gst_percentage }}</td>
<td>{{ $b->Quantity_received }}</td>
<td>{{ $b->Status }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<!-- ================= ADD MEDICINE BATCH ================= -->
<div id="addBatch" class="section">
<h3>Add Medicine Batch</h3>

<form method="POST" action="{{ route('cashier.store.medicinebatch') }}">
@csrf

<input class="form-control mb-2" name="Medicine_name" placeholder="Medicine Name" required>

<select class="form-control mb-2" name="Category" required>
<option value="">-- Select Category --</option>
@foreach($categories as $c)
<option value="{{ $c->Name }}">{{ $c->Name }}</option>
@endforeach
</select>

<input class="form-control mb-2" name="Batch_number" placeholder="Batch Number" required>
<input class="form-control mb-2" name="Expiry_date" type="date" required>

<input class="form-control mb-2" id="purchase_price" name="Purchase_price" type="number" step="0.01" placeholder="Purchase Price" required>

<input class="form-control mb-2" id="selling_price" name="Selling_price" readonly placeholder="Selling Price (Auto +17%)">

<input class="form-control mb-2" id="gst_batch" name="Gst_percentage" value="17" readonly>

<input class="form-control mb-2" name="Quantity_received" type="number" min="1" placeholder="Quantity Received" required>

<select class="form-control mb-2" name="Status" required>
<option value="Available">Available</option>
<option value="Not Available">Not Available</option>
</select>

<button class="btn btn-success w-100">Add Medicine Batch</button>
</form>
</div>

<!-- ================= VIEW CATEGORIES ================= -->
<div id="viewCategories" class="section">
<h3>Categories</h3>
<table class="table table-bordered bg-white">
<thead class="table-dark">
<tr><th>Category</th><th>Name</th><th>Status</th><th>Description</th></tr>
</thead>
<tbody>
@foreach($categories as $c)
<tr>
<td>{{ $c->Category }}</td>
<td>{{ $c->Name }}</td>
<td>{{ $c->Status }}</td>
<td>{{ $c->Description }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<!-- ================= ADD CATEGORY ================= -->
<div id="addCategory" class="section">
<h3>Add Category</h3>
<form method="POST" action="{{ route('manager.category.store') }}">
@csrf
<input class="form-control mb-2" name="Category" placeholder="Category" required>
<input class="form-control mb-2" name="Name" placeholder="Name" required>
<select class="form-control mb-2" name="Status" required>
<option value="Available">Available</option>
<option value="Not Available">Not Available</option>
</select>
<textarea class="form-control mb-2" name="Description" placeholder="Description"></textarea>
<button class="btn btn-primary w-100">Add Category</button>
</form>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// SECTION SWITCH
function show(id){
document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
document.getElementById(id).classList.add('active');
}

// CUSTOMER BILL CALCULATION
function calculateBill(){
let q = parseFloat(qty.value)||0;
let p = parseFloat(price.value)||0;
let g = parseFloat(gstp.value)||0;

let net = q*p;
let gst = net*g/100;
let total = net+gst;

net_amount = document.getElementById('net').value = net.toFixed(2);
gsta.value = gst.toFixed(2);
total_amount = document.getElementById('total').value = total.toFixed(2);
}

['qty','price','gstp'].forEach(id=>{
document.getElementById(id).addEventListener('input',calculateBill);
});

// MEDICINE BATCH SELLING PRICE (AUTO +17%)
function calculateSelling(){
let purchase = parseFloat(document.getElementById('purchase_price').value)||0;
let gst = 17;
let selling = purchase + (purchase*gst/100);
document.getElementById('selling_price').value = selling.toFixed(2);
}

document.getElementById('purchase_price').addEventListener('input', calculateSelling);
</script>

</body>
</html>
