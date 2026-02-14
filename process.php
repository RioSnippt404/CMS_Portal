<?php

session_start();
include("./db.php");


if (isset($_POST['register'])) {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $username = mysqli_real_escape_string($connection, $username);
        $password = mysqli_real_escape_string($connection, $password);

        $sql_get_loginInfo = "SELECT * FROM loginInfo";
        $result = mysqli_query($connection, $sql_get_loginInfo);

        $sql_post_loginInfo = "INSERT INTO loginInfo (username,password)
                             VALUES ('$username','$password')";

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                while ($data = mysqli_fetch_assoc($result)) {

                    if ($data['username'] == $username ) {
                        echo "<p class='text-center text-red-600 mt-10'>username or password is alredy taken</p>";
                        header("Location: ./login.php");
                        exit;
                    }
                }

                mysqli_query($connection,$sql_post_loginInfo);
                 header("Location: ./login.php");
                 exit;
            }

            else{
                mysqli_query($connection,$sql_post_loginInfo);
                header("Location:./login.php");
                exit;
            }
        }
    }
    else{
        echo "gayyyy";
    }
} 

else if (isset($_POST['login'])) {

    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $username = mysqli_real_escape_string($connection, $username);
        $password = mysqli_real_escape_string($connection, $password);

        $sql_get_loginInfo = "SELECT * FROM loginInfo WHERE username='$username'";
        $result = mysqli_query($connection, $sql_get_loginInfo);
        if(mysqli_num_rows($result)==0){
            echo "user does not exist";
            session_abort();
            header("Location:./login.php");
        }
        else{
            $data=mysqli_fetch_assoc($result);
            if($data['password']==$password){
                $_SESSION['userID']=$data['userID'];
                header("Location: admin/index.php?error=title");
                exit;
            }
            else{
                echo "password is incorrect";
                 header("Location:./login.php");
                exit;
            }
        }


        
    }else{ echo "gayyyyy";}


    
} 

else if (isset($_POST['submit'])) {

    $title   = trim($_POST['title']);
    $summary = trim($_POST['summary']);
    $content = trim($_POST['content']);
    $date    = $_POST['date'];
    $userID  =$_SESSION['userID'];

    if (empty($title)) {
        header("Location: admin/admin.php?error=title");
        exit;
    }

    if (empty($summary)) {
        header("Location: admin/admin.php?error=summary");
        exit;
    }

    if (empty($content)) {
        header("Location: admin/admin.php?error=content");
        exit;
    }

    $title   = mysqli_real_escape_string($connection, $title);
    $summary = mysqli_real_escape_string($connection, $summary);
    $content = mysqli_real_escape_string($connection, $content);
    $date    = mysqli_real_escape_string($connection, $date);

    $sql = "INSERT INTO post (date,title,summary,content,userID)
            VALUES ('$date','$title','$summary','$content','$userID')";

    mysqli_query($connection, $sql);

    header("Location: admin/index.php?success=1");
    exit;
} 

else if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $summary = mysqli_real_escape_string($connection, $_POST['summary']);
    $content = mysqli_real_escape_string($connection, $_POST['content']);
    $date = mysqli_real_escape_string($connection, $_POST['date']);
    $sql = "
UPDATE post 
SET 
    title='$title',
    summary='$summary',
    content='$content',
    date='$date'
WHERE id = $id
";

    if (!empty($title) && !empty($summary) && !empty($content) && !empty($date)) {
        mysqli_query($connection, $sql);
        header("Location: admin/index.php");
    }
}
