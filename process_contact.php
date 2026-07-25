<?php

include 'includes/database.php';

// ===============================
// Check Form Submission
// ===============================

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // ===============================
    // Validation
    // ===============================

    if(empty($name) || empty($email) || empty($subject) || empty($message)){

        die("All fields are required.");

    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){

        die("Invalid Email Address.");

    }

    // ===============================
    // Insert Query
    // ===============================

    $sql = "INSERT INTO contacts(full_name,email,subject,message)
            VALUES(?,?,?,?)";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param($stmt,"ssss",$name,$email,$subject,$message);

    if(mysqli_stmt_execute($stmt)){

        echo "

        <!DOCTYPE html>

        <html>

        <head>

        <title>Success</title>

        <style>

        body{

        background:#08111f;

        display:flex;

        justify-content:center;

        align-items:center;

        height:100vh;

        font-family:Poppins,sans-serif;

        color:white;

        }

        .box{

        width:450px;

        background:#111827;

        padding:40px;

        border-radius:20px;

        text-align:center;

        box-shadow:0 0 30px rgba(0,212,255,.3);

        }

        a{

        display:inline-block;

        margin-top:25px;

        padding:14px 35px;

        background:#00d4ff;

        color:#111827;

        text-decoration:none;

        border-radius:40px;

        font-weight:bold;

        }

        </style>

        </head>

        <body>

        <div class='box'>

        <h1>Message Sent Successfully 🎉</h1>

        <p>

        Thank you for contacting me.

        I will get back to you soon.

        </p>

        <a href='index.php'>

        Back to Portfolio

        </a>

        </div>

        </body>

        </html>

        ";

    }

    else{

        echo "Database Error.";

    }

    mysqli_stmt_close($stmt);

}

mysqli_close($conn);

?>