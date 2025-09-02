<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $mysqli->real_escape_string($_POST['nombre']);
  $usuario = $mysqli->real_escape_string($_POST['usuario']);
  $email = $mysqli->real_escape_string($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $sql = "INSERT INTO usuarios (nombre, usuario, email, password) VALUES ('$nombre', '$usuario', '$email', '$password')";
  if ($mysqli->query($sql)) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'error' => $mysqli->error]);
  }
  exit;
}
?>