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
										Idiomatic Expressions</font></span><div align="center">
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
																	An idiomatic 
																	expression, 
																	or idiom, is 
																	a phrase or 
																	expression 
																	that has a 
																	figurative 
																	meaning 
																	that's 
																	different 
																	from its 
																	literal 
																	meaning. 
																	Oftentimes, 
																	one can not 
																	infer the 
																	intended 
																	meaning of 
																	the idiom 
																	from the 
																	words that 
																	make it up.<br>
																	<br>
																	Romy's new 
																	car cost him 
																	an arm and a 
																	leg.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 'an 
																	arm and a 
																	leg' is an 
																	idiom. This 
																	idiom means 
																	'a very high 
																	price'.<br>
																	<br>
																	The sentence 
																	therefore 
																	means that 
																	Romy's new 
																	car is very 
																	expensive. 
																	As you can 
																	see, its 
																	figurative 
																	meaning is 
																	very 
																	different 
																	from its 
																	literal 
																	meaning.<br>
																	<br>
																	Tomas will 
																	pay off all 
																	his debts 
																	when pigs 
																	fly.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	phrase 'when 
																	pigs fly' is 
																	an idiom. It 
																	is used to 
																	indicate 
																	that 
																	something 
																	will never 
																	happen. 
																	Thus, the 
																	sentence 
																	above means 
																	that Tomas 
																	will never 
																	pay all his 
																	debts off.<br>
																	<br>
																	Idioms are 
																	used in all 
																	languages. 
																	Studies say 
																	that there 
																	are least 
																	25,000 
																	idioms in 
																	the English 
																	language.<br>
																	<br>
																	As a student 
																	of English, 
																	you must 
																	become 
																	familiar 
																	with its 
																	commonly 
																	used idioms. 
																	The table 
																	below shows 
																	a list of 
																	some 
																	well-known 
																	idioms in 
																	English.<br>
																	<br>
																	<br>
																	List of Some 
																	Well-known 
																	Idioms</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="83%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a blessing in disguise</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													something good that's not 
													seen as good at first</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a chip on your shoulder</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													being upset for something 
													that happened in the past</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a dime a dozen</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													very common and easy to get</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a drop in the bucket</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a very small part of 
													something</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a piece of cake</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a task that is very easy to 
													do</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													a slap on the wrist</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a very mild punishment</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													add fuel to the fire</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													do something to make a bad 
													situation even worse</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													back to square one</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													having to start all over 
													again</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													baker's dozen</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													thirteen</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													bark up the wrong tree</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													blame someone who didn't 
													cause the problem</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													bend over backwards</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													be willing to do anything</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													bite off more than you can 
													chew</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													start a task that is too big 
													for you</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													bite your tongue</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													avoid talking</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													blood is thicker than water</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													your family is more 
													important than other people</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													blue moon</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a rare event or occurrence</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													break a leg</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													good luck to you</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													cross your fingers</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													hope that things happen your 
													way</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													cry wolf</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													raise a false alarm or 
													warning</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													curiosity killed the cat</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													being too curious can put 
													you in danger</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													cut to the chase</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													say directly what you want 
													to say</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													dark horse</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													one who was previously 
													unknown but is now prominent</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													dead ringer</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													someone who looks identical 
													to another person</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													drink like a fish</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													drink very heavily</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													drive someone up the wall</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													irritate someone very much</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													find your feet</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													become more comfortable with 
													what you're doing</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													fixed in your ways</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													not willing or wanting to 
													change</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													foam at the mouth</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													be very angry and show it</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													from rags to riches</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													from being poor to being 
													wealthy</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													get over it</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													stop being affected by 
													what's bothering you</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													got up on the wrong side of 
													the bed</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													displaying a bad mood</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													go the extra mile</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													exerting your best effort to 
													do a task</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													good Samaritan</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													someone who unselfishly 
													helps others</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													have an axe to grind</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													have a dispute with someone</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													lose your head</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													become angry and overcome by 
													emotions</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													head over heels</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													being deeply in love</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													hit the books</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													study, especially for a test 
													or exam</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													hit the nail on the head</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													do or say something exactly 
													right</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													hit the sack</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													go to bed or go to sleep</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													hold your horses</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													stop and be patient</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													in the bag</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													being sure of something</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													keep an eye on him</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													watch him carefully</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													keep your chin up</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													remain confident in a tough 
													situation</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													knock on wood</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													wish that something bad will 
													not happen</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													know the ropes</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													understand something well</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													lend me your ears</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													give me your full attention</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													let bygones be bygones</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													forget about a past 
													disagreement</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													let the cat out of the bag</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													share a secret</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													mum's the word</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													say nothing or keep quiet</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													nest egg</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													savings set aside for future 
													use</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													new kid on the block</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													someone new to the group or 
													area</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													no room to swing a cat</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													an unusually small or 
													confined space</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													off the hook</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													no longer in trouble</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													on the same page</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													agreeing on the same thing</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													out of the blue</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													something that suddenly and 
													unexpectedly occurs</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													over my dead body</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													i can not allow that to 
													happen</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													over the top</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													very excessive</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													pass the buck</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													avoid responsibility by 
													giving it to someone else</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													pull the plug</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													stop something</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													pull his leg</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													play a joke or trick on him</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													put a sock in it</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													be quiet</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													raining cats and dogs</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													raining very hard</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													rise and shine</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													get out of bed and be ready 
													for the day ahead</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													run out of steam</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													run out of energy</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													saved by the bell</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													saved at the last possible 
													moment</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													sitting on the fence</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													not decided on something</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													smell something fishy</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													detect something that isn't 
													right</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													spitting image</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													an exact likeness</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													start from scratch</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													do something all over again 
													from the beginning</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													the ball is in your court</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													it's your turn to make a 
													decision</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													the whole nine yards</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													everything or all of 
													something</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													tie the knot</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													get married</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													till the cows come home</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a long time</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													under the weather</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													feeling ill or sick</span></td>
												</tr>
												<tr>
													<td align="center" width="35%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													water under the bridge</span></td>
													<td align="center" width="39%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333;">
													a past event that doesn't 
													matter anymore</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">
											&nbsp;</p>
											<p style="margin: 0 80px">
											&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 16pt">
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