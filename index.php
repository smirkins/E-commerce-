<?php
// index.php
session_start();
require_once 'config.php';

// Fetch all products from database
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BizMod Store - Premium Business Models</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 1rem 0; text-align: center; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 20px; }
        .products { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .product-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.15); }
        .product-info { padding: 20px; }
        .product-title { font-size: 1.2rem; margin-bottom: 10px; color: #333; }
        .product-description { color: #666; margin-bottom: 15px; font-size: 0.9rem; }
        .product-price { font-size: 1.5rem; color: #27ae60; font-weight: bold; margin-bottom: 15px; }
        .btn { display: inline-block; background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; font-size: 1rem; }
        .btn:hover { background: #2980b9; }
        .admin-link { position: fixed; bottom: 20px; right: 20px; background: #95a5a6; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; opacity: 0.7; }
        .admin-link:hover { opacity: 1; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>BizMod Store</h1>
            <p>Premium Business Models for Entrepreneurs</p>
        </div>
    </div>
    
    <div class="container">
        <div class="products">
            <?php if ($result->num_rows > 0): ?>
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <form action="buy.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn">Buy Now</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products available yet. Check back soon!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <a href="admin/" class="admin-link">Admin</a>
</body>
</html>
