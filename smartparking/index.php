<?php
include 'Controller/AuthController.php';

if(isset($_POST['login'])){
    $auth = new AuthController();
    $auth->login($_POST);
}
