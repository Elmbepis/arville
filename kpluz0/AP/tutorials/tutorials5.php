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
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	//$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	//$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	//$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	//$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass5){$grd=5;}			
	
	if (
		$pass != $validpass5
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
											<img border="0" id="pilipinas-kinalalagyan-home23"   src="ticons/5-pilipinas-kinalalagyana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-kinalalagyan-home23', /*url*/'ticons/5-pilipinas-kinalalagyanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-kinalalagyan-home23', /*url*/'ticons/5-pilipinas-kinalalagyana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-t5-t6-t7-mapa-timog-sil-asya.php">
											<img border="0" id="mapa-timog-sil-asya-home10"   src="ticons/5-mapa-timog-sil-asyaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mapa-timog-sil-asya-home10', /*url*/'ticons/5-mapa-timog-sil-asyab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mapa-timog-sil-asya-home10', /*url*/'ticons/5-mapa-timog-sil-asyaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t4-t5-t6-pilipinas-klima.php">
											<img border="0" id="pilipinas-klima-home11"   src="ticons/5-pilipinas-klimaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pilipinas-klima-home11', /*url*/'ticons/5-pilipinas-klimab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pilipinas-klima-home11', /*url*/'ticons/5-pilipinas-klimaa.jpg')"></a></td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/5note-pinagmulan-lahi.jpg" width="246" height="100"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-pamahalaan-una-barangay.php">
											<img border="0" id="pama-una-barangay-home16"   src="ticons/5-pama-una-barangaya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pama-una-barangay-home16', /*url*/'ticons/5-pama-una-barangayb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pama-una-barangay-home16', /*url*/'ticons/5-pama-una-barangaya.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-unapil-edukasyon.php">
											<img border="0" id="unapil-edukasyon-home9"   src="ticons/5-unapil-edukasyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'unapil-edukasyon-home9', /*url*/'ticons/5-unapil-edukasyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'unapil-edukasyon-home9', /*url*/'ticons/5-unapil-edukasyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-unapil-pananampalataya.php">
											<img border="0" id="unapil-pananampalataya-home8"   src="ticons/5-unapil-pananampalatayaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'unapil-pananampalataya-home8', /*url*/'ticons/5-unapil-pananampalatayab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'unapil-pananampalataya-home8', /*url*/'ticons/5-unapil-pananampalatayaa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t5-unapil-kultura.php">
											<img border="0" id="unapil-kultura-home21"   src="ticons/5-unapil-kulturaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'unapil-kultura-home21', /*url*/'ticons/5-unapil-kulturab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'unapil-kultura-home21', /*url*/'ticons/5-unapil-kulturaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t5-pamahalaan-sultanato.php">
											<img border="0" id="pama-sultan-home20"   src="ticons/5-pama-sultana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pama-sultan-home20', /*url*/'ticons/5-pama-sultanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pama-sultan-home20', /*url*/'ticons/5-pama-sultana.jpg')"></a></td>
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
									<img border="0" src="ticons/5note-pamunuang-kolonyal.jpg" width="246" height="100"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="590" cellspacing="0" cellpadding="0">
										<tr>
											<td width="196" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t5-t6-t7-imperyal-kolonyal.php">
											<img border="0" id="imperyal-kolonyal-home19"   src="ticons/7-imperyal-kolonyala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'imperyal-kolonyal-home19', /*url*/'ticons/7-imperyal-kolonyalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'imperyal-kolonyal-home19', /*url*/'ticons/7-imperyal-kolonyala.jpg')"></a></td>
											<td width="197" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t5-espanyol-pagdating.php">
											<img border="0" id="pagdating-espanyol-home13"   src="ticons/5-pagdating-espanyola.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pagdating-espanyol-home13', /*url*/'ticons/5-pagdating-espanyolb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pagdating-espanyol-home13', /*url*/'ticons/5-pagdating-espanyola.jpg')"></a></td>
											<td width="197" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t5-espanyol-kolonya-tatag.php">
											<img border="0" id="esp-kol-tatag-home21"   src="ticons/5-esp-kol-tataga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'esp-kol-tatag-home21', /*url*/'ticons/5-esp-kol-tatagb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'esp-kol-tatag-home21', /*url*/'ticons/5-esp-kol-tataga.jpg')"></a></td>
										</tr>
										<tr>
											<td width="196" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-espanyol-pananakop.php">
											<img border="0" id="pananakop-espanyol-home20"   src="ticons/5-pananakop-espanyola.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pananakop-espanyol-home20', /*url*/'ticons/5-pananakop-espanyolb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pananakop-espanyol-home20', /*url*/'ticons/5-pananakop-espanyola.jpg')"></a></td>
											<td width="197" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-kristiyanismo-pagpapalaganap.php">
											<img border="0" id="krist-laganap-home21"  src="ticons/5-krist-laganapa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'krist-laganap-home21', /*url*/'ticons/5-krist-laganapb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'krist-laganap-home21', /*url*/'ticons/5-krist-laganapa.jpg')"></a></td>
											<td width="197" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/5note-pil-pagbabago.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-espanyol-pamamahala.php">
											<img border="0" id="espanyol-pamamahala-home12"   src="ticons/5-espanyol-pamamahalaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'espanyol-pamamahala-home12', /*url*/'ticons/5-espanyol-pamamahalab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'espanyol-pamamahala-home12', /*url*/'ticons/5-espanyol-pamamahalaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-espanyol-pamumuhay.php">
											<img border="0" id="espanyol-pamumuhay-home18"   src="ticons/5-espanyol-pamumuhaya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'espanyol-pamumuhay-home18', /*url*/'ticons/5-espanyol-pamumuhayb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'espanyol-pamumuhay-home18', /*url*/'ticons/5-espanyol-pamumuhaya.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t5-espanyol-pagbago-ekonomiya.php">
											<img border="0" id="espanyol-bago-ekon-home19"   src="ticons/5-espanyol-bago-ekona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'espanyol-bago-ekon-home19', /*url*/'ticons/5-espanyol-bago-ekonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'espanyol-bago-ekon-home19', /*url*/'ticons/5-espanyol-bago-ekona.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t5-espanyol-pagbago-kultura.php">
											<img border="0" id="espanyol-bago-kultu-home22"  src="ticons/5-espanyol-bago-kultua.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'espanyol-bago-kultu-home22', /*url*/'ticons/5-espanyol-bago-kultub.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'espanyol-bago-kultu-home22', /*url*/'ticons/5-espanyol-bago-kultua.jpg')"></a></td>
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
									<img border="0" src="ticons/5note-pakikibaka.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t5-t6-esp-malayang-kaisipan.php">
											<img border="0" id="esp-isip-malaya-home15"   src="ticons/5-esp-isip-malayaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'esp-isip-malaya-home15', /*url*/'ticons/5-esp-isip-malayab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'esp-isip-malaya-home15', /*url*/'ticons/5-esp-isip-malayaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t5-t6-esp-pag-aalsa.php">
											<img border="0" id="esp-alsa-home16"   src="ticons/5-esp-alsaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'esp-alsa-home16', /*url*/'ticons/5-esp-alsab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'esp-alsa-home16', /*url*/'ticons/5-esp-alsaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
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