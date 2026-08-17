<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Team Task Manager</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
        }

        .cards {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            flex: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .number {
            font-size: 32px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Team Task Manager</h1>

    <p class="subtitle">
        Manage your team's tasks and progress.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Tasks</h3>
            <div class="number">0</div>
        </div>

        <div class="card">
            <h3>Completed</h3>
            <div class="number">0</div>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <div class="number">0</div>
        </div>

    </div>

</div>

</body>
</html>