
<?php 
    $name = "Sothearith" ; 
    $tittle = "Dashboard";
    $currently = "! You are currently enrolled in Web Mobile Application Development (WMAD)" ;
    $welcome = "Welcome back". $name .  $currently ; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class=" block font-bold w-[450px] shadow-xl h-40">
        <div class="felx">
            <h1 class="text-[32px] text-center">
                <?php print $tittle ?>
            </h1>
        </div>
        <div class="">
            <p class="text-center">
                <?php print $welcome ?>
            </p>
        </div>
    </div>
</body>
</html>
