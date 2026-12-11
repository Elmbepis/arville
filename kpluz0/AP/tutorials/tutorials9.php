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
	//$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	//$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	$grd=0;
	if ($pass==$validpass9){$grd=9;}			
	
	if (
		$pass != $validpass9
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
									<img border="0" src="ticons/9note-ekon.jpg" width="216" height="119"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-ekonomiks-konsepto.php">
											<img border="0" id="ekonomiks-home10"   src="ticons/9-ekonomiksa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'ekonomiks-home10', /*url*/'ticons/9-ekonomiksb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'ekonomiks-home10', /*url*/'ticons/9-ekonomiksa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-kakapusan.php">
											<img border="0" id="kakapusan-home9"   src="ticons/9-kakapusana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'kakapusan-home9', /*url*/'ticons/9-kakapusanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'kakapusan-home9', /*url*/'ticons/9-kakapusana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-kailangan-gusto.php">
											<img border="0" id="kailangan-gusto-home8"   src="ticons/9-kailangan-gustoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'kailangan-gusto-home8', /*url*/'ticons/9-kailangan-gustob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'kailangan-gusto-home8', /*url*/'ticons/9-kailangan-gustoa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-alokasyon.php">
											<img border="0" id="alokasyon-home9"   src="ticons/9-alokasyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'alokasyon-home9', /*url*/'ticons/9-alokasyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'alokasyon-home9', /*url*/'ticons/9-alokasyona.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-pagkonsumo.php">
											<img border="0" id="pagkonsumo-home10"   src="ticons/9-pagkonsumoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pagkonsumo-home10', /*url*/'ticons/9-pagkonsumob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pagkonsumo-home10', /*url*/'ticons/9-pagkonsumoa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											&nbsp;</td>
										</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%" >
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/9note-maykro.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t9-demand.php">
											<img border="0" id="demand-home13"   src="ticons/9-demanda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'demand-home13', /*url*/'ticons/9-demandb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'demand-home13', /*url*/'ticons/9-demanda.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t9-demand-ped.php">
											<img border="0" id="demand-ped-home20"   src="ticons/9-demand-peda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'demand-ped-home20', /*url*/'ticons/9-demand-pedb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'demand-ped-home20', /*url*/'ticons/9-demand-peda.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 40px">
											<a href="t9-supply.php">
											<img border="0" id="supply-home21"  src="ticons/9-supplya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'supply-home21', /*url*/'ticons/9-supplyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'supply-home21', /*url*/'ticons/9-supplya.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t9-supply-pes.php">
											<img border="0" id="supply-pes-home19"   src="ticons/9-supply-pesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'supply-pes-home19', /*url*/'ticons/9-supply-pesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'supply-pes-home19', /*url*/'ticons/9-supply-pesa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t9-demand-supply-interaksyon.php">
											<img border="0" id="dem-sup-int-home20"   src="ticons/9-dem-sup-inta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'dem-sup-int-home20', /*url*/'ticons/9-dem-sup-intb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'dem-sup-int-home20', /*url*/'ticons/9-dem-sup-inta.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-top: 0; margin-bottom: 0">
											<a href="t9-pamilihan.php">
											<img border="0" id="pamilihan-home21"   src="ticons/9-pamilihana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pamilihan-home21', /*url*/'ticons/9-pamilihanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pamilihan-home21', /*url*/'ticons/9-pamilihana.jpg')"></a></td>
										</tr>
									</table>
									</td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<p style="margin-top: 40px; margin-bottom:30px">
									<img border="0" src="ticons/9note-makro.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-ekonomiya-paikot.php">
											<img border="0" id="ekonomiya-daloy-home17"   src="ticons/9-ekonomiya-daloya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'ekonomiya-daloy-home17', /*url*/'ticons/9-ekonomiya-daloyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'ekonomiya-daloy-home17', /*url*/'ticons/9-ekonomiya-daloya.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-pambansang-kita.php">
											<img border="0" id="pambansang-kita-home18"   src="ticons/9-pambansang-kitaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pambansang-kita-home18', /*url*/'ticons/9-pambansang-kitab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pambansang-kita-home18', /*url*/'ticons/9-pambansang-kitaa.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-implasyon.php">
											<img border="0" id="implasyon-home17"   src="ticons/9-implasyona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'implasyon-home17', /*url*/'ticons/9-implasyonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'implasyon-home17', /*url*/'ticons/9-implasyona.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-patakaran-piskal.php">
											<img border="0" id="patakaran-piskal-home16"   src="ticons/9-patakaran-piskala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'patakaran-piskal-home16', /*url*/'ticons/9-patakaran-piskalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'patakaran-piskal-home16', /*url*/'ticons/9-patakaran-piskala.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-patakaran-pananalapi.php">
											<img border="0" id="patakaran-pananalapi-home17"   src="ticons/9-patakaran-pananalapia.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'patakaran-pananalapi-home17', /*url*/'ticons/9-patakaran-pananalapib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'patakaran-pananalapi-home17', /*url*/'ticons/9-patakaran-pananalapia.jpg')"></a></td>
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
									<img border="0" src="ticons/9note-sektor.jpg" width="212" height="99"></td>
								</tr>
								<tr>
									<td align="center" width="100%">
									<table border="0" width="90%" cellspacing="0" cellpadding="0">
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-pambansang-kaunlaran.php">
											<img border="0" id="pambansang-kaunlaran-home16"   src="ticons/9-pambansang-kaunlarana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'pambansang-kaunlaran-home16', /*url*/'ticons/9-pambansang-kaunlaranb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'pambansang-kaunlaran-home16', /*url*/'ticons/9-pambansang-kaunlarana.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-sektor-agrikultura.php">
											<img border="0" id="sektor-agri-home17"   src="ticons/9-sektor-agria.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sektor-agri-home17', /*url*/'ticons/9-sektor-agrib.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sektor-agri-home17', /*url*/'ticons/9-sektor-agria.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 40px; margin-top:0">
											<a href="t9-sektor-industriya.php">
											<img border="0" id="sektor-indus-home18"   src="ticons/9-sektor-indusa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sektor-indus-home18', /*url*/'ticons/9-sektor-indusb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sektor-indus-home18', /*url*/'ticons/9-sektor-indusa.jpg')"></a></td>
										</tr>
										<tr>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-sektor-paglilingkod.php">
											<img border="0" id="sektor-lingkod-home15"   src="ticons/9-sektor-lingkoda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sektor-lingkod-home15', /*url*/'ticons/9-sektor-lingkodb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sektor-lingkod-home15', /*url*/'ticons/9-sektor-lingkoda.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-sektor-impormal.php">
											<img border="0" id="sektor-impormal-home16"   src="ticons/9-sektor-impormala.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'sektor-impormal-home16', /*url*/'ticons/9-sektor-impormalb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'sektor-impormal-home16', /*url*/'ticons/9-sektor-impormala.jpg')"></a></td>
											<td width="221" align="center">
											<p style="margin-bottom: 0; margin-top:0">
											<a href="t9-kalakalang-panlabas.php">
											<img border="0" id="kalakalang-panlabas-home17"   src="ticons/9-kalakalang-panlabasa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'kalakalang-panlabas-home17', /*url*/'ticons/9-kalakalang-panlabasb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'kalakalang-panlabas-home17', /*url*/'ticons/9-kalakalang-panlabasa.jpg')"></a></td>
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