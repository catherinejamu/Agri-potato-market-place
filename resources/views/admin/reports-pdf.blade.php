<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            background: #f4f6f9;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        /* Header */
        .header {
            background: #212529;
            color: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #adb5bd;
        }

        /* Cards */
        .cards {
            width: 100%;
            margin-bottom: 20px;
        }

        .card {
            width: 23%;
            display: inline-block;
            background: #fff;
            border-radius: 8px;
            padding: 10px;
            margin-right: 1%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            vertical-align: top;
        }

        .card h3 {
            margin: 0;
            font-size: 14px;
            color: #6c757d;
        }

        .card p {
            margin: 5px 0 0;
            font-size: 16px;
            font-weight: bold;
            color: #198754;
        }

        /* Section Title */
        h2 {
            font-size: 14px;
            margin-top: 25px;
            margin-bottom: 10px;
            border-left: 4px solid #198754;
            padding-left: 8px;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #212529;
            color: #fff;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #dee2e6;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6c757d;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h1>{{ strtoupper(($reportType ?? 'sales') === 'users' ? 'Users Report' : (($reportType ?? 'sales') === 'products' ? 'Products Report' : 'Sales Report')) }}</h1>
        <p>Generated on {{ date('F d, Y H:i') }}</p>
    </div>

    @if(($reportType ?? 'sales') === 'users')
        <div class="cards">
            <div class="card">
                <h3>Total Users</h3>
                <p>{{ $usersReport['totalUsers'] }}</p>
            </div>
            <div class="card">
                <h3>Farmers</h3>
                <p>{{ $usersReport['totalFarmers'] }}</p>
            </div>
            <div class="card">
                <h3>Customers</h3>
                <p>{{ $usersReport['totalCustomers'] }}</p>
            </div>
            <div class="card">
                <h3>New This Month</h3>
                <p>{{ $usersReport['newThisMonth'] }}</p>
            </div>
        </div>

        <h2>Recent Users</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            @foreach($usersReport['recentUsers'] as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
            </tr>
            @endforeach
        </table>
    @elseif(($reportType ?? 'sales') === 'products')
        <div class="cards">
            <div class="card">
                <h3>Total Products</h3>
                <p>{{ $productsReport['totalProducts'] }}</p>
            </div>
            <div class="card">
                <h3>Available</h3>
                <p>{{ $productsReport['availableProducts'] }}</p>
            </div>
            <div class="card">
                <h3>Out of Stock</h3>
                <p>{{ $productsReport['outOfStockProducts'] }}</p>
            </div>
        </div>

        <h2>Inventory Overview</h2>
        <table>
            <tr>
                <th>Product</th>
                <th>Stock</th>
                <th>Price</th>
            </tr>
            @foreach($productsReport['inventoryProducts'] as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>K{{ number_format($product->price_per_kg, 2) }}</td>
            </tr>
            @endforeach
        </table>
    @else
        <div class="cards">
            <div class="card">
                <h3>Total Revenue</h3>
                <p>K{{ number_format($totalRevenue, 2) }}</p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p>{{ $totalOrders }}</p>
            </div>

            <div class="card">
                <h3>New Users</h3>
                <p>{{ $newUsersTotal }}</p>
            </div>

            <div class="card">
                <h3>Avg Order Value</h3>
                <p>K{{ number_format($averageOrderValue, 2) }}</p>
            </div>
        </div>

        <h2>Order Status Breakdown</h2>
        <table>
            <tr>
                <th>Status</th>
                <th>Count</th>
            </tr>
            @foreach($ordersByStatus as $status => $count)
            <tr>
                <td>{{ ucfirst($status) }}</td>
                <td>{{ $count }}</td>
            </tr>
            @endforeach
        </table>

        <h2>Top Products</h2>
        <table>
            <tr>
                <th>Product</th>
                <th>Qty Sold</th>
            </tr>
            @foreach($topProducts as $item)
            <tr>
                <td>{{ $item->product->name ?? 'N/A' }}</td>
                <td>{{ $item->total_qty }}</td>
            </tr>
            @endforeach
        </table>

        <h2>Top Farmers</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Total Sales</th>
            </tr>
            @foreach($topFarmers as $farmer)
            <tr>
                <td>{{ $farmer->name }}</td>
                <td>K{{ number_format($farmer->total_sales, 2) }}</td>
            </tr>
            @endforeach
        </table>
    @endif

    <!-- Footer -->
    <div class="footer">
        © {{ date('Y') }} Agri-Potato Marketplace | Confidential Admin Report
    </div>

</div>
</body>
</html>