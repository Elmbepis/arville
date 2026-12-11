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
										Keeping Classroom<br>
										Discussions on Track</font></span><div align="center">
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
																	Classroom 
																	discussion 
																	refers to 
																	the activity 
																	in which the 
																	teacher and 
																	students 
																	exchange 
																	views on a 
																	specific 
																	topic. The 
																	topic 
																	discussed is 
																	usually one 
																	that the 
																	teacher has 
																	previously 
																	lectured on.<br>
																	<br>
																	Participation 
																	in classroom 
																	discussions 
																	is an 
																	important 
																	ingredient 
																	of every 
																	student's 
																	education. 
																	Unfortunately, 
																	classroom 
																	discussions 
																	sometimes 
																	get 
																	off-track 
																	and become 
																	unproductive.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	how to keep 
																	classroom 
																	discussions 
																	on track to 
																	make them 
																	effective 
																	and 
																	productive.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Importance 
																	of Classroom 
																	Discussions<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Studies have 
																	shown that 
																	classroom 
																	discussions 
																	result in 
																	greater 
																	student 
																	learning. 
																	They also 
																	develop the 
																	students' 
																	critical-thinking 
																	skills.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Benefits 
																	of Classroom 
																	Discussions<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Classroom 
																	discussions 
																	provide the 
																	following 
																	benefits:<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1) It 
																	increases 
																	the 
																	students' 
																	interest in 
																	the lesson.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Lectures 
																	alone can be 
																	monotonous 
																	to students. 
																	However, 
																	mixing 
																	lively 
																	classroom 
																	discussions 
																	with 
																	lectures can 
																	bring 
																	excitement 
																	to their 
																	learning 
																	experience. 
																	Since 
																	students get 
																	different 
																	perspectives 
																	on the topic 
																	during the 
																	discussion, 
																	they tend to 
																	become more 
																	interested 
																	in and pay 
																	more 
																	attention to 
																	the lesson.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2) It 
																	provides the 
																	teacher with 
																	feedback.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Classroom 
																	discussions 
																	provide 
																	teachers 
																	with an 
																	opportunity 
																	to listen to 
																	their 
																	students' 
																	thoughts and 
																	answers to 
																	questions. 
																	This 
																	provides 
																	them with 
																	valuable 
																	feedback on 
																	how well the 
																	students 
																	have 
																	mastered the 
																	lesson.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3) It 
																	promotes 
																	students' 
																	preparation 
																	for academic 
																	activities.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If conducted 
																	properly, 
																	classroom 
																	discussions 
																	can be an 
																	enjoyable 
																	activity for 
																	students. 
																	Once 
																	students 
																	enjoy 
																	classroom 
																	discussions, 
																	they become 
																	more eager 
																	to 
																	participate 
																	in them. 
																	Their 
																	enthusiasm 
																	would 
																	motivate 
																	them not 
																	only to 
																	prepare for 
																	classroom 
																	discussions, 
																	but for 
																	other 
																	academic 
																	activities 
																	as well.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4) It 
																	develops the 
																	students' 
																	oral 
																	communication 
																	skills.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Classroom 
																	discussions 
																	allow 
																	students to 
																	say what's 
																	on their 
																	mind and 
																	defend their 
																	ideas. 
																	Regular 
																	exposure to 
																	classroom 
																	discussions 
																	not only 
																	hones their 
																	oral 
																	communication 
																	skills but 
																	also boosts 
																	their 
																	self-confidence.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	5) It can be 
																	used to 
																	promote 
																	discipline 
																	inside the 
																	classroom.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	There are 
																	rules to 
																	follow 
																	during 
																	classroom 
																	discussions 
																	that, if 
																	enforced 
																	correctly by 
																	the teacher, 
																	promote 
																	discipline 
																	among 
																	students. 
																	These rules 
																	include 
																	being polite 
																	at all 
																	times, 
																	respecting 
																	others' 
																	opinions, 
																	and keeping 
																	the 
																	discussion 
																	orderly.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Classroom 
																	Discussion 
																	Guidelines 
																	for Students<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Achieving a 
																	fruitful 
																	discussion 
																	is not 
																	solely the 
																	responsibility 
																	of the 
																	teacher. The 
																	students 
																	also need to 
																	participate 
																	wholeheartedly 
																	to make the 
																	activity 
																	productive.<br>
																	<br>
																	Let's look 
																	at some 
																	things that 
																	you must do 
																	when 
																	participating 
																	in a 
																	classroom 
																	discussion.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	1. Come 
																	prepared.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If your 
																	teacher 
																	announced 
																	the topic of 
																	your 
																	discussion 
																	in advance, 
																	you need to 
																	prepare for 
																	the 
																	discussion. 
																	This 
																	preparation 
																	includes 
																	reading up 
																	on the topic 
																	and listing 
																	questions 
																	that you can 
																	bring to the 
																	discussion.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	2. Be 
																	interested.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Lack of 
																	interest on 
																	the part of 
																	students is 
																	a common 
																	reason why 
																	class 
																	discussions 
																	fail. You 
																	must 
																	therefore 
																	show great 
																	interest in 
																	the 
																	discussion. 
																	Not looking 
																	interested 
																	may rub off 
																	on other 
																	people, 
																	causing them 
																	to lose 
																	interest as 
																	well.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	3. Listen 
																	well.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Students 
																	engaged in a 
																	classroom 
																	discussion 
																	should not 
																	only be 
																	active 
																	speakers, 
																	but good 
																	listeners as 
																	well. You 
																	can not 
																	respond well 
																	to other 
																	students if 
																	you don't 
																	hear and 
																	understand 
																	their ideas. 
																	Thus, pay 
																	attention to 
																	others when 
																	they're 
																	talking.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	4. Be 
																	respectful.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Aside from 
																	trying to 
																	understand 
																	other 
																	people's 
																	ideas, you 
																	should also 
																	respect 
																	these ideas. 
																	You need to 
																	keep an open 
																	mind and 
																	remember 
																	that people 
																	have 
																	different 
																	opinions. As 
																	such, you 
																	shouldn't 
																	force your 
																	opinions on 
																	others.<br>
																	<br>
																	If you need 
																	to disagree 
																	with a 
																	person, do 
																	so in a 
																	respectful 
																	manner. As 
																	an example, 
																	you may 
																	start your 
																	statement 
																	with &quot;I 
																	understand 
																	your belief 
																	that...&quot; and 
																	end it with 
																	&quot;but I have 
																	to disagree 
																	with you.&quot; 
																	You may then 
																	proceed by 
																	explaining 
																	your own 
																	point of 
																	view.<br>
																	<br>
																	To reduce 
																	the chance 
																	of 
																	conflicts, 
																	you should 
																	focus on the 
																	ideas being 
																	discussed, 
																	not on any 
																	personal 
																	issues.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	5. Share 
																	your views 
																	but don't 
																	monopolize.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Student 
																	participation 
																	is the key 
																	ingredient 
																	of any 
																	healthy 
																	classroom 
																	discussion. 
																	Thus, you 
																	shouldn't be 
																	afraid to 
																	share your 
																	views and 
																	say what 
																	you're 
																	thinking.<br>
																	<br>
																	Many 
																	students 
																	choose to 
																	remain 
																	silent for 
																	fear of 
																	being 
																	embarrassed. 
																	However, no 
																	classroom 
																	discussion 
																	could take 
																	place if 
																	everyone 
																	feels this 
																	way. Making 
																	mistakes is 
																	part of 
																	learning, so 
																	always 
																	participate 
																	in your 
																	classroom 
																	discussions.<br>
																	<br>
																	Some 
																	students 
																	tend to do 
																	the opposite 
																	though - 
																	they spend 
																	too much 
																	time talking 
																	and 
																	monopolize 
																	the 
																	discussion. 
																	This should 
																	also be 
																	avoided 
																	since it 
																	prevents the 
																	other 
																	students 
																	from sharing 
																	their 
																	opinions.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	6. Maintain 
																	eye contact.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	As in any 
																	conversation, 
																	try to 
																	maintain eye 
																	contact with 
																	the other 
																	participants 
																	of your 
																	classroom 
																	discussion, 
																	whether 
																	you're 
																	speaking or 
																	listening. 
																	This shows 
																	them that 
																	you're 
																	interested 
																	to share 
																	your views 
																	with them 
																	and to learn 
																	from them as 
																	well.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	7. Help keep 
																	the 
																	discussion 
																	going.<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Keeping the 
																	discussion 
																	going and on 
																	track is 
																	perhaps the 
																	most 
																	challenging 
																	task of your 
																	teacher. You 
																	and other 
																	students 
																	must 
																	therefore do 
																	your part to 
																	make the 
																	discussion 
																	productive. 
																	The next 
																	section 
																	discusses 
																	some 
																	strategies 
																	to keep a 
																	discussion 
																	on track.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Strategies 
																	to Keep a 
																	Discussion 
																	on Track<br>
																	</b></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	The teacher 
																	and students 
																	can use 
																	several 
																	strategies 
																	to keep a 
																	class 
																	discussion 
																	going and 
																	maintain it 
																	on track. 
																	These 
																	strategies 
																	include:<br>
																	<br>
																	- asking for 
																	clarification<br>
																	- asking for 
																	evidence<br>
																	- 
																	paraphrasing<br>
																	- agreeing<br>
																	- 
																	disagreeing<br>
																	- adding<br>
																	- 
																	summarizing<br>
																	- reminding 
																	others to 
																	stay on 
																	topic<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Asking for 
																	Clarification<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	To clarify 
																	means to 
																	make 
																	something 
																	clear or 
																	easier to 
																	understand. 
																	If you are 
																	confused by 
																	a statement 
																	made by the 
																	speaker, you 
																	may ask for 
																	clarification.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	how to ask 
																	for 
																	clarification:<br>
																	<br>
																	1. Could you 
																	please 
																	clarify your 
																	statement 
																	that...?<br>
																	<br>
																	2. Just to 
																	be clear, 
																	are you 
																	saying 
																	that...?<br>
																	<br>
																	3. What do 
																	you mean 
																	when you 
																	said 
																	that...?<br>
																	<br>
																	4. Could you 
																	elaborate 
																	more on...?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Asking for 
																	Evidence<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A speaker 
																	may have 
																	explained 
																	his or her 
																	idea well, 
																	but you may 
																	think that 
																	it is not 
																	supported by 
																	facts or 
																	evidence. If 
																	so, you need 
																	to ask for 
																	evidence 
																	from the 
																	speaker.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	how to ask 
																	for 
																	evidence:<br>
																	<br>
																	1. Could you 
																	provide any 
																	evidence 
																	supporting 
																	your 
																	assertion?<br>
																	<br>
																	2. Could you 
																	please show 
																	some data 
																	supporting 
																	your claim?<br>
																	<br>
																	3. Could you 
																	cite your 
																	reference 
																	for what you 
																	just said?<br>
																	<br>
																	4. Could you 
																	give an 
																	example of 
																	what you're 
																	talking 
																	about?<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>
																	Paraphrasing<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	To 
																	paraphrase 
																	means to 
																	express the 
																	meaning of 
																	what someone 
																	else said in 
																	your own 
																	words. You 
																	may respond 
																	to a speaker 
																	by 
																	paraphrasing 
																	what he or 
																	she just 
																	said. This 
																	would 
																	confirm if 
																	you 
																	understood 
																	what was 
																	said or not.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	phrases you 
																	can use to 
																	start your 
																	paraphrase:<br>
																	<br>
																	1. Put 
																	another way, 
																	you are 
																	saying 
																	that...<br>
																	<br>
																	2. In other 
																	words, you 
																	are saying 
																	that...<br>
																	<br>
																	3. To 
																	paraphrase 
																	what you 
																	just 
																	said,...<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Agreeing<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you 
																	genuinely 
																	agree with 
																	what a 
																	speaker just 
																	said, you 
																	may respond 
																	by 
																	expressing 
																	your 
																	agreement.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	phrases you 
																	can use to 
																	express 
																	agreement:<br>
																	<br>
																	1. I agree 
																	with [name] 
																	when he [or 
																	she] said 
																	that...<br>
																	<br>
																	2. [name] 
																	and I share 
																	the same 
																	view on...<br>
																	<br>
																	3. I have 
																	the same 
																	opinion as 
																	[name] 
																	regarding...<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Disagreeing<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you 
																	disagree 
																	with what a 
																	speaker just 
																	said, you 
																	may respond 
																	by 
																	expressing 
																	your 
																	disagreement.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	phrases you 
																	can use to 
																	express 
																	disagreement:<br>
																	<br>
																	1. I 
																	disagree 
																	with [name] 
																	when he [or 
																	she] said 
																	that...<br>
																	<br>
																	2. [name] 
																	and I don't 
																	share the 
																	same view 
																	on...<br>
																	<br>
																	3. I have a 
																	different 
																	opinion 
																	regarding...<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Adding<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Aside from 
																	simply 
																	agreeing, 
																	you may also 
																	respond to a 
																	speaker by 
																	adding your 
																	own ideas to 
																	what he or 
																	she has 
																	already 
																	said.<br>
																	<br>
																	Here are 
																	some 
																	examples of 
																	phrases you 
																	can use to 
																	add your 
																	ideas or 
																	opinions:<br>
																	<br>
																	1. I would 
																	like to add 
																	to what 
																	[name] just 
																	said...<br>
																	<br>
																	2. [name] 
																	mentioned 
																	that...I 
																	would like 
																	to add 
																	that...<br>
																	<br>
																	3. Adding to 
																	what [name] 
																	just 
																	said,...<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration: underline" color="#800080">
																	Summarizing<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	If you, as a 
																	speaker, has 
																	just said 
																	something 
																	quite long, 
																	you may want 
																	to summarize 
																	what you 
																	just said. 
																	Here are 
																	some 
																	examples of 
																	phrases you 
																	can use to 
																	summarize 
																	your idea:<br>
																	<br>
																	1. To 
																	summarize 
																	what I just 
																	said,...<br>
																	<br>
																	2. Overall, 
																	what I'm 
																	trying to 
																	say is...<br>
																	<br>
																	3. Put in 
																	one 
																	sentence, my 
																	point is...<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	<u>Reminding 
																	Others to 
																	Stay on 
																	Topic<br>
																	</u></font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Once in a 
																	while, 
																	someone 
																	would say 
																	something 
																	that diverts 
																	the 
																	discussion 
																	from the 
																	real topic. 
																	If this 
																	happens, you 
																	may respond 
																	by reminding 
																	the 
																	participants 
																	to stay on 
																	the topic. 
																	Here are 
																	some 
																	examples of 
																	how to do 
																	this:<br>
																	<br>
																	1. Could we 
																	please focus 
																	on the real 
																	topic of 
																	this 
																	discussion?<br>
																	<br>
																	2. May I 
																	remind 
																	ourselves 
																	that we are 
																	here to 
																	discuss [the 
																	real topic]?<br>
																	<br>
																	3. I suggest 
																	that we 
																	finish 
																	discussing 
																	the real 
																	topic first 
																	before...</font></p>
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