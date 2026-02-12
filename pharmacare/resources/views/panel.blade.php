<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboards</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0a2f63;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }

        .back-btn {
            position: absolute;
            top: 30px;
            left: 30px;
            padding: 10px 18px;
            border-radius: 30px;
            background: rgba(255,255,255,0.15);
            color: #fff;
            font-size: 14px;
            text-decoration: none;
            backdrop-filter: blur(6px);
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.25);
            transform: translateX(-3px);
        }

        .main-box {
            width: 85%;
            height: 80%;
            background: linear-gradient(180deg, #0b3b78, #06244a);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .panel {
            background-color: rgba(255,255,255,0.08);
            border-radius: 16px;
            color: #fff;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s;
            text-decoration: none;
        }

        .panel:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.45);
            background-color: rgba(255,255,255,0.12);
        }

        .panel h2 {
            margin-bottom: 12px;
            font-size: 26px;
        }

        .panel p {
            font-size: 15px;
            opacity: 0.85;
            max-width: 240px;
            line-height: 1.5;
        }

        .admin { border-top: 4px solid #ff4d4d; }
        .manager { border-top: 4px solid #4da6ff; }
        .pharmacist { border-top: 4px solid #4dff88; }
        .cashier { border-top: 4px solid #ffd24d; }

        @media (max-width: 1024px) {
            .main-box {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .main-box {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- ✅ FIXED BACK BUTTON -->
<a href="{{ route('started') }}" class="back-btn">
    ← Back
</a>

<div class="main-box">
    <a href="{{ route('admin.login') }}" class="panel admin">
        <h2>Admin</h2>
        <p>View Sales and profits, see Manger, Cashier & Pharmacist. </p>
    </a>

    <a href="{{ route('manager.login') }}" class="panel manager">
        <h2>Manager</h2>
        <p>Add, Update, Delete & View Categories..
Add, Update, Delete & View Supliers..
View Batches..</p>
    </a>

    <a href="{{ route('pharmacist.login') }}" class="panel pharmacist">
        <h2>Pharmacist</h2>
        <p>Handles Free check-up (view medicine batches & categories)</p>
    </a>

    <a href="{{ route('cashier.login') }}" class="panel cashier">
        <h2>Cashier</h2>
        <p>Add & View Customers, View & Add Medicine_batches, View & Add Categories </p>
    </a>
</div>

</body>
</html>
