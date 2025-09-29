<?php

session_start();

if(isset($_POST["submit"])){
	
		$name = $_POST['name'];
		$tel = $_POST['tel'];
		$list = $_POST['list'];
		$detail = $_POST['detail'];
		$pic = $_FILES['pic']['tmp_name'];

		$image = new CURLFile($pic);

	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
	date_default_timezone_set("Asia/Bangkok");

	$sToken = "qzYn5UFiXPzGeXMO5I4BQOy0DD1lT2JwHlIR04NXwmK";
	// $sToken = "5a5mJji9ccPpMdaqp8xtcwOMIu3fCrGBKaoZlYzBwD7";
	$sMessage = "มีรายการสูญหายใหม่";
	$sMessage .= "\n Custumer Name : ".$name;
	$sMessage .= "\n Tel : ".$tel;
	$sMessage .= "\n Object : ".$list;
	$sMessage .= "\n Detail : ".$detail;

	//เตรียมข้อมูล Array
	$data = array(
		'message' => $sMessage,
		'imageFile' => $image
		// 'stickerPackageId' => '2',
		// 'stickerId' => '34'
	);

	
	$chOne = curl_init(); 
	curl_setopt( $chOne, CURLOPT_URL, "https://notify-api.line.me/api/notify"); 
	curl_setopt( $chOne, CURLOPT_SSL_VERIFYHOST, 0); 
	curl_setopt( $chOne, CURLOPT_SSL_VERIFYPEER, 0); 
	curl_setopt( $chOne, CURLOPT_POST, 1); 
	curl_setopt( $chOne, CURLOPT_POSTFIELDS, $data); 

	$headers = array( 'Content-type: multipart/form-data', 'Authorization: Bearer '.$sToken.'', );
	curl_setopt($chOne, CURLOPT_HTTPHEADER, $headers); 
	curl_setopt( $chOne, CURLOPT_RETURNTRANSFER, 1); 
	$result = curl_exec( $chOne ); 

	if ($result){
		$_SESSION['success'] = "ส่งข้อมูลสูญหายเรียบร้อย โปรดรอทางร้านติดต่อกลับภายใน 1-2 วัน";
		header("location: index.php");
	}else{
		$_SESSION['error'] = "ไม่สามารถส่งข้อมูลได้ โปรดตรวจสอบหากใส่ข้อมูลผิดพลาด";
		header("location: index.php");
	}

	//Result error 
	if(curl_error($chOne)) 
	{ 
		echo 'error:' . curl_error($chOne); 
	} 
	else { 
		$result_ = json_decode($result, true); 
		echo "status : ".$result_['status']; echo "message : ". $result_['message'];
	} 
	curl_close( $chOne );   
}
?>