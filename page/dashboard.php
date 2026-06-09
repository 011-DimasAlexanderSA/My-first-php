<?php 
    include_once "../services/database.php";

    $user_data = mysqli_query($conn, "SELECT id,name,email FROM users");

    while($each_row = mysqli_fetch_assoc($user_data)){
        $name = $each_row['name'];
        $email = $each_row['email'];
        $id = $each_row['id'];
        if($name === $_GET['name']){
            break;
        };
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <script>
       async function deleteAccount(){
        const raw_data = await fetch("/My-first-php/services/delete.php",{
            method: 'DELETE',
            headers: {"Content-Type" : 'application/json'},
            body : JSON.stringify({
                id: "<?php echo $id ?>",
                name: "<?php echo $name ?>"
            })
        });

        const data = await raw_data.json();
        console.log(data)
        alert(data.msg);
        if (!data.success){
            return 
        }

        window.location.replace("/My-first-php/page/register.php");
       }
        

       async function changeUserData(){
        const newname = document.getElementById('newname');
        const newemail = document.getElementById('newemail');

        const raw_data = await fetch("/My-first-php/services/edit.php",{
            method : "PUT",
            headers: {"Content-Type" : 'application/json'},
            body : JSON.stringify({
                id : '<?php echo $id; ?>',
                name : newname.value || '<?php echo $name; ?>',
                email : newemail.value || '<?php echo $email; ?>'
            })
        });

        const data = await raw_data.json();

        newname.value = "";
        newemail.value = "";

        alert(data.msg);
        if (!data.success){
            return 
        }

        window.location.reload();


       }
    </script>
    <ul>
        <li>ID - <?php echo $id ?></li>
        <li>NAME - <?php echo $name ?></li>
        <li>EMAIL - <?php echo $email ?></li>
    </ul>

    <button onclick="deleteAccount()">delete account</button>

    <div>
        <input id="newname" type="text" placeholder="new name"/>
        <input id="newemail" type="text" placeholder="new email"/>
        <button onclick="changeUserData()">save changes</button>
    </div>
</body>
</html>