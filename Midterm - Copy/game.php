<?php

include "_src/config.php";
include "_src/functions.php";

include "_src/header.php";
include "_src/nav.php";


$id = $_GET["id"] ?? "";



if ($id == "")
{

    echo "
    <div class='alert alert-warning'>
        No game selected.
    </div>
    ";

    include "_src/footer.php";
    exit;

}




$url = $baseUrl .
"/Games/ByGameID?apikey=" .
$apiKey .
"&id=" .
$id .
"&include=boxart";



$data = getApiData($url);



if (
    !$data ||
    !isset($data["data"]["games"][0])
)
{

    echo "
    <div class='alert alert-danger'>
        Unable to load game information.
    </div>
    ";

    include "_src/footer.php";
    exit;

}



$game = $data["data"]["games"][0];



$image = "";



if (
    isset($data["include"]["boxart"]["data"][$id])
)
{

    foreach (
        $data["include"]["boxart"]["data"][$id]
        as $art
    )
    {

        if (
            $art["side"] == "front"
        )
        {

            $image =
            $data["include"]["boxart"]["base_url"]["original"]
            .
            $art["filename"];

            break;

        }

    }

}

?>


<div class="container mt-4">


<div class="row">


<div class="col-md-4">


<?php

if ($image != "")
{

?>

<img
src="<?php echo htmlspecialchars($image); ?>"
class="img-fluid rounded shadow"
alt="<?php echo htmlspecialchars($game["game_title"]); ?> cover">


<?php

}
else
{

?>

<div class="alert alert-secondary">

No cover image available.

</div>

<?php

}

?>


</div>




<div class="col-md-8">


<h1>

<?php

echo htmlspecialchars(
    $game["game_title"]
);

?>

</h1>


<hr>




<p>

<strong>Release Date:</strong>

<?php


if (
    $game["release_date"] == "1970-01-01"
)
{

    echo "Unknown";

}
else
{

    echo htmlspecialchars(
        $game["release_date"]
    );

}


?>

</p>




<p>

<strong>Platform:</strong>

<?php


$platformName = getPlatformName(
    $game["platform"],
    $apiKey,
    $baseUrl
);



echo htmlspecialchars(
    $platformName
);


?>

</p>




<?php

if (!empty($game["developers"]))
{

?>


<p>

<strong>Developer:</strong>

<?php


$developers = [];



foreach (
    $game["developers"]
    as $developerID
)
{

    $developers[] = getDeveloperName(
        $developerID,
        $apiKey,
        $baseUrl
    );

}



echo htmlspecialchars(
    implode(", ", $developers)
);


?>

</p>


<?php

}

?>




<h3 class="mt-4">

About This Game

</h3>



<p>

This game entry is provided through
TheGamesDB API. RetroVault displays
game information including release date,
platform information, developer data,
and cover artwork.

</p>




<a
href="gamelist.php"
class="btn btn-secondary">

Back to Games

</a>



</div>


</div>


</div>



<?php

include "_src/footer.php";

?>