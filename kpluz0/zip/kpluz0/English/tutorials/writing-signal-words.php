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
<title>Writing Directions Using Signal Words - EnglishPluz.com</title>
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
										Writing Directions<br>
										Using Signal Words</font></span><div align="center">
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
																	Signal 
																	words, also 
																	known as 
																	transition 
																	words, make 
																	transitions 
																	from one 
																	idea to the 
																	next better 
																	and 
																	smoother. In 
																	this lesson, 
																	we will 
																	learn how to 
																	use signal 
																	words to 
																	write 
																	directions.<br>
																	<br>
																	Giving 
																	directions 
																	means 
																	telling 
																	someone how 
																	to go from 
																	one location 
																	to another 
																	by giving a 
																	sequence of 
																	steps. The 
																	ability to 
																	give clear 
																	and accurate 
																	directions 
																	is a very 
																	important 
																	language 
																	skill.<br>
																	<br>
																	Directions 
																	that are 
																	inaccurate 
																	or difficult 
																	to follow 
																	are useless, 
																	and may even 
																	cause delays 
																	or 
																	inconvenience. 
																	Thus, it is 
																	important 
																	for students 
																	to learn how 
																	to give or 
																	write 
																	directions 
																	properly.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Features 
																	of 
																	Directions<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Directions 
																	consist of 
																	steps that 
																	are written 
																	or spoken as 
																	imperative 
																	sentences. 
																	All the 
																	steps must 
																	be given, 
																	since 
																	leaving one 
																	out even 
																	accidentally 
																	may make the 
																	directions 
																	unusable.<br>
																	<br>
																	When writing 
																	directions, 
																	you must 
																	give the 
																	steps in the 
																	exact 
																	sequence or 
																	order that 
																	they should 
																	be followed. 
																	Each step 
																	must be 
																	clear and 
																	accurate. It 
																	must also be 
																	simple, with 
																	no fancy 
																	words nor 
																	unnecessary 
																	details.<br>
																	<br>
																	To write 
																	steps of 
																	directions, 
																	you just 
																	need to 
																	combine 
																	verbs such 
																	as 'go' and 
																	'turn' with 
																	positional 
																	and 
																	directional 
																	words and 
																	phrases such 
																	as 'right', 
																	'left', 
																	'up', 
																	'down', 
																	'next to', 
																	and 'in 
																	front of'. 
																	Here are 
																	some 
																	examples:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Go straight</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	for two 
																	blocks.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Turn right</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	on the next 
																	corner.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Walk until</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	you're
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	in front of</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Quiapo 
																	Church.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	As you can 
																	see in the 
																	examples 
																	above, you 
																	also need to 
																	use 
																	landmarks or 
																	distances to 
																	complete the 
																	direction 
																	you're 
																	giving.<br>
																	<br>
																	Below is a 
																	list of 
																	commonly 
																	used 
																	positional 
																	and 
																	directional 
																	words and 
																	phrases used 
																	for writing 
																	directions.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; font-weight:700" color="#800080">
																	Common 
																	Positional 
																	and 
																	Directional 
																	Words and 
																	Phrases</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="color: #333333; font-size: 16pt">
													above &nbsp;&nbsp;&nbsp; abroad &nbsp;&nbsp;&nbsp; 
													anywhere &nbsp;&nbsp;&nbsp; around &nbsp;&nbsp;&nbsp; away 
													&nbsp;&nbsp;&nbsp; back &nbsp;&nbsp;&nbsp; backwards &nbsp;&nbsp;&nbsp; 
													behind &nbsp;&nbsp;&nbsp; below &nbsp;&nbsp;&nbsp; down 
													&nbsp;&nbsp;&nbsp; downstairs &nbsp;&nbsp;&nbsp; east &nbsp;&nbsp;&nbsp; 
													elsewhere &nbsp;&nbsp;&nbsp; far &nbsp;&nbsp;&nbsp; 
													forward &nbsp;&nbsp;&nbsp; front &nbsp;&nbsp;&nbsp; in &nbsp;&nbsp;&nbsp; 
													indoors &nbsp;&nbsp;&nbsp; inside &nbsp;&nbsp;&nbsp; left 
													&nbsp;&nbsp;&nbsp; near &nbsp;&nbsp;&nbsp; north &nbsp;&nbsp;&nbsp; off 
													&nbsp;&nbsp;&nbsp; on &nbsp;&nbsp;&nbsp; out &nbsp;&nbsp;&nbsp; outside 
													&nbsp;&nbsp;&nbsp; over &nbsp;&nbsp;&nbsp; right &nbsp;&nbsp;&nbsp; 
													somewhere &nbsp;&nbsp;&nbsp; south &nbsp;&nbsp;&nbsp; 
													through &nbsp;&nbsp;&nbsp; towards &nbsp;&nbsp;&nbsp; 
													under &nbsp;&nbsp;&nbsp; underground &nbsp;&nbsp;&nbsp; up 
													&nbsp;&nbsp;&nbsp; west &nbsp;&nbsp;&nbsp; at the end of 
													&nbsp;&nbsp;&nbsp; <br>
													at the bottom of &nbsp;&nbsp;&nbsp; in 
													between the &nbsp;&nbsp;&nbsp; in front of 
													&nbsp;&nbsp;&nbsp; on top of </span></td>
												</tr>
											</table>
											<blockquote>
												<blockquote>
													<p align="justify">
													<br class="Apple-interchange-newline">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													Putting signal words or 
													phrases between steps makes 
													the directions easier to 
													understand. Let's look at 
													some of the common signal 
													words and phrases used for 
													this purpose.<br>
													<br>
													</font>
													<font face="Arial" style="font-size: 16pt" color="#800080">
													<u>Sequence Signals<br>
													</u></font>
													<font face="Arial" style="font-size: 16pt" color="#333333">
													<br>
													Sequence signals are words 
													or phrases used to show the 
													order of the steps included 
													in the directions. The words 
													'first', 'next', and 'last' 
													are examples of sequence 
													signals.<br>
													<br>
													Below are examples of 
													direction sentences that use 
													sequence signals.<br>
													<br>
													1. </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													First</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
													go straight on this street.<br>
													<br>
													2. </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													Next</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
													turn right on the third 
													block.<br>
													<br>
													3. </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													Lastly</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
													walk for about fifty meters.<br>
													<br>
													</font>
													<font face="Arial" style="font-size: 16pt" color="#800080">
													<u>Time Signals<br>
													</u></font>
													<font face="Arial" style="font-size: 16pt" color="#333333">
													<br>
													Time signals are words or 
													phrases used to show when to 
													do a given step or 
													direction. The words 'now', 
													'immediately', and 'soon' 
													are examples of time 
													signals.<br>
													<br>
													Below are examples of 
													direction sentences that use 
													time signals.<br>
													<br>
													1. Turn left </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													once</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
													you reach Emerald St.<br>
													<br>
													2. </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													Now</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
													follow the curve and turn 
													right on Ruby St.<br>
													<br>
													3. Veer to the left </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													immediately</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
													after you enter Sapphire St.<br>
													<br>
													</font>
													<font face="Arial" style="font-size: 16pt" color="#800080">
													<u>Condition Signals<br>
													</u></font>
													<font face="Arial" style="font-size: 16pt" color="#333333">
													<br>
													Condition signals are words 
													or phrases used to show a 
													condition for a given step 
													or direction. The words 
													'if', 'unless', and 'until' 
													are examples of condition 
													signals.<br>
													<br>
													Below are examples of 
													direction sentences that use 
													condition signals.<br>
													<br>
													1. Turn around </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													if</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
													the street is barricaded.<br>
													<br>
													2. Follow this road </font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													until</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
													you see a church.<br>
													<br>
													3. Don't cross the street
													</font>
													<font face="Arial" style="font-size: 16pt" color="#CC0000">
													while</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
													that light is red.<br>
													<br>
													<br>
													</font>
													<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
													Common Signal Words and 
													Phrases</font></p>
													<table width="73%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
														<tr>
															<td align="center" width="14%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
															Sequence Signals</span></td>
															<td align="justify" width="70%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: #333333">
															'first', 'second', 
															'third', 'next', 
															'then', <br>
															'before', 'after', 
															'last', 'lastly', 
															'finally'</span></td>
														</tr>
														<tr>
															<td align="center" width="14%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
															Time Signals</span></td>
															<td align="justify" width="70%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: #333333">
															'now', 'when', 
															'immediately', 
															'already', <br>
															'at once', 'soon', 
															'after a while', <br>
															'during this time', 
															'within a few 
															minutes'</span></td>
														</tr>
														<tr>
															<td align="center" width="14%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
															Condition Signals</span></td>
															<td align="justify" width="70%" style="padding: 25px;">
															<span lang="EN-US" style="font-size: 16pt; color: #333333">
															'if', 'since', 
															'because', 'then', 
															'so', 'for', <br>
															'while', 'unless', 
															'until', 'whenever',
															<br>
															'given that', 
															'provided that', 'in 
															the event that'</span></td>
														</tr>
													</table>
												</blockquote>
											</blockquote>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">
											</a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">
											</a></font></p>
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