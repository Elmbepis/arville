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
<title>Forming Sentences to Make Requests - EnglishPluz.com</title>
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
										Forming Sentences<br>
										to Make Requests</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In the 
																	previous 
																	lesson, we 
																	learned how 
																	to construct 
																	sentences to 
																	ask 
																	permission. 
																	In this 
																	lesson, we 
																	will learn 
																	how to 
																	construct 
																	sentences to 
																	make 
																	requests.<br>
																	<br>
																	Making a 
																	request 
																	means asking 
																	another 
																	person to do 
																	something 
																	for you. As 
																	such, 
																	sentences 
																	that make a 
																	request are 
																	generally in 
																	the second 
																	person (and 
																	therefore 
																	use the 
																	subject 
																	'you').<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Using 
																	Modal Verbs 
																	to Make 
																	Requests<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The use of 
																	modal verbs 
																	to make 
																	requests is 
																	very similar 
																	to the use 
																	of modal 
																	verbs to ask 
																	permission. 
																	The three 
																	modals 
																	commonly 
																	used for 
																	making 
																	requests are 
																	could, can, 
																	and may. 
																	Let's look 
																	at some 
																	examples to 
																	see how 
																	they're 
																	used.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Using 
																	'Could'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Based on 
																	traditional 
																	English 
																	grammar 
																	rules, we 
																	should use 
																	'could' 
																	instead of 
																	'can' when 
																	making a 
																	request.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you please 
																	bake a cake 
																	for 
																	tomorrow's 
																	party?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above used 
																	the modal 
																	verb 'could' 
																	to ask the 
																	second 
																	person (you) 
																	to bake a 
																	cake. 
																	'Could' is a 
																	helping verb 
																	so it was 
																	used with 
																	another 
																	verb: 
																	'bake'.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'could' to 
																	make a 
																	request in 
																	the second 
																	person:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you please 
																	hand me that 
																	wrench?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you bring 
																	your small 
																	brother to 
																	the zoo this 
																	weekend?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's an 
																	example of a 
																	sentence 
																	that uses 
																	'could' to 
																	ask 
																	permission 
																	in the first 
																	person:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	we ask you 
																	to look 
																	after our 
																	dog while 
																	we're away?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Using 
																	'Can'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Nowadays, 
																	more and 
																	more people 
																	are using 
																	'can' 
																	instead of 
																	'could' to 
																	make a 
																	request 
																	because it 
																	sounds less 
																	formal.<br>
																	<br>
																	Here are 
																	examples of 
																	sentences 
																	that use 
																	'can' to 
																	make a 
																	request in 
																	the second 
																	person:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you please 
																	fix our 
																	broken fence 
																	before noon?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you buy some 
																	fruits from 
																	the market?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here's an 
																	example of a 
																	sentence 
																	that uses 
																	'can' to ask 
																	permission 
																	in the first 
																	person:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I ask you to 
																	help me 
																	finish this 
																	report?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Using 
																	'May'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	We use the 
																	modal verb 
																	'may' when 
																	making 
																	requests in 
																	the first 
																	person. The 
																	sentence 
																	formed 
																	therefore 
																	starts 
																	either with 
																	'may I' or 
																	'may we'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I have a 
																	glass of 
																	water 
																	please?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Using 'may' 
																	to make a 
																	request 
																	sounds more 
																	polite and 
																	formal than 
																	using 'can' 
																	or 'could'. 
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'may' to 
																	make a 
																	request:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I have 
																	another 
																	slice of 
																	cake please?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I ask you to 
																	deliver this 
																	package to 
																	Rick?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	we request 
																	you to sing 
																	one more 
																	song?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Using 
																	Other 
																	Phrases to 
																	Make 
																	Requests<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	There are 
																	other ways 
																	to form 
																	sentences 
																	that make a 
																	request. 
																	Let's look 
																	at some 
																	examples.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Do you mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	taking off 
																	your mask 
																	here?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Would you 
																	mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	bringing 
																	this box 
																	inside the 
																	house?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Would it be 
																	possible for 
																	you</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	to replace 
																	this 
																	defective 
																	battery for 
																	free?<br>
																	<br>
																	4.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Would you be 
																	kind enough</font><font face="Arial" style="font-size: 16pt" color="#333333">
																	to take a 
																	photo of our 
																	family?</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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