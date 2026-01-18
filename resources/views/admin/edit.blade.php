<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Bike</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: #ffffff;
            padding: 25px 30px;
            width: 350px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #007bff;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Add Bike</h2>

        <form method="POST" action="/admin/bikes">
            @csrf

            <div class="form-group">
                <input type="text" name="name" value="{{ old('name', $bike->name) }}" placeholder="Bike Name" required>
            </div>

            <div class="form-group">
                <input type="number" name="price" value="{{old('price', $bike->price)}}" placeholder="Price (₹)" required>
            </div>

            <div class="form-group">
                <input type="number" step="0.01" name="interest_rate" value="{{old('interest_rate',$bike->interest_rate)}}" placeholder="Interest Rate (%)" required>
            </div>

            <div class="form-group">
                <input type="number" name="tenure" value="{{old('tenure', $bike->tenure)}}" placeholder="Tenure (Months)" required>
            </div>

            <button class="btn" type="submit">Add Bike</button>
        </form>
    </div>

</body>
</html>
