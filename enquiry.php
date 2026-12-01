<?php
session_start();
function finish($message){$_SESSION['notice']=$message;header('Location: index.php#enquiry',true,303);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf']??'invalid',$_POST['csrf']))finish('Session expired. Please try again.');
function field($key){return is_string($_POST[$key]??null)?trim($_POST[$key]):'';}
$name=field('name');$phone=field('phone');$email=field('email');$class=field('class');$message=field('message');
if(!$name||strlen($name)>100||!preg_match('/^[0-9+ ()-]{10,18}$/D',$phone)||strlen(preg_replace('/\D/','',$phone))<10||($email!==''&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150))||!in_array($class,['6–8','9–10','11–12'],true)||strlen($message)>1000||field('consent')!=='1')finish('Please check the form fields and try again.');
if(time()-($_SESSION['last_enquiry']??0)<30)finish('Please wait before submitting another enquiry.');
try { $pdo=require __DIR__.'/db.php'; $stmt=$pdo->prepare('INSERT INTO enquiries (guardian_name,phone,email,class_group,message,consent) VALUES (?,?,?,?,?,1)');$stmt->execute([$name,$phone,$email?:null,$class,$message]);$_SESSION['last_enquiry']=time();$_SESSION['csrf']=bin2hex(random_bytes(32));finish('Thank you! Your enquiry has been received.'); } catch(Throwable $e){error_log('MAKS enquiry storage failed');finish('Unable to save your enquiry right now. Please call or WhatsApp us.');}
