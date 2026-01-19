<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f4f6f9;
    }

    /* HEADER */
    .header {
        height: 60px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        border-bottom: 1px solid #ddd;
    }

    .stock {
        display: flex;
    }

    .logo {
        font-weight: bold;
        color: #009688;
    }

    .header-icons i {
        margin-left: 15px;
        cursor: pointer;
    }

    /* SIDEBAR */
    .sidebar {
        width: 220px;
        background: #fff;
        min-height: calc(100vh - 100px);
        border-right: 1px solid #ddd;
    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar li {
        padding: 15px 20px;
        cursor: pointer;
        color: #555;
    }

    .sidebar li i {
        margin-right: 10px;
    }

    .sidebar li:hover,
    .sidebar .active {
        background: #009688;
        color: #fff;
    }

    /* CONTENT */
    .content {
        flex: 1;
        padding: 20px;
    }

    /* FILTER */
    .filter-bar {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .filter-bar select,
    .filter-bar button {
        padding: 8px 12px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    .filter-bar button {
        background: #009688;
        color: #fff;
        border: none;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .card i {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .card h2 {
        font-size: 28px;
    }

    .card p {
        color: #777;
    }

    /* CARD COLORS */
    .blue i {
        color: #2196f3;
    }

    .green i {
        color: #4caf50;
    }

    .orange i {
        color: #ff9800;
    }

    .purple i {
        color: #9c27b0;
    }

    /* CHARTS */
    .charts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .chart-box {
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .chart-placeholder {
        height: 200px;
        background: #eef2f5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        margin-top: 10px;
    }

    .imagesbox img {
        width: 100%;
    }

    .product-details table {
        width: 100%;
        border: 1px solid black;
        border-collapse: collapse;
        text-align: center;
    }

    .product-details th,
    td {
        border: 1px solid black;
        text-align: center;
        padding: 10px;
    }

    .dashboard {
        text-align: center;
        margin: 193px 333px;
        font-size: 56px;
        font-weight: 600;
    }

    .logout {
        padding: 15px;
    }

    .logout a {
        display: block;
        text-align: center;
        padding: 10px;
        background: #f44336;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
    }

    .logout a:hover {
        background: #c62828;
    }

    /* ===== USER LIST TABLE STYLE (Like Product Table) ===== */
    .user {
        display: flex;
    }

    .container {
        width: 100%;
    }


    .user .container {
        background: #f8f9fb;
        padding: 25px;
        border-radius: 10px;
    }

    /* Table */
    .user table {
        width: 100%;
        background: #fff;
        border-collapse: collapse;
    }

    /* Header */
    .user table thead {
        background: #ffffff;
    }

    .user table thead th {
        font-weight: 600;
        text-align: center;
        padding: 14px;
        border: 1px solid #000;
    }

    /* Body cells */
    .user table tbody td {
        padding: 18px 12px;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #000;
        font-size: 15px;
    }

    /* Remove bootstrap dark header effect */
    .user .table-dark th {
        background: #fff !important;
        color: #000 !important;
    }

    /* Buttons */
    .user .btn {
        padding: 6px 14px;
        font-size: 14px;
        border-radius: 6px;
    }

    /* Edit button */
    .user .btn-primary {
        background: #0d6efd;
        border: none;
    }

    /* Delete button */
    .user .btn-danger {
        background: #dc3545;
        border: none;
    }

    /* Spacing between buttons */
    .user .btn+.btn {
        margin-left: 6px;
    }

    /* Table heading */
    .user h3 {
        font-weight: 600;
        margin-bottom: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .user table {
            font-size: 13px;
        }
    }

    .user {
        min-height: 100vh;
        background: #f5f7fa;
    }

    .user .container {
        margin-left: 0;
        /* sidebar width */
        padding: 25px;
    }

    .order-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        color: #fff;
    }

    .status-pending {
        background: #ffc107;
    }

    .status-completed {
        background: #28a745;
    }

    .status-cancelled {
        background: #dc3545;
    }
</style>