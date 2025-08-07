<?php 
 	class Package{

 		public function getErrorMessage($error){
 			$msg= strtoupper($error['type']) .' !!! \n'; //strtoupper pur mettre le type en majuscule;
 			$msg= $msg. '***********\n';
 			$msg= $msg. $error['message'] . '\n';

 			echo '<script type="text/javascript">';
 			echo 'alert("'. $msg.'");';
 			echo '</script>';
 		}

 		// public function encodeData($data){
 		// 	return base64_encode(date);
 		// }

 		// public function decodeData($data){
 		// 	return base64_decode(date);
 		// }
 	}

	
 ?>