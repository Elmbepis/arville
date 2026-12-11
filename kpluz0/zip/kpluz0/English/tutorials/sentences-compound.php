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
<title>Compound Sentences - EnglishPluz.com</title>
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
										Compound Sentences</font></span><div align="center">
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
																	A clause is 
																	a group of 
																	words that 
																	contains a 
																	subject and 
																	a predicate. 
																	It is an 
																	independent 
																	clause if it 
																	can stand 
																	alone as a 
																	sentence. 
																	Otherwise, 
																	it is just a 
																	dependent 
																	clause.<br>
																	<br>
																	The table 
																	below shows 
																	examples of 
																	dependent 
																	and 
																	independent 
																	clauses.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of Clauses</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="91%" align="left" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">
													<font color="#CC0000">
													Dependent Clauses<br>
													(can't be a sentence):<font color="#000000"><br>
													<br>
													</font></font></span>
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													when your cousin saw her<br>
													unless my friend is there<br>
													because the bus did not 
													arrive<br>
													while the jazz band played<br>
													before the food gets cold</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													<font color="#CC0000">
													Independent Clauses<br>
													(can be a sentence):<font color="#000000"><br>
													<br>
													</font></font></span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">my 
													sister wrote him a letter<br>
													it makes a rumbling sound<br>
													the dog chased the cat<br>
													they finished their project 
													on time</font></span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	<br>
																	A compound 
																	sentence is 
																	a sentence 
																	that has two 
																	or more 
																	independent 
																	clauses 
																	joined by a 
																	coordinating 
																	conjunction 
																	or a 
																	semicolon.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I want to 
																	buy some 
																	food, </font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000">
																	but</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	I have no 
																	money.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The sentence 
																	above is a 
																	compound 
																	sentence 
																	because it 
																	has two 
																	independent 
																	clauses 
																	joined by 
																	the 
																	coordinating 
																	conjunction 
																	'but'.<br>
																	<br>
																	As you can 
																	see, the 
																	independent 
																	clauses in 
																	the example 
																	above can 
																	stand alone 
																	as complete 
																	sentences. 
																	We can, in 
																	fact, split 
																	the compound 
																	sentence 
																	into two 
																	sentences:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I want to 
																	buy some 
																	food.<br>
																	I have no 
																	money.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	We've 
																	learned in a 
																	previous 
																	lesson how 
																	to use the 
																	seven 
																	coordinating 
																	conjunctions: 
																	'for', 
																	'and', 
																	'nor', 
																	'but', 'or', 
																	'yet', and 
																	'so' 
																	(remember 
																	the acronym 
																	'FANBOYS'?). 
																	We can use 
																	any of these 
																	coordinating 
																	conjunctions 
																	to join two 
																	independent 
																	clauses to 
																	form a 
																	compound 
																	sentence.<br>
																	<br>
																	As mentioned 
																	earlier, we 
																	can also 
																	join 
																	independent 
																	clauses 
																	using a 
																	semicolon, 
																	';'. Below 
																	is an 
																	example of a 
																	compound 
																	sentence 
																	with a 
																	semicolon:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I watched 
																	that horror 
																	movie 
																	yesterday</font><font face="Arial" style="font-size: 16pt" color="#CC0000">;</font><font face="Arial" style="font-size: 16pt" color="#800080"> 
																	it wasn't 
																	scary enough 
																	for me.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Note that 
																	independent 
																	clauses 
																	separated by 
																	a semicolon 
																	in a 
																	compound 
																	sentence 
																	should be 
																	related in 
																	some way. 
																	Also, the 
																	first letter 
																	after the 
																	semicolon 
																	shouldn't be 
																	capitalized 
																	unless it's 
																	a proper 
																	noun.<br>
																	<br>
																	The table 
																	below shows 
																	more 
																	examples of 
																	compound 
																	sentences.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<b>Examples 
																	of Compound 
																	Sentences</b></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td width="92%" align="left" style="padding: 25px;">
													<font color="#333333">
													<span lang="EN-US" style="font-size: 16pt">
													1. Mario did not go with 
													them,</span></font><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">&nbsp;<font color="#CC0000">for&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">he 
													was sleepy.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">2. 
													This car is too small,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">and&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">that 
													car is too expensive.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">3. We 
													have never been to 
													Australia,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">nor&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">have 
													we been to Europe.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">4 I 
													studied hard for the test,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">but&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">I 
													still got a low score.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">5. You 
													can watch TV here,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">or&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">you 
													can have some tea with us.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">6. The 
													young prince was very 
													scared,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">yet&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">he 
													went inside the cave anyway.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">7. He 
													couldn't find his shoes,&nbsp;</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">so&nbsp;</font></span><font color="#333333"><span lang="EN-US" style="font-size: 16pt">he 
													wore slippers to the market 
													instead.</span></font><font color="#CC0000"><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><br>
													<br>
													</span></font>
													<span lang="EN-US" style="font-size: 16pt">
													<font color="#333333">8. I 
													tried their pistachio ice 
													cream today</font></span><span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)"><font color="#CC0000">;<font color="#000000">&nbsp;</font></font></span><span lang="EN-US" style="font-size: 16pt"><font color="#333333">it 
													was delicious.</font></span></td>
												</tr>
											</table>
											<p style="margin: 0 80px" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											<br>
											<br>
											Compound sentences are important 
											because they allow us to shorten the 
											way we express our thoughts. We can 
											also use them to show contrast 
											between two ideas or how two ideas 
											are related.</font></p>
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