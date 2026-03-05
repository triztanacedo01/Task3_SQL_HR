<?php 
include "db.php";
$query = "SELECT Employee_ID, Name, Job_Title, Employment_Date, Manager_Name, Department_Name, Location FROM hr_employee_view";
$result = mysqli_query($conn, $query);
$totalEmployees = $result ? mysqli_num_rows($result) : 0;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Employee View</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 0;
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            color: #2c3e50;
            line-height: 1.6;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
            padding: 16px 32px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.5px;
        }

        .logo::before {
            content: '🗂️';
            margin-right: 8px;
            font-size: 1.2rem;
        }

        .main-content {
            flex: 1;
            padding: 48px 32px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 40px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1565c0;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 24px;
            border: 1px solid #90caf9;
        }

        .status-badge::before {
            content: '●';
            color: #4caf50;
            font-size: 0.75rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        h1 {
            color: #1a1a2e;
            margin-bottom: 28px;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .page-head{
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .page-head h1{
            margin-bottom: 0;
        }

        .table-wrapper {
            overflow-x: auto;
            margin: 0 -40px;
            padding: 0 40px;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            min-width: 980px;
        }

        thead {
            background-color: #1a1a2e;
            color: #ffffff;
        }

        th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85em;
        }

        th:first-child {
            border-top-left-radius: 12px;
        }

        th:last-child {
            border-top-right-radius: 12px;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #e8e8e8;
            transition: all 0.3s ease;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }

        tbody tr:nth-child(odd) {
            background-color: white;
        }

        tbody tr:hover {
            background-color: #f0f4ff;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }

        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        caption {
            caption-side: bottom;
            padding: 12px;
            font-size: 14px;
            color: #6c757d;
        }

        footer {
            background-color: #ffffff;
            border-top: 1px solid #e9ecef;
            padding: 24px 16px;
            margin-top: 48px;
            text-align: center;
            color: #6c757d;
            font-size: 0.875rem;
        }

        footer p {
            margin: 4px 0;
        }

        footer p:first-child {
            font-weight: 600;
            color: #495057;
        }

        @media (max-width: 1024px) {
            .main-content {
                padding: 32px 24px;
            }

            .container {
                padding: 32px 24px;
            }

            .table-wrapper {
                margin: 0 -24px;
                padding: 0 24px;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 12px 20px;
            }

            .logo {
                font-size: 1.25rem;
            }

            .main-content {
                padding: 24px 16px;
            }

            .container {
                padding: 24px 16px;
                border-radius: 8px;
            }

            h1 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }

            .status-badge {
                font-size: 0.8125rem;
                padding: 6px 16px;
                margin-bottom: 18px;
            }

            .page-head{
                margin-bottom: 20px;
            }

            .table-wrapper {
                margin: 0 -16px;
                padding: 0 16px;
            }

            th {
                padding: 14px 16px;
                font-size: 0.75rem;
            }

            td {
                padding: 16px;
            }

            table {
                min-width: 920px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <div class="logo">IT223 TASK 3</div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="page-head">
                <h1>HR Employee View</h1>
                <div class="status-badge"><?php echo $totalEmployees; ?> employees loaded</div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Job</th>
                            <th>Employment Date</th>
                            <th>Manager </th>
                            <th>Department</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>".$row['Employee_ID']."</td>";
                                echo "<td>".$row['Name']."</td>";
                                echo "<td>".$row['Job_Title']."</td>";
                                echo "<td>".$row['Employment_Date']."</td>";
                                echo "<td>".$row['Manager_Name']."</td>";
                                echo "<td>".$row['Department_Name']."</td>";
                                echo "<td>".$row['Location']."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>No records found</td></tr>";
                        }
                        $conn->close();
                        ?>

                    </tbody>
                    <caption>Employees from HR Database</caption>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <p>Task 3 for IT223 Advanced Database Systems</p>
        <p>HR database using a SQL VIEW</p>
    </footer>
</body>
</html>
