<?php
header("Content-Type: application/json");

if (!isset($_GET['cmd'])) {
    echo json_encode(["status" => "erro", "msg" => "Nenhum comando recebido"]);
    exit;
}

$cmd = strtoupper(trim($_GET['cmd']));

// salva o comando em um arquivo simples
file_put_contents("ultimo_comando.txt", $cmd);

echo json_encode(["status" => "ok", "comando" => $cmd]);
?>
