<?php
session_start();
require dirname(__DIR__, 2) . "/config/connection/conn.php";
require dirname(__DIR__, 2) . "/app/Models/Reset.php";
require dirname(__DIR__, 2) . "/app/DAO/ResetDAO.php";

if (isset($_POST['code'])) {
    $code = $_POST['code'];
    $pdo = new Database();
    $ResetDAO = new ResetDAO($pdo->getConnection());
    $result = $ResetDAO->emailCode($code);

    if ($result) {
        if (isset($_POST['senha_crypt'])) {
            $senha_crypt = $_POST['senha_crypt'];
            $senha_crypt = md5($senha_crypt);
            $email = $result['email'];
            if ($ResetDAO->atualizarSenha($email, $senha_crypt)) {
                if ($ResetDAO->excluirCode($code)) {
                    header('Location: ../../public/pages/login.php?erro=4');
                    exit();
                } else {
                    header('Location: ../../public/pages/login.php');
                    exit();
                }
            } else {
                header('Location: ../../public/pages/login.php?erro=2');
                exit();
            }
        }
    } else {
        header('Location: ../../public/pages/login.php');
        exit();
    }
}
