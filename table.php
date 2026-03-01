<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Records</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0d0d1a;
            color: #e8e0ff;
            min-height: 100vh;
            padding: 48px 24px;
        }
        body::before {
            content: '';
            position: fixed;
            top: -180px; left: 50%;
            transform: translateX(-50%);
            width: 700px; height: 400px;
            background: radial-gradient(ellipse, rgba(139,92,246,0.2) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        .container { max-width: 860px; margin: 0 auto; position: relative; z-index: 1; }
        .top { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }
        .top h1 { font-size: 22px; font-weight: 600; letter-spacing: -0.3px; color: #fff; }
        .top p { font-size: 14px; color: #7c6fa0; margin-top: 4px; }
        .btn-add {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 18px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: #fff; text-decoration: none; border-radius: 8px;
            font-size: 13px; font-weight: 500; white-space: nowrap;
            box-shadow: 0 0 16px rgba(139,92,246,0.5);
            transition: box-shadow 0.2s, opacity 0.2s;
        }
        .btn-add:hover { opacity: 0.9; box-shadow: 0 0 26px rgba(139,92,246,0.75); }
        .card {
            background: rgba(255,255,255,0.04);
            border-radius: 14px;
            border: 1px solid rgba(139,92,246,0.25);
            box-shadow: 0 0 40px rgba(139,92,246,0.08), inset 0 1px 0 rgba(255,255,255,0.06);
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead tr { border-bottom: 1px solid rgba(139,92,246,0.2); }
        thead th {
            padding: 13px 18px;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.6px;
            color: #7c6fa0; text-align: left;
        }
        tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(139,92,246,0.07); }
        tbody td { padding: 13px 18px; color: #e8e0ff; }
        tbody td:first-child { font-size: 12px; color: #5b4d7a; font-weight: 500; }
        .actions { display: flex; gap: 8px; }
        .btn-edit, .btn-delete {
            padding: 5px 12px;
            font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 500;
            border-radius: 6px; text-decoration: none;
            border: 1px solid transparent; cursor: pointer; transition: all 0.15s;
        }
        .btn-edit {
            color: #c4b5fd;
            background: rgba(139,92,246,0.15);
            border-color: rgba(139,92,246,0.3);
        }
        .btn-edit:hover { background: rgba(139,92,246,0.28); box-shadow: 0 0 10px rgba(139,92,246,0.3); }
        .btn-delete {
            color: #f87171;
            background: rgba(248,113,113,0.1);
            border-color: rgba(248,113,113,0.25);
        }
        .btn-delete:hover { background: rgba(248,113,113,0.2); }
        .empty { text-align: center; padding: 48px 20px; color: #5b4d7a; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top">
            <div>
                <h1>Product Records</h1>
                <p>Manage your product inventory.</p>
            </div>
            <a href="index.php" class="btn-add">+ Add Product</a>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'config.php';
                    $result = $conn->query("SELECT * FROM products");
                    if ($result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td>₱<?= number_format($row['price'], 2) ?></td>
                            <td><?= $row['stock'] ?></td>
                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete"
                                       onclick="return confirm('Delete this product?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="5" class="empty">No product records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
