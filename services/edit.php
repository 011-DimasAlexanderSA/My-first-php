<?php
    include_once 'database.php';
    
    $raw_json =  file_get_contents("php://input");
    $data = json_decode($raw_json, true);

    if($result = mysqli_query($conn,
        "UPDATE users SET 
        name = '".$data["name"].
        "', email = '".$data["email"].
        "' WHERE id = ".$data['id'])){

          echo json_encode([
            'success' => true,
            'msg' => "edit success"
        ]);
    }else{
        echo json_encode([
            'success' => true,
            'msg' => "edit failed"
        ]);   
    }

    exit;