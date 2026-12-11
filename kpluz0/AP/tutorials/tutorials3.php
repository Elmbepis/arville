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
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	//$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	//$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	//$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	//$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	//$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	//$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass3){$grd=3;}			
	
	if (
		$pass != $validpass3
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'ticons/3-likyam-prod-lupab.jpg', /*url*/'ticons/3-likyam-prod-tubigb.jpg', /*url*/'ticons/3-likyam-prod-gubatb.jpg', /*url*/'ticons/3-likyam-prod-mineralb.jpg', /*url*/'ticons/3-prod-rehiyon34b.jpg', /*url*/'ticons/3-institusyonb.jpg', /*url*/'ticons/3-mga-gawainb.jpg')">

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
									<img border="0" src="ticons/3note-lalawigan-rehiyon.jpg" width="246" height="100"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-mapa-simbolo.php">
											<img border="0" id="mapa-simbolo-home16"   src="ticons/3-mapa-simboloa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-simbolo-home16', /*url*/'ticons/3-mapa-simbolob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-simbolo-home16', /*url*/'ticons/3-mapa-simboloa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-mapa-rel-direk.php">
											<img border="0" id="rel-direk-home17"   src="ticons/3-rel-direka.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'rel-direk-home17', /*url*/'ticons/3-rel-direkb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'rel-direk-home17', /*url*/'ticons/3-rel-direka.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-anyong-lupa.php">
											<img border="0" id="anyong-lupa-home10"   src="ticons/3-anyong-lupaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-lupa-home10', /*url*/'ticons/3-anyong-lupab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-lupa-home10', /*url*/'ticons/3-anyong-lupaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-anyong-tubig.php">
											<img border="0" id="anyong-tubig-home9"   src="ticons/3-anyong-tubiga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-tubig-home9', /*url*/'ticons/3-anyong-tubigb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-tubig-home9', /*url*/'ticons/3-anyong-tubiga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-t4-anyo-lupa-tanyag.php">
											<img border="0" id="anyong-lupa-tanyag-home10"   src="ticons/3-anyong-lupa-tanyaga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-lupa-tanyag-home10', /*url*/'ticons/3-anyong-lupa-tanyagb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-lupa-tanyag-home10', /*url*/'ticons/3-anyong-lupa-tanyaga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t2-t3-t4-anyo-tubig-tanyag.php">
											<img border="0" id="anyong-tubig-tanyag-home9"   src="ticons/3-anyong-tubig-tanyaga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'anyong-tubig-tanyag-home9', /*url*/'ticons/3-anyong-tubig-tanyagb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'anyong-tubig-tanyag-home9', /*url*/'ticons/3-anyong-tubig-tanyaga.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t2-t3-t4-pook-pasyalan.php">
											<img border="0" id="pook-pasyalan-home19"   src="ticons/4-pook-pasyalana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pook-pasyalan-home19', /*url*/'ticons/4-pook-pasyalanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pook-pasyalan-home19', /*url*/'ticons/4-pook-pasyalana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-t4-likas-yaman-uri.php">
											<img border="0" id="likas-yaman-uri-home14"   src="ticons/3-likas-yaman-uria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likas-yaman-uri-home14', /*url*/'ticons/3-likas-yaman-urib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likas-yaman-uri-home14', /*url*/'ticons/3-likas-yaman-uria.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t2-t3-likyam-pangangalaga.php">
											<img border="0" id="likyam-alaga-home22"   src="ticons/3-likyam-alagaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-alaga-home22', /*url*/'ticons/3-likyam-alagab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-alaga-home22', /*url*/'ticons/3-likyam-alagaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-panganib-tugon.php">
											<img border="0" id="panganib-tugon-kal-home18"   src="ticons/3-panganib-tugon-kala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'panganib-tugon-kal-home18', /*url*/'ticons/3-panganib-tugon-kalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'panganib-tugon-kal-home18', /*url*/'ticons/3-panganib-tugon-kala.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-rehiyon-NCR.php">
											<img border="0" id="regncr-home9"   src="ticons/3-regncra.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'regncr-home9', /*url*/'ticons/3-regncrb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'regncr-home9', /*url*/'ticons/3-regncra.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-lalawigan-rehiyon-3.php">
											<img border="0" id="reg3-home20"   src="ticons/3-lalawigan-reg3a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'reg3-home20', /*url*/'ticons/3-lalawigan-reg3b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'reg3-home20', /*url*/'ticons/3-lalawigan-reg3a.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-lalawigan-rehiyon-4a.php">
											<img border="0" id="reg4a-home17"   src="ticons/3-lalawigan-reg4aa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'reg4a-home17', /*url*/'ticons/3-lalawigan-reg4ab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'reg4a-home17', /*url*/'ticons/3-lalawigan-reg4aa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-lalawigan-rehiyon-4b.php">
											<img border="0" id="reg4b-home18"   src="ticons/3-lalawigan-reg4ba.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'reg4b-home18', /*url*/'ticons/3-lalawigan-reg4bb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'reg4b-home18', /*url*/'ticons/3-lalawigan-reg4ba.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t3-likyam-rehiyon-34a4b.php">
											<img border="0" id="likyam-rehiyon-34a4b-home16"   src="ticons/3-likyam-rehiyon-34a4ba.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-rehiyon-34a4b-home16', /*url*/'ticons/3-likyam-rehiyon-34a4bb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-rehiyon-34a4b-home16', /*url*/'ticons/3-likyam-rehiyon-34a4ba.jpg')"></a></td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/3note-lalawigan-kuwento.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t3-katangian-rehiyon-3.php">
											<img border="0" id="katangianp-rehiyon-3-home18"   src="ticons/3-katangianp-rehiyon-3a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'katangianp-rehiyon-3-home18', /*url*/'ticons/3-katangianp-rehiyon-3b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'katangianp-rehiyon-3-home18', /*url*/'ticons/3-katangianp-rehiyon-3a.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t3-katangian-rehiyon-4a.php">
											<img border="0" id="katangianp-rehiyon-4a-home17"   src="ticons/3-katangianp-rehiyon-4aa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'katangianp-rehiyon-4a-home17', /*url*/'ticons/3-katangianp-rehiyon-4ab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'katangianp-rehiyon-4a-home17', /*url*/'ticons/3-katangianp-rehiyon-4aa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t3-katangian-rehiyon-4b.php">
											<img border="0" id="katangianp-rehiyon-4b-home18"   src="ticons/3-katangianp-rehiyon-4ba.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'katangianp-rehiyon-4b-home18', /*url*/'ticons/3-katangianp-rehiyon-4bb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'katangianp-rehiyon-4b-home18', /*url*/'ticons/3-katangianp-rehiyon-4ba.jpg')"></a></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/3note-rehiyon-pagkakakil.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-t4-pagdiriwang.php">
											<img border="0" id="pagdiriwang-home9"   src="ticons/3-pagdiriwanga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pagdiriwang-home9', /*url*/'ticons/3-pagdiriwangb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pagdiriwang-home9', /*url*/'ticons/3-pagdiriwanga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-t4-sayaw-musika.php">
											<img border="0" id="sayaw-musika-home10"   src="ticons/3-sayaw-musikaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sayaw-musika-home10', /*url*/'ticons/3-sayaw-musikab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sayaw-musika-home10', /*url*/'ticons/3-sayaw-musikaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<img border="0" id="pagkain-pil-home11"   src="ticons/3-pagkain-pila.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pagkain-pil-home11', /*url*/'ticons/3-pagkain-pilb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pagkain-pil-home11', /*url*/'ticons/3-pagkain-pila.jpg')"></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t3-t4-natatanging-pilipino.php">
											<img border="0" id="pilipino-tangi-home8"   src="ticons/3-pilipino-tangia.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipino-tangi-home8', /*url*/'ticons/3-pilipino-tangib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipino-tangi-home8', /*url*/'ticons/3-pilipino-tangia.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											&nbsp;</td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/3note-rehiyon-pamamahala.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t2-t3-likyam-prod-lupa.php">
											<img border="0" id="likyam-prod-lupa-home22"   src="ticons/3-likyam-prod-lupaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-prod-lupa-home22', /*url*/'ticons/3-likyam-prod-lupab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-prod-lupa-home22', /*url*/'ticons/3-likyam-prod-lupaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t2-t3-likyam-prod-tubig.php">
											<img border="0" id="likyam-prod-tubig-home23"  src="ticons/3-likyam-prod-tubiga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-prod-tubig-home23', /*url*/'ticons/3-likyam-prod-tubigb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-prod-tubig-home23', /*url*/'ticons/3-likyam-prod-tubiga.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t2-t3-likyam-prod-gubat.php">
											<img border="0" id="likyam-prod-gubat-home14"   src="ticons/3-likyam-prod-gubata.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-prod-gubat-home14', /*url*/'ticons/3-likyam-prod-gubatb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-prod-gubat-home14', /*url*/'ticons/3-likyam-prod-gubata.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t2-t3-likyam-prod-mineral.php">
											<img border="0" id="likyam-prod-mineral-home21"   src="ticons/3-likyam-prod-minerala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'likyam-prod-mineral-home21', /*url*/'ticons/3-likyam-prod-mineralb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'likyam-prod-mineral-home21', /*url*/'ticons/3-likyam-prod-minerala.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t3-produkto-rehiyon-34a4b.php">
											<img border="0" id="prod-rehiyon34-home20"   src="ticons/3-prod-rehiyon34a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'prod-rehiyon34-home20', /*url*/'ticons/3-prod-rehiyon34b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'prod-rehiyon34-home20', /*url*/'ticons/3-prod-rehiyon34a.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/note-paksa-ibp.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-institusyon.php">
											<img border="0" id="institusyon-home10"   src="ticons/3-institusyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'institusyon-home10', /*url*/'ticons/3-institusyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'institusyon-home10', /*url*/'ticons/3-institusyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t3-gawain-susi.php">
											<img border="0" id="mga-gawain-home11"   src="ticons/3-mga-gawaina.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mga-gawain-home11', /*url*/'ticons/3-mga-gawainb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mga-gawain-home11', /*url*/'ticons/3-mga-gawaina.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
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