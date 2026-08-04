    <?php
        // echo "Hello World <br>";
        // echo "Hello World <br>";
        // echo "Hello World <br> <br>";
        

        // echo "======================= number 1 to 200 ===================<br>";
        // for ($i = 1; $i <= 200; $i++) {
        //         echo $i . ". Hello World <br>";
        //     }



        // echo "======================= skip number 111 to 200 can see (1->110) ===================<br>"; 
        // echo "======================= Stop at number 110 (using break) ===================<br>";
        // for ($i = 1; $i <= 200; $i++) {
        //     if ($i == 111) {
        //         break;
        //     }

        //     echo $i . ". Hello World <br>";
        // }



        // echo "======================= skip number 100 can see (1->110) ===================<br>";
        // for ($i = 1; $i <= 110; $i++) {
        //     if ($i == 100) {
        //         continue;
        //     }

        //     echo $i . ". Hello World <br>";
        // }


        // echo "2 x 1 = 2 <br>";
        // echo "2 x 2 = 4 <br>";
        // echo "2 x 3 = 6 <br>"; 


        // echo "======================= 2 x 1 to 10 ===================<br>";    
        // for ($i = 1; $i <= 10; $i++) {
        //     echo "2 x $i = " . (2 * $i) . "<br>";
        // }
        

        // echo "======================= 2 x 1 to 10 ===================<br>";
        // $num = 2;
        // for ($i = 1; $i <= 10; $i++) {
        //     echo "$num x $i = " . ($num * $i) . "<br>";
        // }   


        // echo "======================= 3 x 1 to 10 ===================<br>";
        // $num = 3;
        // for ($i = 1; $i <= 10; $i++) {
        //     echo "$num x $i = " . ($num * $i) . "<br>";
        // }

        // echo "======================= 4 x 1 to 10 ===================<br>";
        // $num = 4;
        // for ($i = 1; $i <= 10; $i++) {
        //     echo "$num x $i = " . ($num * $i) . "<br>";
        // }



        echo "======================= 2 x 1 to 10, to 5 x 1 to 10 ===================<br>";
        echo "<pre>";  // Use <pre> for represents spaces. example: 2 x 1 = 2___________3 x 1 = 3          4 x 1 = 4
        for ($i = 1; $i <= 10; $i++) {
            echo str_pad("2 x $i = " . (2 * $i), 20);   //  str_pad() use for adds spaces
            echo str_pad("3 x $i = " . (3 * $i), 20);
            echo str_pad("4 x $i = " . (4 * $i), 20);
            echo str_pad("5 x $i = " . (5 * $i), 20);

            echo "\n";
        }
        echo "</pre>";
        
    ?>

  

    



      
    

    

    