<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ប្រព័ន្ធគ្រប់គ្រងទំនិញ</title>
    <style>
        body { font-family: Kantumruy Pro, Poppins; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #007BFF; color: white; }
        .btn { padding: 8px 12px; text-decoration: none; color: white; border-radius: 4px; display: inline-block; margin-bottom: 5px; }
        .btn-add { background-color: #28a745; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
        .product-img { width: 100px; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
        .td-img { text-align: center; width: 80px; }
    </style>
</head>
<body>

    <h2>📦 បញ្ជីទំនិញក្នុងស្តុក</h2>
    <a href="/RUPP/my-project/projectMVC/product_app/product/create" class="btn btn-add">+ បញ្ចូលទំនិញថ្មី</a>

    <table>
        <tr>
            <th>លេខកូដ (ID)</th>
            <th>ឈ្មោះទំនិញ</th>
            <th>រូបភាព</th>
            <th>តម្លៃ ($)</th>
            <th>បរិមាណ</th>
            <th>សកម្មភាព</th>
        </tr>
        
        <?php foreach ($products as $row): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td class="td-img">
                <?php if (!empty($row['img'])): ?>
                    <?php if (strpos($row['img'], 'http') === 0): ?>
                        <img src="<?php echo $row['img']; ?>" class="product-img">
                    <?php else: ?>
                        <img src="/RUPP/my-project/projectMVC/product_app/uploads/<?php echo $row['img']; ?>" class="product-img">
                    <?php endif; ?>
                <?php else: ?>
                    <span style="color: #999; font-size: 12px;">គ្មានរូប</span>
                <?php endif; ?>
            </td>
            <td>$<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['qty']; ?></td>
            <td>
                <a href="/RUPP/my-project/projectMVC/product_app/product/edit?id=<?php echo $row['id']; ?>" class="btn btn-edit">កែប្រែ</a>
                <a href="/RUPP/my-project/projectMVC/product_app/product/delete?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('តើអ្នកពិតជាចង់លុបទំនិញនេះមែនទេ?');">លុប</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>