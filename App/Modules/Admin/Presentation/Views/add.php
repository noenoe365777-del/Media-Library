<!DOCTYPE html>
<html>

<head>
    <title>Add New Media</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #333;
        }

        .page-header {
            background: #ffffff;
            padding: 28px 34px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 1.95rem;
        }

        .page-header p {
            margin: 8px 0 0;
            color: #6c757d;
        }

        .page-header .btn {
            border: none;
            background: #343a40;
            color: white;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(52, 58, 64, 0.12);
        }

        .container {
            padding: 32px;
        }

        .panel {
            background: white;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
            max-width: 900px;
            margin: 0 auto;
        }

        .panel h2 {
            margin-top: 0;
            font-size: 1.7rem;
        }

        .panel p {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .option-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            border: 1px solid transparent;
            transition: border-color .2s ease, transform .2s ease;
        }

        .option-card:hover {
            border-color: #dee2e6;
            transform: translateY(-2px);
        }

        .option-card h3 {
            margin: 0;
            font-size: 1.2rem;
        }

        .option-card p {
            margin: 0;
            color: #5f6d7a;
        }

        .option-card .btn {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
        }

    </style>
</head>

<body>

<div class="page-header">
    <div>
        <h1>Add New Media</h1>
        <p>Select the type of content you want to add to the library.</p>
    </div>
    <a href="index.php?page=admin-dashboard" class="btn">Back to Dashboard</a>
</div>

<div class="container">
    <div class="panel">
        <h2>Choose content type</h2>
        <p>This page is the starting point for adding new media items. Click one of the cards below to begin creating a new book, movie, or music track.</p>

        <div class="grid">
            <div class="option-card">
                <h3>Books</h3>
                <p>Add new book titles, authors, genres, and availability details to the library.</p>
                <a href="#" class="btn">Start Book Entry</a>
            </div>
            <div class="option-card">
                <h3>Movies</h3>
                <p>Add new movie records with title, director, year, and media status.</p>
                <a href="#" class="btn">Start Movie Entry</a>
            </div>
            <div class="option-card">
                <h3>Music</h3>
                <p>Add new music albums and tracks to keep your media collection complete.</p>
                <a href="#" class="btn">Start Music Entry</a>
            </div>
        </div>
    </div>
</div>

</body>

</html>