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
    <link rel="stylesheet" href="/My-first-php/css/dashboard.css">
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
    <nav>
        <img src="/My-first-php/assets/download-removebg-preview.png" alt="profileIcon" width="80rem">
        <div class="logout">
            <a href="/My-first-php/page/login.php">Log out</a>
        </div>
    </nav>
    <div class="dashboarduser">
        <h1 class="h1info">Info</h1>
        <div class="info">
            <img src="/My-first-php/assets/download-removebg-preview.png" alt="profileIcon" width="200rem">
            <div class="userinfo">
                <p>ID : <?php echo $id ?></p>
                <p>NAME : <?php echo $name ?></p>
                <p>EMAIL : <?php echo $email ?></p>
            </div>
        </div>
        <div class="edit">
            <h1 class="h1edit">Edits</h1>
            <div class="inputedit">
                <input id="newname" type="text" placeholder="new name"/>
                <input id="newemail" type="text" placeholder="new email"/>
                <button class="savebutton" onclick="changeUserData()">Save Changes</button>
            </div>
        </div>
        <div>
            <h1 class="h1del">Delete account</h1>
            <div class="delete">
                <p>This will delete all your personal information. So do it with cautions.</p>
                <button class="delbutton" onclick="deleteAccount()">Delete Account</button>
            </div>
        </div>
    </div>
</body>
</html>