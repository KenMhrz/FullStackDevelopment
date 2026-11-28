<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php

        //1 - 
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];
        foreach($categories as $cat) {
            echo $cat;
        };

        echo "<br>";

        //2 - 
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];
            echo $product["name"]."<br>".$product["price"]."<br>".$product["stock"];

        echo "<br>";

        //3 - 
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
            ["id"=>103, "name"=>"Keyboard", "category"=>"Accessories", "price"=>1100, "stock"=>8],
            ["id"=>104, "name"=>"Speaker", "category"=>"Accessories", "price"=>1300, "stock"=>17],
            ["id"=>105, "name"=>"Monitor", "category"=>"Accessories", "price"=>10500, "stock"=>9]
        ];

        //4 -
        foreach($products as $pro) {
            echo $pro["id"]."<br>".$pro["name"]."<br>".$pro["category"]."<br>".$pro["price"]."<br>";
        };

    ?>
</body>
</html>
