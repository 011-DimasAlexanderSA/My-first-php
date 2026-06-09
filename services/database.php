<?php
    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "user"
    );

    $create_table =  "CREATE table users(
            id INT AUTO_INCREMENT PRIMARY KEY,
            name TEXT,
            email TEXT,
            password TEXT
        )";
