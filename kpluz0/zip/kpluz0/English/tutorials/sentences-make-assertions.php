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
<title>Forming Sentences to Make Assertions - EnglishPluz.com</title>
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
										to Make Assertions</font></span><div align="center">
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
																	In the 
																	previous 
																	lesson, we 
																	learned how 
																	to construct 
																	sentences to 
																	express 
																	opinions. In 
																	this lesson, 
																	we will 
																	learn how to 
																	construct 
																	sentences to 
																	make 
																	assertions.<br>
																	<br>
																	An assertion 
																	is a 
																	confident 
																	and forceful 
																	statement of 
																	one's 
																	belief. 
																	Unlike 
																	merely 
																	stating 
																	one's 
																	opinion, 
																	making an 
																	assertion 
																	aims to 
																	convince 
																	other people 
																	to accept 
																	the asserted 
																	idea. A 
																	person who 
																	is not 
																	afraid to 
																	make 
																	assertions 
																	is said to 
																	be 
																	assertive.<br>
																	<br>
																	An assertion 
																	may or may 
																	not be true. 
																	In fact, 
																	people 
																	generally 
																	make 
																	assertions 
																	without 
																	providing 
																	evidence 
																	that back 
																	them up. 
																	However, 
																	when a 
																	person 
																	asserts 
																	something, 
																	he or she 
																	truly means 
																	it.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Importance 
																	of Being 
																	Assertive<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Some people 
																	get what 
																	they want by 
																	being too 
																	aggressive. 
																	This 
																	approach 
																	involves 
																	hostility or 
																	violence and 
																	tends to 
																	step on 
																	other 
																	people's 
																	rights. It 
																	therefore 
																	ruins the 
																	aggressor's 
																	personal 
																	relationships 
																	with other 
																	people.<br>
																	<br>
																	Other people 
																	avoid 
																	conflicts, 
																	so they 
																	choose to be 
																	passive when 
																	dealing with 
																	difficult 
																	situations. 
																	This 
																	prevents 
																	them from 
																	standing up 
																	for their 
																	rights, 
																	making them 
																	vulnerable 
																	to being 
																	taken 
																	advantage 
																	of.<br>
																	<br>
																	Being 
																	assertive 
																	allows you 
																	to stand up 
																	for your 
																	rights 
																	without 
																	harming your 
																	relationships 
																	with other 
																	people. It 
																	is therefore 
																	important to 
																	learn how to 
																	make 
																	assertions.<br>
																	<br>
																	Being 
																	assertive is 
																	different 
																	from being 
																	aggressive 
																	because, 
																	unlike the 
																	latter, it 
																	doesn't 
																	involve 
																	hostility or 
																	violence. It 
																	just 
																	involves 
																	direct, 
																	honest, and 
																	firm 
																	communication 
																	with other 
																	people.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Types of 
																	Assertion</b></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	There are 
																	four basic 
																	types of 
																	assertion: 
																	basic 
																	assertion, 
																	empathic 
																	assertion, 
																	I-Language 
																	assertion, 
																	and 
																	escalating 
																	assertion. 
																	Let us now 
																	look at each 
																	type of 
																	assertion.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Basic 
																	Assertion</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Basic 
																	assertion 
																	refers to a 
																	straightforward 
																	statement of 
																	what you're 
																	feeling or 
																	thinking. It 
																	is therefore 
																	the simplest 
																	type of 
																	assertion.<br>
																	<br>
																	Say, for 
																	example, 
																	that someone 
																	interrupts 
																	you while 
																	you're 
																	speaking. 
																	You may 
																	respond by 
																	saying, 
																	&quot;Excuse me, 
																	I'd like to 
																	finish what 
																	I'm saying.&quot;<br>
																	<br>
																	This 
																	response is 
																	an example 
																	of a basic 
																	assertion. 
																	It is simple 
																	and direct 
																	to the 
																	point.<br>
																	<br>
																	Here are 
																	other 
																	examples of 
																	basic 
																	assertion:<br>
																	<br>
																	1. We can 
																	not afford 
																	to buy a new 
																	car right 
																	now.<br>
																	<br>
																	2. All prime 
																	numbers are 
																	odd.<br>
																	<br>
																	3. 
																	Artificial 
																	intelligence 
																	is a very 
																	dangerous 
																	technology.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Empathic 
																	Assertion</u></font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	Empathic 
																	assertion is 
																	a type of 
																	assertion 
																	that conveys 
																	sensitivity 
																	to the other 
																	person. It 
																	starts with 
																	an 
																	acknowledgement 
																	of the other 
																	person's 
																	situation or 
																	feelings 
																	then ends 
																	with a 
																	statement 
																	standing up 
																	for your 
																	rights or 
																	interests.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	I know that 
																	you want to 
																	go home 
																	early, but 
																	we need to 
																	finish this 
																	report 
																	today.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	In the 
																	example 
																	above, the 
																	first part 
																	acknowledges 
																	the desire 
																	of the other 
																	person to 
																	leave early 
																	while the 
																	second part 
																	asserts that 
																	the report 
																	needs to be 
																	finished 
																	that day.<br>
																	<br>
																	Here are 
																	other 
																	examples of 
																	emphatic 
																	assertion:<br>
																	<br>
																	1. I can see 
																	that you 
																	want those 
																	shoes badly, 
																	but I didn't 
																	bring enough 
																	money with 
																	me.<br>
																	<br>
																	2. We're 
																	aware that 
																	you need a 
																	raise, but 
																	the company 
																	simply can't 
																	afford it 
																	right now.<br>
																	<br>
																	3. I 
																	understand 
																	why you 
																	acted that 
																	way, but we 
																	can not 
																	tolerate 
																	that kind of 
																	behavior.<br>
																	<br>
																	Empathic 
																	assertion is 
																	effective 
																	because 
																	acknowledging 
																	the emotions 
																	of the other 
																	person makes 
																	them feel 
																	that you 
																	care about 
																	them.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	I-Language 
																	Assertion<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	I-Language 
																	assertion is 
																	a type of 
																	assertion 
																	that's in 
																	the first 
																	person so 
																	its subject 
																	is always 
																	'I' (that's 
																	how it got 
																	its name).<br>
																	<br>
																	I-language 
																	assertion is 
																	used to 
																	express your 
																	negative 
																	feelings 
																	about how 
																	you are 
																	affected by 
																	someone 
																	else's 
																	behavior. It 
																	is therefore 
																	a great way 
																	to manage 
																	conflicts.<br>
																	<br>
																	The basic 
																	structure of 
																	I-Language 
																	assertions 
																	consists of 
																	three parts 
																	that 
																	describe the 
																	following:<br>
																	<br>
																	1. the 
																	second 
																	person's 
																	behavior<br>
																	<br>
																	2. how this 
																	behavior 
																	affects you<br>
																	<br>
																	3. what you 
																	want the 
																	second 
																	person to do<br>
																	<br>
																	Below are 
																	examples of 
																	I-language 
																	assertions. 
																	Find the 
																	three 
																	I-language 
																	parts in 
																	each of 
																	them.<br>
																	<br>
																	1. Whenever 
																	you shout at 
																	me, I feel 
																	disrespected. 
																	Please don't 
																	ever shout 
																	at me again.<br>
																	<br>
																	2. When you 
																	lied to me 
																	yesterday, I 
																	almost lost 
																	my trust in 
																	you. Please 
																	don't lie to 
																	me again.<br>
																	<br>
																	3. I get 
																	annoyed 
																	whenever you 
																	take things 
																	from my 
																	room, so 
																	please ask 
																	for 
																	permission 
																	first.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Escalating 
																	Assertion<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Escalating 
																	assertion 
																	refers to a 
																	type of 
																	assertion 
																	that's used 
																	to get a 
																	desired 
																	response if 
																	a prior 
																	assertion 
																	has failed 
																	to do so. It 
																	aims to 
																	increase the 
																	pressure on 
																	the second 
																	person to 
																	respond 
																	promptly.<br>
																	<br>
																	Below are 
																	examples of 
																	escalating 
																	assertions. 
																	Study how 
																	they are 
																	worded to 
																	get a prompt 
																	response 
																	from the 
																	second 
																	person.<br>
																	<br>
																	1. If you do 
																	not finish 
																	this cabinet 
																	today, I 
																	will find 
																	another 
																	carpenter.<br>
																	<br>
																	2. If you 
																	don't submit 
																	your report, 
																	you'll 
																	certainly 
																	get a 
																	failing 
																	grade.<br>
																	<br>
																	3. If you 
																	don't report 
																	this to the 
																	police, 
																	you'd end up 
																	in jail.</font></p>
											<p style="margin: 0 80px">
											&nbsp;</p>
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