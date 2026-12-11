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
<title>Mga Sinaunang Kabihasnan ng India - Araling Panlipunan sa KPluz.com</title>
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
				<a href="/home-araling-panlipunan.php">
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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Sinaunang</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Kabihasnan
										ng India</font></span></p>
										
										<div align="center">
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Kabihasnang Mohenjo-Daro</font><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">at Harappa (2500 - 1500 B.C.)</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Harappa</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mohenjo Daro</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay ang dalawang pinakamalalaking pamayanan o siyudad sa kabihasnang umiral noong 2500-1500 B.C. sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ilog Indus</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang mga siyudad na ito ay nasa lugar kung saan naroon ang bansang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Pakistan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa kasalukuyan. Maganda ang pagkakaplano at pagkakagawa ng mga nabanggit na pamayanan kaya't pinaniniwalaang maunlad ang sinaunang sibilisasyong ito.&nbsp;&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Mayroon itong malalaking kalsada, alkantarilya, at sistema ng patubig na tumutustos sa pangangailangan ng mga tahanan maging noong unang panahon. Sinasabing dito natagpuan ang unang 'sewer system' sa mundo.<br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp;Gumamit ang mga tao ng laryong putik na pinatutuyo sa pugon sa paggawa ng bahay. Gumamit sila ng mga hulmahan upang magkakapareho ang mga laryo. <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3.&nbsp;Maganda ang kanilang mga iskultura at simple ang istilo ng arkitektura. <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4.&nbsp;Naniniwala at sumasamba ang mga tao sa mga kaluluwa na naninirahan sa kalikasan at maging sa tao. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ekonomiya  <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1.&nbsp;Pagsasaka ang pangunahing hanapbuhay ng mga tao. May matabang lupa na dulot ng malimit na pag-apaw ng mga ilog na pinagtaniman ng palay, mais, kape, bulak, niyog, at iba pa. <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp;May mga nahukay na relikyang nagpapatunay na nakipagkalakalan ang sinaunang India sa Mesopotamia tulad ng mga inukit na batong seal na ginamit sa pagtatak ng mga kalakal. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pagbagsak <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							-&nbsp;pagdating ng mga mananakop na Aryan mula sa Gitnang Asya noong 1500 B.C.  </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ambag sa Kabihasnan <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1.&nbsp;parisukat na seal carving na yari sa Soapstone, isang uri ng pulbos na pinatigas at kadalasang ginagawang dekorasyon at selyo <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp;mga piguring bronse at terracotta ng mga bagay at diyos na sinasamba ng tao <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3.&nbsp;mga alahas na yari sag into, metal, at iba pang mamahaling bato tulad ng jade at lapis lazuli</font><p style="margin: 0 30px; " align="justify">&nbsp;</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
																							Kabihasnang Aryan (1500 - 530 B.C.) </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga 'Aryan' ay mga mandirigmang unang lumitaw sa hilagang bahagi ng India noong bandang 1500 B.C. Karamihan sa kanila ay mga 'nomadic' o pagala-galang pastol ng mga baka. Paminsan-minsan, pinapasok din nila ang 'slash-and-burn agriculture'.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							&nbsp; </font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Pamahalaan <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Ang Kabihasnang ito ay binubuo ng mga pamayanang may kanya-kanyang pamahalaang pinamumunuan ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							rajh</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							na nagmamana ng katungkulan at may katulong na lupon ng tagapayo na binubuo ng mga pinuno ng tahanan.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Lipunan at Kultura <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Tinawag ang panahon ng Kabihasnang Aryan na&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							'Panahong Vedic'</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							dahil dito isinulat ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Veda</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							o ang apat na aklat ng karunungan. Ang mga ito ay kalipunan ng mga himnong pandigmaan, mga ritwal na panrelihiyon, at mga kwento. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Rigveda</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang pinakamatanda sa apat, ay tungkol sa kalikasan. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Samaveda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tungkol sa mga ritwal. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Yajurveda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay naglalaman ng mga sinaunang seremonya. Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Atharvaveda</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay tungkol sa kultura at mga tradisyon ng mga Aryan. Ang Upanishad naman ay nagsasaad ng mga pangunahing paniniwala ng Hinduismo tulad ng reinkarnasyon. <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							sistemang caste</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							ay ang pag-uuri ng mga mamamayan ayon sa sumusunod:&nbsp; </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							1.</font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Brahman</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Brahmin</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na binubuo ng mga pari na nagsisilbing guro</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2.&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#990000">Kshatriya</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na mga maharlika at mandirigma</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3.&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#990000">Vaisya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Vaishya</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na mga karaniwang mamamayan </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">4.&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#990000">Sudra</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na mga manggagawa at alipin </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp; </font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Sa labas ng sistemang caste matatagpuan ang mga untouchable o </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							pariah</font><font face="Verdana" style="font-size: 13pt" color="#333333">, mga mamamayang hindi Aryan na karaniwang mahihirap at gumaganap ng mababang uri ng trabaho. <br></font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Sumasamba sila sa maraming diyos sa kalikasan tulad nina Indra, ang diyos ng bagyo at Agni, ang diyos ng apoy. Sa pagsambang ito nagmula ang relihiyong </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Hinduismo</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang pangunahing relihiyon sa India ngayon at isa sa mga pinakamatandang relihiyon sa daigdig. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Budismo</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na pinasimulan ni Gautama Buddha noong 600 B.C., ay isa ring mahalagang relihiyon sa India na kumalat sa iba pang lupain sa Asya. <br>&nbsp;<br/>Walang kalayaan ang babaing Indian sa panahong ito, ngunit mayroon silang karapatang magmay-ari ng negosyo at kasangkapan tulad ng alahas na maaaring ipamana sa kanilang mga anak. Ang mga biyuda ay hindi na maaari pang mag-asawa at dapat mamauhay nang simple hanggang sa kanyang kamatayan. Ang iba ay nagpapakamatay at sumasama sa libing ng asawa na tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							suttee</font><font face="Verdana" style="font-size: 13pt" color="#333333">. <br>&nbsp;<br/>Ang mga anak ng mayayamang pamilya ay nakapag-aaral. Ipinapakabisa sa mga mag-aaral ang mga Veda. <br>&nbsp;<br/>Ang krimen noong panahong iyon ay maaaring maparusahan ng kamatayan. <br>&nbsp;<br/>Mahilig sa kasayahan ang mga Aryan. Sila ay madalas manood at makilahok sa karera ng mga karwahe, pagsasayaw, at pagsusugal.  </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ekonomiya <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Pagpapastol at pagsasaka ang pangunahing hanapbuhay ng mga Aryan. Nagtanim sila ng barley at trigo. <br>&nbsp;<br/>Magaling din sa mga gawang-kamay ang mga Aryan. Ang pangunahing hanapbuhay noon ay pagkakarpintero, paghahabi, pagkukulti ng balat ng hayop, at paggawa ng mga kasangkapan sa bahay gaya ng araro at asarol.  </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pagbagsak <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ang mga Aryan ay sinalakay at napailalim sa mga Persiano sa pamumuno ni Cyrus the Great noong 530 B.C. 25. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ambag sa Kabihasnan <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;Relihiyong Hinduismo at Budismo <br>&nbsp;<br/>-&nbsp;Sistemang caste <br>&nbsp;<br/>-&nbsp;Konsepto ng reinkarnasyon o muling pagkabuhay at ang karma na nagsasabing ang ginawa ng tao sa kasalukuyang buhay ay maparurusahan o magagantimpalaan sa susunod nilang buhay <br>&nbsp;<br/>-&nbsp;Sa panitikan, ang mga Veda at ang Upanishad   </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">&nbsp;</font></span><p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
																							Imperyong Maurya 320 - 185 B.C. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Nagtatag: </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Chandragupta Maurya</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							(324 - 300 B.C.)</font><p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>May maayos na pamahalaan ang Imperyong Maurya na nakasentro sa hari. Ang imperyo ay hinati sa mga distrito na pinamunuan ng mga kasapi ng pamilya ng hari. Malaki rin ang bahaging ginampanan ng mga tagapayo ng hari, tulad ni Kautilya sa panahon ni Chandragupta Maurya. <br><br/>Sa ilalim ni Bandusara (297 B.C.), anak ni Chandragupta, nasakop ng imperyo ang talampas ng Deccan (273 - 232 B.C.) <br><br/>Nagpalabas si </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ashoka</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang pinakamagaling na pinuno ng imperyo, ng maraming batas na tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Rock Edicts</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ito ay nakaukit sa mga bato, dingding ng mga kweba, at sa mga pampublikong lugar. Ang mga batas na ito ay naglalaman ng mga konsepto ng kawalan ng karahasan, paggalang sa lahat ng relihiyon at opinyon, pagsunod sa magulang, at pagiging makatao sa mga naninilbihan. <br><br/>Pinalaganap ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Budismo</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							sa panahon ni Ashoka. Nagpasagawa siya ng mga daan, mga balon, at mga bahay-pahingahan. Ipinagbawal din ang pagsasakripisyo sa mga hayop at nagpatayo ng mga sentrong pangkalusugan para sa lahat ng mamamayan. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Ang lipunan ay nahahati sa pitong uri - mga pilosopo, magsasaka, kawal, pastol, 26 artisano, mahistrado, at konsehal. Pinakamalaking grupo ang mga magsasaka. Hindi maaaring mag-asawa ng hindi kauri ang mga Hindu. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Nakipaglaban sa mga Persiano na pinamunuan ni Seleucus, ang mga Seleucid, noong 3000 B.C. <br><br/>Pagsasaka at pagpapastol ang pangunahing hanapbuhay, nagtanim ng millet, trigo, at bulak. <br><br/>Nangulekta ng buwis mula sa mga mangangalakal ng bulak at may-ari ng lupa. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pag-unlad <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Ang maayos na sistema ng pamahalaan at ang mga buwis ang siyang tumustos sa mga gastusin ng imperyo.</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pagbagsak </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Umusbong ang mga nagsasariling estado sa timog ng kahariang Sunga at Kalinga. <br><br/>Napabayaan ang hukbong military sa panahon ni Ashoka dahil itinuon niya ang pansin sa pagpapalaganap ng Budismo. Hindi nito nakayang ipagtanggol ang imperyo mula sa mga nag-alsang Hindu na ayaw ng Budismo. <br><br/>Hindi nakaagapay ang pamahalaan sa mga gastusin ng imperyo. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="left"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ambag sa Kabihasnan </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							-&nbsp;Encyclopedia sa medisina na isinulat ni Charaka. <br><br/>-&nbsp;Aklat sa pulitika ni Kautilya, ang Arthasastra (The Science of Material Gain) na tungkol sa pagpapalawak at paggamit ng kapangyarihan </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
																							Imperyong Gupta 320 - 500 A.D. </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Nagtatag: </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Chandragupta</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							(320 - 335 A.D.) </font>
																							<p style="margin: 0 30px; " align="justify">&nbsp;<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Pamahalaan <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Sa ilalim ng pamumuno ni Samudragupta (335 - 375 A.D.), anak ni Chandragupta I, lalong napalawak ang imperyo hanggang Talampas ng Deccan. Ang pagpapalawak na ito ay nagdala ng yaman sa imperyo sa pamamagitan ng mga buwis na sinisingil ng imperyo sa mga nasakop na lupain. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Lipunan at Kultura <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Umiral ang Gintong Panahon ng India sa ilalim ng Imperyong Gupta. Ang mga ambag ng Imperyong Gupta sa kabihasnan ay nagpapahayag ng kasaganaan na dulot ng mga yaman mula sa mga nasakop at kapayapaang tinamasa nito sa panahon ni Ashoka. Sa panahong ito umunlad ang pagkamalikhain ng mga tao at nalinang ang sining at kultura sa India. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Pagsasaka ang pangunahing hanapbuhay ng mga Gupta. Nagtanim sila ng bigas, trigo, at tubo, gayundin ng mga prutas tulad ng mangga, melon, apricot, peach, peras, at iba pa. <br>&nbsp;<br/>May mga minahan ng mineral at asin, mga pabrika ng sandata, at pagawaan ng ornamenting ginto at pilak. <br>&nbsp;<br/>Nakipagkalakalan sa Ehipto, Gresya, Roma, at Ceylon (ngayon ay Sri Lanka). Ang ilan sa mga produkto nila ay bulak,mga telang chintz, calico at cashmere, garing, at elepante na ipinagpalit nila sa musk, seda, at amber. </font>
																							<p style="margin: 0 30px; " align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font><p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pagbagsak <br>&nbsp;</font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;Pagsalakay ng mga Hun mula sa Gitnang Asya noong 415 A.D. </font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt">&nbsp;</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ambag sa Sibilisasyon <br>&nbsp; </font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>-&nbsp;Dinar, o gintong baryang inuukitan ng tula at iba pang disenyo <br>&nbsp;<br/>-&nbsp;Sakuntala,&nbsp; dula ni Kalidasa at mga pabula na may aral tungkol sa moralidad at pulitika <br>&nbsp;<br/>-&nbsp;ang 'Iron Pillar' sa Delhi <br>&nbsp;<br/>-&nbsp;Mga epikong Ramayana at Mahabharata <br>&nbsp;<br/>-&nbsp;Sistemang Decimal </font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br>-&nbsp;ang 'Hindu-Arabic numerals' na 0 hanggang 9. <br>&nbsp;<br/>-&nbsp;halaga ng Pi hanggang sa apat na 'decimal places' </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">- 365.3568 na bilang ng araw sa isang taon <br/>&nbsp;<br/>-&nbsp;Ang University of Nalanda, ang unang unibersidad sa daigdig <br>&nbsp;<br/>-&nbsp;mga telang cashmere, calico, at chintz na hanggang ngayon ay ginagawang damit at sapin sa bahay <br>&nbsp;<br/>-&nbsp;mga fresco painting (pinta sa pader na plaster) sa kweba ng Ajanta sa Maharashtra</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							&nbsp;</font></p>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">
																							Imperyong Mogul 1526 - 1793 A.D. </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">
																							Nagtatag: </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Babur</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							(1526 - 1530) </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Sa ilalim ng pamamahala ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Akbar the Great</font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							noong 1556-1605 A.D., apo ni Babur, maraming naitayong mga monumento at palasyo sa India. <br><br/>Naabot ng imperyo ang katanyagan sa panahon ng pamamahala nina Akbar Jahangir na namuno noong 1605 - 1627 at Shah Jahan noong 1628 - 1658. </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Magkahalong tradisyong Hindu at kaugaliang Muslim ang umiral sa lipunan noong panahon ni Akbar at sumunod na namuno. <br><br/>Ipinagbawal ang pang-aalipin ng mga babae at batang bihag sa digmaan. <br><br/>Inalis din ang suttee o ang pagsunog ng mga biyuda kasama ng bangkay ng kanilang asawa. Ang kaugaliang ito ay nagsimula noong 1 A.D., dala ng mga Raiputs, mga mandirigmang Kushan na naniniwala sa monogamya o pagaasawa ng isa lamang. <br><br/>Nagkaroon ng direktang komunikasyon ang emperador at mga mamamayan sa pamamagitan ng mga korte ng hustisya na pinamunuan ng emperador. </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>Napabayaan ang pamahalaan sa panahon ni Aurangzeb (1695 - 1707), na nagtuon ng pansin sa pakikidigma sa pag-asang masasakop ng imperyo ang buong India. </font></p>
																							<p style="margin: 0 30px" align="justify">&nbsp;</p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">
																							<br/>-&nbsp;Istilong Mogul sa sining at arkitektura <br><br/>-&nbsp;ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">
																							Taj Mahal</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ipinatayo ni Shah Jahan sa pagitan ng 1620-1648 at itinuturing na isa sa pinakamagandang halimbawa ng arkitekturang Indian.</font></p>
																							<p style="margin: 0 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
																							</td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Comic Sans MS" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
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
        	<a href="/home-araling-panlipunan.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>