<?php
require 'bootstrap.php';
// Definir se processado para exibir resultado na mesma página
$processado = false;
if(isset($_SESSION['processado'])) {
    if($_SESSION['processado'] === 'sim')
        $processado = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POC - Corretor Redação IA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <h1><a id="pageTitle" href="/">POC - Corretor Redação IA</a></h1>

    <div id="formulario" <?php if($processado) { echo "style='display:none;'"; } ?> >
        <h2>Selecionar Prova</h2>   
        <form id="formulario" action="processar.php" method="post" enctype="multipart/form-data">
            Select image to upload:
            <input type="file" name="fileToUpload" id="fileToUpload">
            <input type="submit" value="Upload Image" name="submit">
        </form>             
    </div>

    <div id="resultado" <?php if(!$processado) { echo "style='display:none;'"; } ?> >
        <h2>Resultado da Prova</h2>
        <div>
            <p class="terminal"><?php echo $_SESSION['mensagem']; ?></p>
            <pre><?php echo $_SESSION['resultado']; ?></pre>
        </div>
        
    </div>
</body>
</html>
<?php session_destroy(); ?>