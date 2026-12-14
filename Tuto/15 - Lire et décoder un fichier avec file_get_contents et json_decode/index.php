<?php



function get_data()
{
  $file = __DIR__ . "/data/livres.json";
  if (!file_exists($file)) {
    return 'file does not exist';
  }

  $content = file_get_contents($file);
  $article = json_decode($content, true);

  return $article;
}
$getData = get_data();

require('index-html.php')

?>