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
<title>Plural Forms of Nouns - EnglishPluz.com</title>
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
										Plural Forms of Nouns</font></span>
										<div align="center">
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
																	Nouns that 
																	we can count 
																	are called 
																	countable 
																	nouns. 
																	Countable 
																	nouns may be 
																	classified 
																	into either 
																	singular or 
																	plural 
																	nouns.<br>
																	<br>
																	Singular 
																	nouns are 
																	nouns that 
																	refer to a 
																	single 
																	person, 
																	place, or 
																	object. On 
																	the other 
																	hand, plural 
																	nouns are 
																	nouns that 
																	refer to 
																	more than 
																	one person, 
																	place, or 
																	object.<br>
																	<br>
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	Their farm 
																	has many</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	chickens</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#800080"> 
																	and</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#CC0000"> 
																	goats</font><font face="Arial" style="font-size: 16pt" color="#333333">.<br>
																	<br>
																	In the 
																	sentence 
																	above, the 
																	word 'farm' 
																	is a 
																	singular 
																	noun while 
																	the words 
																	'chickens' 
																	and 'goats' 
																	are plural 
																	nouns.<br>
																	<br>
																	For most 
																	nouns, the 
																	plural form 
																	is made by 
																	simply 
																	adding an 
																	's' at the 
																	end of the 
																	singular 
																	noun. For 
																	example, the 
																	plural form 
																	of the noun 
																	'dog' is 
																	'dogs'.<br>
																	<br>
																	The table 
																	below shows 
																	more 
																	examples of 
																	plural nouns 
																	formed by 
																	adding 's' 
																	to the 
																	singular 
																	form.&nbsp; 
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<b style="color: rgb(0, 0, 0); font-family: Arial; font-size: medium; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; ; text-decoration-style: initial; text-decoration-color: initial;">
																	<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
																	Plural Nouns 
																	Formed<br>
																	by Adding 
																	's'</span></b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	&nbsp;</p>
											<table width="82%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													'advisers', 'apartments', 
													'appliances', 'artifacts', 
													'assistants', 'automobiles', 
													'attendants', 'backgrounds', 
													'bloodsheds', 'captions', 
													'colleagues', 'contracts', 
													'connections', 'continents', 
													'crystals', 'denials', 
													'disciples', 'eclipses', 
													'generators', 'governors', 'groundworks', 
													'gymnasts', 'handiworks', 
													'homecomings', 'hydrants', 
													'icicles', 'incomes', 
													'instruments', 'judgments', 
													'laborers', 'languages', 
													'ministers', 'mouthpieces', 
													'networks', 'opinions', 
													'passengers', 'photographs', 
													'playgrounds', 'pleasures', 
													'poisons', 'positions', 
													'practices', 'principals', 
													'procedures', 'protests', 
													'rainstorms', 'recitals', 
													'relations', 'scarecrows', 
													'scientists', 'seasonings', 
													'sidewalks', 'sponges', 
													'sponsors', 'statements', 
													'supervisors', 'surgeons', 
													'telephones', 'textures', 
													'treatments', 'voyages'</span></td>
												</tr>
											</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">The 
											plural form of most nouns that end 
											in 'ch', 'x', 's', or an 's' sound 
											is made by simply adding 'es' at the 
											end of the singular noun. For 
											example, the plural form of the noun 
											'branch' is 'branches'.<br>
											<br>
											Many singular nouns that end in a 
											consonant followed by an 'o' are 
											also pluralized by adding -es to 
											their end. For example, the plural 
											form of 'tomato' is 'tomatoes'.<br>
											<br>
											The table below shows more examples 
											of plural nouns formed by adding 'es' 
											to the singular form.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<b style="color: rgb(0, 0, 0); font-family: Arial; font-size: medium; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; ; text-decoration-style: initial; text-decoration-color: initial;">
											<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
											Plural Nouns Formed<br>
											by Adding 'es'</span></b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											&nbsp;</p>
											<table width="83%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													'actresses', 'addresses', 
													'affixes', 'airbrushes', 
													'airbuses', 'aliases', 
													'ambushes', 'annexes', 
													'approaches', 'backlashes', 
													'backwashes', 'beatboxes', 
													'bleaches', 'blotches', 
													'blowtorches', 'blushes', 'boomboxes', 
													'botches', 'breaches', 
													'broaches', 'brooches', 
													'buffaloes', 'caresses', 
													'cashboxes', 'censuses', 
													'choruses', 'citruses', 
													'clutches', 'cockroaches', 
													'compasses', 'complexes', 
													'crunches', 'crutches', 
													'ditches', 'hoaxes', 
													'latches', 'notches', 
													'patches', 'peaches', 
													'potatoes', 'princesses', 
													'recesses', 'viruses', 
													'wrenches'</span></td>
												</tr>
											</table>
											<blockquote>
												<blockquote>
													<p align="justify">&nbsp;</p>
													<p align="justify">
													<font face="Arial" style="font-size: 16pt" color="#333333">
													The plural form of many 
													singular nouns that end in a 
													'y' is made by simply 
													replacing the 'y' with 'ies'. 
													For example, the plural form 
													of the noun 'city' is 
													'cities'.<br>
													<br>
													Note, however, that not all 
													nouns that end in 'y' are 
													pluralized in this manner.<br>
													<br>
													Singular nouns that end with 
													a vowel followed by a 'y' 
													are generally pluralized by 
													simply adding 's' to them. 
													For example, the plural form 
													of 'valley' is 'valleys'.<br>
													<br>
													The table below shows more 
													examples of plural nouns 
													formed by replacing the 'y' 
													ending of the singular form 
													with 'ies'.<br>
&nbsp;</font></p>
												</blockquote>
											</blockquote>
											<p>
											<b style="color: rgb(0, 0, 0); font-family: Arial; font-size: medium; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; ; text-decoration-style: initial; text-decoration-color: initial;">
											<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
											Plural Nouns Formed by<br>
											Replacing the 'y' With 'ies'</span></b></p>
											<table width="84%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<span lang="EN-US" style="font-size: 16pt; color: rgb(0, 0, 0)">
													'</span><font color="#333333"><span lang="EN-US" style="font-size: 16pt; ">armies', 
													'babies', 'bakeries', 
													'bellies', 'berries', 
													'bodies', 'buddies', 
													'bunnies', 'butterflies', 
													'canaries', 'candies', 
													'cherries', 'copies', 
													'countries', 'daisies', 
													'diaries', 'duties', 
													'eateries', 'enemies', 
													'energies', 'entries', 
													'fairies', 'families', 
													'fantasies', 'ferries', 
													'fillies', 'fireflies', 
													'galaxies', 'groceries', 
													'hobbies', 'houseflies', 
													'ivories', 'jellies', 
													'ladies', 'lilies', 
													'lobbies', 'melodies', 
													'memories', 'mummies', 
													'nannies', 'parties', 
													'pastries', 'patties', 
													'pennies', 'ponies', 
													'puppies', 'rallies', 
													'replies', 'rosaries', 
													'rubies', 'skies', 'stories'</span></font></td>
												</tr>
											</table>
											<blockquote>
												<blockquote>
													<p align="justify">
													&nbsp;</p>
													<p align="justify">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; ">
													Some nouns have special 
													plural forms that simply 
													have to be memorized. For 
													example, the plural form of 
													the noun 'man' is 'men'. 
													Plural nouns such as this 
													are called irregular plural 
													nouns.</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; ">
													The table below shows a list 
													of singular nouns and their 
													corresponding irregular 
													plural nouns.</span></p>
												</blockquote>
											</blockquote>
											<p>
											<br>
											<b style="color: rgb(0, 0, 0); font-family: Arial; font-size: medium; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; letter-spacing: normal; orphans: 2; text-align: -webkit-center; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; ; text-decoration-style: initial; text-decoration-color: initial;">
											<span lang="EN-US" style="font-size: 16pt; color: rgb(128, 0, 128)">
											Irregular Plural Nouns</span></b></p>
											<table width="84%" align="center" border="1" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A" style="font-family: Arial; letter-spacing: normal; orphans: 2; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial;">
												<tr>
													<td align="center" style="padding: 25px;">
													<p align="justify">
													<span lang="EN-US" style="font-size: 16pt; color: #333333">
													analysis-analyses, 
													antenna-antennae<br>
													appendix-appendices, 
													axis-axes<br>
													bacterium-bacteria, 
													cactus-cacti<br>
													caveman-cavemen, 
													chairman-chairmen<br>
													child-children, 
													crisis-crises<br>
													criterion-criteria, 
													curriculum-curricula<br>
													diagnosis-diagnoses, 
													fireman-firemen<br>
													fisherman-fishermen, 
													focus-foci<br>
													foot-feet, formula-formulae<br>
													fungus-fungi, genus-genera<br>
													godchild-godchildren, 
													goose-geese<br>
													grandchild-grandchildren, 
													hoof-hooves<br>
													hypothesis-hypotheses, 
													index-indices<br>
													knife-knives, leaf-leaves<br>
													life-lives, loaf-loaves<br>
													louse-lice, mailman-mailmen<br>
													matrix-matrices, 
													medium-media<br>
													mouse-mice, nucleus-nuclei<br>
													oasis-oases, ox-oxen<br>
													phenomenon-phenomena,<br>
													policeman-policemen, 
													radius-radii<br>
													scarf-scarves, seaman-seamen<br>
													stimulus-stimuli, 
													stratum-strata<br>
													thesis-theses, tooth-teeth,<br>
													wife-wives, woman-women</span></td>
												</tr>
											</table>
											<blockquote>
												<blockquote>
													<p align="justify">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; ">
													Some words have the same 
													singular and plural forms. 
													Examples of such words are 
													aircraft, cattle, deer, 
													goldfish, sheep, species, 
													and trout.</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; ">
													Many words have more than 
													one acceptable plural form. 
													For example, the word 
													'index' has two acceptable 
													plural forms: 'indexes' and 
													'indices'.</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<span style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; display: inline !important; float: none; ">
													Here are other examples of 
													words with more than one 
													plural form:</span><br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<br style="color: #333333; font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; ">
													<font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; " color="#333333">
													aquarium: aquariums and 
													aquaria<br>
													</font>
													<font color="#0000CC" style="font-family: Arial; font-size: 48px; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; ; text-decoration-style: initial; text-decoration-color: initial;">
													<font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; " color="#333333">
													millennium: millenniums or 
													millennia<br>
													</font>
													<font style="font-family: Arial; font-size: 16pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: justify; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; " color="#333333">
													octopus: octopuses or octopi<br>
&nbsp;</font></font></p>
												</blockquote>
											</blockquote>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											&nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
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