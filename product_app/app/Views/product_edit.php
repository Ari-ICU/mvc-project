<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>កែប្រែទំនិញ</title>
    <style>
        body { font-family: Kantumruy Pro, Poppins, sans-serif; padding: 20px; }
        .form-container { max-width: 400px; padding: 20px; border: 1px solid #ccc; border-radius: 5px; margin: auto; }
        input { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        .btn-update {border-radius: 5px; background-color: #ffc107; color: black; padding: 10px; border: none; cursor: pointer; width: 100%; font-size: 16px;}
        .img-preview { width: 100px; height: 100px; object-fit: cover; border: 1px solid #ccc; margin-bottom: 10px;}
        .btn {border-radius: 5px; background-color: #007bff; color: white; padding: 10px; border: none; cursor: pointer; text-decoration: none; display: inline-block;}
        .mt-2 { margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>📝 កែប្រែទិន្នន័យទំនិញ</h2>
        <form action="/RUPP/my-project/projectMVC/product_app/product/update" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            
            <label>ឈ្មោះទំនិញ៖</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            
            <label>តម្លៃ (ដុល្លារ)៖</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
            
            <label>បរិមាណ (ចំនួន)៖</label>
            <input type="number" name="qty" value="<?php echo $product['qty']; ?>" required>
            
            <label class="mt-2">រូបភាពបច្ចុប្បន្ន៖</label><br><br>
            <?php if (!empty($product['img'])): ?>
                <?php if (strpos($product['img'], 'http') === 0): ?>
                    <img src="<?php echo $product['img']; ?>" class="img-preview">
                <?php else: ?>
                    <img src="/RUPP/my-project/projectMVC/product_app/uploads/<?php echo $product['img']; ?>" class="img-preview">
                <?php endif; ?>
            <?php else: ?>
                <p style="color:red; font-size:12px;">គ្មានរូបភាពទេ</p>
            <?php endif; ?>
            <br>
            
            <label>ប្តូររូបភាពថ្មី (បើចង់)៖</label>
            <input type="file" name="image" accept="image/*">
            <br><br>
            
            <button type="submit" class="btn-update">កែប្រែទិន្នន័យ</button>
        </form>
        <br>
        <a class="btn" href="/RUPP/my-project/projectMVC/product_app/product">⬅️ ត្រឡប់ទៅបញ្ជីដើម</a>
    </div>

</body>
</html>