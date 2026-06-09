<?php 
    include_once 'database.php';

    $raw_json =  file_get_contents("php://input");
    $data = json_decode($raw_json, true);

    if($result = mysqli_query($conn,"DELETE FROM users WHERE id = ".$data['id'])){
        echo json_encode([
            'success' => true,
            'msg' => "delete success"
        ]);
    }else{
        echo json_encode([
            'success' => true,
            'msg' => "delete failed"
        ]);   
    }

    exit;
