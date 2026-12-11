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
<title>Facts and Opinions - EnglishPluz.com</title>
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
										Facts and Opinions</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In our 
																	previous 
																	lesson, we 
																	learned how 
																	to 
																	distinguish 
																	reality from 
																	fantasy. In 
																	this lesson, 
																	we will 
																	learn how to 
																	distinguish 
																	facts from 
																	opinions.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>
																	Definition 
																	of 'Fact'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A fact is a 
																	statement 
																	that is 
																	known to be 
																	true. It 
																	agrees with 
																	reality and 
																	can be 
																	proven to be 
																	true by 
																	evidence. 
																	Thus, any 
																	statement 
																	that could 
																	not be 
																	verified by 
																	evidence is 
																	not 
																	considered a 
																	fact.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Earth 
																	rotates on 
																	its axis and 
																	revolves 
																	around the 
																	sun.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	statement 
																	above is a 
																	fact because 
																	it had long 
																	been 
																	verified by 
																	scientists 
																	who had 
																	studied 
																	Earth's 
																	movements.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>
																	Definition 
																	of 'Opinion'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An opinion 
																	is a 
																	thought, 
																	belief, or 
																	judgment 
																	about 
																	something. 
																	Unlike a 
																	fact, an 
																	opinion 
																	isn't always 
																	true. It 
																	also 
																	couldn't 
																	always be 
																	proven.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Michael 
																	Jordan is 
																	the best 
																	basketball 
																	player of 
																	all time.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	statement 
																	above is an 
																	opinion 
																	because not 
																	everyone 
																	would agree 
																	with it. 
																	Also, 
																	there's no 
																	universally 
																	acceptable 
																	way to prove 
																	it.<br>
																	<br>
																	The table 
																	below shows 
																	more 
																	examples of 
																	facts and 
																	opinions. 
																	Study these 
																	examples and 
																	try to see 
																	what 
																	distinguishes 
																	one from the 
																	other.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Examples of 
																	Facts and 
																	Opinions</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="43%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													Facts</span></td>
													<td width="43%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													Opinions</span></td>
												</tr>
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													1. Cats have fur.<br>
													<br>
													2. The Philippines is an 
													archipelago.<br>
													<br>
													3. We celebrate Christmas on 
													the 25th of December.</span></td>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													1. Cats are the best pets.<br>
													<br>
													2. The world's best beach is 
													in the Philippines.<br>
													<br>
													3. Christmas is everyone's 
													favorite holiday.</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	The table 
																	below 
																	summarizes 
																	the 
																	differences 
																	between 
																	facts and 
																	opinions.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>
																	Differences 
																	Between 
																	Facts and 
																	Opinions</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="83%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="43%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													Facts</span></td>
													<td width="43%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													Opinions</span></td>
												</tr>
												<tr>
													<td width="43%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													1. objective<br>
													<br>
													2. based on observations and 
													measurements<br>
													<br>
													3. can be verified<br>
													<br>
													4. universally accepted<br>
													<br>
													5. not debatable</span></td>
													<td width="43%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													1. subjective<br>
													<br>
													2. based on personal views 
													and assumptions<br>
													<br>
													3. can't be verified<br>
													<br>
													4. not accepted by all<br>
													<br>
													5. debatable</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	Another way 
																	to 
																	distinguish 
																	facts from 
																	opinions is 
																	by looking 
																	for fact and 
																	opinion 
																	signals in 
																	the 
																	statement. 
																	Fact signals 
																	are words or 
																	phrases used 
																	to introduce 
																	or indicate 
																	facts.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Scientists 
																	have
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	confirmed</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	that there's 
																	water on 
																	Mars.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above is a 
																	factual 
																	statement 
																	that used a 
																	fact signal 
																	- the word 
																	'confirmed'.<br>
																	<br>
																	The table 
																	below shows 
																	some common 
																	fact 
																	signals.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>List of 
																	Common Fact 
																	Signals</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="91%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													fact&nbsp;&nbsp;&nbsp;&nbsp; find&nbsp;&nbsp;&nbsp;&nbsp; 
													confirm&nbsp;&nbsp;&nbsp;&nbsp; verify&nbsp;&nbsp;&nbsp;&nbsp; 
													certify&nbsp;&nbsp;&nbsp;&nbsp; validate&nbsp;&nbsp;&nbsp;&nbsp; 
													discover&nbsp;&nbsp;&nbsp;&nbsp; prove&nbsp;&nbsp;&nbsp;&nbsp; 
													measure&nbsp;&nbsp;&nbsp;&nbsp; record&nbsp;&nbsp;&nbsp;&nbsp; 
													document&nbsp;&nbsp;&nbsp;&nbsp; 
													authenticate&nbsp;&nbsp;&nbsp;&nbsp; 
													demonstrate&nbsp;&nbsp;&nbsp;&nbsp; 
													substantiate&nbsp;&nbsp;&nbsp;&nbsp; 
													establish&nbsp;&nbsp;&nbsp;&nbsp; ascertain&nbsp;&nbsp;&nbsp;&nbsp; 
													corroborate&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Opinion signals are words or phrases 
											used to introduce or indicate 
											opinions.<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt" color="#800080">
											I </font>
											<font face="Arial" style="font-size: 16pt" color="#CC0000">
											believe</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
											that it's better to live healthy now 
											than to be sorry later.<br>
											</font>
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											The sentence above is an opinion 
											statement that used an opinion 
											signal - the word 'believe'.<br>
											<br>
											The table below shows some common 
											opinion signals.<br>
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
											List of Common Opinion Signals</font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="91%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													opine&nbsp;&nbsp;&nbsp;&nbsp; opinion&nbsp;&nbsp;&nbsp;&nbsp; 
													believe&nbsp;&nbsp;&nbsp;&nbsp; think&nbsp;&nbsp;&nbsp;&nbsp; 
													feel&nbsp;&nbsp;&nbsp;&nbsp; like&nbsp;&nbsp;&nbsp;&nbsp; seem&nbsp;&nbsp;&nbsp;&nbsp; 
													prefer&nbsp;&nbsp;&nbsp;&nbsp; suppose&nbsp;&nbsp;&nbsp;&nbsp; 
													suspect&nbsp;&nbsp;&nbsp;&nbsp; expect&nbsp;&nbsp;&nbsp;&nbsp; 
													surmise&nbsp;&nbsp;&nbsp;&nbsp; theorize&nbsp;&nbsp;&nbsp;&nbsp; 
													hypothesize&nbsp;&nbsp;&nbsp;&nbsp; favorite&nbsp;&nbsp;&nbsp;&nbsp; 
													maybe&nbsp;&nbsp;&nbsp;&nbsp; perhaps&nbsp;&nbsp;&nbsp;&nbsp; 
													probably&nbsp;&nbsp;&nbsp;&nbsp; possibly&nbsp;&nbsp;&nbsp;&nbsp; 
													apparently&nbsp;&nbsp;&nbsp;&nbsp; should&nbsp;&nbsp;&nbsp;&nbsp; 
													could&nbsp;&nbsp;&nbsp;&nbsp; might&nbsp;&nbsp;&nbsp;&nbsp; may&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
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