<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pharmacist Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6fb; font-family: "Segoe UI", sans-serif; }
        .sidebar { width:260px; height:100vh; position:fixed; background:linear-gradient(180deg, #1d3353 0%, #6610f2 100%); color:#fff; padding:25px 15px; display:flex; flex-direction:column; justify-content:space-between; box-shadow:5px 0 15px rgba(0,0,0,0.05); }
        .sidebar h4 { font-weight:700; font-size:1.4rem; margin-bottom:30px; text-align:center; }
        .sidebar .nav-link { color:#fff; background: rgba(255,255,255,0.1); padding:12px 15px; margin-bottom:10px; border-radius:12px; display:flex; align-items:center; font-weight:500; transition:all 0.3s ease; }
        .sidebar .nav-link i { font-size:1.2rem; margin-right:12px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.25); transform:translateX(5px); }
        .sidebar form button { background:#dc3545; border:none; border-radius:12px; font-weight:600; transition:all 0.3s ease; }
        .sidebar form button:hover { background:#c82333; transform:translateY(-2px); }
        .content { margin-left:280px; padding:35px; }
        .card-box { background:#fff; padding:25px; border-radius:14px; box-shadow:0 8px 20px rgba(0,0,0,0.05); margin-bottom:30px; transition:transform 0.2s ease; }
        .card-box:hover { transform:translateY(-4px); }
        .card-box h4 { font-weight:600; margin-bottom:20px; }
    </style>
</head>
<body>

@if(!session()->has('user_name'))
<script>window.location = "{{ route('pharmacist.login') }}";</script>
@endif

<div class="sidebar">
    <div>
        <h4>Pharmacist Panel</h4>
        <a href="{{ route('pharmacist.dashboard') }}?tab=medicine" class="nav-link {{ request('tab') == 'medicine' ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Medicine Batches</a>
        <a href="{{ route('pharmacist.dashboard') }}?tab=categories" class="nav-link {{ request('tab') == 'categories' ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a>
    </div>
    <form method="POST" action="{{ route('pharmacist.logout') }}">
        @csrf
        <button class="btn w-100">Logout</button>
    </form>
</div>

<div class="content">

    @php $tab = request('tab') ?? 'medicine'; @endphp

    {{-- ================= MEDICINE BATCHES ================= --}}
    @if($tab == 'medicine')
    <div class="card-box">
        <h4><i class="bi bi-box-seam me-2"></i>Medicine Batches</h4>
        <table class="table table-bordered align-middle">
            <tr class="table-light">
                <th>ID</th>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Batch Number</th>
                <th>Expiry Date</th>
                <th>Purchase Price</th>
                <th>Selling Price</th>
                <th>GST %</th>
                <th>Quantity</th>
                <th>Status</th>
            </tr>
            @foreach($medicineBatches as $b)
            <tr>
                <td>{{ $b->id }}</td>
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
        </table>
    </div>
    @endif

    {{-- ================= CATEGORIES ================= --}}
    @if($tab == 'categories')
    <div class="card-box">
        <h4><i class="bi bi-tags me-2"></i>Categories</h4>
        <table class="table table-bordered align-middle">
            <tr class="table-light">
                <th>ID</th>
                <th>Category</th>
                <th>Name</th>
                <th>Status</th>
                <th>Description</th>
            </tr>
            @foreach($categories as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->Category }}</td>
                <td>{{ $c->Name }}</td>
                <td>{{ $c->Status }}</td>
                <td>{{ $c->Description }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

</div>
</body>
</html>
