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
<title>Dynamic Verbs - EnglishPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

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
										Dynamic Verbs</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Another way of classifying
											<a href="t-verbs.php">verbs</a> is 
											to categorize them into dynamic or 
											stative verbs.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
																	<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Dynamic 
																	verbs</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	are verbs 
																	that denote 
																	an actual </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	action</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	on the part 
																	of the 
																	subject that 
																	may be 
																	physical 
																	(e.g., to 
																	swim), 
																	mental 
																	(e.g., to 
																	think), or 
																	perceptual 
																	(e.g., to 
																	see).&nbsp; 
																	They also 
																	happen over 
																	a certain 
																	period of time, which 
																	may or may 
																	not have yet 
																	occurred.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin:0 40px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	The teacher
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	wrote</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
																	the day's 
																	lessons on a 
																	whiteboard.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	In the 
																	sentence 
																	above, the 
																	word
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	'wrote'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	is a dynamic 
																	verb because 
																	it denotes 
																	an actual 
																	physical 
																	action on 
																	the part of 
																	the subject, </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000"> 
																	'teacher'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin:0 40px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	The inventor
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	pondered</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
																	all day long 
																	how to solve 
																	his problem.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	In the 
																	sentence 
																	above, the 
																	word
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	'pondered'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	is a dynamic 
																	verb because 
																	it denotes 
																	an actual 
																	mental 
																	action on 
																	the part of 
																	the subject, </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000"> 
																	'inventor'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="484" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/note-top.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/note-middle.jpg" width="484">
											<p style="margin:0 40px; " align="center">
																	<font face="Arial" style="font-size: 14pt" color="#000080">
																	The inventor
																	</font>
																	<font face="Arial" style="font-size: 14pt" color="#990000">
																	pondered</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
																	all day long 
																	how to solve 
																	his problem.</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	In the 
																	sentence 
																	above, the 
																	word
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	'pondered'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	is a dynamic 
																	verb because 
																	it denotes 
																	an actual 
																	mental 
																	action on 
																	the part of 
																	the subject, </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000"> 
																	'inventor'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; 
																	</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Examples of 
																	Dynamic Verbs 
																	in Past 
																	Tense:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font style="font-weight: 500; font-size: 13pt" color="#333333" face="Arial">
																	&quot;achieved&quot;,
																	</font>
																	<font style="font-size: 13pt; font-weight: 500" color="#333333" face="Arial">
																	&quot;adapted&quot;, 
																	&quot;administered&quot;, 
																	&quot;advertised&quot;, 
																	&quot;advised&quot;, 
																	&quot;aided&quot;, 
																	&quot;applied&quot;, 
																	&quot;approved&quot;, 
																	&quot;assembled&quot;, 
																	&quot;assessed&quot;, 
																	&quot;assisted&quot;, 
																	&quot;authorized&quot;, 
																	&quot;bought&quot;, 
																	&quot;budgeted&quot;, 
																	&quot;built&quot;, 
																	&quot;calculated&quot;, 
																	&quot;classified&quot;, 
																	&quot;cooperated&quot;, 
																	&quot;coordinated&quot;, 
																	&quot;collaborated&quot;, 
																	&quot;collected&quot;, 
																	&quot;combined&quot;, 
																	&quot;communicated&quot;, 
																	&quot;compared&quot;, 
																	&quot;compiled&quot;, 
																	&quot;computed&quot;, 
																	&quot;concentrated&quot;, 
																	&quot;conducted&quot;, 
																	&quot;constructed&quot;, 
																	&quot;consulted&quot;, 
																	&quot;contacted&quot;, 
																	&quot;contributed&quot;, 
																	&quot;controlled&quot;, 
																	&quot;created&quot;, 
																	&quot;debugged&quot;, 
																	&quot;decided&quot;, 
																	&quot;defined&quot;, 
																	&quot;delegated&quot;, 
																	&quot;delivered&quot;, 
																	&quot;demonstrated&quot;, 
																	&quot;described&quot;, 
																	&quot;designed&quot;, 
																	&quot;developed&quot;, 
																	&quot;diagnosed&quot;, 
																	&quot;directed&quot;, 
																	&quot;displayed&quot;, 
																	&quot;distributed&quot;, 
																	&quot;drafted&quot;, 
																	&quot;drew&quot;, 
																	&quot;edited&quot;, 
																	&quot;ensured&quot;, 
																	&quot;established&quot;, 
																	&quot;evaluated&quot;, 
																	&quot;examined&quot;, 
																	&quot;expanded&quot;, 
																	&quot;experimented&quot;, 
																	&quot;explored&quot;, 
																	&quot;expressed&quot;, 
																	&quot;facilitated&quot;, 
																	&quot;focused&quot;, 
																	&quot;forecasted&quot;, 
																	&quot;found&quot;, 
																	&quot;graded&quot;, 
																	&quot;guided&quot;, 
																	&quot;handled&quot;, 
																	&quot;harmonized&quot;, 
																	&quot;headed&quot;, 
																	&quot;hired&quot;, 
																	&quot;hosted&quot;, 
																	&quot;identified&quot;, 
																	&quot;implemented&quot;, 
																	&quot;improved&quot;, 
																	&quot;increased&quot;, 
																	&quot;informed&quot;, 
																	&quot;initiated&quot;, 
																	&quot;inspected&quot;, 
																	&quot;installed&quot;, 
																	&quot;integrated&quot;, 
																	&quot;investigated&quot;, 
																	&quot;launched&quot;, 
																	&quot;led&quot;, 
																	&quot;maintained&quot;, 
																	&quot;managed&quot;, 
																	&quot;marketed&quot;, 
																	&quot;modified&quot;, 
																	&quot;negotiated&quot;, 
																	&quot;operated&quot;, 
																	&quot;outlined&quot;, 
																	&quot;overhauled&quot;, 
																	&quot;participated&quot;, 
																	&quot;performed&quot;, 
																	&quot;pinpointed&quot;, 
																	&quot;planned&quot;, 
																	&quot;prepared&quot;, 
																	&quot;presented&quot;, 
																	&quot;produced&quot;, 
																	&quot;promoted&quot;, 
																	&quot;purchased&quot;, 
																	&quot;reduced&quot;, 
																	&quot;reorganized&quot;, 
																	&quot;researched&quot;, 
																	&quot;resolved&quot;, 
																	&quot;restored&quot;, 
																	&quot;revamped&quot;, 
																	&quot;reviewed&quot;, 
																	&quot;sampled&quot;, 
																	&quot;scheduled&quot;, 
																	&quot;selected&quot;, 
																	&quot;serviced&quot;, 
																	&quot;set&quot;, 
																	&quot;simplified&quot;, 
																	&quot;sold&quot;, 
																	&quot;solved&quot;, 
																	&quot;sought&quot;, 
																	&quot;specialized&quot;, 
																	&quot;spoke&quot;, 
																	&quot;streamlined&quot;, 
																	&quot;structured&quot;, 
																	&quot;studied&quot;, 
																	&quot;summarized&quot;, 
																	&quot;supervised&quot;, 
																	&quot;supplied&quot;, 
																	&quot;supported&quot;, 
																	&quot;surveyed&quot;, 
																	&quot;taught&quot;, 
																	&quot;tested&quot;, 
																	&quot;trained&quot;, 
																	&quot;translated&quot;, 
																	&quot;treated&quot;, 
																	&quot;troubleshot&quot;, 
																	&quot;updated&quot;, 
																	&quot;wrote&quot;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<span style="font-weight: 500">
																	<font face="Arial" style="font-size: 13pt" color="#444444">&nbsp;&nbsp;
																	</font>
																	</span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	If you 
																	notice, 
																	dynamic 
																	verbs are 
																	the same as
																	<a href="t-verbs-action.php">
																	'action 
																	verbs'</a>.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See for contrast:
											<a href="t-verbs-stative.php">
											Stative Verbs</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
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