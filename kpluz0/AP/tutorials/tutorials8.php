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
	//$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	//$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	//$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass8){$grd=8;}			
	
	if (
		$pass != $validpass8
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
									<img border="0" src="ticons/8note-heograpiya.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="218">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-daigdig-pinagmulan.php">
									<img border="0" id="img16" src="ticons/8-teorya-pinagmulana.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img16',/*url*/'ticons/8-teorya-pinagmulanb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img16',/*url*/'ticons/8-teorya-pinagmulana.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-parilya-globo.php">
									<img border="0" id="img22" src="ticons/8-parilyaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img22',/*url*/'ticons/8-parilyab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img22',/*url*/'ticons/8-parilyaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-daigdig-pisikal.php">
									<img border="0" id="img21" src="ticons/8-katang-pisik-daigdiga.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img21',/*url*/'ticons/8-katang-pisik-daigdigb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img21',/*url*/'ticons/8-katang-pisik-daigdiga.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/8note-sinauna.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="218">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t7-t8-ebolusyon-ng-tao.php">
									<img border="0" id="img19" src="ticons/8-ebolusyona.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img19',/*url*/'ticons/8-ebolusyonb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img19',/*url*/'ticons/8-ebolusyona.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t7-t8-sinaunang-tao-pamumuhay.php">
									<img border="0" id="img23" src="ticons/8-pamu-kultu-unaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img23',/*url*/'ticons/8-pamu-kultu-unab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img23',/*url*/'ticons/8-pamu-kultu-unaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t7-t8-kabihasnan-mesopotamia.php">
									<img border="0" id="img24" src="ticons/8-sinauna-kabiha.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img24',/*url*/'ticons/8-sinauna-kabihb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img24',/*url*/'ticons/8-sinauna-kabiha.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
										<tr>
											<td align="center" width="218">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t7-t8-kabihasnan-india.php">
									<img border="0" id="img36" src="ticons/8-sinauna-indiaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img36',/*url*/'ticons/8-sinauna-indiab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img36',/*url*/'ticons/8-sinauna-indiaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t7-t8-kabihasnan-tsina.php">
									<img border="0" id="img39" src="ticons/8-sinauna-tsinaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img39',/*url*/'ticons/8-sinauna-tsinab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img39',/*url*/'ticons/8-sinauna-tsinaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-kabihasnan-egypt.php">
									<img border="0" id="img37" src="ticons/8-sinauna-ehiptoa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img37',/*url*/'ticons/8-sinauna-ehiptob.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img37',/*url*/'ticons/8-sinauna-ehiptoa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/8note-klasikal.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="218">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-kabihasnan-klasik-greece.php">
									<img border="0" id="img18" src="ticons/8-klasikal-gresyaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img18',/*url*/'ticons/8-klasikal-gresyab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img18',/*url*/'ticons/8-klasikal-gresyaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-kabihasnan-klasik-rome.php">
									<img border="0" id="img26" src="ticons/8-klasikal-romaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img26',/*url*/'ticons/8-klasikal-romab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img26',/*url*/'ticons/8-klasikal-romaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-kabih-klasik-amerik-pasipik.php">
									<img border="0" id="img27" src="ticons/8-klasikal-amer-pasipika.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img27',/*url*/'ticons/8-klasikal-amer-pasipikb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img27',/*url*/'ticons/8-klasikal-amer-pasipika.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
									</table>
									<table border="0" width="590" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="196">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-katoliko-gitna-panahon.php">
									<img border="0" id="img28" src="ticons/8-katolik-gitnang-panahona.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img28',/*url*/'ticons/8-katolik-gitnang-panahonb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img28',/*url*/'ticons/8-katolik-gitnang-panahona.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="197">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-krusada-gitna-panahon.php">
									<img border="0" id="img29" src="ticons/8-krusadaa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img29',/*url*/'ticons/8-krusadab.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img29',/*url*/'ticons/8-krusadaa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="197">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-piyudal-manor.php">
									<img border="0" id="img34" src="ticons/8-piyudalismoa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img34',/*url*/'ticons/8-piyudalismob.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img34',/*url*/'ticons/8-piyudalismoa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/8note-makabago.jpg" width="248" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="218"><font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-bourgeoisie-mercantilism.php">
									<img border="0" id="img20" src="ticons/8-bourg-merka.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img20',/*url*/'ticons/8-bourg-merkb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img20',/*url*/'ticons/8-bourg-merka.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-renaissance.php">
									<img border="0" id="img31" src="ticons/8-renaissancea.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img31',/*url*/'ticons/8-renaissanceb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img31',/*url*/'ticons/8-renaissancea.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-repormasyon.php">
									<img border="0" id="img35" src="ticons/8-repormasyona.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img35',/*url*/'ticons/8-repormasyonb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img35',/*url*/'ticons/8-repormasyona.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
										</tr>
										<tr>
											<td align="center" width="218">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-eksplorasyon.php">
									<img border="0" id="img38" src="ticons/8-eksplorasyona.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img38',/*url*/'ticons/8-eksplorasyonb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img38',/*url*/'ticons/8-eksplorasyona.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">
											<font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-imperyalismo.php">
									<img border="0" id="img30" src="ticons/8-imperyalismoa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img30',/*url*/'ticons/8-imperyalismob.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img30',/*url*/'ticons/8-imperyalismoa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219">&nbsp;</td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/8note-kontemporaryo.jpg" width="246" height="100"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td align="center" width="218"><font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-ww1.php">
									<img border="0" id="img17" src="ticons/8-ww1a.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img17',/*url*/'ticons/8-ww1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img17',/*url*/'ticons/8-ww1a.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219"><font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-ww2.php">
									<img border="0" id="img32" src="ticons/8-ww2a.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img32',/*url*/'ticons/8-ww2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img32',/*url*/'ticons/8-ww2a.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
											<td align="center" width="219"><font face="Comic Sans MS" style="font-size: 13pt">
											<a href="t8-cold-war.php">
									<img border="0" id="img33" src="ticons/8-cold-wara.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img33',/*url*/'ticons/8-cold-warb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img33',/*url*/'ticons/8-cold-wara.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></td>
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