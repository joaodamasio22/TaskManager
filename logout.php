<?php
    include('conexao.php');

    require 'autorizacao.php';

    session_destroy();

    header('Location: login.php');

?>