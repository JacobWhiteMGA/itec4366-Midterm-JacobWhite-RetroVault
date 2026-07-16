<?php

include "_src/config.php";
include "_src/functions.php";

include "_src/header.php";
include "_src/nav.php";

?>


<div class="container mt-4">


<!-- Hero Section -->

<div class="hero rounded shadow">

    <h1 class="display-4">

        Welcome to RetroVault

    </h1>


    <p class="lead">

        Discover video games from different
        platforms using data provided by
        TheGamesDB API.

    </p>


    <a 
    href="gamelist.php"
    class="btn btn-primary btn-lg">

        Browse Games

    </a>


</div>



<!-- Feature Cards -->


<div class="row mt-5">


<div class="col-md-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h3>

Search Games

</h3>


<p>

Find games by title and explore
information from the RetroVault database.

</p>


<a href="gamelist.php"
class="btn btn-primary">

Search

</a>


</div>

</div>


</div>





<div class="col-md-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h3>

Game Details

</h3>


<p>

View release dates, platforms,
developers, and cover artwork
for individual games.

</p>


<a href="gamelist.php"
class="btn btn-primary">

Explore

</a>


</div>

</div>


</div>





<div class="col-md-4">


<div class="card shadow-sm h-100">


<div class="card-body">


<h3>

API Powered

</h3>


<p>

RetroVault uses PHP to retrieve
and process JSON data from
TheGamesDB API.

</p>


<a href="about.php"
class="btn btn-primary">

Learn More

</a>


</div>

</div>


</div>


</div>



</div>



<?php

include "_src/footer.php";

?>