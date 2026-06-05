<?php
/**
 * ------------------------------------------------------------
 * Crypto Price API Scraper (With Cache)
 * Author: Mehdi Allahverdi
 * Source Version: 1.3
 * Developed by: Lernida
 * Website: https://lernida.ir
 * Telegram: https://t.me/lernida
 * ------------------------------------------------------------
 */

header('Content-Type: application/json; charset=utf-8');

/*
|--------------------------------------------------------------------------
| Cache Configuration
|--------------------------------------------------------------------------
*/

define("CACHE_FILE", __DIR__ . "/cache_crypto.json");
define("CACHE_TTL", 60); // seconds

$crypto = $_GET['n'] ?? null;


/*
|--------------------------------------------------------------------------
| JSON Response Helper
|--------------------------------------------------------------------------
*/

function jsonResponse($success,$message,$data=null){

    echo json_encode([
        "success"=>$success,
        "message"=>$message,
        "data"=>$data
    ],JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    exit;
}


/*
|--------------------------------------------------------------------------
| Fetch Crypto Table From tgju
|--------------------------------------------------------------------------
*/

function fetchCryptoTable(){

    libxml_use_internal_errors(true);

    $html = @file_get_contents("https://www.tgju.org/crypto");

    if(!$html){
        return [];
    }

    $html = mb_convert_encoding($html,'HTML-ENTITIES','UTF-8');

    $dom = new DOMDocument();
    $dom->loadHTML($html);

    $xpath = new DOMXPath($dom);

    $rows = $xpath->query('//tr[@data-market-nameslug]');

    $result = [];

    foreach($rows as $row){

        $slug = $row->getAttribute("data-market-nameslug");

        $name = $xpath->query('.//td[2]/div/div/div',$row)->item(0)->textContent ?? '';
        $unicname = $xpath->query('.//td[3]/div',$row)->item(0)->textContent ?? '';
        $price = $xpath->query('.//td[4]/div/div',$row)->item(0)->textContent ?? '';
        $rialprice = $xpath->query('.//td[5]/div/div/div',$row)->item(0)->textContent ?? '';
        $range = $xpath->query('.//td[7]/div/div/div',$row)->item(0)->textContent ?? '';
        $update = $xpath->query('.//td[10]/div/div',$row)->item(0)->textContent ?? '';

        $update = str_replace(["\n","\r"," "],'',trim($update));
        $name = str_replace(["\n","\r"," "],'',trim($name));

        $result[$slug] = [
            "name"=>$name,
            "unic-name"=>$unicname,
            "usdt-price"=>$price,
            "rial-price"=>$rialprice,
            "range"=>$range,
            "update"=>$update
        ];
    }

    return $result;
}


/*
|--------------------------------------------------------------------------
| Load Cache
|--------------------------------------------------------------------------
*/

function loadCache(){

    if(!file_exists(CACHE_FILE)){
        return null;
    }

    $data = json_decode(file_get_contents(CACHE_FILE),true);

    if(!$data){
        return null;
    }

    if(time() - $data["time"] > CACHE_TTL){
        return null;
    }

    return $data["data"];
}


/*
|--------------------------------------------------------------------------
| Save Cache
|--------------------------------------------------------------------------
*/

function saveCache($data){

    file_put_contents(
        CACHE_FILE,
        json_encode([
            "time"=>time(),
            "data"=>$data
        ],JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}


/*
|--------------------------------------------------------------------------
| Get Crypto Data (Cache Layer)
|--------------------------------------------------------------------------
*/

function getCryptoData(){

    $cache = loadCache();

    if($cache){
        return $cache;
    }

    $data = fetchCryptoTable();

    saveCache($data);

    return $data;
}


/*
|--------------------------------------------------------------------------
| Input Validation
|--------------------------------------------------------------------------
*/

if(!$crypto){
    jsonResponse(false,"Crypto parameter missing");
}


/*
|--------------------------------------------------------------------------
| Process Request
|--------------------------------------------------------------------------
*/

$slugs = explode(",", $crypto);

$allData = getCryptoData();

$result = [];

foreach($slugs as $slug){

    $slug = trim($slug);

    if(isset($allData[$slug])){
        $result[$slug] = $allData[$slug];
    }else{
        $result[$slug] = "Not found";
    }

}

jsonResponse(true,"OK",$result);
