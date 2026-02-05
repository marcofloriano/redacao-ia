<?php
    require 'bootstrap.php';
    // Processar aquivo
    $target_dir = "uploads/"; // diretório de destino
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $_SESSION['processado'] = 'sim';
    $_SESSION['mensagem'] = 'Processamento iniciado.<br />';

    // move do diretório temporário para o destino
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $_SESSION['mensagem'] .= "Arquivo salvo com sucesso.<br />";
        require "analisar.php";
    } else {
        $_SESSION['mensagem'] .=  "Falha ao salvar<br />";
    }

    header("Location: index.php");
    exit;    
?>