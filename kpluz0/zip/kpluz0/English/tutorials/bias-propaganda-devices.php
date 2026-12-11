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
										Bias and Propaganda Devices</font></span><div align="center">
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
																	Bias is 
																	being in 
																	favor of or 
																	against 
																	someone or 
																	something, 
																	usually in 
																	an unfair or 
																	close-minded 
																	way.<br>
																	<br>
																	Writing that 
																	is fair 
																	because it 
																	presents 
																	both sides 
																	of an issue 
																	is therefore 
																	unbiased 
																	writing. 
																	Biased 
																	writing, on 
																	the other 
																	hand, is 
																	unfair 
																	because it 
																	presents 
																	only one 
																	side of the 
																	issue.<br>
																	<br>
																	Biased 
																	writing that 
																	promotes a 
																	point of 
																	view in 
																	order to 
																	influence an 
																	audience is 
																	called 
																	propaganda. 
																	To win 
																	people over, 
																	propaganda 
																	uses special 
																	wordings, 
																	appeals to 
																	human 
																	emotions, 
																	and even 
																	distorts 
																	facts.<br>
																	<br>
																	It is 
																	important 
																	for us to be 
																	familiar 
																	with common 
																	devices or 
																	techniques 
																	used by 
																	propoganda 
																	so we 
																	wouldn't be 
																	easily 
																	fooled by 
																	them. In 
																	this lesson, 
																	we will take 
																	a look at 
																	eight common 
																	propaganda 
																	devices:<br>
																	<br>
																	1. 
																	name-calling<br>
																	2. 
																	glittering 
																	generality<br>
																	3. bandwagon<br>
																	4. 
																	testimonial<br>
																	5. plain 
																	folks<br>
																	6. transfer<br>
																	7. 
																	scapegoating<br>
																	8. card 
																	stacking<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Name-calling<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Name-calling 
																	refers to 
																	giving a 
																	person or an 
																	idea a name 
																	that sounds 
																	negative or 
																	even 
																	demeaning. 
																	Also called 
																	stereotyping 
																	or labelling, 
																	its aim is 
																	to belittle 
																	or villify 
																	its target 
																	with no 
																	basis.<br>
																	<br>
																	People 
																	easily 
																	remember 
																	disrespectful 
																	names. For 
																	this reason, 
																	name-calling 
																	is an 
																	effective 
																	way to make 
																	people 
																	reject or 
																	condemn a 
																	person or an 
																	idea without 
																	thinking.<br>
																	<br>
																	Politicians 
																	do a lot of 
																	name-calling, 
																	especially 
																	during 
																	election 
																	periods. 
																	Calling 
																	one's 
																	political 
																	opponent 'trapo' 
																	or 'balimbing' 
																	is an 
																	example of 
																	name-calling.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Glittering 
																	Generality<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A glittering 
																	generality 
																	is an 
																	emotionally 
																	appealing 
																	word or 
																	phrase that 
																	evokes 
																	positive 
																	feelings. 
																	Its aim is 
																	to gain 
																	approval 
																	from people 
																	without 
																	providing 
																	supporting 
																	information 
																	or 
																	reasonable 
																	explanation.<br>
																	<br>
																	A glittering 
																	generality 
																	praises a 
																	person or an 
																	idea with no 
																	basis, so it 
																	is basically 
																	the reverse 
																	of 
																	name-calling.<br>
																	<br>
																	Below are 
																	examples of 
																	phrases used 
																	for 
																	glittering 
																	generalities:<br>
																	<br>
																	a) 
																	all-natural 
																	and organic<br>
																	b) 
																	eco-friendly 
																	and 
																	sustainable<br>
																	c) powerful 
																	ingredient<br>
																	d) new and 
																	improved 
																	formula<br>
																	e) miracle 
																	worker<br>
																	f) 
																	scientifically 
																	proven<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Bandwagon<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A bandwagon 
																	is a trend 
																	that is so 
																	popular that 
																	everyone 
																	wants to get 
																	in on it. If 
																	you suddenly 
																	find 
																	yourself 
																	doing 
																	something 
																	only because 
																	everyone 
																	else is 
																	doing it, 
																	then you've 
																	jumped on a 
																	bandwagon.<br>
																	<br>
																	Related to 
																	this, the 
																	term 
																	'bandwagon' 
																	also refers 
																	to a 
																	propaganda 
																	technique 
																	that 
																	convinces 
																	people to 
																	accept a 
																	point of 
																	view by 
																	telling them 
																	they'll be 
																	left behind 
																	if they 
																	don't do so. 
																	Companies, 
																	for example, 
																	sell more 
																	products if 
																	they claim 
																	that more 
																	and more 
																	people are 
																	switching to 
																	their brand.<br>
																	<br>
																	Bandwagon 
																	propaganda 
																	uses phrases 
																	like the 
																	following:<br>
																	<br>
																	a) millions 
																	of units 
																	sold<br>
																	b) over a 
																	billion 
																	customers 
																	worldwide<br>
																	c) the 
																	choice of 
																	millennials<br>
																	d) the brand 
																	that 
																	everybody 
																	trusts<br>
																	e) what most 
																	people buy<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Testimonial<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	A 
																	testimonial 
																	is a written 
																	or spoken 
																	statement by 
																	a celebrity 
																	or satisfied 
																	individual 
																	that a 
																	certain 
																	person, 
																	idea, or 
																	product is 
																	good or 
																	valuable.<br>
																	<br>
																	Testimonials 
																	are 
																	effective 
																	for 
																	propaganda 
																	purposes 
																	because 
																	people often 
																	trust and 
																	believe 
																	celebrities 
																	or people 
																	who know 
																	something 
																	they don't.<br>
																	<br>
																	Movie stars 
																	campaigning 
																	for 
																	politicians 
																	and TV 
																	personalities 
																	endorsing 
																	products on 
																	media are 
																	common 
																	examples of 
																	testimonials.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Plain 
																	Folks<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	'Plain 
																	folks' is a 
																	propaganda 
																	technique 
																	wherein a 
																	powerful 
																	person tries 
																	to win 
																	people over 
																	by 
																	pretending 
																	to be an 
																	ordinary 
																	person 'just 
																	like them'. 
																	By being one 
																	of them, 
																	this person 
																	is able to 
																	gain the 
																	people's 
																	trust and 
																	approval.<br>
																	<br>
																	For example, 
																	many people 
																	from wealthy 
																	clans win 
																	elections by 
																	pretending 
																	to be 
																	self-made 
																	individuals 
																	who became 
																	successful 
																	through 
																	perseverance 
																	and hard 
																	work.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Transfer<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Transfer 
																	refers to 
																	the use of a 
																	symbol of 
																	respect and 
																	authority to 
																	make a 
																	target 
																	person or 
																	idea more 
																	acceptable 
																	to people. 
																	The symbol 
																	may be a 
																	person (such 
																	as our 
																	president) 
																	or an object 
																	(such as our 
																	flag).<br>
																	<br>
																	Also known 
																	as 
																	association, 
																	this 
																	propaganda 
																	technique 
																	'transfers' 
																	the positive 
																	qualities of 
																	the symbol 
																	to the 
																	target 
																	person or 
																	idea.<br>
																	<br>
																	Claiming 
																	that you 
																	grew up with 
																	a trusted 
																	celebrity is 
																	an example 
																	of transfer. 
																	Showing 
																	famous 
																	people in 
																	the 
																	background 
																	of a product 
																	advertisement 
																	is also an 
																	example of 
																	transfer.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>
																	Scapegoating<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Scapegoating 
																	is a 
																	propaganda 
																	technique 
																	that puts 
																	the blame on 
																	other people 
																	when an 
																	unfortunate 
																	event 
																	arises.<br>
																	<br>
																	The people 
																	responsible 
																	for the 
																	problem 
																	escapes 
																	unscathed 
																	while the 
																	persons 
																	blamed, 
																	called 
																	scapegoats, 
																	are the ones 
																	punished.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	Card 
																	Stacking or 
																	Cherry 
																	Picking<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Card 
																	stacking or 
																	cherry 
																	picking 
																	means 
																	presenting 
																	only the 
																	facts that 
																	support 
																	one's point 
																	of view and 
																	hiding those 
																	that 
																	contradict 
																	it.<br>
																	<br>
																	People get 
																	misled by 
																	card 
																	stacking 
																	because they 
																	only see 
																	information 
																	that the 
																	propagandist 
																	wants them 
																	to see. As 
																	such, they 
																	don't get 
																	the chance 
																	to consider 
																	all the 
																	important 
																	details to 
																	make the 
																	correct 
																	conclusion.<br>
																	<br>
																	Card 
																	stacking is 
																	difficult to 
																	detect and 
																	deal with if 
																	you are not 
																	knowledgeable 
																	about the 
																	subject.</font></p>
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