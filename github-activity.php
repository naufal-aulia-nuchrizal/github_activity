<?php
if(!isset($argv[1])){
    echo "perlu untuk memasukan nilai";
    exit;
}

$username = $argv[1];
echo "mengambil riwayat user " . $username;

$url =  "https://api.github.com/users/" . urlencode($username) . "/events";

$option = [
    "http" => [
        "method" => 'GET',
        "header" => 'User-agent: PHP-CLI-APP\r\n'
    ]
    ];
$context = stream_context_create($option);

$response = @file_get_contents($url,false, $context);

if($response == false){
    echo "hey user tidak dapat ditemukan";
    exit;
}

$events = json_decode($response, true);

if(empty($events)){
    echo "tidak terdapat aktivitas";
    exit;
}

foreach($events as $event){
    $type = $event['type'];
    $repoName = $event['repo']['name'];

    switch($type){
        case 'PushEvent':
        $commitCount = count($event['payload']['commits'] ?? []);
            echo "- Pushed {$commitCount} commit(s) to {$repoName}\n";
            break;

        case 'IssuesEvent':
            $action = $event['payload']['action'] ?? 'opened';
            echo "- {$action} an issue in {$repoName}\n";
            break;

        case 'WatchEvent':
            echo "- Starred {$repoName}\n";
            break;

        case 'CreateEvent':
            $refType = $event['payload']['ref_type'] ?? 'repository';
            echo "- Created a {$refType} in {$repoName}\n";
            break;

        default:
            echo "- {$type} in {$repoName}\n";
            break;
    }
}
?>