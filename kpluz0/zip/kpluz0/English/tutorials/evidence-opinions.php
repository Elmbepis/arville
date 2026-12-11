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
										Using Evidence to Support Opinions</font></span><div align="center">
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
																	Evidence 
																	refers to 
																	anything 
																	that can be 
																	used to 
																	prove an 
																	assertion or 
																	an opinion. 
																	It would be 
																	easier to 
																	convince 
																	people of 
																	our opinion 
																	if we could 
																	support it 
																	with a lot 
																	of evidence.<br>
																	<br>
																	In this 
																	lesson, we 
																	will learn 
																	the major 
																	types of 
																	evidence and 
																	how to use 
																	them to 
																	support our 
																	opinions.<br>
																	<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<b>Types of 
																	Evidence to 
																	Support 
																	Opinions<br>
																	</b>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An opinion 
																	is a view or 
																	judgment 
																	that a 
																	person has 
																	about 
																	something. 
																	It is not 
																	necessarily 
																	based on 
																	facts, so 
																	different 
																	people may 
																	have 
																	different 
																	opinions 
																	about the 
																	same thing.<br>
																	<br>
																	There are 
																	four major 
																	types of 
																	evidence 
																	that we can 
																	use to 
																	support our 
																	opinions: 
																	statistical, 
																	testimonial, 
																	anecdotal, 
																	and 
																	analogical.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>1. 
																	Statistical 
																	Evidence<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Statistical 
																	evidence 
																	refers to 
																	evidence 
																	that use 
																	data or 
																	numbers to 
																	prove 
																	something. 
																	This is the 
																	strongest 
																	type of 
																	evidence 
																	that we can 
																	use to 
																	support an 
																	opinion, 
																	especially 
																	if the data 
																	we're citing 
																	had been 
																	verified by 
																	different 
																	people.<br>
																	<br>
																	In the 
																	examples 
																	below, the 
																	first 
																	sentence is 
																	the opinion 
																	while the 
																	second 
																	sentence is 
																	the 
																	statistical 
																	evidence 
																	supporting 
																	it.<br>
																	<br>
																	1. It's 
																	easier to 
																	find 
																	business 
																	partners in 
																	China than 
																	in the US.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	China has 
																	2.8 million 
																	factories, 
																	or more than 
																	10 times the 
																	number of 
																	factories in 
																	the U.S.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2. Global 
																	warming is 
																	caused by 
																	human 
																	industry.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Every single 
																	year since 
																	1977 has 
																	been warmer 
																	than the 
																	20th century 
																	average.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt; text-decoration:underline" color="#0000CC">
																	2. 
																	Testimonial 
																	Evidence<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	Testimonial 
																	evidence 
																	refers to 
																	quotations 
																	or 
																	statements 
																	given by a 
																	person. This 
																	person is 
																	usually 
																	someone 
																	trusted by 
																	the 
																	majority, 
																	such as an 
																	expert or a 
																	celebrity.<br>
																	<br>
																	We can make 
																	our opinion 
																	more 
																	acceptable 
																	to others by 
																	quoting 
																	other people 
																	who share 
																	our view. In 
																	the examples 
																	below, the 
																	first 
																	sentence is 
																	the opinion 
																	while the 
																	second 
																	sentence is 
																	the 
																	testimonial 
																	evidence 
																	supporting 
																	it.<br>
																	<br>
																	1. Success 
																	is not 
																	measured in 
																	terms of 
																	wealth.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	As Steve 
																	Jobs once 
																	said, &quot;Being 
																	the richest 
																	man in the 
																	cemetery 
																	doesn't 
																	matter to 
																	me.&quot;</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2. We should 
																	never be 
																	afraid to 
																	take action.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	To quote 
																	Wayne 
																	Gretzky, 
																	&quot;You miss 
																	100% of the 
																	shots you 
																	don't take.&quot;</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>3. 
																	Anecdotal 
																	Evidence<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An anecdote 
																	is a short 
																	story about 
																	a real 
																	person or 
																	event. 
																	Anecdotal 
																	evidence 
																	therefore 
																	refers to 
																	stories 
																	shared by 
																	people based 
																	on their 
																	experiences.<br>
																	<br>
																	Anecdotal 
																	evidence may 
																	or may not 
																	be true, so 
																	it is often 
																	dismissed as 
																	untrustworthy. 
																	However, it 
																	could 
																	bolster an 
																	opinion if 
																	used in 
																	conjunction 
																	with a 
																	statistical 
																	or 
																	testimonial 
																	evidence.<br>
																	<br>
																	In the 
																	examples 
																	below, the 
																	first 
																	sentence is 
																	the opinion 
																	while the 
																	second 
																	sentence is 
																	the 
																	anecdotal 
																	evidence 
																	supporting 
																	it.<br>
																	<br>
																	1. There are 
																	more toads 
																	than frogs 
																	in our 
																	neighborhood.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	Whenever I 
																	walk our 
																	dog, I see 
																	toads more 
																	often than I 
																	see frogs.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2. The 
																	Beatles are 
																	a great 
																	band.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	My friends 
																	and I never 
																	tire of 
																	listening to 
																	their hits.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#0000CC">
																	<u>4. 
																	Analogical 
																	Evidence<br>
																	</u>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	<br>
																	An analogy 
																	is a 
																	comparison 
																	of two 
																	unlike 
																	things based 
																	on a certain 
																	similarity 
																	between 
																	them. 
																	Evidence 
																	formed by 
																	analogy is 
																	called 
																	analogical 
																	evidence.<br>
																	<br>
																	If we 
																	couldn't 
																	find any 
																	statistical, 
																	testimonial, 
																	or anecdotal 
																	evidence to 
																	support our 
																	opinion, we 
																	could use 
																	analogical 
																	evidence 
																	instead.<br>
																	<br>
																	Using 
																	analogical 
																	evidence 
																	means 
																	finding an 
																	already 
																	well-known 
																	idea that's 
																	somehow 
																	similar to 
																	our opinion, 
																	and then 
																	using the 
																	evidence for 
																	this 
																	well-known 
																	idea to 
																	support our 
																	opinion.<br>
																	<br>
																	Analogical 
																	evidence is 
																	considered 
																	weak because 
																	the proof it 
																	provides is 
																	not direct. 
																	In the 
																	examples 
																	below, the 
																	first 
																	sentence is 
																	the opinion 
																	while the 
																	second 
																	sentence is 
																	the 
																	analogical 
																	evidence 
																	supporting 
																	it.<br>
																	<br>
																	1. If we get 
																	coach Toby, 
																	we might win 
																	a 
																	championship 
																	next year.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	That's what 
																	happened 
																	when he 
																	coached a 
																	team similar 
																	to ours a 
																	few years 
																	ago.</font><font face="Arial" style="font-size: 16pt" color="#333333"><br>
																	<br>
																	2. That new 
																	car model 
																	will perform 
																	well once it 
																	hits the 
																	stores.
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080">
																	It has the 
																	same engine 
																	as the 
																	best-selling 
																	car right 
																	now.</font></p>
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