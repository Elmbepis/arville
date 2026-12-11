<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
 	require '../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	if ($pass==$validpass0){$grd=0;}			
	if ($pass==$validpass1){$grd=1;}			
	if ($pass==$validpass2){$grd=2;}			
	if ($pass==$validpass3){$grd=3;}			
	if ($pass==$validpass4){$grd=4;}			
	if ($pass==$validpass5){$grd=5;}			
	if ($pass==$validpass6){$grd=6;}			
	if ($pass==$validpass7){$grd=7;}			
	if ($pass==$validpass8){$grd=8;}			
	if ($pass==$validpass9){$grd=9;}			
	if ($pass==$validpass10){$grd=10;}			
	
	if (
		$pass != $validpass0 and $pass != $validpass1 and $pass != $validpass2 and $pass != $validpass3 and $pass != $validpass4 and $pass != $validpass5 
		and $pass != $validpass6 and $pass != $validpass7 and $pass != $validpass8 and $pass != $validpass9 and $pass != $validpass10
		) 
		
	{
	header("Location: /logout.php"); 
	}
	
	
}
//if there is no cookie, require a log-in
else
	{
	header("Location: /login.php"); 
	}
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Nouns - EnglishPluz.com</title>
<script language="JavaScript">
<!--
function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
}

function FP_getObjectByID(id,o) {//v1.0
 var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id);
 else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el;
 if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c)
 for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; }
 f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements;
 for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } }
 return null;
}
// -->
</script>
</head>

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="/home-english.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table32">
					<tr>
						<td>
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table51">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Modal Verbs</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Modal verbs, 
																	or modals, 
																	are helping 
																	or auxiliary 
																	verbs that 
																	express any 
																	of the 
																	following:<br>
																	<br>
																	- likelihood<br>
																	- ability or 
																	capacity<br>
																	- necessity<br>
																	- request<br>
																	- permission<br>
																	- suggestion 
																	or advice<br>
																	<br>
																	Modal verbs 
																	include 
																	'can', 
																	'could', 
																	'may', 
																	'might', 
																	'must', 
																	'shall', 
																	'should', 
																	'will', and 
																	'would'.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Can, 
																	Could<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Express 
																	Ability<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'can' and 
																	'could' are 
																	used to 
																	express 
																	ability. 
																	'Can' is 
																	used for 
																	present and 
																	future 
																	tenses while 
																	'could' is 
																	used for the 
																	past tense.<br>
																	<br>
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'can' and 
																	'could' to 
																	express 
																	ability:<br>
																	<br>
																	1. Karina
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	ride a 
																	motorcycle.<br>
																	<br>
																	2. Our 
																	neighbor
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	speak French 
																	fluently.<br>
																	<br>
																	3. I
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	climb trees 
																	when I was 
																	in grade 
																	school.<br>
																	<br>
																	4. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	sell this to 
																	anyone ten 
																	years ago.<br>
																	<br>
																	The verb 
																	'be' plus 
																	the phrase 
																	'able to' 
																	may also be 
																	used as a 
																	modal for 
																	expressing 
																	ability. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	this modal 
																	phrase to 
																	express 
																	ability:<br>
																	<br>
																	1. Domeng
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	was able to</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	visit Carrie 
																	in the 
																	hospital 
																	yesterday.<br>
																	<br>
																	2. They
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	were able to</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	finish the 
																	project last 
																	night.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Express 
																	Possibility<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Can' and 
																	'could' are 
																	also used to 
																	express 
																	possibility. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'can' and 
																	'could' for 
																	this 
																	purpose:<br>
																	<br>
																	1. He's here 
																	so he
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	see you 
																	right now.<br>
																	<br>
																	2. The 
																	scientists
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be right 
																	about this.<br>
																	<br>
																	3. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	fly to China 
																	next week if 
																	you want.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Speculate<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Could' is 
																	the 
																	conditional 
																	tense of 
																	'can'. As 
																	such, it may 
																	be used to 
																	speculate 
																	about 
																	something. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'could' for 
																	speculating:<br>
																	<br>
																	1. The 
																	hikers
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be lost 
																	somewhere in 
																	the jungle.<br>
																	<br>
																	2. Gary
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be on a bus 
																	to Cavite 
																	right now.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Give 
																	or Ask for 
																	Permission<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Can' and 
																	'could' are 
																	also used to 
																	give or ask 
																	for 
																	permission. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'can' and 
																	'could' to 
																	give or ask 
																	for 
																	permission:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you lend me 
																	a hundred 
																	pesos?<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	borrow my 
																	bicycle 
																	tomorrow.<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	I talk to 
																	your sister 
																	please?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Suggestion<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Can' and 
																	'could' are 
																	also used to 
																	make a 
																	suggestion. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'can' and 
																	'could' to 
																	suggest:<br>
																	<br>
																	1. If you 
																	want, we
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	can</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	go there 
																	right now.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	could</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	go to the 
																	Mind Museum 
																	tomorrow.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>May, 
																	Might<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Permit 
																	or Prohibit<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modal 
																	'may' is 
																	used to 
																	express 
																	permission 
																	or 
																	prohibition 
																	in a formal 
																	way. Here 
																	are examples 
																	of sentences 
																	that use 
																	'may' to 
																	permit or 
																	prohibit 
																	formally:<br>
																	<br>
																	1. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	take your 
																	break now.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	not wear 
																	slippers to 
																	work.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Polite 
																	Request<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'May' is 
																	also used to 
																	make a 
																	polite 
																	request. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'may' to do 
																	this:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	I bring this 
																	umbrella 
																	with me?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	we please 
																	use this 
																	room for our 
																	rehearsal?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	To Express 
																	Possibility<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'may' and 
																	'might' are 
																	used to 
																	express 
																	possibility 
																	or 
																	impossibility. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'may' or 
																	'might' for 
																	this 
																	purpose:<br>
																	<br>
																	1. I
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	go out with 
																	Elsa for 
																	dinner 
																	tonight.<br>
																	<br>
																	2. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	might</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	need to 
																	switch 
																	places later 
																	on.<br>
																	<br>
																	3. Luis
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	not make it 
																	to the party 
																	tonight.<br>
																	<br>
																	4. Our 
																	clients
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	might</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	not push 
																	through with 
																	the project.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Suggestion<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'may' and 
																	'might' are 
																	also used to 
																	make a 
																	suggestion, 
																	especially 
																	in the 
																	absence of 
																	better 
																	alternatives. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'may' or 
																	'might' in 
																	this manner:<br>
																	<br>
																	1. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	want to try 
																	their 
																	grilled 
																	tuna.<br>
																	<br>
																	2. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	might</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	as well go 
																	with them to 
																	the movies 
																	tonight.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Shall, 
																	Should, 
																	Ought to<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Should' is 
																	the 
																	conditional 
																	tense of 
																	'shall'. 
																	Occasionally 
																	it is also 
																	used as the 
																	past tense 
																	of 'shall'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Suggestion<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'shall' and 
																	'should' are 
																	used to make 
																	a suggestion 
																	politely. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'shall' and 
																	'should' for 
																	this 
																	purpose:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Shall
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	we go for a 
																	walk in the 
																	garden?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Shouldn't</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	we tell our 
																	teacher what 
																	really 
																	happened?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#800080">
																	To Offer 
																	Assistance<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Shall' and 
																	'should' are 
																	also used to 
																	offer 
																	assistance 
																	politely. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'shall' and 
																	'should' to 
																	do this:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Shall</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	I make more 
																	coffee for 
																	the guests?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	I call your 
																	doctor now?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Prediction<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Shall' and 
																	'should' are 
																	also used to 
																	make a 
																	prediction. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'shall' and 
																	'should' to 
																	predict:<br>
																	<br>
																	1. The van
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be here any 
																	minute now.<br>
																	<br>
																	2. Our team
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	shall</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	win the 
																	contest with 
																	or without 
																	Joey.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Express an 
																	Expectation<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Should' is 
																	also used to 
																	express an 
																	expectation. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'should' for 
																	this 
																	purpose:<br>
																	<br>
																	1. Delfin's 
																	report
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be ready by 
																	this 
																	afternoon.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	be present 
																	in our 
																	important 
																	meeting 
																	tomorrow.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#800080">
																	To Give 
																	Advice<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Should' is 
																	also used to 
																	give advice. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'should' for 
																	this 
																	purpose:<br>
																	<br>
																	1. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	read that 
																	document 
																	first before 
																	signing it.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	should</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	have that 
																	wound 
																	checked by a 
																	doctor.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Must, 
																	Need to, 
																	Have to<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Express a 
																	Necessity or 
																	Requirement<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'must', 
																	'need to', 
																	and 'have 
																	to' are used 
																	to express a 
																	necessity or 
																	a 
																	requirement. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'should' for 
																	this 
																	purpose:<br>
																	<br>
																	1. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	must</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	fill out 
																	this 
																	application 
																	form to get 
																	a loan.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	need to</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	have a 
																	passport to 
																	travel 
																	abroad.<br>
																	<br>
																	3. The 
																	senior 
																	students
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	have to</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	complete 
																	these 
																	requirements 
																	in order to 
																	graduate.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Prohibit<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modal 
																	'must' in 
																	negative 
																	form may be 
																	used to 
																	prohibit or 
																	forbid 
																	something 
																	strongly. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'must not' 
																	and 'must 
																	never' for 
																	this 
																	purpose:<br>
																	<br>
																	1. We
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	must not</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	even try to 
																	cross this 
																	river on 
																	this raft.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	must never</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	drive over 
																	the speed 
																	limit in 
																	this city.<br>
																	<br>
																	3. Gerald
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	mustn't</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	abandon his 
																	post no 
																	matter what 
																	happens.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Persuade or 
																	Convince<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modal 
																	'must' may 
																	also be used 
																	to persuade 
																	or convince. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'must' for 
																	this 
																	purpose:<br>
																	<br>
																	1. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	must</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	try this 
																	sauce with 
																	the duck.<br>
																	<br>
																	2. You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	must</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	wear this 
																	lovely suit 
																	to that 
																	event.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Will, 
																	Would<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Would' is 
																	the 
																	conditional 
																	tense of 
																	'will'. 
																	Occasionally 
																	it is also 
																	used as the 
																	past tense 
																	of 'will'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To 
																	Express 
																	Willingness<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'will' and 
																	'would' are 
																	used to 
																	express 
																	willingness 
																	to do 
																	something. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'will' and 
																	'would' for 
																	this 
																	purpose:<br>
																	<br>
																	1. I
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	will</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	drive you 
																	around the 
																	city while 
																	you're here.<br>
																	<br>
																	2. Uncle Hal
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	would</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	have a word 
																	with those 
																	boys if they 
																	tease you.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>To Make a 
																	Polite 
																	Request<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The modals 
																	'will' and 
																	'would' are 
																	used to make 
																	a request 
																	politely. 
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'will' and 
																	'would' to 
																	do this:<br>
																	<br>
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Will</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you please 
																	help me lift 
																	this box?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Would</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	you solve 
																	this math 
																	problem with 
																	me?</font></p>
												<p style="margin: 0 80px">
												&nbsp;</p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font>
										</div>
										</td>
									</tr>
								</table>
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td bgcolor="#0086CE">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#FFFFFF">
            Copyright&nbsp; 2010
        </font><b><font face="Arial" color="#365669">
        	<a href="/home-english.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>