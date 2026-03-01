<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0d0d1a;
            color: #e8e0ff;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 20px;
        }
        body::before {
            content: '';
            position: fixed;
            top: -180px; left: 50%;
            transform: translateX(-50%);
            width: 700px; height: 400px;
            background: radial-gradient(ellipse, rgba(139,92,246,0.2) 0%, transparent 70%);
            pointer-events: none;
        }
        .wrap { width: 100%; max-width: 420px; position: relative; z-index: 1; }
        .header { margin-bottom: 28px; }
        .header h1 { font-size: 22px; font-weight: 600; letter-spacing: -0.3px; color: #fff; }
        .header p { font-size: 14px; color: #7c6fa0; margin-top: 4px; }
        .card {
            background: rgba(255,255,255,0.04);
            border-radius: 14px;
            padding: 28px;
            border: 1px solid rgba(139,92,246,0.25);
            box-shadow: 0 0 40px rgba(139,92,246,0.1), inset 0 1px 0 rgba(255,255,255,0.06);
        }
        .field { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 500; color: #a89cc8; margin-bottom: 6px; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 10px 13px;
            font-family: 'DM Sans', sans-serif; font-size: 14px;
            color: #e8e0ff;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(139,92,246,0.25);
            border-radius: 8px; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus {
            border-color: #a855f7;
            box-shadow: 0 0 0 3px rgba(168,85,247,0.15), 0 0 12px rgba(168,85,247,0.2);
            background: rgba(139,92,246,0.08);
        }
        input::placeholder { color: #4a3f6b; }
        button {
            width: 100%; margin-top: 6px; padding: 11px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: #fff;
            font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 500;
            border: none; border-radius: 8px; cursor: pointer;
            box-shadow: 0 0 18px rgba(139,92,246,0.5);
            transition: box-shadow 0.2s, opacity 0.2s;
        }
        button:hover { opacity: 0.9; box-shadow: 0 0 28px rgba(139,92,246,0.75); }
        .back { display: inline-flex; align-items: center; gap: 5px; margin-top: 18px; font-size: 13px; color: #7c6fa0; text-decoration: none; }
        .back:hover { color: #c4b5fd; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <h1>Add Product</h1>
            <p>Fill in the details to create a new record.</p>
        </div>
        <div class="card">
            <form method="POST" action="insert.php">
                <div class="field">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Wireless Mouse" required>
                </div>
                <div class="field">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" placeholder="e.g. 599.00" min="0" step="0.01" required>
                </div>
                <div class="field">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" placeholder="e.g. 50" min="0" required>
                </div>
                <button type="submit">Add Product</button>
            </form>
        </div>
        <a href="table.php" class="back">← Back to records</a>
    </div>
</body>
</html>
