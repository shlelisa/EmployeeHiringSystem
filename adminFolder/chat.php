<?php
// Start the session
session_start();
include("connection.php");

if( $_SESSION['alogin']==0 && $_SESSION['arole']=="user"){
	header("location:../login.php");
	exit();
}





$mess = "";
$recieverName = "";
$senderName = "";

$recieverPhoto = "";
$senderPhoto = "";

$sender="";
$reciever="";

if(isset($_GET['id'])){
	$id=$_GET['id'];
	
	
	$updateChat=mysqli_query($conn,"UPDATE chat SET see='yes' WHERE id='$id'");
	
	if($updateChat)
	{
		
	}else{
		$mess = mysqli_error($updateChat);
	}
}





// Check if session variables are set
if ( $_SESSION['getSender'] !=0 && $_SESSION['getReciever']!=0) {
    $sender = $_SESSION['getSender'];
    $reciever = $_SESSION['getReciever'];

    // Fetch receiver's information
    $reciverN = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$reciever'");
    if ($reciverN) {
        $getRecieverName = mysqli_fetch_array($reciverN);
        $recieverName = $getRecieverName['fname'] . " " . $getRecieverName['lname'];
        $recieverPhoto = $getRecieverName['photo'];
    } else {
        $mess = mysqli_error($reciverN);
    }

    // Fetch sender's information
    $senderN = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$sender'");
    if ($senderN) {
        $getSenderName = mysqli_fetch_array($senderN);
        $senderName = $getSenderName['fname'] . " " . $getSenderName['lname'];
        $senderPhoto = $getSenderName['photo'];
    } else {
        $mess = mysqli_error($senderN);
    }
} else {
    $message = "Session not set";
}

// Handle form submission
if (isset($_POST['send']) && $_SESSION['getSender'] !=0 && $_SESSION['getReciever'] !=0 ) {
	
    $sender = $_SESSION['getSender'];
    $reciever = $_SESSION['getReciever'];
    $answer = $_POST['answer'];

    $insertAnswer = mysqli_query($conn, "INSERT INTO chat(sender, reciever, message, see, user_id, sent, recieved) VALUES('$reciever', '$sender', '$answer', 'no', '$reciever', 'yes', 'no')");
    if ($insertAnswer) {
        // Success message (optional)
    } else {
        $mess = mysqli_error($insertAnswer);
    }
} 

// Fetch messages
$selectMess = mysqli_query($conn, "SELECT * FROM chat WHERE (sender='$sender' AND reciever='$reciever') OR (sender='$reciever' AND reciever='$sender') ORDER BY id ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat</title>
    <style>
        body { background: #eee; }
        .chat-list { padding: 0; font-size: .8rem; }
        .chat-list li { margin-bottom: 10px; overflow: auto; color: #ffffff; }
        .chat-list .chat-img { float: left; width: 48px; }
        .chat-list .chat-img img { border-radius: 50px; width: 100%; }
        .chat-list .chat-message { border-radius: 50px; background: #5a99ee; display: inline-block; padding: 10px 20px; position: relative; }
        .chat-list .chat-message:before { content: ""; position: absolute; top: 15px; width: 0; height: 0; }
        .chat-list .chat-message h5 { margin: 0 0 5px 0; font-weight: 600; line-height: 100%; font-size: .9rem; }
        .chat-list .chat-message p { line-height: 18px; margin: 0; padding: 0; }
        .chat-list .chat-body { margin-left: 20px; float: left; width: 70%; }
        .chat-list .in .chat-message:before { left: -12px; border-bottom: 20px solid transparent; border-right: 20px solid #5a99ee; }
        .chat-list .out .chat-img { float: right; }
        .chat-list .out .chat-body { float: right; margin-right: 20px; text-align: right; }
        .chat-list .out .chat-message { background: #fc6d4c; }
        .chat-list .out .chat-message:before { right: -12px; border-bottom: 20px solid transparent; border-left: 20px solid #fc6d4c; }
        .card .card-header:first-child { border-radius: 0.3rem 0.3rem 0 0; }
        .card .card-header { background: #17202b; border: 0; font-size: 1rem; padding: .65rem 1rem; position: relative; font-weight: 600; color: #ffffff; }
        .content { margin-top: 40px; }
        .container { display: flex; align-items: center; justify-content: space-between; margin: 10px 10px; }
        .container input[type="text"], .container input[type="submit"] { padding: 5px; width: 100%; border-radius: 5px; font-size: 30px; color: black; background-color: white; margin: 30px 10px; }
    </style>
</head>
<body>
<div style="background-color:white; width:500px; margin:10px 30%" class="container content">
    <div style="width:500px;" class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card">
                <div class="card-header">
				Chat
				
				<a style="margin-left:150px;text-decoration:none; color:white; align:right" href="job.php">Back to Home</a>
				
				</div>

                <form method="post" action="chat.php">
                    <div class="card-body height3">
                        <ul class="chat-list">
                            <?php while($row = mysqli_fetch_array($selectMess)): ?>
                                <?php if($row['sender'] == $sender): ?>
                                    <li class="out">
                                        <div class="chat-img">
                                            <img alt="Avatar" src="https://bootdey.com/img/Content/avatar/avatar1.png">
                                        </div>
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <h5><?php echo $senderName; ?></h5>
                                                <p><?php echo $row['message']; ?></p>
                                            </div>
                                        </div>
                                    </li>
                                <?php else: ?>
                                    <li class="in">
                                        <div class="chat-img">
                                            <img alt="Avatar" src="https://bootdey.com/img/Content/avatar/avatar6.png">
                                        </div>
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <h5><?php echo $recieverName; ?></h5>
                                                <p><?php echo $row['message']; ?></p>
                                            </div>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </ul>

                        <div class="container">
                            <input type="hidden" name="sender" value="<?php echo $reciever; ?>">
                            <input type="hidden" name="reciever" value="<?php echo $sender; ?>">
                            <textarea type="text" pattern="^\s*(\S\s*){1,}$" style="width:100%" name="answer" placeholder="write here"></textarea>
                            <input type="submit" style="color:white; background-color:green;width:80px" name="send" value="send">
                        </div>

                        <?php echo $mess; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
