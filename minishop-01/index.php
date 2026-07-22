<?php
require 'data.php';

$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['name'];
}

$totalValue = 0;
$productCount = count($products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop — Catalog</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f0f0f0; }
        .num { text-align: right; }
    </style>
</head>
<body>

    <h1>MiniShop — Catalog</h1>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th class="num">Giá</th>
                <th class="num">Số lượng</th>
                <th class="num">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <?php 
                    $lineTotal = $p['price'] * $p['qty'];
                    $totalValue += $lineTotal;
                    
                    $catName = isset($categoryMap[$p['category_id']]) ? $categoryMap[$p['category_id']] : 'Unknown';
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['sku']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($catName) ?></td>
                    <td class="num"><?= number_format($p['price']) ?> ₫</td>
                    <td class="num"><?= $p['qty'] ?></td>
                    <td class="num"><?= number_format($lineTotal) ?> ₫</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>So san pham = <?= $productCount ?></p>
    <p>Tong gia tri kho = <?= $totalValue ?></p>

    <hr>
    <h3>Debug:</h3>
    <pre><?php var_dump($products); ?></pre>

    <!-- MS_EXPECT product_count=8 inventory_value=41380000 -->
</body>
</html>