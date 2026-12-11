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
<title>Using Courteous Expressions - EnglishPluz.com</title>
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
										Using Courteous Expressions</font></span><div align="center">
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
																	Being polite 
																	means being 
																	considerate 
																	and 
																	respectful 
																	of other 
																	people. A 
																	big part of 
																	being polite 
																	is using 
																	courteous 
																	expressions 
																	when talking 
																	to others.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	some 
																	courteous 
																	expressions 
																	that we can 
																	use every 
																	day to form 
																	and maintain 
																	good 
																	relationships 
																	with the 
																	people 
																	around us.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>&quot;Excuse 
																	me&quot;<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We all have 
																	used the 
																	expression 
																	&quot;excuse me&quot; 
																	at one point 
																	or another. 
																	It's one of 
																	the first 
																	expressions 
																	that we 
																	learn as 
																	children 
																	about having 
																	good 
																	manners.<br>
																	<br>
																	We use 
																	&quot;excuse me&quot; 
																	to call 
																	somebody's 
																	attention 
																	politely. 
																	Say, for 
																	example, 
																	that you 
																	want to ask 
																	for 
																	directions 
																	from a 
																	stranger. 
																	You may do 
																	it this way:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Excuse me</font><font face="Arial" style="font-size: 16pt" color="#800080">, 
																	sir, but 
																	could you 
																	tell me how 
																	to go to the 
																	park?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We also say 
																	&quot;excuse me&quot; 
																	to pass 
																	somebody in 
																	front of us 
																	or when we 
																	accidentally 
																	cut across 
																	someone 
																	else's path.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>&quot;I'm 
																	sorry&quot;<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	&quot;I'm sorry&quot; 
																	is another 
																	expression 
																	that we 
																	learn very 
																	early in 
																	life. We use 
																	it to 
																	apologize 
																	for 
																	something 
																	wrong that 
																	we've done. 
																	Here's an 
																	example:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I'm sorry</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I took your 
																	book without 
																	asking you 
																	first.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Teaching 
																	children to 
																	say &quot;I'm 
																	sorry&quot; when 
																	at fault 
																	makes them 
																	more 
																	responsible 
																	for their 
																	actions and 
																	more 
																	considerate 
																	of other 
																	people's 
																	feelings.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	&quot;I beg your 
																	pardon&quot; or 
																	&quot;Pardon me&quot;<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	You may also 
																	use &quot;I beg 
																	your pardon&quot; 
																	or &quot;pardon 
																	me&quot; to 
																	apologize 
																	politely. 
																	Here are two 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I beg your 
																	pardon.</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I didn't 
																	mean to be 
																	rude to you.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Pardon me,</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I didn't 
																	mean to step 
																	on your 
																	foot.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	&quot;Pardon me&quot; 
																	may also be 
																	used as a 
																	substitute 
																	for &quot;excuse 
																	me&quot; when 
																	calling 
																	somebody's 
																	attention:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Pardon me,</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	is there a 
																	market 
																	around here?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	We may also 
																	say &quot;pardon&quot; 
																	when we fail 
																	to hear or 
																	understand 
																	something 
																	said to us:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Pardon,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	could you 
																	please 
																	repeat what 
																	you just 
																	said?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Note that 
																	some people 
																	use &quot;I beg 
																	your pardon&quot; 
																	not to 
																	express a 
																	polite 
																	apology but 
																	to show a 
																	strong 
																	disagreement, 
																	as shown in 
																	this 
																	example:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	I beg your 
																	pardon!</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	You don't 
																	have the 
																	right to 
																	blame me for 
																	this!</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	Please...<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Saying 
																	&quot;please&quot; is 
																	also 
																	something 
																	that we 
																	learn to do 
																	at an early 
																	age. We use 
																	the word 
																	&quot;please&quot; to 
																	politely 
																	make a 
																	request. 
																	Here are 
																	some 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Please
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	text me as 
																	soon as you 
																	get there.</font><font face="Arial" style="font-size: 16pt" color="#CC0000"><br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Could you
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	please</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	pass the 
																	salad to me?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Thank You 
																	and You're 
																	Welcome<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We say 
																	&quot;thank you&quot; 
																	or &quot;thanks&quot; 
																	to people 
																	who give us 
																	something or 
																	do something 
																	good for us. 
																	It's the 
																	quickest way 
																	to show our 
																	gratitude to 
																	them. Here 
																	are some 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Thank you</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	for giving 
																	me this nice 
																	pen.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Thanks a lot</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	for letting 
																	me use your 
																	bike.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Thanks</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	for 
																	remembering 
																	my birthday.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Thank you 
																	very much</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	for helping 
																	me cook 
																	today.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	On the other 
																	hand, we say 
																	&quot;you're 
																	welcome&quot; or 
																	simply 
																	&quot;welcome&quot; 
																	whenever 
																	somebody 
																	thanks us. 
																	If someone 
																	thanks you 
																	for a gift, 
																	you may say:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	You're 
																	welcome.</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Don't 
																	mention it.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Good 
																	Morning/ 
																	Good 
																	Afternoon/ 
																	Good Evening<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We should 
																	politely 
																	greet people 
																	that we know 
																	when we meet 
																	them. Saying 
																	&quot;hello&quot; is 
																	often enough 
																	when 
																	greeting our 
																	friends.<br>
																	<br>
																	When 
																	greeting 
																	older people 
																	or people in 
																	authority, a 
																	more polite 
																	or formal 
																	greeting 
																	would be 
																	&quot;good 
																	morning&quot;, 
																	&quot;good 
																	afternoon&quot;, 
																	or &quot;good 
																	evening&quot;, 
																	depending on 
																	the time of 
																	the day.<br>
																	<br>
																	Here are 
																	some 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Good 
																	morning,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Mrs. Castro. 
																	Is Tommy 
																	with you?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Good 
																	afternoon,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Dr. Cruz. 
																	I'm here for 
																	my dental 
																	appointment.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Good 
																	evening,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	sir. May I 
																	please speak 
																	with Gina?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We may 
																	respond with 
																	the same 
																	greeting 
																	when 
																	somebody 
																	greets us 
																	this way. 
																	Thus, we may 
																	also say 
																	&quot;good 
																	morning&quot; 
																	when 
																	somebody 
																	greets us 
																	&quot;good 
																	morning&quot;.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#0000CC">
																	How are you?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We may also 
																	use the 
																	courteous 
																	expressions 
																	&quot;how do you 
																	do&quot; or &quot;how 
																	are you&quot; to 
																	politely 
																	greet people 
																	that we 
																	meet. Here 
																	are two 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	How do you 
																	do,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Mr. Santos? 
																	It's nice to 
																	see you 
																	here.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	How are you,</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Brenda? We 
																	haven't met 
																	in a long 
																	time.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A polite 
																	response to 
																	either of 
																	these 
																	greetings is 
																	&quot;I'm fine, 
																	thank you. 
																	How about 
																	you?&quot;<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>May I...<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We should 
																	use the 
																	phrase &quot;may 
																	I&quot; when 
																	politely 
																	asking for 
																	permission.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May I</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	go to the 
																	comfort 
																	room, Miss 
																	Reyes?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May I</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	use your 
																	telephone, 
																	sir?</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	We also use 
																	the word 
																	&quot;may&quot; to 
																	politely 
																	grant 
																	permission, 
																	as shown in 
																	this 
																	example:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Sure, Ricky. 
																	You
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	may</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	use our 
																	telephone.</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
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