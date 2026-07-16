<?php


function getApiData($url)
{

    $json = @file_get_contents($url);


    if ($json === false)
    {
        return null;
    }


    return json_decode($json, true);

}



function getPlatformName($platformID, $apiKey, $baseUrl)
{

    $url = $baseUrl .
    "/Platforms?apikey=" .
    $apiKey;


    $data = getApiData($url);



    if (
        !$data ||
        !isset($data["data"]["platforms"])
    )
    {
        return "Unknown";
    }



    foreach (
        $data["data"]["platforms"]
        as $platform
    )
    {

        if (
            $platform["id"] == $platformID
        )
        {

            return $platform["name"];

        }

    }



    return "Unknown";

}




function getDeveloperName($developerID, $apiKey, $baseUrl)
{

    $url = $baseUrl .
    "/Developers?apikey=" .
    $apiKey;


    $data = getApiData($url);



    if (
        !$data ||
        !isset($data["data"]["developers"])
    )
    {
        return "Unknown";
    }



    foreach (
        $data["data"]["developers"]
        as $developer
    )
    {

        if (
            $developer["id"] == $developerID
        )
        {

            return $developer["name"];

        }

    }



    return "Unknown";

}

?>