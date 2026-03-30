<?php
// ១. ចាប់យក URL
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'product';
$url = explode('/', $url);

// ២. កំណត់ Controller 
$controllerName = ucfirst($url[0]) . 'Controller';
$controllerFile = 'app/Controllers/' . $controllerName . '.php';

// ៣. ពិនិត្យ និងហៅ Controller មកប្រើ
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    $methodName = isset($url[1]) ? $url[1] : 'index';
    
    if (method_exists($controller, $methodName)) {
        $controller->$methodName(); 
    } else {
        echo "កំហុស៖ រកមិនឃើញមុខងារ (Method) នេះទេ!";
    }
} else {
    echo "កំហុស៖ រកមិនឃើញទំព័រ (Controller) នេះទេ!";
}
?>