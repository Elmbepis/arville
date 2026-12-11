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
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	//$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	//$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	//$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	//$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	//$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass4){$grd=4;}			
	
	if (
		$pass != $validpass4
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
									<img border="0" src="ticons/4note-pil-bansa.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-pilipinas-isang-bansa.php">
											<img border="0" id="pilipinas-bansa-home21"   src="ticons/4-pilipinas-bansaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-bansa-home21', /*url*/'ticons/4-pilipinas-bansab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-bansa-home21', /*url*/'ticons/4-pilipinas-bansaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-t5-t6-pilipinas-teritoryo.php">
											<img border="0" id="pilipinas-kinalalagyan-home22"   src="ticons/4-pilipinas-kinalalagyana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-kinalalagyan-home22', /*url*/'ticons/4-pilipinas-kinalalagyanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-kinalalagyan-home22', /*url*/'ticons/4-pilipinas-kinalalagyana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-t5-t6-pilipinas-klima.php">
											<img border="0" id="pilipinas-klima-home10"   src="ticons/4-pilipinas-klimaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-klima-home10', /*url*/'ticons/4-pilipinas-klimab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-klima-home10', /*url*/'ticons/4-pilipinas-klimaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px">
											<a href="t4-mapa-ncr.php">
											<img border="0" id="mapa-ncr-home14"   src="ticons/4-mapa-ncra.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-ncr-home14', /*url*/'ticons/4-mapa-ncrb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-ncr-home14', /*url*/'ticons/4-mapa-ncra.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px">
											<a href="t4-mapa-ph-regions.php">
											<img border="0" id="mapa-ph-reg-home20"   src="ticons/4-mapa-ph-rega.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-ph-reg-home20', /*url*/'ticons/4-mapa-ph-regb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-ph-reg-home20', /*url*/'ticons/4-mapa-ph-rega.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px">
											<a href="t4-t5-t6-t7-mapa-timog-sil-asya.php">
											<img border="0" id="mapa-timog-sil-asya-home11"   src="ticons/4-mapa-timog-sil-asyaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-timog-sil-asya-home11', /*url*/'ticons/4-mapa-timog-sil-asyab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-timog-sil-asya-home11', /*url*/'ticons/4-mapa-timog-sil-asyaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0">
											<a href="t4-rehiyon-luzon.php">
											<img border="0" id="rehiyon-luzon-home22"   src="ticons/4-rehiyon-luzona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'rehiyon-luzon-home22', /*url*/'ticons/4-rehiyon-luzonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'rehiyon-luzon-home22', /*url*/'ticons/4-rehiyon-luzona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0">
											<a href="t4-rehiyon-visayas.php">
											<img border="0" id="rehiyon-visayas-home23"   src="ticons/4-rehiyon-visayasa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'rehiyon-visayas-home23', /*url*/'ticons/4-rehiyon-visayasb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'rehiyon-visayas-home23', /*url*/'ticons/4-rehiyon-visayasa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0">
											<a href="t4-rehiyon-mindanao.php">
											<img border="0" id="rehiyon-mindanao-home24"   src="ticons/4-rehiyon-mindanaoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'rehiyon-mindanao-home24', /*url*/'ticons/4-rehiyon-mindanaob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'rehiyon-mindanao-home24', /*url*/'ticons/4-rehiyon-mindanaoa.jpg')"></a></td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/4note-pil-katangian.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-t4-anyo-lupa-tanyag.php">
											<img border="0" id="anyong-lupa-tanyag-home11"   src="ticons/4-anyong-lupa-tanyaga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-lupa-tanyag-home11', /*url*/'ticons/4-anyong-lupa-tanyagb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-lupa-tanyag-home11', /*url*/'ticons/4-anyong-lupa-tanyaga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-t4-anyo-tubig-tanyag.php">
											<img border="0" id="anyong-tubig-tanyag-home10"   src="ticons/4-anyong-tubig-tanyaga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-tubig-tanyag-home10', /*url*/'ticons/4-anyong-tubig-tanyagb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-tubig-tanyag-home10', /*url*/'ticons/4-anyong-tubig-tanyaga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-t4-likas-yaman-uri.php">
											<img border="0" id="likas-yaman-uri-home15"   src="ticons/4-likas-yaman-uria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likas-yaman-uri-home15', /*url*/'ticons/4-likas-yaman-urib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likas-yaman-uri-home15', /*url*/'ticons/4-likas-yaman-uria.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-katangian-rehiyon-lahat.php">
											<img border="0" id="katangianp-rehiyon-home17"   src="ticons/4-katangianp-rehiyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'katangianp-rehiyon-home17', /*url*/'ticons/4-katangianp-rehiyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'katangianp-rehiyon-home17', /*url*/'ticons/4-katangianp-rehiyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-likyam-rehiyon-lahat.php">
											<img border="0" id="likyam-rehiyon-home18"   src="ticons/4-likyam-rehiyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-rehiyon-home18', /*url*/'ticons/4-likyam-rehiyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-rehiyon-home18', /*url*/'ticons/4-likyam-rehiyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-t4-pook-pasyalan.php">
											<img border="0" id="pook-pasyalan-home19"   src="ticons/4-pook-pasyalana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pook-pasyalan-home19', /*url*/'ticons/4-pook-pasyalanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pook-pasyalan-home19', /*url*/'ticons/4-pook-pasyalana.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-singsing-ng-apoy.php">
											<img border="0" id="singsing-apoy-home22"   src="ticons/4-singsing-apoya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'singsing-apoy-home22', /*url*/'ticons/4-singsing-apoyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'singsing-apoy-home22', /*url*/'ticons/4-singsing-apoya.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											&nbsp;</td>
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
									<img border="0" src="ticons/4note-pil-ekon.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-hanapbuhay-angkop.php">
											<img border="0" id="hanapbuhay-angkop-home21"   src="ticons/4-hanapbuhay-angkopa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'hanapbuhay-angkop-home21', /*url*/'ticons/4-hanapbuhay-angkopb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'hanapbuhay-angkop-home21', /*url*/'ticons/4-hanapbuhay-angkopa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-produkto-rehiyon-lahat.php">
											<img border="0" id="produkto-rehiyon-home20"   src="ticons/4-produkto-rehiyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'produkto-rehiyon-home20', /*url*/'ticons/4-produkto-rehiyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'produkto-rehiyon-home20', /*url*/'ticons/4-produkto-rehiyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-kapaligiran-mga-isyu.php">
											<img border="0" id="kapaligiran-isyu-home23"   src="ticons/4-kapaligiran-isyua.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'kapaligiran-isyu-home23', /*url*/'ticons/4-kapaligiran-isyub.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'kapaligiran-isyu-home23', /*url*/'ticons/4-kapaligiran-isyua.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-likyam-pangangalaga.php">
											<img border="0" id="likyam-alaga-home21"   src="ticons/4-likyam-alagaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-alaga-home21', /*url*/'ticons/4-likyam-alagab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-alaga-home21', /*url*/'ticons/4-likyam-alagaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											&nbsp;</td>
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
									<img border="0" src="ticons/4note-pil-kultura.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-pangkat-etniko.php">
											<img border="0" id="pangkat-etniko-home12"   src="ticons/4-pangkat-etnikoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pangkat-etniko-home12', /*url*/'ticons/4-pangkat-etnikob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pangkat-etniko-home12', /*url*/'ticons/4-pangkat-etnikoa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-kultura-implu-banyaga.php">
											<img border="0" id="kultura-implu-banya-home13"   src="ticons/4-kultura-implu-banyaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'kultura-implu-banya-home13', /*url*/'ticons/4-kultura-implu-banyab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'kultura-implu-banya-home13', /*url*/'ticons/4-kultura-implu-banyaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-t4-natatanging-pilipino.php">
											<img border="0" id="pilipino-tangi-home8"   src="ticons/3-pilipino-tangia.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipino-tangi-home8', /*url*/'ticons/3-pilipino-tangib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipino-tangi-home8', /*url*/'ticons/3-pilipino-tangia.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<a href="t3-t4-pagdiriwang.php">
											<img border="0" id="pagdiriwang-home9"   src="ticons/3-pagdiriwanga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pagdiriwang-home9', /*url*/'ticons/3-pagdiriwangb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pagdiriwang-home9', /*url*/'ticons/3-pagdiriwanga.jpg')"></a></td>
											<td width="221" align="center">
											<a href="t3-t4-sayaw-musika.php">
											<img border="0" id="sayaw-musika-home10"   src="ticons/3-sayaw-musikaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sayaw-musika-home10', /*url*/'ticons/3-sayaw-musikab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sayaw-musika-home10', /*url*/'ticons/3-sayaw-musikaa.jpg')"></a></td>
											<td width="221" align="center">
											&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/4note-pil-pamamahala.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-pamahalaan-sangay.php">
											<img border="0" id="pamahalaan-sangay-home24"   src="ticons/4-pamahalaan-sangaya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pamahalaan-sangay-home24', /*url*/'ticons/4-pamahalaan-sangayb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pamahalaan-sangay-home24', /*url*/'ticons/4-pamahalaan-sangaya.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-pamahalaan-ahensiya.php">
											<img border="0" id="pamahalaan-ahensiya-home25"   src="ticons/4-pamahalaan-ahensiyaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pamahalaan-ahensiya-home25', /*url*/'ticons/4-pamahalaan-ahensiyab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pamahalaan-ahensiya-home25', /*url*/'ticons/4-pamahalaan-ahensiyaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t4-pamahalaan-programa.php">
											<img border="0" id="pamahalaan-programa-home26"   src="ticons/4-pamahalaan-programaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pamahalaan-programa-home26', /*url*/'ticons/4-pamahalaan-programab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pamahalaan-programa-home26', /*url*/'ticons/4-pamahalaan-programaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<a href="t4-karapatan-mamamayan.php">
											<img border="0" id="karapatan-mamamayan-home23"   src="ticons/4-karapatan-mamamayana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'karapatan-mamamayan-home23', /*url*/'ticons/4-karapatan-mamamayanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'karapatan-mamamayan-home23', /*url*/'ticons/4-karapatan-mamamayana.jpg')"></a></td>
											<td width="221" align="center">
											<a href="t4-tungkulin-mamamayan.php">
											<img border="0" id="tungkulin-mamamayan-home24"   src="ticons/4-tungkulin-mamamayana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tungkulin-mamamayan-home24', /*url*/'ticons/4-tungkulin-mamamayanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tungkulin-mamamayan-home24', /*url*/'ticons/4-tungkulin-mamamayana.jpg')"></a></td>
											<td width="221" align="center">
											&nbsp;</td>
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