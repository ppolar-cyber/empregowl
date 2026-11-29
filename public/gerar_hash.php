<?php
// Arquivo temporário — DELETE APÓS USO
$senha = 'admin123';
$hash  = password_hash($senha, PASSWORD_BCRYPT);
echo $hash;
