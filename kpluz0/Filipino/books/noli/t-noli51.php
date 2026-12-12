<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
 	require '../../../offset.php';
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
session_start();
if ($_SESSION['level']=="")
{$_SESSION['level']="Easy";}
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Noli Me Tangere - Filipino sa KPluz.com</title>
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

<body background="../../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../../images/header1c.jpg',/*url*/'../../../images/header1b.jpg',/*url*/'../../../images/header2c.jpg',/*url*/'../../../images/header2b.jpg',/*url*/'../../../images/header3c.jpg',/*url*/'../../../images/header3b.jpg',/*url*/'../../../images/header4c.jpg',/*url*/'../../../images/header4b.jpg',/*url*/'../../../images/header5c.jpg',/*url*/'../../../images/header5b.jpg',/*url*/'../../../images/header6c.jpg',/*url*/'../../../images/header6b.jpg',/*url*/'../images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="/home-filipino.php">
				<img border="0" src="../../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
										<img border="0" id="img5" src="../../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../../logout.php">
										<img border="0" id="img6" src="../../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../../images/header6b.jpg')"></a></td>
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
								<img border="0" src="../../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" color="#990000" style="font-size: 24pt">
										Noli Me Tangere</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 18pt" color="#990000">
										ni Dr. Jose Rizal</font></span><font face="Arial" style="font-size: 18pt">
										</font>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 15pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 15pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 15pt">&nbsp;&nbsp;
																	</font></p>
																													<p style="MARGIN-BOTTOM: 0px; MARGIN-TOP: 0px; margin-left:0px"><b><font face="Arial" style="font-size: 15pt" color="#800080">LI. Mga Pagbabago</font></b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 14pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 14pt">&nbsp;
											</span></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Malungkot at puspos ng pangamba ang 
											mahihiing si Linares; bagong 
											katatanggap niya ng sulat ni Donya 
											Victorina, na ganito ang sabi:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Minamahal kong pinsan; ibig kong 
											magkaroon ng balita sa iyo sa loob 
											ng tatlong araw, kung pinatay ka na 
											ng alperes o ikaw ang pumatay sa 
											kanya ayaw akong lumampas ang isa 
											man lamang araw na hindi tumatanggap 
											pa ang hayop na iyan ng ukol na 
											parusa sakali't lumampas ang taning 
											na iyan at hindi mo pa siya 
											hinahamon ng patayan sasabihin ko 
											kay Don Santiago na kailan man ay 
											hindi ka nagiging sekretario, ni 
											hindi ka nakapagbibiro kay Canovas 
											ni hindi ka nakakasama sa 
											pagliliwaliw ng general Arse&ntilde;o 
											Martines sasabihin ko kay Clarita na 
											pawang kasinungalingang lahat at 
											hindi kata bibigyan kahi't isang 
											kuarta nguni at kung hamunin mo siya 
											ipinangangako ko sa iyo ang bawa't 
											iyong maibigan kaya nga tingnan mo 
											kung hamunin mo siya at 
											ipinagbibigay alam ko sa iyo na 
											hindi ako papayag ng mga pagtalilis 
											at mga dahidahilan.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Ang pinsan mong gumigiliw sa iyo 
											mula sa puso,</font></p>
											<p class="sign" style="color: rgb(0, 0, 0); font-family: Times New Roman; font-size: 13pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left: 80px; margin-right: 80px" align="justify">
											<font face="Arial" color="#333333">
											<i>Victorina de los Reyes de De 
											Espada&ntilde;a.</i></font></p>
											<p class="ind" style="color: rgb(0, 0, 0); font-family: Times New Roman; font-size: 13pt; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: start; text-indent: 0px; text-transform: none; white-space: normal; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; text-decoration-style: initial; text-decoration-color: initial; margin-left: 80px; margin-right: 80px" align="justify">
											<font face="Arial" color="#333333">
											Sampalok, lunes a las 7 ng gabi.'</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Mabigat ang bagay na iyon: kilala ni 
											Linares ang ugali ni Donya Victorina 
											at nalalaman niya kung hanggang saan 
											ang magagawa; kung pakiusapan siya 
											ng nauukol sa katuwira'y tulad sa 
											kung magsaysay ng nauukol sa 
											kalinisan ng puri't pakikipag 
											kapwa-tao sa isang karabinero ng 
											Hakienda, pagka talagang may pakay 
											na makakita ng kontrabando sa lugar 
											na tunay na wala; ang mamanhik ay 
											walang kabuluhan, magdaya'y lalo ng 
											masama; wala na ngang sukat 
											pagpapaliiran kung hindi maghamon ng 
											away.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333">
											--Nguni't 
											paano?--ang sinasabing nagpaparoo't 
											paritong mag-isa;--kung salubungin 
											ako ng masasamang pananalita? Kung ang kanyang asawa ang aking maratnan? 
											Sino kaya ang makaiibig magpadrino 
											sa akin? ang kura? si Kapitan Tiago? 
											Sinusumpa ko ang oras ng aking 
											pagsunod sa kanyang mga hatol! 
											Daldal! Sino ang pumipilit sa aking 
											ako'y maghambog, magsabi ng mga 
											kabulastugan, magpakita ng mga 
											kayabangan! ano ang sasabihin sa 
											akin ng ginoong dalagang iyan ...? 
											Dinaramdam ko ngayon ang pagiging 
											sekretario ko ng lahat ng mga 
											ministro!</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Sumasaganitong malungkot na 
											pakikipagsalitaan sa sarili ang 
											mabait na si Linares ng dumating si 
											Padre Salvi. Ang katotohana'y lalo 
											ng payat at namumutla ang 
											frankiskano kay sa dati, nguni't 
											nagniningning sa kanyang mga mata 
											ang isang tanging liwanag at 
											sumusungaw sa kanyang mga labi ang 
											isang kakaibang ngiti.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Ginoong 
											Linares, lubos naman ang pag-iisa 
											ninyo?--ang ibinati at saka tumungo 
											sa salas, na sa mga nakasiwang na 
											pinto nito'y tumatakas ang ilang 
											tinig ng piano.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Nag-akala si Linares na ngumiti.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--At si don Santiago?--ang idinugtong 
											ng kura.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Dumating si Kapitan Tiago sa sandali 
											ring iyon, humalik ng kamay sa kura, 
											kinuha niya ang dala nitong sombrero 
											at baston ngumingiting mabait na 
											mabait.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Pakinggan ninyo, pakinggan 
											ninyo!--ang sabi ng kurang papasok sa 
											salas, na sinusundan ni Linares at 
											ni Kapitan Tiago;--may dala akong 
											magagaling na balita na aking 
											sasabihin sa lahat. Tumanggap ako ng 
											mga sulat na galing sa Maynila, na 
											pawang nagpapatibay ng sulat na 
											dinala sa akin kahapon ni ginoong 
											Ibarra ..., sa makatuwid, don 
											Santiago, ay wala na ang 
											nakahahadlang.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Si Maria Clara, na nakaupo sa piano 
											sa gitna ng kanyang dalawang 
											kaibigang babae, umanyong titindig, 
											datapuwa't kinulang siya ng lakas at 
											muling naupo. Namutla si Linares at 
											tinitigan si Kapitan Tiago na 
											ibinaba ang mga mata.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Untiunting 
											totoong kinalulugdan ko ang binatang 
											iyan,--ang ipinagpatuloy ng kura; ng 
											una'y masama ang aking pagkapalagay 
											sa kanya ..., may kaunting kainitan 
											ang ulo, nguni't lubhang marunong 
											umayos ng kanyang mga pagkukulang, 
											na ano pa't hindi mangyaring 
											makapagtanim sa kanya ang sino man. 
											Kung di nga lamang si Padre Damaso'y....</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											At tinudla ng kura ng matuling 
											pagsulyap si Maria Clara, na 
											nakikinig nguni't hindi inihihiwalay 
											ang mga mata sa papel ng musika, 
											bagaman siya'y lihim na kinukurot ni 
											Sinang, na sa gayong paraa'y 
											sinasaysay ang kanyang katuwaan; 
											sumayaw sana siya kung sila'y 
											nag-iisa.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Si Padre Damaso po?--ang tanong ni 
											Linares.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Opo, si Padre Damaso, ang 
											sinabi,--ang ipinagpatuloy ng kura, 
											na hindi inihihiwalay ang tingin kay 
											Maria Clara,--na palibhasa'y ... 
											inaama sa binyag, hindi niya 
											maitutulot ... nguni't sa kawakasan, 
											inaakala kong huminging tawad sa 
											kanya si ginoong Ibarra, bagay na 
											hindi ko pinag aalinlanganang 
											magkakahusay-husay na lahat.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Nagtindig si Maria Clara, nagsabi ng 
											isang dahilan at pumasok sa kanyang 
											kuarto, na si Viktoria ang kasama.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--At kung hindi siya patawarin ni 
											Padre Damaso?--ang marahang tanong ni 
											Kapitan Tiago.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Kung magkagayo'y ... si Maria Clara 
											ang makakaalam ... si Padre Damaso 
											ang kanyang amang kaluluwa: nguni't 
											inaakala kong sila'y magkakawatasan.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Nang sandaling yao'y napakinggan ang 
											yabag ng mga paglakad at sumipot si 
											Ibarra, na sinusundan ni tia Isabel; 
											iba't ibang mga damdamin ang napukaw 
											ng pagdating niyang iyon. Bumati ng&nbsp; 
											buong&nbsp; giliw kay Kapitan Tiago, na 
											hindi maalaman kung ngingiti o 
											iiyak, bumati kay Linares ng isang 
											malaking pagyukod ng ulo. Nagtindig 
											si Padre Salvi at iniabot sa kanya 
											ang kamay ng&nbsp; buong&nbsp; pagliyag, na 
											ano pa't hindi napigilan ni Ibarra 
											ang isang tinging nagpapahalata ng 
											malaking pagtataka.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Huwag po kayong magtaka,--ani 
											Padre Salvi;--ngayon-ngayon lamang ay 
											pinupuri ko kayo.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Napasalamat si Ibarra at lumapit kay 
											Sinang.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Saan ka doroon sa&nbsp; buong&nbsp; 
											maghapon?--ang itinanong ni Sinang, 
											sa kanyang pananalitang 
											musmos;--tumatanong kami sa aming 
											sarili at aming sinasabi sa amin 
											din: Saan kaya naparoon ang 
											kaluluwang iyang tinubos sa 
											purgatoryo? At bawa't isa sa ami'y 
											nagsasabi ng iba't ibang bagay.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--At mangyayari bang maalaman kung 
											ano ang sinasabi ninyo?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Hindi, iya'y isang lihim, nguni't 
											sasabihin ko sa iyo kung tayo tayo 
											lamang. ngayo'y sabihin mo sa akin 
											kung saan ka doroon, upang maalaman 
											ko kung sino sa amin ang nakahula.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Hindi, iya'y isa rin namang lihim, 
											nguni't sasabihin ko sa iyo kung 
											tayo tayo na lamang, sakali't 
											itutulot ng mga ginoong ito.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Mangyari baga, mangyari baga! iyan 
											pala lamang!--ani Padre Salvi.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Hinila ni Sinang si Crisostomo sa 
											isang dulo ng salas: natutuwa siyang 
											mainam na kanyang mapagtatalos ang 
											isang lihim.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Sabihin mo kaibigan sa akin, ang 
											tanong ni Ibarra;--nagagalit pa si 
											Maria sa akin?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Aywan ko, nguni't ang wika niya'y 
											magaling pa raw na siya'y iyong 
											limutin na, at bago umiiyak. Ibig ni 
											Kapitan Tiagong siya'y pakasal sa 
											ginoong iyon, at gayon din si Padre 
											Damaso, nguni't hindi siya nagsasabi 
											ng oo o aayaw. ngayong umaga, ng 
											ikaw ay ipinagtatanong namin, at 
											sinasabi kong baka nangingibig na sa 
											iba? sumagot siya sa aking: 
											kahimanawari! at saka umiyak.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Nalulungkot si Ibarra.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Sabihin mo kay Mariang ibig ko 
											siyang makausap na kami lamang 
											dalawa.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Kayo lamang dalawa?--ang tanong ni 
											Sinang, na pinapagkunot ang mga 
											kilay at siya'y tinitigan.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Hindi naman lubos kaming dalawa 
											lamang; nguni't huwag sanang 
											nahaharap iyon.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--May kahirapan; nguni't huwag kang 
											mabahala, sasabihin ko.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--At kailan ko malalaman ang 
											kasagutan?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Bukas, pumaroon ka sa bahay ng 
											maaga. Aayaw si Mariang mag-isa 
											kailan man, sinasamahan namin siya; 
											isang gabi'y natutulog si Viktoria 
											sa kanyang siping, at sa isang gabi 
											nama'y ako; bukas ay sa akin tama 
											ang pagsama sa kanya. nguni't 
											pakinggan mo, at ang lihim? Yayao ka 
											nang hindi mo pa sinasabi sa akin 
											ang lalong pangulo?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Siya nga naman pala! doon ako 
											doroon sa Los Ba&ntilde;os, mamimili ako ng 
											niyog, sapagkat ibig kong magtayo 
											ng isang gawaan; ang iyong tatay ang 
											aking makakasama.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Wala 
											na ba kung di iyan lamang? Naku ang 
											isang lihim!--ang biglang sinabi ni 
											Sinang ng malakas, na ang anyo'y ang 
											sa narayaang magpapatubo; ang&nbsp; buong&nbsp; 
											isip ko'y....</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--Mag-ingat 
											ka! hindi ko itinutulot sa iyong 
											iwatawat mo ang lihim na iyan!</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											--At hindi ko naman ibig--ang isinagot 
											ni Sinang na pinapangulubot ang 
											ilong.--Kung isang bagay man lamang 
											na may kaunting kahulugan, marahil 
											masabi ko pa sa aking mga kaibigang 
											babae; datapuwa't pamimili ng mga 
											niyog! mga niyog! sino ang 
											makakaibig makaalam ng tungkol sa 
											niyog?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											At nagdalidali ng mainam na pagyao 
											at paghanap sa kanyang mga kaibigang 
											babae.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px">
											<font face="Arial" color="#333333" style="font-size: 13pt">
											<font face="Arial" color="#333333">
											Nagpaalam si Ibarra ng makaraan ang 
											ilang sandali, sapagkat kanyang 
											nakitang walang salang papanglaw ang 
											pagpupulong na iyon; maasim na 
											matamis ang pagmumukha ni Kapitan 
											Tiago, hindi umiimik si Linares at 
											nagmamasid, ang kurang 
											nagpapakunuwaring nagagalak ay 
											nagsasalita ng mga kakaibang bagay. 
											Hindi na muling lumabas ang alin man 
											sa mga dalaga.</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 15pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 15pt">&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 15pt" color="#800080">
																	<a href="t-noli-toc.php">
																	<font color="#800080">
																	Bumalik sa 
																	Nilalaman ng 
																	Noli Me 
																	Tangere</font></a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial">
											<span style="font-size: 15pt">&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<span style="font-size: 15pt">
											<font face="Arial">
											&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											&nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">											
											
<a href="../fbooks-hs.php">
											
<img border="0" id="img8" src="../images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'../images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'../images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
										</div>
										</td>
									</tr>
								</table>
								<img border="0" src="../../../images/lessons-gen-bottom.jpg" width="900" ></td>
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
        	<a href="/home-filipino.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>