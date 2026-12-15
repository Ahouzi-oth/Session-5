
<?php

function get_projects()
{
    $file = __DIR__ . "/data/index.json";

    if (!file_exists($file)) {
        return 'pas de fichier';
    }

    $content = file_get_contents($file);

    $projects = json_decode($content, true);

    return $projects;
}

$projects = get_projects();

require('index-html.php');

?>
