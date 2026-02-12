<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f4f6fb; font-family: "Segoe UI", sans-serif; }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #1d3353 0%, #6610f2 100%);
            color: #fff;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 5px 0 15px rgba(0,0,0,0.05);
        }

        .sidebar h4 {
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 30px;
            text-align: center;
        }

        .sidebar .nav-link {
            color: #fff;
            background: rgba(255,255,255,0.1);
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link i { font-size: 1.2rem; margin-right: 12px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.25); transform: translateX(5px); }
        .sidebar .nav-link.active { background: #fff; color: #0d6efd; font-weight: 600; }

        .sidebar form button { background: #dc3545; border: none; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
        .sidebar form button:hover { background: #c82333; transform: translateY(-2px); }

        .content { margin-left: 280px; padding: 35px; }
        .card-box { background: #fff; padding: 25px; border-radius: 14px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); margin-bottom: 30px; transition: transform 0.2s ease; }
        .card-box:hover { transform: translateY(-4px); }
        .card-box h4 { font-weight: 600; margin-bottom: 20px; }

        @media (max-width: 768px) { .sidebar { width: 200px; padding: 20px 10px; } .content { margin-left: 220px; } }
    </style>
</head>
<body>

@if(!session('manager_logged_in'))
<script>window.location = "{{ route('manager.login') }}";</script>
@endif

<div class="sidebar">
    <div>
        <h4>Manager Panel</h4>
        <a href="{{ route('manager.manage','categories') }}" class="nav-link {{ $page == 'categories' ? 'active' : '' }}"><i class="bi bi-tags"></i> Categories</a>
        <a href="{{ route('manager.manage','suppliers') }}" class="nav-link {{ $page == 'suppliers' ? 'active' : '' }}"><i class="bi bi-truck"></i> Suppliers</a>
        <a href="{{ route('manager.manage','batches') }}" class="nav-link {{ $page == 'batches' ? 'active' : '' }}"><i class="bi bi-box-seam"></i> View Batches</a>
    </div>
    <form method="POST" action="{{ route('manager.logout') }}">
        @csrf
        <button class="btn w-100">Logout</button>
    </form>
</div>

<div class="content">

    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-warning">{{ session('error') }}</div> @endif

    @php $page = $page ?? 'dashboard'; @endphp

    {{-- ================= CATEGORIES ================= --}}
    @if($page == 'categories')
    <div class="card-box">
        <h4><i class="bi bi-plus-circle me-2"></i>Add / Update Category</h4>
        <form method="POST" action="{{ route('manager.category.store') }}">
            @csrf
            <input name="Category" class="form-control mb-2" placeholder="Category" required value="{{ old('Category') }}">
            <input name="Name" class="form-control mb-2" placeholder="Name" required value="{{ old('Name') }}">
            <select name="Status" class="form-control mb-2" required>
                <option value="">Select Status</option>
                <option>Available</option>
                <option>Not Available</option>
            </select>
            <textarea name="Description" class="form-control mb-2" placeholder="Description" required>{{ old('Description') }}</textarea>
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Save / Update</button>
        </form>
    </div>

    <div class="card-box">
        <h4><i class="bi bi-list-ul me-2"></i>Category List</h4>
        <table class="table table-bordered align-middle">
            <tr class="table-light"><th>Category</th><th>Name</th><th>Status</th><th width="100">Action</th></tr>
            @foreach($categories as $c)
                <tr>
                    <td>{{ $c->Category }}</td>
                    <td>{{ $c->Name }}</td>
                    <td>{{ $c->Status }}</td>
                    <td>
                        <form method="POST" action="{{ route('manager.category.delete',$c->Name) }}">@csrf
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    @endif

    {{-- ================= SUPPLIERS ================= --}}
    @if($page == 'suppliers')
    <div class="card-box">
        <h4><i class="bi bi-plus-circle me-2"></i>Add / Update Supplier</h4>
        <form method="POST" action="{{ route('manager.supplier.store') }}">
            @csrf
            <input class="form-control mb-2" name="Supplier_company_name" placeholder="Company Name" required value="{{ old('Supplier_company_name') }}">
            <input class="form-control mb-2" name="Suplier_name" placeholder="Supplier Name" required value="{{ old('Suplier_name') }}">
            <input class="form-control mb-2" name="Supplier_company_NTN" placeholder="NTN (12345678-9)" required minlength="9" maxlength="9">
            <input class="form-control mb-2" name="Phone_number" placeholder="Phone (0300-1234567)" required minlength="12" maxlength="12">
            <input class="form-control mb-2" name="Drug_license_number" placeholder="License Number (12345678-901)" required minlength="12" maxlength="12" pattern="[0-9]{8}-[0-9]{3}" title="License must be in format 12345678-901" value="{{ old('Drug_license_number') }}">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Save / Update</button>
        </form>
    </div>

    <div class="card-box">
        <h4><i class="bi bi-list-ul me-2"></i>Supplier List</h4>
        <table class="table table-bordered align-middle">
            <tr class="table-light"><th>Company</th><th>Supplier</th><th>Phone</th><th>License</th><th width="100">Action</th></tr>
            @foreach($suppliers as $s)
                <tr>
                    <td>{{ $s->Supplier_company_name }}</td>
                    <td>{{ $s->Suplier_name }}</td>
                    <td>{{ $s->Phone_number }}</td>
                    <td>{{ $s->Drug_license_number }}</td>
                    <td>
                        <form method="POST" action="{{ route('manager.supplier.delete',$s->Suplier_name) }}">@csrf
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    @endif

    {{-- ================= BATCHES ================= --}}
    @if($page == 'batches')
    <div class="card-box">
        <h4><i class="bi bi-box-seam me-2"></i>Medicine Batches</h4>
        <table class="table table-bordered align-middle">
            <tr class="table-light"><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Quantity</th></tr>
            @foreach($batches as $b)
                <tr>
                    <td>{{ $b->Medicine_name }}</td>
                    <td>{{ $b->Batch_number }}</td>
                    <td>{{ $b->Expiry_date }}</td>
                    <td>{{ $b->Quantity_received }}</td>
                </tr>
            @endforeach
        </table>
    </div>
    @endif

</div>
</body>
</html>
