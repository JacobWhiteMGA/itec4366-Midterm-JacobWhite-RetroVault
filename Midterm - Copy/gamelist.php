<?php

include "_src/config.php";
include "_src/functions.php";

include "_src/header.php";
include "_src/nav.php";


$search = $_GET["search"] ?? "";

?>


<div class="hero">

    <h1>Game Library</h1>

    <p>
        Search the RetroVault collection of classic games.
    </p>

</div>



<form method="get" action="gamelist.php" class="search-box">

    <div class="input-group">

        <input 
            type="text"
            class="form-control"
            name="search"
            placeholder="Search games..."
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <button class="btn btn-primary">
            Search
        </button>

    </div>

</form>



<?php


if ($search != "")
{

    $url = $baseUrl .
    "/Games/ByGameName?apikey=" .
    $apiKey .
    "&name=" .
    urlencode($search) .
    "&include=boxart";



    $data = getApiData($url);



    if (
        $data &&
        isset($data["data"]["games"])
    )
    {

        echo "<div class='row'>";



        foreach (
            $data["data"]["games"]
            as $game
        )
        {


            // Find cover image

            $image = "";



            if (
                isset(
                    $data["include"]["boxart"]["data"][$game["id"]]
                )
            )
            {

                foreach (
                    $data["include"]["boxart"]["data"][$game["id"]]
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


<div class="col-md-4 mb-4">


    <div class="card shadow h-100">



        <?php

        if ($image != "")
        {

        ?>

        <img
        src="<?php echo htmlspecialchars($image); ?>"
        class="card-img-top"
        alt="<?php echo htmlspecialchars($game["game_title"]); ?> cover">


        <?php

        }

        ?>




        <div class="card-body">



            <h3 class="card-title">

                <?php

                echo htmlspecialchars(
                    $game["game_title"]
                );

                ?>

            </h3>




            <p>

                <strong>Release Date:</strong><br>

                <?php


                if (
                    isset($game["release_date"])
                    &&
                    $game["release_date"] != "1970-01-01"
                )
                {

                    echo htmlspecialchars(
                        $game["release_date"]
                    );

                }
                else
                {

                    echo "Unknown";

                }


                ?>

            </p>




            <p>

                <strong>Platform:</strong><br>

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




            <p>

                <strong>Game ID:</strong>

                <?php

                echo htmlspecialchars(
                    $game["id"]
                );

                ?>

            </p>




            <a
            href="game.php?id=<?php echo $game["id"]; ?>"
            class="btn btn-primary">

            View Details

            </a>



        </div>


    </div>


</div>



<?php

        }


        echo "</div>";

    }
    else
    {

?>


<div class="alert alert-warning">

    No games found.

</div>


<?php

    }

}
else
{

?>


<div class="alert alert-info">

    Enter a game name above to search the collection.

</div>


<?php

}



include "_src/footer.php";

?>