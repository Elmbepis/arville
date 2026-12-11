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
<title>Inferring Character Traits and Feelings - EnglishPluz.com</title>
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
										Inferring Character<br>
										Traits and Feelings</font></span><div align="center">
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
																	IWhen we're 
																	reading a 
																	story, it's 
																	usually up 
																	to us to 
																	guess what a 
																	character's 
																	traits and 
																	feelings 
																	are. Writers 
																	won't tell 
																	us directly 
																	whether a 
																	character is 
																	good or bad, 
																	or sad or 
																	lonely.<br>
																	<br>
																	However, 
																	they leave 
																	clues behind 
																	that tell us 
																	something 
																	about the 
																	nature of 
																	their 
																	characters. 
																	In this 
																	lesson, we 
																	will learn 
																	to guess or 
																	infer the 
																	traits and 
																	feelings of 
																	characters 
																	in a story.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Inferring 
																	Character 
																	Traits<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Traits are 
																	qualities or 
																	characteristics 
																	that make up 
																	a 
																	character's 
																	personality 
																	and over-all 
																	nature. 
																	Unlike 
																	feelings, 
																	they don't 
																	change 
																	quickly or 
																	frequently.<br>
																	<br>
																	Below are 
																	examples of 
																	character 
																	traits.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples of 
																	Character 
																	Traits</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													active&nbsp;&nbsp;&nbsp; 
													adventurous&nbsp;&nbsp;&nbsp; 
													affectionate&nbsp;&nbsp;&nbsp; 
													alert&nbsp;&nbsp;&nbsp; 
													ambitious&nbsp;&nbsp;&nbsp; 
													amusing&nbsp;&nbsp;&nbsp; 
													brutal&nbsp;&nbsp;&nbsp; 
													careless&nbsp;&nbsp;&nbsp; 
													caring&nbsp;&nbsp;&nbsp; 
													cautious&nbsp;&nbsp;&nbsp; 
													charming&nbsp;&nbsp;&nbsp; 
													cheerful&nbsp;&nbsp;&nbsp; 
													clever&nbsp;&nbsp;&nbsp; 
													clumsy&nbsp;&nbsp;&nbsp; 
													confident&nbsp;&nbsp;&nbsp; 
													courageous&nbsp;&nbsp;&nbsp; 
													cowardly&nbsp;&nbsp;&nbsp; 
													courteous&nbsp;&nbsp;&nbsp; 
													crazy&nbsp;&nbsp;&nbsp; 
													creative&nbsp;&nbsp;&nbsp; 
													cruel&nbsp;&nbsp;&nbsp; 
													curious&nbsp;&nbsp;&nbsp; 
													daring&nbsp;&nbsp;&nbsp; 
													decent&nbsp;&nbsp;&nbsp; 
													disciplined&nbsp;&nbsp;&nbsp; 
													dishonest&nbsp;&nbsp;&nbsp; 
													disloyal&nbsp;&nbsp;&nbsp; 
													disobedient&nbsp;&nbsp;&nbsp; 
													educated&nbsp;&nbsp;&nbsp; 
													elegant&nbsp;&nbsp;&nbsp; 
													eloquent&nbsp;&nbsp;&nbsp; 
													energetic&nbsp;&nbsp;&nbsp; 
													faithful&nbsp;&nbsp;&nbsp; 
													foolish&nbsp;&nbsp;&nbsp; 
													forgetful&nbsp;&nbsp;&nbsp; 
													formal&nbsp;&nbsp;&nbsp; 
													friendly&nbsp;&nbsp;&nbsp; 
													fun-loving&nbsp;&nbsp;&nbsp; 
													generous&nbsp;&nbsp;&nbsp; 
													gentle&nbsp;&nbsp;&nbsp; 
													greedy&nbsp;&nbsp;&nbsp; 
													hardworking&nbsp;&nbsp;&nbsp; 
													healthy&nbsp;&nbsp;&nbsp; 
													helpful&nbsp;&nbsp;&nbsp; 
													honest&nbsp;&nbsp;&nbsp; 
													humble&nbsp;&nbsp;&nbsp; 
													humorous&nbsp;&nbsp;&nbsp; 
													impatient&nbsp;&nbsp;&nbsp; 
													intelligent&nbsp;&nbsp;&nbsp; 
													kind&nbsp;&nbsp;&nbsp; lazy&nbsp;&nbsp;&nbsp; 
													loyal&nbsp;&nbsp;&nbsp; 
													messy&nbsp;&nbsp;&nbsp; 
													modest&nbsp;&nbsp;&nbsp; 
													naive&nbsp;&nbsp;&nbsp; 
													obedient&nbsp;&nbsp;&nbsp; 
													patient&nbsp;&nbsp;&nbsp; 
													playful&nbsp;&nbsp;&nbsp; 
													reliable&nbsp;&nbsp;&nbsp; 
													resourceful&nbsp;&nbsp;&nbsp; 
													respectful&nbsp;&nbsp;&nbsp; 
													rowdy&nbsp;&nbsp;&nbsp; 
													sensitive&nbsp;&nbsp;&nbsp; 
													shy&nbsp;&nbsp;&nbsp; silly&nbsp;&nbsp;&nbsp; 
													sociable&nbsp;&nbsp;&nbsp; 
													strict &nbsp;&nbsp;strong&nbsp;&nbsp;&nbsp; 
													stubborn&nbsp;&nbsp;&nbsp; 
													studious&nbsp;&nbsp;&nbsp; 
													sweet&nbsp;&nbsp;&nbsp; 
													tactless&nbsp;&nbsp;&nbsp; 
													thoughtless&nbsp;&nbsp;&nbsp; 
													tidy&nbsp;&nbsp;&nbsp; timid&nbsp;&nbsp;&nbsp; 
													weak&nbsp;&nbsp;&nbsp; tough&nbsp;&nbsp;&nbsp; 
													wise</span></td>
												</tr>
											</table>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;</font></p>
										</div>
										<p style="margin: 0 80px">
										<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;</font></p>
										<p style="margin: 0 80px">
										<font face="Arial" style="font-size: 16pt" color="#333333">
										To infer the traits of a character in a 
										story, we need to analyze what he or she 
										does and says. The words and actions of 
										a character make up evidence that we can 
										use for this purpose.<br>
										<br>
										</font>
										<font face="Arial" style="font-size: 16pt" color="#800080">
										When Gary saw Mrs. Medina drop her 
										wallet, he picked it up and ran after 
										the lady to return the wallet to her.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
										<br>
										The sentence above describes Gary's 
										actions when Mrs. Medina dropped her 
										wallet. Since he returned the wallet 
										instead of keeping it, we may infer that 
										Gary is an honest person.<br>
										<br>
										Below are more examples of character 
										traits inferred from the words and 
										actions of the character.<br>
										<br>
										<br>
										</font>
										<font face="Arial" style="font-size: 16pt" color="#800080">
										<b>More Examples of Inferred
										Character Traits</b></font></p>
										<p style="margin: 0 80px">&nbsp;</p>
										<div align="center">
										<table width="82%" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
											<tr>
												<td align="center" style="padding: 25px;" width="464">
												<span lang="EN-US" style="font-size: 16pt; color: #333333">
												Carlos saw the old woman 
												struggling with the heavy boxes 
												she was carrying. Carlos 
												approached her and said, &quot;May I 
												help you, Ma'am?&quot;</span></td>
												<td align="center" style="padding: 25px;">
												<font color="#333333">
												<span lang="EN-US" style="font-size: 16pt">
												Inferred Traits:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Polite 
												and Helpful</font></span></td>
											</tr>
											<tr>
												<td align="center" style="padding: 25px;" width="464">
												<span lang="EN-US" style="font-size: 16pt; color: #333333">
												Rudy heard a baby crying inside 
												the burning house. He rushed 
												inside the house at once and 
												carried the baby out to safety.</span></td>
												<td align="center" style="padding: 25px;">
												<font color="#333333">
												<span lang="EN-US" style="font-size: 16pt">
												Inferred Traits:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Brave 
												and Heroic</font></span></td>
											</tr>
											<tr>
												<td align="center" style="padding: 25px;" width="464">
												<span lang="EN-US" style="font-size: 16pt; color: #333333">
												The old man was coughing 
												continuously as he walked very 
												slowly and unsteadily.</span></td>
												<td align="center" style="padding: 25px;">
												<font color="#333333">
												<span lang="EN-US" style="font-size: 16pt">
												Inferred Traits:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Weak 
												and Sick</font></span></td>
											</tr>
										</table>
										</div>
										<p style="margin: 0 80px">&nbsp;</p>
										<div align="center">
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
										</div>
										<p style="margin: 0 80px">
										<font face="Arial" style="font-size: 16pt" color="#0000CC">
										<b>Inferring Character Feelings<br>
										</b></font>
										<font face="Arial" style="font-size: 16pt" color="#333333">
										<br>
										Character feelings refer to the emotions 
										of a character, or what he or she feels 
										at a certain point in the story.<br>
										<br>
										Unlike traits, the feelings of a 
										character can change quickly or 
										frequently. Character feelings are 
										affected by what's happening to the 
										character during that moment.<br>
										<br>
										Below are examples of character 
										feelings.<br>
										<br>
										<br>
										</font>
										<font face="Arial" style="font-size: 16pt" color="#800080">
										<b>Examples of Character Feelings</b></font></p>
										<p style="margin: 0 80px">&nbsp;</p>
										<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
											<tr>
												<td align="center" style="padding: 25px;">
												<p align="justify">
												<span lang="EN-US" style="font-size: 16pt; color: #333333">
												Angry &nbsp;&nbsp; Annoyed &nbsp;&nbsp; Afraid &nbsp;&nbsp; 
												Anxious &nbsp;&nbsp; Alarmed &nbsp;&nbsp; Awed &nbsp;&nbsp; 
												Amazed &nbsp;&nbsp; Astonished &nbsp;&nbsp; Amused 
												&nbsp;&nbsp; Ashamed &nbsp;&nbsp; Bothered &nbsp;&nbsp; 
												Bewildered &nbsp;&nbsp; Cranky &nbsp;&nbsp; 
												Depressed &nbsp;&nbsp; Discouraged &nbsp;&nbsp; 
												Delighted &nbsp;&nbsp; Disgusted &nbsp;&nbsp; 
												Disappointed &nbsp;&nbsp; Dismayed &nbsp;&nbsp; 
												Dejected &nbsp;&nbsp; Elated &nbsp;&nbsp; 
												Enthusiastic &nbsp;&nbsp; Embarrassed &nbsp;&nbsp; 
												Edgy &nbsp;&nbsp; Excited &nbsp;&nbsp; Envious &nbsp;&nbsp; 
												Exhausted &nbsp;&nbsp; Eager &nbsp;&nbsp; Ecstatic 
												&nbsp;&nbsp; Enraged &nbsp;&nbsp; Eager &nbsp;&nbsp; 
												Frightened &nbsp;&nbsp; Fearful &nbsp;&nbsp; Furious 
												&nbsp;&nbsp; Frustrated &nbsp;&nbsp; Glad &nbsp;&nbsp; Gloomy 
												&nbsp;&nbsp; Glum &nbsp;&nbsp; Grateful &nbsp;&nbsp; Grouchy 
												&nbsp;&nbsp; Guilty &nbsp;&nbsp; Happy &nbsp;&nbsp; Humiliated 
												&nbsp;&nbsp; Hurt &nbsp;&nbsp; Horrified &nbsp;&nbsp; Hesitant 
												&nbsp;&nbsp; Humbled &nbsp;&nbsp; Heartbroken &nbsp;&nbsp; 
												Hysterical &nbsp;&nbsp; Irritated &nbsp;&nbsp; 
												Impatient &nbsp;&nbsp; Jealous &nbsp;&nbsp; Joyful 
												&nbsp;&nbsp; Jittery adventurous &nbsp;&nbsp; Lonely 
												&nbsp;&nbsp; Mad &nbsp;&nbsp; Miserable &nbsp;&nbsp; Nervous 
												&nbsp;&nbsp; Offended &nbsp;&nbsp; Outraged &nbsp;&nbsp; 
												Panicky &nbsp;&nbsp; Pleased &nbsp;&nbsp; Peeved &nbsp;&nbsp; 
												Relieved &nbsp;&nbsp; Relaxed &nbsp;&nbsp; Resentful 
												&nbsp;&nbsp; Reluctant &nbsp;&nbsp; Remorseful &nbsp;&nbsp; 
												Rattled &nbsp;&nbsp; Sad &nbsp;&nbsp; Surprised &nbsp;&nbsp; 
												Scared &nbsp;&nbsp; Sorrowful &nbsp;&nbsp; Stressed 
												&nbsp;&nbsp; Startled &nbsp;&nbsp; Thankful &nbsp;&nbsp; 
												Terrified &nbsp;&nbsp; Tired &nbsp;&nbsp; Troubled 
												&nbsp;&nbsp; Threatened &nbsp;&nbsp; Uneasy &nbsp;&nbsp; 
												Unhappy &nbsp;&nbsp; Vexed &nbsp;&nbsp; Worried &nbsp;&nbsp; 
												Weak &nbsp;&nbsp; Weary &nbsp;&nbsp; Woeful</span></td>
											</tr>
										</table>
										<blockquote>
											<blockquote>
												<p style="margin-bottom: 10px">&nbsp;<br class="Apple-interchange-newline">
												<font face="Arial" style="font-size: 16pt" color="#333333">
												To infer the feelings of a 
												character at a certain point in 
												the story, we need to analyze 
												what he or she does and says 
												around that point. The words and 
												actions of a character, and the 
												things around him or her, make 
												up evidence that we can use for 
												this purpose.<br>
												<br>
												</font>
												<font face="Arial" style="font-size: 16pt" color="#800080">
												Francis cried when he realized 
												that he got lost. He was now all 
												alone in the dark and eerie 
												forest.<br>
												</font>
												<font face="Arial" style="font-size: 16pt" color="#333333">
												<br>
												The sentence above tells us that 
												Francis cried, and that he was 
												alone in a scary place. From 
												this evidence, we may infer that 
												Francis felt lonely and afraid, 
												being all alone in the dark 
												forest.<br>
												<br>
												Below are more examples of 
												character feelings inferred from 
												the words and actions of the 
												character.<br>
												&nbsp;</font></p>
										<p style="margin-right:80px; margin-top:0; margin-bottom:0">
										<font face="Arial" style="font-size: 16pt" color="#800080">
										<b>More Examples of Inferred
										Character Feelings</b></font></p>
										<p style="margin: 0 80px">&nbsp;</p>
												<div align="left">
										<table width="740" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
											<tr>
												<td align="center" style="padding: 25px;" width="352">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														Raiza watched the clock 
														tick second by second as 
														she waited for her math 
														class to end.</span></td>
												<td align="center" style="padding: 25px;">
												<font color="#333333">
														<span lang="EN-US" style="font-size: 16pt">
														Inferred Feeling:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Bored</font></span></td>
											</tr>
											<tr>
												<td align="center" style="padding: 25px;" width="352">
												<span lang="EN-US" style="font-size: 16pt; color: #333333">
														Harry smacked his lips 
														as he gorged on the 
														fried chicken. He didn't 
														even pause to breathe.</span></td>
												<td align="center" style="padding: 25px;">
												<font color="#333333">
														<span lang="EN-US" style="font-size: 16pt">
														Inferred Feeling:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Hungry</font></span></td>
											</tr>
											<tr>
												<td align="center" style="padding: 25px;" width="352">
														<span lang="EN-US" style="font-size: 16pt; color: #333333">
														It was Jenny's turn to 
														sing onstage. Her hands 
														were cold and her heart 
														was beating fast.</span></td>
												<td align="center" style="padding: 25px;">
														<font color="#333333">
														<span lang="EN-US" style="font-size: 16pt">
														Inferred Feeling:&nbsp;</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">Nervous</font></span></td>
											</tr>
										</table>
												</div>
										<p style="margin: 0 80px">&nbsp;</p>
												<p>&nbsp;</p>
											</blockquote>
										</blockquote>
										<div align="center">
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