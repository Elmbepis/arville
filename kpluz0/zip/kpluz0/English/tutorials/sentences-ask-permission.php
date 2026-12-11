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
<title>Forming Sentences to Ask Permission - EnglishPluz.com</title>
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
										to Ask Permission</font></span><div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In a 
																	previous 
																	lesson, 
																	we've 
																	learned that 
																	we can use 
																	modal verbs 
																	to ask 
																	permission. 
																	In this 
																	lesson, we 
																	will 
																	practice 
																	forming 
																	sentences to 
																	ask 
																	permission 
																	using not 
																	just modal 
																	verbs, but 
																	certain 
																	phrases as 
																	well.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Using 
																	Modal Verbs 
																	to Ask 
																	Permission<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sentences 
																	that use 
																	modal verbs 
																	to ask for 
																	permission 
																	are often in 
																	the first 
																	person. They 
																	therefore 
																	use either 
																	'I' or 'we' 
																	as the 
																	subject.<br>
																	<br>
																	The three 
																	modal verbs 
																	commonly 
																	used for 
																	asking 
																	permission 
																	are may, 
																	can, and 
																	could. Let's 
																	look at some 
																	examples to 
																	see how 
																	they're 
																	used.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#0000CC">
																	Using 'May'<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I bring this 
																	book home?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	modal verb 
																	'may' was 
																	used to ask 
																	for 
																	permission 
																	to bring a 
																	book home. 
																	'May' is a 
																	helping verb 
																	so it was 
																	used with 
																	another 
																	verb: 
																	'bring'.<br>
																	<br>
																	Using 'may' 
																	is the most 
																	polite or 
																	formal way 
																	to ask for 
																	permission 
																	in the 
																	English 
																	language. 
																	This is what 
																	you should 
																	use when 
																	asking 
																	permission 
																	from older 
																	people or 
																	people in 
																	authority.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'may' to ask 
																	permission:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	we go to the 
																	playground 
																	today?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I give this 
																	toy to 
																	Timothy?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I watch TV 
																	after I 
																	finish my 
																	homework?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Adding the 
																	word 
																	'please' to 
																	your 
																	sentence 
																	makes it 
																	even more 
																	polite, as 
																	shown in 
																	this 
																	example:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	May</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I use your 
																	bathroom
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	please</font><font face="Arial" style="font-size: 16pt" color="#800080">?<br>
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
																	In general, 
																	'can' is a 
																	modal verb 
																	that's used 
																	to express 
																	ability. For 
																	this reason, 
																	the phrase 
																	'can I' may 
																	be 
																	interpreted 
																	as 'do I 
																	have the 
																	ability to' 
																	when used in 
																	a question.<br>
																	<br>
																	Say, for 
																	example, 
																	that you ask 
																	your teacher 
																	this 
																	question: 
																	&quot;Can I go to 
																	the 
																	bathroom?&quot; 
																	She might 
																	reply, &quot;Yes, 
																	but you are 
																	not allowed 
																	to.&quot;<br>
																	<br>
																	Her 'yes' 
																	response 
																	refers to 
																	your ability 
																	to walk to 
																	the 
																	restroom, 
																	not to your 
																	asking 
																	permission 
																	to do so. To 
																	avoid 
																	confusion, 
																	teachers 
																	encourage 
																	students to 
																	use 'may', 
																	not 'can', 
																	when asking 
																	permission.<br>
																	<br>
																	Nonetheless, 
																	the use of 
																	'can' to ask 
																	permission 
																	is now 
																	becoming 
																	more and 
																	more common 
																	and, 
																	therefore, 
																	acceptable. 
																	Still, you 
																	should 
																	probably use 
																	it only for 
																	informal 
																	situations, 
																	such as when 
																	asking 
																	permission 
																	from 
																	friends.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I borrow 
																	your guitar 
																	for a 
																	moment?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	modal verb 
																	'can' was 
																	used to ask 
																	for 
																	permission 
																	to borrow a 
																	guitar. Like 
																	'may', 'can' 
																	is a helping 
																	verb so it 
																	was used 
																	with another 
																	verb: 
																	'borrow'.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'can' to ask 
																	permission:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I slice the 
																	cake now?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I open the 
																	windows in 
																	the kitchen?<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Can</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	we look at 
																	your stamp 
																	collection?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>Using 
																	'Could'<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The word 
																	'could' 
																	generally 
																	serves as 
																	the past 
																	tense of 
																	'can'. 
																	However, it 
																	is also used 
																	as an 
																	alternative 
																	to 'may' and 
																	'can' when 
																	asking for 
																	permission.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I make more 
																	lemonade for 
																	my friends?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	sentence 
																	above, the 
																	modal verb 
																	'could' was 
																	used to ask 
																	for 
																	permission 
																	to make more 
																	lemonade. 
																	Again, 
																	'could' is a 
																	helping verb 
																	so it was 
																	used with 
																	another 
																	verb: 
																	'make'.<br>
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'could' to 
																	ask 
																	permission:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I fly a kite 
																	outside?<br>
																	<br>
																	2.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I buy a new 
																	pair of 
																	sneakers?<br>
																	<br>
																	3.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Could</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	we use your 
																	phone to 
																	watch 
																	videos?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Using 
																	Other 
																	Phrases to 
																	Ask 
																	Permission<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Sometimes, 
																	we hesitate 
																	to ask for 
																	permission 
																	to do 
																	something 
																	that might 
																	cause some 
																	inconvenience 
																	or even 
																	disturbance. 
																	In such a 
																	case, it 
																	might be 
																	better to 
																	begin our 
																	sentence 
																	with 'do you 
																	mind if I' 
																	or 'would 
																	you mind if 
																	I'.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Do you mind 
																	if I</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	park my car 
																	here?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The first 
																	part of the 
																	sentence 
																	above starts 
																	with 'do you 
																	mind if I'. 
																	Its second 
																	part 
																	consists of 
																	the complete 
																	verb phrase 
																	for the 
																	action 
																	you're 
																	asking 
																	permission 
																	for, 'park 
																	my car 
																	here'.<br>
																	<br>
																	Here's a 
																	similar 
																	sentence 
																	that starts 
																	with 'would 
																	you mind' 
																	instead of 
																	'do you 
																	mind':<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	Would you 
																	mind if I</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	share this 
																	photo with 
																	our friends?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Here are 
																	more 
																	examples of 
																	sentences 
																	that use 
																	'do/would 
																	you mind if' 
																	to ask for 
																	permission:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	1. Do you 
																	mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	if I turn up 
																	the volume 
																	of the TV?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	2. Would you 
																	mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	if I bring 
																	some friends 
																	with me?<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	3. Do you 
																	mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	if I leave 
																	the package 
																	with him?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	4. Would you 
																	mind</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	if we 
																	practice in 
																	your garage?</font></p>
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