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
<title>Genders of Nouns - EnglishPluz.com</title>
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Genders of Nouns&nbsp;</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333"> 
																	Nouns have 
																	four types 
																	of gender: 
																	masculine, 
																	feminine, 
																	common, and 
																	neuter.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
													<p style="margin-top: 0; margin-bottom: 0">
													&nbsp;<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											MASCULINE</font></span></p>
											<p style="margin-top: -3px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											GENDER</font></span><p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											A noun is masculine in gender if it 
											can only be used for male people, 
											characters, or creatures.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table width="484" cellspacing="0" cellpadding="0" border="0">
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-top.jpg"  border="0"></font></td>
												</tr>
												<tr>
													<td width="484" background="images/note-middle.jpg">
													<p style="margin-left: 55px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
													<font face="Arial" style="font-size: 14pt" color="#000080">
													Their new </font>
													<font face="Arial" style="font-size: 14pt" color="#990000">
													king</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
													is a just and compassionate 
													ruler.</font></td>
												</tr>
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-bottom.jpg" border="0"></font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											In the sentence above, the noun
											</font>
											<font style="font-size: 13pt" face="Arial" color="#990000">
											'king'</font><font style="font-size: 13pt" face="Arial" color="#333333"> 
											is masculine in gender since it can 
											only be used for a male ruler.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Examples of 
																	Masculine 
																	Nouns:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	&quot;abbot&quot;, 
																	&quot;actor&quot;, 
																	&quot;bachelor&quot;, 
																	&quot;baron&quot;, 
																	&quot;beau&quot;, 
																	&quot;boar&quot;, 
																	&quot;bridegroom&quot;, 
																	&quot;brother&quot;, 
																	&quot;buck&quot;, 
																	&quot;bull&quot;, 
																	&quot;cock&quot;, 
																	&quot;colt&quot;, 
																	&quot;count&quot;, 
																	&quot;drake&quot;, 
																	&quot;duke&quot;, 
																	&quot;earl&quot;, 
																	&quot;emperor&quot;, 
																	&quot;father&quot;, 
																	&quot;father-in-law&quot;, 
																	&quot;friar&quot;, 
																	&quot;gander&quot;, 
																	&quot;gentleman&quot;, 
																	&quot;godfather&quot;, 
																	&quot;grandfather&quot;, 
																	&quot;groom&quot;, 
																	&quot;headmaster&quot;, 
																	&quot;heir&quot;, 
																	&quot;hero&quot;, 
																	&quot;host&quot;, 
																	&quot;husband&quot;, 
																	&quot;king&quot;, 
																	&quot;lad&quot;, 
																	&quot;landlord&quot;, 
																	&quot;lion&quot;, 
																	&quot;manservant&quot;, 
																	&quot;mayor&quot;, 
																	&quot;monk&quot;, 
																	&quot;nephew&quot;, 
																	&quot;postman&quot;, 
																	&quot;postmaster&quot;, 
																	&quot;priest&quot;, 
																	&quot;prince&quot;, 
																	&quot;ram&quot;, 
																	&quot;shepherd&quot;, 
																	&quot;sir&quot;, 
																	&quot;sire&quot;, 
																	&quot;son-in-law&quot;, 
																	&quot;sorcerer&quot;, 
																	&quot;stag&quot;, 
																	&quot;stallion&quot;, 
																	&quot;steer&quot;, 
																	&quot;stepfather&quot;, 
																	&quot;stepson&quot;, 
																	&quot;steward&quot;, 
																	&quot;sultan&quot;, 
																	&quot;tiger&quot;, 
																	&quot;tutor&quot;, 
																	&quot;uncle&quot;, 
																	&quot;waiter&quot;, 
																	&quot;widower&quot;, 
																	&quot;wizard&quot;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
													<p style="margin-top: 0; margin-bottom: 0">
													&nbsp;<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											FEMININE</font></span></p>
											<p style="margin-top: -3px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											GENDER</font></span><p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											A noun is feminine in gender if it 
											can only be used for female people, 
											characters, or creatures.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table width="484" cellspacing="0" cellpadding="0" border="0">
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-top.jpg"  border="0"></font></td>
												</tr>
												<tr>
													<td width="484" background="images/note-middle.jpg">
													<p style="margin-left: 55px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
													<font face="Arial" style="font-size: 14pt" color="#000080">
													His </font>
													<font face="Arial" style="font-size: 14pt" color="#990000">
													grandmother</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
													spends a lot of time 
													watching movies.</font></td>
												</tr>
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-bottom.jpg" border="0"></font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											In the sentence above, the noun
											</font>
											<font style="font-size: 13pt" face="Arial" color="#990000">
											'grandmother'</font><font style="font-size: 13pt" face="Arial" color="#333333"> 
											is feminine in gender since it can 
											only be used for a female person.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Examples of 
																	Feminine 
																	Nouns:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	&quot;abbess&quot;, 
																	&quot;actress&quot;, &quot;archeress&quot;, 
																	&quot;aunt&quot;, 
																	&quot;baroness&quot;, 
																	&quot;belle&quot;, 
																	&quot;bitch&quot;, 
																	&quot;bride&quot;, 
																	&quot;countess&quot;, 
																	&quot;cow&quot;, 
																	&quot;daughter&quot;, 
																	&quot;daughter-in-law&quot;, 
																	&quot;doe&quot;, 
																	&quot;duchess&quot;, 
																	&quot;duck&quot;, 
																	&quot;empress&quot;, 
																	&quot;enchantress&quot;, 
																	&quot;ewe&quot;, &quot;fiancee&quot;, 
																	&quot;filly&quot;, 
																	&quot;goddess&quot;, 
																	&quot;goose&quot;, 
																	&quot;governess&quot;, 
																	&quot;grandmother&quot;, 
																	&quot;headmistress&quot;, 
																	&quot;heiress&quot;, 
																	&quot;hen&quot;, 
																	&quot;heroine&quot;, 
																	&quot;hostess&quot;, 
																	&quot;instructress&quot;, 
																	&quot;landlady&quot;,&nbsp; 
																	&quot;lass&quot;, 
																	&quot;lioness&quot;, 
																	&quot;madam&quot;, 
																	&quot;maidservant&quot;, 
																	&quot;mare&quot;, 
																	&quot;masseuse&quot;, 
																	&quot;mayoress&quot;, 
																	&quot;mother&quot;, 
																	&quot;mother-in-law&quot;, 
																	&quot;niece&quot;, 
																	&quot;nun&quot;, 
																	&quot;postmistress&quot;, 
																	&quot;postwoman&quot;, 
																	&quot;priestess&quot;, 
																	&quot;princess&quot;, 
																	&quot;queen&quot;, 
																	&quot;shepherdess&quot;, 
																	&quot;sorceress&quot;, 
																	&quot;sow&quot;, 
																	&quot;spinster&quot;, 
																	&quot;stepdaughter&quot;, 
																	&quot;stepmother&quot;, 
																	&quot;stewardess&quot;, 
																	&quot;sultana&quot;, 
																	&quot;tigress&quot;, &quot;tutoress&quot;, 
																	&quot;waitress&quot;, 
																	&quot;widow&quot;, 
																	&quot;wife&quot;, 
																	&quot;witch&quot;, 
																	&quot;woman&quot;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
																	Some 
																	MASCULINE NOUNS 
																	and their 
																	FEMININE 
																	COUNTERPARTS</font></p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="300" valign="top">
												<table border="0" width="270" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0; text-align:center; margin-right:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														masculine</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														feminine</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														abbot</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														abbess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														actor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														actress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														alumnus</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														alumna</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														archer</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														archeress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														author</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														authoress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														bachelor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														spinster</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														beau</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														belle</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														boy</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														girl</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														brother</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sister</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														conductor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														conductress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														count</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														countess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														czar</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														czarina</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														deacon</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														deaconess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														duke</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														duchess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														emperor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														empress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														father</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														mother</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														father-in-law</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														mother-in-law</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														fiance</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														fiancee</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														giant</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														giantess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														god</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														goddess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														governor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														governess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														grandfather</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														grandmother</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														headmaster</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														headmistress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														heir</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														heiress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														hero</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														heroine</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														host</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														hostess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														hunter</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														huntress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														husband</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														wife</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														instructor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														instructress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														king</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														queen</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														lad</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														lass</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														landlord</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														landlady</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														man</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														woman</font></span></td>
														</tr>
													</table>
														</td>
														<td align="center" width="300" valign="top">
												<table border="0" width="270" cellspacing="0" cellpadding="0" style="border:1px solid #C0C0C0; margin-left:0; text-align:center; margin-right:0">
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														masculine</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#800080">
														feminine</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														manservant</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														maidservant</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														masseur</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														masseuse</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														master</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														mistress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														mayor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														mayoress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														milkman</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														milkmaid</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	millionaire</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														millionairess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														monk</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														nun</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														murderer</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														murderess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														nephew</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														niece</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														poet</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														poetess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														postman</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														postwoman</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														postmaster</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														postmistress</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
																	<font color="#333333" face="Arial" style="font-size: 13pt; font-weight:700">
																	p</font><span style="font-weight: 700"><font face="Arial" style="font-size: 13pt" color="#333333">riest</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														priestess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														prince</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														princess</font></span></td>
													</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														prophet</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														prophetess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														proprietor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														proprietress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														protector</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														protectress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														seamster</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														seamstress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														shepherd</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														shepherdess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sir</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														madam</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														son</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														daughter</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														son-in-law</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														daughter-in-law</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														stepfather</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														stepmother</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														songster</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														songstress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sorcerer</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sorceress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														stepson</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														stepdaughter</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														steward</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														stewardess</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sultan</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														sultana</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														tutor</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														tutoress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														uncle</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														aunt</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														waiter</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														waitress</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														widower</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														widow</font></span></td>
														</tr>
													<tr>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														wizard</font></span></td>
														<td width="139" style="border: 1px solid #C0C0C0" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														witch</font></span></td>
													</tr>
													</table>
														</td>
													</tr>
												</table>
											</div>
											<table border="0" width="560" cellspacing="0" cellpadding="0" style="border-style:solid; border-color:#C0C0C0; margin-left:20">
													</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
													<p style="margin-top: 0; margin-bottom: 0">
													&nbsp;<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											COMMON</font></span></p>
											<p style="margin-top: -3px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											GENDER</font></span><p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											A noun is common in gender if it can 
											be used for both male and female 
											people, characters, or creatures.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table width="484" cellspacing="0" cellpadding="0" border="0">
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-top.jpg"  border="0"></font></td>
												</tr>
												<tr>
													<td width="484" background="images/note-middle.jpg">
													<p style="margin-left: 55px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
													<font face="Arial" style="font-size: 14pt" color="#000080">
													The science </font>
													<font face="Arial" style="font-size: 14pt" color="#990000">
													teacher</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
													asked the students to 
													perform an experiment.</font></td>
												</tr>
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-bottom.jpg" border="0"></font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											In the sentence above, the noun
											</font>
											<font style="font-size: 13pt" face="Arial" color="#990000">
											'teacher'</font><font style="font-size: 13pt" face="Arial" color="#333333"> 
											is common in gender since it may 
											refer to either a male or a female 
											person.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Examples of 
																	Nouns with 
																	Common 
																	Gender:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&quot;acrobat&quot;, &quot;artist&quot;, &quot;baby&quot;, 
											&quot;bartender&quot;, &quot;beggar&quot;, &quot;cattle&quot;, 
											&quot;character&quot;, &quot;child&quot;, &quot;clown&quot;, 
											&quot;criminal&quot;, &quot;customer&quot;, &quot;dean&quot;, 
											&quot;deer&quot;, &quot;dentist&quot;, &quot;designer&quot;, 
											&quot;doctor&quot;, &quot;editor&quot;, &quot;educator&quot;, 
											&quot;engineer&quot;, &quot;European&quot;, &quot;fan&quot;, 
											&quot;farmer&quot;, &quot;friend&quot;, &quot;horse&quot;, 
											&quot;human&quot;, &quot;icon&quot;, &quot;journalist&quot;, 
											&quot;judge&quot;, &quot;juggler&quot;, &quot;juror&quot;, 
											&quot;laborer&quot;, &quot;lawyer&quot;, &quot;leader&quot;, 
											&quot;lecturer&quot;, &quot;life guard&quot;, &quot;lover&quot;, 
											&quot;merchant&quot;, &quot;miner&quot;, &quot;minor&quot;, 
											&quot;neighbor&quot;, &quot;officer&quot;, &quot;offspring&quot;, 
											&quot;parent&quot;, &quot;partner&quot;, &quot;person&quot;, 
											&quot;physician&quot;, &quot;pilot&quot;, &quot;rancher&quot;, 
											&quot;researcher&quot;, &quot;rider&quot;, &quot;ruler&quot;, 
											&quot;secretary&quot;, &quot;senator&quot;, &quot;sibling&quot;, 
											&quot;slave&quot;, &quot;stranger&quot;, &quot;teacher&quot;, 
											&quot;teller&quot;, &quot;tourist&quot;, &quot;victor&quot;, 
											&quot;villain&quot;, &quot;visitor&quot;, &quot;worker&quot;, 
											&quot;writer&quot;, &quot;youngster&quot;&nbsp;&nbsp;&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
													<p style="margin-top: 0; margin-bottom: 0">
													&nbsp;<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											NEUTER</font></span></p>
											<p style="margin-top: -3px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 17pt" color="#990000">
											GENDER</font></span><p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 140px; margin-right: 120px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											A noun is neuter in gender if it 
											neither refers to a male nor female 
											person, character, or creature. 
											Nouns representing non-living 
											objects as well as abstract nouns 
											are generally neuter in gender.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table width="484" cellspacing="0" cellpadding="0" border="0">
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-top.jpg"  border="0"></font></td>
												</tr>
												<tr>
													<td width="484" background="images/note-middle.jpg">
													<p style="margin-left: 55px; margin-right: 50px; margin-top: 0; margin-bottom: 0" align="center">
													<font face="Arial" style="font-size: 14pt" color="#000080">
													John gave his old </font>
													<font face="Arial" style="font-size: 14pt" color="#990000">
													bicycle</font><font face="Arial" style="font-size: 14pt" color="#000080"> 
													to his younger cousin.</font></td>
												</tr>
												<tr>
													<td>
													<font style="font-size: 13pt" face="Arial">
													<img src="images/note-bottom.jpg" border="0"></font></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt" face="Arial" color="#333333">
											In the sentence above, the noun
											</font>
											<font style="font-size: 13pt" face="Arial" color="#990000">
											'bicycle'</font><font style="font-size: 13pt" face="Arial" color="#333333"> 
											is neuter in gender since it can 
											neither be male nor female.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	Examples of 
																	Neuter 
																	Nouns:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&quot;airplane&quot;, &quot;anger&quot;, &quot;appliance&quot;, 
											&quot;arithmetic&quot;, &quot;badge&quot;, &quot;basket&quot;, 
											&quot;basketball&quot;, &quot;battery&quot;, &quot;bicycle&quot;, 
											&quot;birthday&quot;, &quot;brain&quot;, &quot;breakfast&quot;, 
											&quot;bubble&quot;, &quot;bubblegum&quot;, &quot;bucket&quot;, 
											&quot;building&quot;, &quot;cable&quot;, &quot;calculator&quot;, 
											&quot;calendar&quot;, &quot;cannon&quot;, &quot;cellar&quot;, 
											&quot;cemetery&quot;, &quot;century&quot;, &quot;cloth&quot;, 
											&quot;coast&quot;, &quot;colony&quot;, &quot;company&quot;, 
											&quot;crate&quot;, &quot;cream&quot;, &quot;discovery&quot;, 
											&quot;earthquake&quot;, &quot;education&quot;, 
											&quot;eyeglasses&quot;, &quot;eyelash&quot;, &quot;feather&quot;, 
											&quot;finger&quot;, &quot;frame&quot;, &quot;freezer&quot;, 
											&quot;furniture&quot;, &quot;handbag&quot;, &quot;hobbies&quot;, 
											&quot;holiday&quot;, &quot;hydrant&quot;, &quot;icicle&quot;, 
											&quot;income&quot;, &quot;instrument&quot;, &quot;island&quot;, 
											&quot;jeans&quot;, &quot;kingdom&quot;, &quot;legend&quot;, 
											&quot;library&quot;, &quot;lumber&quot;, &quot;machine&quot;, 
											&quot;marble&quot;, &quot;memory&quot;, &quot;month&quot;, 
											&quot;mountain&quot;, &quot;mystery&quot;, &quot;nation&quot;, 
											&quot;needle&quot;, &quot;nursery&quot;, &quot;oatmeal&quot;, 
											&quot;ocean&quot;, &quot;pancake&quot;, &quot;photograph&quot;, 
											&quot;pickles&quot;, &quot;playground&quot;, &quot;pleasure&quot;, 
											&quot;quicksand&quot;, &quot;railway&quot;, &quot;rainstorm&quot;, 
											&quot;recess&quot;, &quot;restaurant&quot;, &quot;riddle&quot;, 
											&quot;rifle&quot;, &quot;rosary&quot;, &quot;salary&quot;, 
											&quot;saucer&quot;, &quot;scarecrow&quot;, &quot;scissors&quot;, 
											&quot;seashore&quot;, &quot;sidewalk&quot;, &quot;sleet&quot;, 
											&quot;sponge&quot;, &quot;station&quot;, &quot;suitcase&quot;, 
											&quot;sunglasses&quot;, &quot;sweater&quot;, &quot;tales&quot;, 
											&quot;telephone&quot;, &quot;television&quot;, 
											&quot;territory&quot;, &quot;throat&quot;, &quot;throne&quot;, 
											&quot;title&quot;, &quot;toothbrush&quot;, &quot;toothpaste&quot;, 
											&quot;triangle&quot;, &quot;trousers&quot;, &quot;underwear&quot;, 
											&quot;vacation&quot;, &quot;vein&quot;, &quot;volcano&quot;, 
											&quot;volleyball&quot;, &quot;voyage&quot;, &quot;weather&quot;, 
											&quot;whisker&quot;, &quot;wilderness&quot;, &quot;wrench&quot;, 
											&quot;year&quot;</font></p>
											<p style="margin: 0 80px">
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