<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/db.php';

$action = $_GET['action'] ?? '';

if ($action === 'add_post') {
  $user = $mysqli->real_escape_string($_POST['user']);
  $content = $mysqli->real_escape_string($_POST['content']);
  $media_type = $mysqli->real_escape_string($_POST['media_type']);
  $media_url = $mysqli->real_escape_string($_POST['media_url']);
  $hashtags = $mysqli->real_escape_string($_POST['hashtags']);
  $receta_url = $mysqli->real_escape_string($_POST['receta_url']);
  $sql = "INSERT INTO foro_posts (user, content, media_type, media_url, hashtags, receta_url) VALUES ('$user','$content','$media_type','$media_url','$hashtags','$receta_url')";
  if ($mysqli->query($sql)) {
    echo json_encode(['success'=>true]);
  } else {
    echo json_encode(['success'=>false, 'error'=>$mysqli->error, 'sql'=>$sql]);
  }
  exit;
}

if ($action === 'get_posts') {
  $res = $mysqli->query("SELECT * FROM foro_posts ORDER BY date DESC");
  $posts = [];
  while ($row = $res->fetch_assoc()) {
    $post_id = $row['id'];
    // Comentarios
    $cres = $mysqli->query("SELECT user, text FROM foro_comments WHERE post_id=$post_id ORDER BY id ASC");
    $comments = [];
    while ($crow = $cres->fetch_assoc()) $comments[] = $crow;
    // Reacciones
    $rres = $mysqli->query("SELECT reaction, COUNT(*) as total FROM foro_reactions WHERE post_id=$post_id GROUP BY reaction");
    $reactions = [];
    while ($rrow = $rres->fetch_assoc()) $reactions[$rrow['reaction']] = $rrow['total'];
    // Estrellas
    $sres = $mysqli->query("SELECT AVG(stars) as avg FROM foro_stars WHERE post_id=$post_id");
    $stars = ($srow = $sres->fetch_assoc()) && $srow['avg'] !== null ? round($srow['avg'],2) : 0;
    $row['comments'] = $comments;
    $row['reactions'] = $reactions;
    $row['stars'] = $stars;
    $posts[] = $row;
  }
  echo json_encode($posts);
  exit;
}

// Puedes agregar aquí los endpoints para comentarios, reacciones, estrellas, etc.
?>