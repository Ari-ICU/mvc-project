<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បញ្ចូលទំនិញថ្មី</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Kantumruy Pro', 'Poppins', sans-serif; 
            padding: 20px; 
            background-color: #f4f7f6; 
        }
        .form-container { 
            background: white; 
            max-width: 400px; 
            padding: 20px; 
            border: 1px solid #ccc; 
            border-radius: 8px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
            margin: auto; 
        }
        input, select { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0 15px 0; 
            box-sizing: border-box; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            font-family: 'Kantumruy Pro', sans-serif;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        .btn-save { 
            background-color: #28a745; 
            color: white; 
            padding: 10px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 16px; 
            font-weight: bold;
            font-family: 'Kantumruy Pro', sans-serif;
        }
        .btn-save:hover { 
            background-color: #218838; 
        }
        a { 
            text-decoration: none; 
            color: #007BFF; 
            display: inline-block; 
            margin-top: 10px; 
        }

        .preview-container {
            width: 100%;
            text-align: center;
            margin-bottom: 15px;
            display: none; 
        }
        #image-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #ddd;
            padding: 5px;
            object-fit: cover; 
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2 style="text-align: center; color: #333; margin-top: 0;">➕ បញ្ចូលទំនិញថ្មី</h2>
        
        <form action="/RUPP/my-project/projectMVC/product_app/product/store" method="POST" enctype="multipart/form-data">
            
            <label>ឈ្មោះទំនិញ៖</label>
            <input type="text" name="name" required placeholder="ឧ. កុំព្យូទ័រ Dell">
            
            <label>តម្លៃ (ដុល្លារ)៖</label>
            <input type="number" step="0.01" name="price" required placeholder="ឧ. 850.00">
            
            <label>បរិមាណ (ចំនួន)៖</label>
            <input type="number" name="qty" required placeholder="ឧ. 10">
            
            <label>រូបភាពផលិតផល៖</label>
            <input type="file" name="image" id="image-input" accept="image/*" required>
            
            <div class="preview-container" id="preview-block">
                <p style="margin: 0 0 5px 0; font-size: 14px; color: #777;">រូបភាពដែលបានជ្រើសរើស៖</p>
                <img id="image-preview" src="#" alt="ការមើលសាកល្បង">
            </div>
            
            <button type="submit" class="btn-save">រក្សាទុកទិន្នន័យ</button>
        </form>
        
        <div style="text-align: center;">
            <a href="/RUPP/my-project/projectMVC/product_app/product">⬅️ ត្រឡប់ទៅបញ្ជីដើម</a>
        </div>
    </div>

    <script>
        const imageInput = document.getElementById('image-input');
        const previewBlock = document.getElementById('preview-block');
        const imagePreview = document.getElementById('image-preview');

        imageInput.addEventListener('change', function() {
            const file = this.files[0]; 

            if (file) {
                const reader = new FileReader();

                reader.addEventListener('load', function() {
                    imagePreview.setAttribute('src', this.result);
                    
                    previewBlock.style.display = 'block';
                });

                reader.readAsDataURL(file);
            } else {

                previewBlock.style.display = 'none';
                imagePreview.setAttribute('src', '#');
            }
        });
    </script>

</body>
</html>