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
										Distinguishing<br>
										Text Structures</font></span><div align="center">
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
																	We've 
																	learned 
																	before that 
																	text 
																	structures 
																	are the ways 
																	in which 
																	text is 
																	written to 
																	organize 
																	information. 
																	We've also 
																	learned that 
																	writers use 
																	text 
																	structures 
																	to help the 
																	reader find 
																	and digest 
																	information 
																	quickly and 
																	efficiently.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	to 
																	distinguish 
																	the 
																	following 
																	types of 
																	text 
																	structures 
																	based on 
																	their 
																	purpose and 
																	language 
																	features:<br>
																	<br>
																	1. 
																	enumeration<br>
																	2. sequence<br>
																	3. cause and 
																	effect<br>
																	4. 
																	comparison 
																	and contrast<br>
																	5. problem 
																	and solution<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Enumeration<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The 
																	enumeration 
																	text 
																	structure is 
																	one that 
																	lists 
																	details, 
																	such as the 
																	parts of a 
																	thing, the 
																	members of a 
																	group, or 
																	examples of 
																	an idea. It 
																	lets the 
																	reader 
																	visualize a 
																	topic and 
																	understand 
																	it better by 
																	providing 
																	details in a 
																	manner 
																	that's easy 
																	to digest.<br>
																	<br>
																	Identifying 
																	an 
																	enumeration 
																	is not 
																	difficult. 
																	It often 
																	contains a 
																	series of 
																	words and 
																	phrases 
																	separated by 
																	commas or 
																	conjunctions 
																	such as 
																	'and'. The 
																	enumerated 
																	items are 
																	related to 
																	each other 
																	in some way 
																	or have 
																	something in 
																	common.<br>
																	<br>
																	Below is an 
																	example of a 
																	sentence 
																	that 
																	contains an 
																	enumeration.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Example 
																	of 
																	Enumeration</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p align="justify">
													<span lang="EN-US" style="color: #333333; font-size: 16pt">
													Leonardo da Vinci was a 
													genius whose interests 
													included painting</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													sculpture</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													literature</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													mathematics</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													engineering</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													architecture</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													cartography</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													paleontology</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													anatomy</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													botany</span><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt">,</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> </span>
													<font color="#CC0000">
													<span lang="EN-US" style="font-size: 16pt">
													and</span></font><span lang="EN-US" style="color: #333333; font-size: 16pt"> 
													astronomy.</span><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#0000CC"><b>Sequence<br>
											</b></font><br>
											<font color="#333333">The sequence 
											text structure is one that presents 
											events or steps in their proper 
											order from beginning to end. 
											Paragraphs that contain a sequence 
											use signal words or phrases that 
											tell the reader which event or step 
											comes first.<br>
											<br>
											The table below shows some common 
											sequence signals.</font><br>
											<br>
											<br>
											<font color="#0000CC"><b>Common 
											Sequence Signals</b></font></font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="22%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													Beginning</span></td>
													<td align="center" width="24%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													Middle</span></td>
													<td align="center" width="28%" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
													Ending</span></td>
												</tr>
												<tr>
													<td align="center" width="22%" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													first<br>
													<br>
													start with<br>
													<br>
													start by<br>
													<br>
													begin with<br>
													<br>
													begin by<br>
													<br>
													the first step<br>
													<br>
													at first<br>
													<br>
													in the beginning</span></td>
													<td align="center" width="24%" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													then<br>
													<br>
													and<br>
													<br>
													next<br>
													<br>
													after that<br>
													<br>
													after which<br>
													<br>
													second, third, etc.<br>
													<br>
													second step, third step, 
													etc.<br>
													<br>
													next step</span></td>
													<td align="center" width="28%" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													finally<br>
													<br>
													lastly<br>
													<br>
													end with<br>
													<br>
													end by<br>
													<br>
													last step<br>
													<br>
													final step<br>
													<br>
													in the end</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#333333">Below is a 
											paragraph that uses a sequence text 
											structure to give instructions on 
											how to pitch a tent. The sequence 
											signals are shown in red.<br>
											</font><br>
											<br>
											<font color="#800080"><b>Example of 
											a Sequence</b></font></font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p align="justify">
													<span style="color: rgb(204, 0, 0); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													First</span><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">, 
													connect the poles together 
													to form the tent's frame.&nbsp;</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">Next</font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">, 
													place the tent's nylon cover 
													over the frame.&nbsp;</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">Lastly<font color="#333333">, 
													stretch the tent and secure 
													each corner on the ground 
													with a stake.</font></font><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#0000CC"><b>Cause and 
											Effect<br>
											</b></font><br>
											<font color="#333333">We've already 
											discussed in a previous lesson how 
											to write cause and effect essays, so 
											we should know by now how to 
											identify passages that use the cause 
											and effect text structure.<br>
											<br>
											Recall that an event that makes 
											another event happen is called the 
											cause of the second event. The event 
											that happens because of the cause is 
											called the effect. Thus, the cause 
											and effect text structure is one 
											that explains the cause-and-effect 
											relationship between two events.<br>
											<br>
											Cause and effect writing employs 
											certain words and phrases that 
											introduce a cause or an effect, or 
											show the relationship between them. 
											These are called cause and effect 
											signal words and phrases.<br>
											<br>
											The table below shows some common 
											cause and effect signal words and 
											phrases.</font><br>
											<br>
											<br>
											<font color="#800080"><b>Examples of 
											Cause and Effect Signal Words and 
											Phrases</b></font></font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="34%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													To Show Causes</span></td>
													<td width="49%" align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													To Show Effects</span></td>
												</tr>
												<tr>
													<td width="34%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													because<br>
													<br>
													since<br>
													<br>
													causes<br>
													<br>
													caused by<br>
													<br>
													due to<br>
													<br>
													results in<br>
													<br>
													leads to<br>
													<br>
													triggers<br>
													<br>
													drives<br>
													<br>
													the reason for<br>
													<br>
													the source of<br>
													<br>
													makes/forces<br>
													<br>
													one cause<br>
													<br>
													one factor<br>
													<br>
													affects</span></td>
													<td width="49%" align="center" valign="top" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													the effect is<br>
													<br>
													the result is<br>
													<br>
													so<br>
													<br>
													as a result<br>
													<br>
													in effect<br>
													<br>
													as a consequence<br>
													<br>
													consequently<br>
													<br>
													is triggered by<br>
													<br>
													is driven by<br>
													<br>
													thus/therefore<br>
													<br>
													one outcome<br>
													<br>
													the aftermath<br>
													<br>
													in response<br>
													<br>
													which is why<br>
													<br>
													is affected by</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#333333">Below is an 
											example of a passage that uses the 
											cause and effect text structure. The 
											cause and effect signal words and 
											phrases are in red.</font><br>
											<br>
											<br>
											<font color="#800080"><b>Example of 
											a Cause and Effect Paragraph</b></font></font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<p align="justify">
													<span style="color: rgb(204, 0, 0); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													One effect of&nbsp;</span><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">burning 
													of fossil fuels is the 
													emission of greenhouse gases 
													into the atmosphere. 
													Increases in greenhouse gas 
													emission</font><font color="#000000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#CC0000">result 
													in&nbsp;</font></font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">more 
													heat being trapped on Earth. 
													This trapped heat, in turn,</font><font color="#000000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#CC0000">causes&nbsp;<font color="#333333">an 
													increase in Earth's 
													temperature.</font></font></font><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#0000CC"><b>Comparison 
											and Contrast<br>
											</b></font><br>
											<font color="#333333">We've already 
											discussed in a previous lesson how 
											to write comparison and contrast 
											essays, so we should know by now how 
											to identify passages that use the 
											comparison and contrast text 
											structure.<br>
											<br>
											Recall that to compare is to look at 
											how two things are similar while to 
											contrast is to look at how they 
											differ. Thus, the comparison and 
											contrast text structure is one that 
											explores the similarities of and 
											differences between two or more 
											things.<br>
											<br>
											The tables below show some common 
											comparison and contrast signal words 
											and phrases.</font><br>
											<br>
											<br>
											<font color="#800080"><b>Common 
											Comparison Signal Words and Phrases</b></font></font></p>
											<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													also &nbsp;&nbsp;&nbsp; too &nbsp;&nbsp;&nbsp; like &nbsp;&nbsp;&nbsp; 
													both &nbsp;&nbsp;&nbsp; just as</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													the same as &nbsp;&nbsp;&nbsp; as well as 
													&nbsp;&nbsp;&nbsp; similarly</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													equally &nbsp;&nbsp;&nbsp; comparatively 
													&nbsp;&nbsp;&nbsp; in addition</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													in the same way &nbsp;&nbsp;&nbsp; in the 
													same manner</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													by the same token &nbsp;&nbsp;&nbsp; for 
													the same reason</span><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
												<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
											Common Contrast Signal Words and 
											Phrases</font></p>
												<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													but &nbsp;&nbsp;&nbsp; yet &nbsp;&nbsp;&nbsp; though &nbsp;&nbsp;&nbsp; 
													although &nbsp;&nbsp;&nbsp; unless</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													unlike &nbsp;&nbsp;&nbsp; while &nbsp;&nbsp;&nbsp; besides 
													&nbsp;&nbsp;&nbsp; otherwise</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													opposite &nbsp;&nbsp;&nbsp; rather than &nbsp;&nbsp;&nbsp; 
													regardless</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													differ &nbsp;&nbsp;&nbsp; less than &nbsp;&nbsp;&nbsp; 
													more than &nbsp;&nbsp;&nbsp; however</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													instead &nbsp;&nbsp;&nbsp; even though &nbsp;&nbsp;&nbsp; 
													conversely</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													in contrast &nbsp;&nbsp;&nbsp; nevertheless 
													&nbsp;&nbsp;&nbsp; nonetheless</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													notwithstanding &nbsp;&nbsp;&nbsp; on the 
													other hand</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													on the contrary &nbsp;&nbsp;&nbsp; quite 
													the contrary</span><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
												<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#333333">Below is an 
											example of a passage that uses the 
											comparison and contrast text 
											structure. The comparison signals 
											are shown in red while the contrast 
											signals are shown in blue.</font><br>
											<br>
											<br>
											<b><font color="#800080">Example of 
											a Comparison and Contrast Paragraph</font></b></font></p>
												<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													T</span><font color="#333333"><span style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">he 
													Tasmanian wolf and the North 
													American gray wolf are</span></font><span style="color: rgb(0, 0, 0); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">&nbsp;</span><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">both&nbsp;</font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">mammals. 
													Their skulls are&nbsp;</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">also&nbsp;</font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">remarkably</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#CC0000">similar<font color="#000000">.&nbsp;<font color="#0000CC">However<font color="#000000">,
													</font></font></font></font>
													</font>
													<font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">
													the Tasmanian wolf is now 
													extinct</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#0000CC">while&nbsp;</font></font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">the 
													gray wolf is still extant. 
													They also</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#0000CC">differ&nbsp;</font></font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">in 
													embryonic development; the 
													Tasmanian wolf was a 
													marsupial mammal</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#0000CC">while&nbsp;<font color="#333333">the 
													gray wolf is a placental 
													mammal.</font></font></font><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
												<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											</font>
											<font face="Arial" style="font-size: 16pt">
											<font color="#0000CC"><b>Problem and 
											Solution<br>
											</b></font><br>
											<font color="#333333">We've already 
											discussed in a previous lesson how 
											to write problem and solution 
											essays, so we should know by now how 
											to identify passages that use the 
											problem and solution text structure.<br>
											<br>
											As its name implies, the problem and 
											solution text structure is one that 
											identifies a problem and presents 
											one or more solutions to it.<br>
											<br>
											Below is an example of a passage 
											that uses the problem and solution 
											text structure. The problem and 
											solution signal phrases are shown in 
											red.</font><br>
											<br>
											<br>
											<font color="#800080"><b>Example of 
											a Problem and Solution Paragraph</b></font></font></p>
												<p style="margin: 0 80px" align="justify">
											&nbsp;</p>
											<table width="81%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="center" style="padding: 25px 25px 0px;">
													<font color="#333333">
													<span style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">
													Volcanic ashfall can cause</span></font><span style="color: rgb(0, 0, 0); font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; background-color: rgb(255, 255, 240)">&nbsp;</span><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">health 
													problems&nbsp;</font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">such 
													as respiratory illness and 
													skin irritation. To avoid 
													these</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#CC0000">negative 
													health effects&nbsp;</font></font><font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)" color="#333333">during 
													an ashfall, people</font><font color="#CC0000" style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; background-color: rgb(255, 255, 240)">&nbsp;<font color="#CC0000">must 
													wear protective&nbsp;<font color="#333333">clothing, 
													eye goggles, and dust masks.</font></font></font><span lang="EN-US" style="color: rgb(187, 0, 0); font-size: 30pt"><br>
&nbsp;</span></td>
												</tr>
											</table>
												<p style="margin: 0 80px">
											&nbsp;</p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;
											</font></p>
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