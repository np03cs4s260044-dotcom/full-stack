
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Week 2 - Advanced PHP</title>
</head>

<body>

    <header>
        <h1>Week 2 - Advanced PHP</h1>
        <p>Full Stack Web Development - Week 2 Tutorial</p>
    </header>

    <main>

        <!-- Exercise 1: Indexed Array -->
        <h2>Exercise 1: Product Categories</h2>

        <?php

        // Create an indexed array
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        // Display categories using foreach
        foreach ($categories as $category) {
            echo "<p>$category</p>";
        }

        ?>

        <hr>

        <!-- Exercise 2: Associative Array -->
        <h2>Exercise 2: Product Details</h2>

        <?php

        // Create an associative array
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        // Display product details using associative keys
        echo "<p>Product Name: " . $product["name"] . "</p>";
        echo "<p>Price: " . $product["price"] . "</p>";
        echo "<p>Stock: " . $product["stock"] . "</p>";

        ?>

    </main>

</body>

</html>
