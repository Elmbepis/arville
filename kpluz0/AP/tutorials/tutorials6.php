<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
	require '../../school-access-check-school.php';
	if ($mpluzschool=="yes"){header("Location: /logout.php");}
	
 	require '../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	//$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	//$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	//$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	//$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	//$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	//$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	//$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	//$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	//$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass6){$grd=6;}			
	
	if (
		$pass != $validpass6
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
?>



<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Mga Tulong sa Pag-aaral ng Araling Panlipunan - KPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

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
		<table border="0" width="800" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="800" cellspacing="0" cellpadding="0" id="table61">
					<tr>
						<td colspan="3" width="800">
						<img border="0" src="images/tutorials-ap-top.jpg" width="800" height="188"></td>
					</tr>
					<tr>
						<td background="images/tutorials-ap-left.jpg" valign="top" width="75">
						&nbsp;</td>
						<td valign="top" width="656">
						<div align="center">
							<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table116" background="images/tutorials-ap-middle.jpg" >
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/5note-pil-kinalalagyan.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-t5-t6-pilipinas-teritoryo.php">
											<img border="0" id="pilipinas-kinalalagyan-home22"   src="ticons/6-pilipinas-kinalalagyana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-kinalalagyan-home22', /*url*/'ticons/6-pilipinas-kinalalagyanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-kinalalagyan-home22', /*url*/'ticons/6-pilipinas-kinalalagyana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-t5-t6-t7-mapa-timog-sil-asya.php">
											<img border="0" id="mapa-timog-sil-asya-home11"   src="ticons/6-mapa-timog-sil-asyaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-timog-sil-asya-home11', /*url*/'ticons/6-mapa-timog-sil-asyab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-timog-sil-asya-home11', /*url*/'ticons/6-mapa-timog-sil-asyaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-t5-t6-pilipinas-klima.php">
											<img border="0" id="pilipinas-klima-home10"   src="ticons/6-pilipinas-klimaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-klima-home10', /*url*/'ticons/6-pilipinas-klimab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-klima-home10', /*url*/'ticons/6-pilipinas-klimaa.jpg')"></a></td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/6note-espanyol.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-t6-t7-imperyal-kolonyal.php">
											<img border="0" id="imperyal-kolonyal-home19"   src="ticons/7-imperyal-kolonyala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'imperyal-kolonyal-home19', /*url*/'ticons/7-imperyal-kolonyalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'imperyal-kolonyal-home19', /*url*/'ticons/7-imperyal-kolonyala.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-t6-esp-malayang-kaisipan.php">
											<img border="0" id="esp-isip-malaya-home15"   src="ticons/6-esp-isip-malayaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'esp-isip-malaya-home15', /*url*/'ticons/6-esp-isip-malayab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'esp-isip-malaya-home15', /*url*/'ticons/6-esp-isip-malayaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-t6-esp-pag-aalsa.php">
											<img border="0" id="esp-alsa-home17"   src="ticons/6-esp-alsaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'esp-alsa-home17', /*url*/'ticons/6-esp-alsab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'esp-alsa-home17', /*url*/'ticons/6-esp-alsaa.jpg')"></a></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/6note-amerikano.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-esp-laban.php">
											<img border="0" id="eu-esp-labanan-home17"   src="ticons/6-eu-esp-labanana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-esp-labanan-home17', /*url*/'ticons/6-eu-esp-labananb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-esp-labanan-home17', /*url*/'ticons/6-eu-esp-labanana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-pil-digma.php">
											<img border="0" id="eu-pil-digma-home18"   src="ticons/6-eu-pil-digmaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-pil-digma-home18', /*url*/'ticons/6-eu-pil-digmab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-pil-digma-home18', /*url*/'ticons/6-eu-pil-digmaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-hadlang-nasyonalismo.php">
											<img border="0" id="eu-hadlang-naslismo-home19"   src="ticons/6-eu-hadlang-naslismoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-hadlang-naslismo-home19', /*url*/'ticons/6-eu-hadlang-naslismob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-hadlang-naslismo-home19', /*url*/'ticons/6-eu-hadlang-naslismoa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-pilipinisasyon.php">
											<img border="0" id="eu-pilipinisasyon-home17"   src="ticons/6-eu-pilipinisasyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-pilipinisasyon-home17', /*url*/'ticons/6-eu-pilipinisasyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-pilipinisasyon-home17', /*url*/'ticons/6-eu-pilipinisasyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-patakaran-kabuhayan.php">
											<img border="0" id="eu-patak-kabuhayan-home18"   src="ticons/6-eu-patak-kabuhayana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-patak-kabuhayan-home18', /*url*/'ticons/6-eu-patak-kabuhayanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-patak-kabuhayan-home18', /*url*/'ticons/6-eu-patak-kabuhayana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t6-ameri-bago-lipunan.php">
											<img border="0" id="eu-bago-lipunan-home19"   src="ticons/6-eu-bago-lipunana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-bago-lipunan-home19', /*url*/'ticons/6-eu-bago-lipunanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-bago-lipunan-home19', /*url*/'ticons/6-eu-bago-lipunana.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-ameri-mesianiko-alsa.php">
											<img border="0" id="eu-mesianiko-home16"   src="ticons/6-eu-mesianikoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-mesianiko-home16', /*url*/'ticons/6-eu-mesianikob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-mesianiko-home16', /*url*/'ticons/6-eu-mesianikoa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-ameri-kalayaan.php">
											<img border="0" id="eu-kalayaan-home17"   src="ticons/6-eu-kalayaana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'eu-kalayaan-home17', /*url*/'ticons/6-eu-kalayaanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'eu-kalayaan-home17', /*url*/'ticons/6-eu-kalayaana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/6note-hapones.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-hapon-pagpasok.php">
											<img border="0" id="hapon-pasok-home21"   src="ticons/6-hapon-pasoka.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'hapon-pasok-home21', /*url*/'ticons/6-hapon-pasokb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'hapon-pasok-home21', /*url*/'ticons/6-hapon-pasoka.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-hapon-pamamahala.php">
											<img border="0" id="hapon-pamamahala-home22"   src="ticons/6-hapon-pamamahalaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'hapon-pamamahala-home22', /*url*/'ticons/6-hapon-pamamahalab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'hapon-pamamahala-home22', /*url*/'ticons/6-hapon-pamamahalaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-hapon-liberasyon.php">
											<img border="0" id="hapon-liberasyon-home23"   src="ticons/6-hapon-liberasyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'hapon-liberasyon-home23', /*url*/'ticons/6-hapon-liberasyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'hapon-liberasyon-home23', /*url*/'ticons/6-hapon-liberasyona.jpg')"></a></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/6note-pil-malaya.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-pilipinas-1946-1969.php">
											<img border="0" id="pil-1946-1969-home12"   src="ticons/6-pil-1946-1969a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pil-1946-1969-home12', /*url*/'ticons/6-pil-1946-1969b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pil-1946-1969-home12', /*url*/'ticons/6-pil-1946-1969a.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-pilipinas-1969-1986.php">
											<img border="0" id="pil-1969-1986-home13"   src="ticons/6-pil-1969-1986a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pil-1969-1986-home13', /*url*/'ticons/6-pil-1969-1986b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pil-1969-1986-home13', /*url*/'ticons/6-pil-1969-1986a.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t6-pilipinas-1986-present.php">
											<img border="0" id="pil-1986-present-home14"   src="ticons/6-pil-1986-presenta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pil-1986-present-home14', /*url*/'ticons/6-pil-1986-presentb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pil-1986-present-home14', /*url*/'ticons/6-pil-1986-presenta.jpg')"></a></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 60px; margin-bottom:0">&nbsp;</td>
								</tr>
								<tr>
									<td align="center" width="100%" height="69">
						<img border="0" src="images/tutorials-ap-bottom.jpg"></td>
								</tr>
								</table>
						</div>
						</td>
						<td background="images/tutorials-ap-right.jpg" valign="top" width="69">
						&nbsp;</td>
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