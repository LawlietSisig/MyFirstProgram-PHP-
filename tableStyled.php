<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 20px;
            margin: 0;
        }

        h3 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9ff;
        }

        .low-stock {
            background: #fef2f2 !important;
        }

        .low-stock:hover {
            background: #fde8e8 !important;
        }
    </style>
</head>
<body>
    <h3>Dynamic Table</h3>
    
    <table>
        <tr>
            <th>No.</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Product A</td>
            <td>$10.50</td>
            <td>12</td>
        </tr>
        <tr class="low-stock">
            <td>2</td>
            <td>Product B</td>
            <td>$5.60</td>
            <td>7</td>
        </tr>
        <tr class="low-stock">
            <td>3</td>
            <td>Product C</td>
            <td>$7.00</td>
            <td>5</td>
        </tr>
        <tr>
            <td>4</td>
            <td>Product D</td>
            <td>$38.25</td>
            <td>78</td>
        </tr>
        <tr>
            <td>5</td>
            <td>Product E</td>
            <td>$20.00</td>
            <td>26</td>
        </tr>
        <tr>
            <td>6</td>
            <td>Product F</td>
            <td>$8.25</td>
            <td>15</td>
        </tr>
    </table>
</body>
</html>