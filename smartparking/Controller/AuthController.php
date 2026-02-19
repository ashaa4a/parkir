<?php
require_once __DIR__ . '/../Config/koneksi.php';
require_once __DIR__ . '/../Model/UserModel.php';

class AuthController {
    private $model;

    public function __construct(){
        global $koneksi;
        $this->model = new UserModel($koneksi);
    }


    public function login($post){
        session_start();

        $user = $this->model->loginUser(
            $post['username'],
            $post['password']
        );

        if($user){
            $_SESSION['nama']  = $user['nama'];
            $_SESSION['level'] = $user['level'];

            if($user['level'] == 'admin'){
                header("Location: View/halaman_admin.php");
            } elseif($user['level'] == 'pegawai'){
                header("Location: View/halaman_pegawai.php");
            } else {
                header("Location: View/halaman_pembeli.php");
            }
        } else {
            echo "<script>alert('Login gagal');location='View/login.php';</script>";
        }
    }
}
