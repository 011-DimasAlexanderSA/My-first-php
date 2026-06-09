<?php
    include_once 'database.php';

    function create_user($name, $email, $password){
        global $conn;
        $password = password_hash($password, PASSWORD_BCRYPT);
        return mysqli_query($conn,"INSERT INTO users(name, email, password) VALUES('$name','$email', '$password')");
    }

    function authentication($name, $password){
        global $conn;
        if (!($user_data = mysqli_query($conn, "SELECT name,password FROM users"))){
            return [
                    "success" => false,
                    "msg" => "database error"
                ];
        }


        while ($each_row = mysqli_fetch_assoc($user_data)){
            if ($each_row['name'] !== $name){
                continue ;
            };
            if (password_verify($password, $each_row['password'])){
                return  [
                        "success" => true,
                        "msg" => "login success"
                    ];  
            }

            return [
                    "success" => false,
                    "msg" => "login gagal , check password"
                ];
        }
    }

    if($_POST['form_type'] === "signup"){
        $name = $_POST['nama'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if(create_user($name,$email,$password)){
            header("Location: /My-first-php/page/login.php");
            exit;
        }
            
        header("Location: /My-first-php/page/error.php?error=".urlencode(mysqli_error($conn)));
        exit;
    }

    if($_POST['form_type'] === "login"){
        $name = $_POST['nama'];
        $password = $_POST['password'];

        if(authentication($name,$password)['success']){
            header("Location: /My-first-php/page/dashboard.php?name=".urlencode($name));
            exit;
        }

        header("Location: /My-first-php/page/login.php");
    }



