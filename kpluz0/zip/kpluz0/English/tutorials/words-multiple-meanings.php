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
<title>Words with Multiple Meanings - EnglishPluz.com</title>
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
										Words with</font></span><p align="center" style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Multiple Meanings</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	Many words 
																	have 
																	multiple 
																	meanings, or 
																	more than 
																	one meaning. 
																	We shall 
																	familiarize 
																	ourselves 
																	with such 
																	words in 
																	this lesson.<br>
																	<br>
																	Two or more 
																	words that 
																	have the 
																	same 
																	spelling or 
																	pronunciation 
																	but 
																	different 
																	meanings are 
																	called 
																	homonyms. 
																	Homonyms 
																	that have 
																	the same 
																	spelling are 
																	called 
																	homographs.<br>
																	<br>
																	The meaning 
																	of a word 
																	may totally 
																	differ from 
																	the meanings 
																	of its 
																	homographs. 
																	In fact, 
																	homographs 
																	may even 
																	serve 
																	different 
																	speech 
																	functions.<br>
																	<br>
																	A noun, for 
																	example, 
																	could have a 
																	homograph 
																	that's a 
																	verb or an 
																	adjective. 
																	The meaning 
																	of a 
																	particular 
																	homograph 
																	depends on 
																	how it is 
																	used in a 
																	sentence.<br>
																	<br>
																	Sentences 
																	with a word 
																	that has 
																	several 
																	possible 
																	meanings 
																	could be 
																	confusing to 
																	the reader. 
																	It is 
																	therefore 
																	important to 
																	familiarize 
																	yourself 
																	with the 
																	different 
																	meanings of 
																	such words.<br>
																	<br>
																	The table 
																	below shows 
																	some common 
																	words with 
																	multiple 
																	meanings. 
																	Note that 
																	homographs 
																	don't 
																	necessarily 
																	have the 
																	same 
																	pronunciations.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>List of 
																	Common Words 
																	with 
																	Multiple 
																	Meanings</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													<b>Word</b></span></td>
													<td align="center" width="67%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 187)">
													<b>Possible Meanings</b></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													bark</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													sharp and loud sound made by 
													a dog<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;the 
													protective covering of a 
													tree<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													make a barking sound</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													bear</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													large omnivorous mammal<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													carry or endure<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">a 
													draft of a proposed law</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													bill</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													bird's beak<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													list of fees or charges<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">a 
													draft of a proposed law</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													bore</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[verb]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													make a hole<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													make someone lose interest<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">the 
													hollow part of a tube</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													chest</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													front part between the neck 
													and the abdomen<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[noun]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													large strong box</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													clear</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[adjective]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">transparent 
													or unclouded<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[adjective]<font color="#333333">&nbsp;easy 
													to understand<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													remove obstructions</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													fine</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[adjective]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">of 
													high quality<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[noun]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">money 
													that's paid as punishment</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													fork</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">an 
													eating utensil with prongs<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[verb]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													divide into two paths</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													game</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													form of play or sport<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;an 
													animal hunted for sport or 
													food<br>
													<br>
													3.&nbsp;</font>[adjective]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">eager 
													or willing to do something</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													handle</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													part by which something is 
													held<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													hold or control with one's 
													hands<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													manage a situation</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													head</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													part of the body above the 
													neck<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]&nbsp;<font color="#333333">to 
													lead or preside<br>
													<br>
													3.&nbsp;</font>[adjective]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">chief 
													or principal</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													head</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													part of the body above the 
													neck<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													lead or preside<br>
													<br>
													3.&nbsp;</font>[adjective]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">chief 
													or principal</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													leaves</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													thin, flat parts of a plant<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;goes 
													away from<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">the 
													sheets of a book</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													light</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">rays 
													of brightness that let us 
													see<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													source of brightness<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													illuminate or ignite<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[adjective]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">not 
													heavy</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													log</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													large piece of cut or fallen 
													tree<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													cut down trees for timber<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">an 
													official record of events<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													record a fact or incident</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													mine</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													possessive pronoun in the 
													first person<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													place where minerals are 
													taken<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													get minerals from the ground</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													minute</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													period of time equal to 60 
													seconds<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[adjective]</font><font color="#333333">&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">small 
													or unimportant</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													mold</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													hollow container for making 
													metal objects<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													type of wooly fungus<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													certain style or form<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													form or shape</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													note</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													brief record of facts or 
													ideas<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													written message<br>
													<br>
													2.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													pay attention to<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													record in writing</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													organ</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													part of a living thing that 
													serves a certain function<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[noun]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													large musical instrument 
													with a keyboard and pipes</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													paste</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													soft, moist, sticky 
													substance<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													attach something to a 
													surface using paste<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													insert copied computer data</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													plain</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													large area of flat land<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[adjective]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">simple 
													or ordinary</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													plane</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													vehicle for air travel<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													flat surface<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													tool for flattening wood<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[adjective]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">completely 
													flat or level</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													plant</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													living thing with leaves and 
													roots<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													factory<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													put in the ground</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													ring</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													small circular band worn on 
													a finger<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													surround someone or 
													something<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													sound that a bell or an 
													alarm makes<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													make a ringing sound</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													spring</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													season between winter and 
													summer<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[noun]<font color="#333333">&nbsp;a 
													coiled metal that can be 
													stretched<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#800080"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													hole from which which water 
													flows out of the ground<br>
													<br>
													4.&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													jump or suddenly move 
													upwards</font></font></font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													tail</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">the 
													hindmost part of an animal<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[verb]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													follow someone secretly</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													train</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													series of connected vehicles 
													that move together on a 
													railway<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													teach or learn a particular 
													skill or behavior<br>
													<br>
													3.&nbsp;</font>[verb]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">to 
													point or aim something at a 
													target</font></font></font></span></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													trip</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[noun]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													journey or voyage<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[verb]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													catch one's foot on 
													something and stumble</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													wave</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[verb]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													repeatedly move one's hand 
													side to side<br>
													<br>
													2.&nbsp;</span></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#800080">[noun]</font><font color="#333333"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;</span></font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">a 
													disturbance of a medium 
													(such as water) that repeats 
													in a pattern</span></font></td>
												</tr>
												<tr>
													<td align="center" width="22%" style="padding: 25px 20px 25px 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(187, 0, 0)">
													yield</span></td>
													<td align="left" width="67%" style="padding: 25px 20px 25px 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1.&nbsp;</font><font color="#800080">[verb]</font><font color="#333333">&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#333333"><span lang="EN-US" style="font-size: 16pt">to 
													produce or provide something<br>
													<br>
													2.&nbsp;</span></font><font color="#800080"><span lang="EN-US" style="font-size: 16pt">[verb]<font color="#333333">&nbsp;to 
													give way<br>
													<br>
													3.&nbsp;</font>[noun]<font color="#333333"><font color="#000000">&nbsp;</font></font></span><font color="#000000"><font color="#333333">an 
													amount of products coming 
													from a farm or factory</font></font></font></span></td>
												</tr>
											</table>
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