<?php
// Substitua 'sua_senha_admin' pela senha que você deseja usar.
$senha_pura = 'Mg010413'; 

// Gera um hash seguro no formato que o PHP espera (bcrypt, que é o padrão)
$hash_admin = password_hash($senha_pura, PASSWORD_DEFAULT);

echo "O HASH para sua senha é:\n";
echo $hash_admin;
?>