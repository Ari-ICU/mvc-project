<?php
require_once 'config/database.php';
require_once 'app/Models/ProductModel.php';

class ProductController {
    private $productModel;
    private $uploadDir = 'uploads/'; 
    private $baseUrl = '/RUPP/my-project/projectMVC/product_app/product';

    public function __construct() {
        $database = new Database();
        $this->productModel = new ProductModel($database->getConnection());
    }

    public function index() {
        $products = $this->productModel->readAll();
        require_once 'app/Views/product_list.php';
    }

    public function create() {
        require_once 'app/Views/product_create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $imageName = null;
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $this->uploadDir . $imageName;
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($imageFileType, $allowedTypes)) {
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $imageName = null; 
                    }
                } else {
                    $imageName = null;
                }
            }

            $this->productModel->create($_POST['name'], $_POST['price'], $_POST['qty'], $imageName);
            header("Location: " . $this->baseUrl);
            exit();
        }
    }

    public function edit() {
        if (isset($_GET['id'])) {
            $product = $this->productModel->readOne($_GET['id']);
            require_once 'app/Views/product_edit.php';
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
            $newImageName = null;
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $newImageName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $this->uploadDir . $newImageName;
                $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($imageFileType, $allowedTypes)) {
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                        $oldProduct = $this->productModel->readOne($_POST['id']);
                        $oldImageName = $oldProduct['img']; // កែមកជា img
                        if ($oldImageName && file_exists($this->uploadDir . $oldImageName)) {
                            unlink($this->uploadDir . $oldImageName);
                        }
                    } else {
                        $newImageName = null; 
                    }
                } else {
                    $newImageName = null; 
                }
            }

            $this->productModel->update($_POST['id'], $_POST['name'], $_POST['price'], $_POST['qty'], $newImageName);
            header("Location: " . $this->baseUrl);
            exit();
        }
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $product = $this->productModel->readOne($_GET['id']);
            if ($product && $product['img'] && file_exists($this->uploadDir . $product['img'])) { // កែមកជា img
                unlink($this->uploadDir . $product['img']);
            }
            
            $this->productModel->delete($_GET['id']);
            header("Location: " . $this->baseUrl);
            exit();
        }
    }
}
?>