<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike List</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 15px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .add-btn:hover {
            background-color: #0056b3;
        }

        .bike-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .bike-item:last-child {
            border-bottom: none;
        }

        .bike-name {
            font-weight: bold;
            color: #444;
        }

        .bike-price {
            color: green;
        }

        .edit-btn {
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }

        .edit-btn:hover {
            background-color: #1e7e34;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Bike List</h2>

    <a href="/admin/bikes/create" class="add-btn">➕ Add Bike</a>

    @foreach($bikes as $bike)
        <div class="bike-item">
            <div>
                <span class="bike-name">{{ $bike->name }}</span>
                -
                <span class="bike-price">₹{{ $bike->price }}</span>
            </div>
            <a href="/admin/bikes/{{ $bike->id }}/edit" class="edit-btn">Edit</a>
        </div>
    @endforeach
</div>

</body>
</html>
