<!DOCTYPE html>
<html>
<head>
    <title>Upload New Image</title>
    <style>
        :root {
            --primary: #1e90ff;
            --bg-light: #f9f9f9;
            --text-dark: #333;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            padding: 20px;
        }

        h1 {
            color: var(--primary);
            text-align: center;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn-submit {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-submit:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <h1>Upload New Image</h1>

    <form method="POST" action="{{ route('images.store') }}" enctype="multipart/form-data">
        @csrf
        <label for="title">Image Title:</label>
        <input type="text" name="title" id="title" required>

        <label for="image">Select Image:</label>
        <input type="file" name="image" id="image" required>

        <button type="submit" class="btn-submit">Upload</button>
    </form>
</body>
</html>
