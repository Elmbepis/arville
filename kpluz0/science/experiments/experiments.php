<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
if (($_SESSION['level'] ?? '') === '') {
    $_SESSION['level'] = 'Easy';
}
?>



<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Science Experiments for all Grade Levels - SciencePluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg',/*url*/'../../images/header1b.jpg',/*url*/'../../images/header2c.jpg',/*url*/'../../images/header2b.jpg',/*url*/'../../images/header3c.jpg',/*url*/'../../images/header3b.jpg',/*url*/'../../images/header4c.jpg',/*url*/'../../images/header4b.jpg',/*url*/'../../images/header5c.jpg',/*url*/'../../images/header5b.jpg',/*url*/'../../images/header6c.jpg',/*url*/'../../images/header6b.jpg',/*url*/'images/backb.jpg',/*url*/'images/menu-egg-saltwaterb.jpg',/*url*/'images/menu-inertia-eggb.jpg',/*url*/'images/menu-straw-potatob.jpg',/*url*/'images/menu-water-musicb.jpg',/*url*/'images/menu-water-defy-gravityb.jpg',/*url*/'images/menu-tribo-balloonsb.jpg',/*url*/'images/menu-water-creepb.jpg',/*url*/'images/menu-ping-pong-floatb.jpg',/*url*/'images/menu-air-rise-fallb.jpg',/*url*/'images/menu-bending-waterb.jpg',/*url*/'images/menu-orange-floatb.jpg',/*url*/'images/menu-how-colorb.jpg',/*url*/'images/menu-spinning-bucketb.jpg',/*url*/'images/menu-balls-collideb.jpg',/*url*/'images/menu-bsoda-vin-fizzb.jpg',/*url*/'images/menu-oil-waterb.jpg',/*url*/'images/menu-dissolving-sugarb.jpg',/*url*/'images/menu-ink-lemonb.jpg',/*url*/'images/menu-missing-iceb.jpg',/*url*/'images/menu-inflate-balloons-co2b.jpg',/*url*/'images/menu-race-moleculesb.jpg',/*url*/'images/menu-water-glowb.jpg',/*url*/'images/menu-film-rocketb.jpg',/*url*/'images/menu-mobilizing-colorsb.jpg',/*url*/'images/menu-dry-ice-bubbleb.jpg',/*url*/'images/menu-gooey-slimeb.jpg',/*url*/'images/menu-old-coinsb.jpg',/*url*/'images/menu-taste-wo-smellb.jpg',/*url*/'images/menu-microbes-waterb.jpg',/*url*/'images/menu-growing-bacteriab.jpg',/*url*/'images/menu-germinatingb.jpg',/*url*/'images/menu-lungs-volumeb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/science-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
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
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table61">
					<tr>
						<td>
						<img border="0" src="../images/expts-top.jpg"></td>
					</tr>
					<tr>
						<td background="../images/expts-mid.jpg" valign="top" width="800">
						<div align="center">
							<table border="0" width="580" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 40px">
									<img border="0" src="images/expts-physics.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-006.php">
											<img border="0" id="menu-egg-saltwater-home28"  src="images/menu-egg-saltwatera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-egg-saltwater-home28', /*url*/'images/menu-egg-saltwaterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-egg-saltwater-home28', /*url*/'images/menu-egg-saltwatera.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-005.php">
											<img border="0" id="menu-inertia-egg-home29"  src="images/menu-inertia-egga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-inertia-egg-home29', /*url*/'images/menu-inertia-eggb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-inertia-egg-home29', /*url*/'images/menu-inertia-egga.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-007.php">
											<img border="0" id="menu-straw-potato-home30"  src="images/menu-straw-potatoa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-straw-potato-home30', /*url*/'images/menu-straw-potatob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-straw-potato-home30', /*url*/'images/menu-straw-potatoa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-008.php">
											<img border="0" id="menu-water-music-home28"  src="images/menu-water-musica.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-water-music-home28', /*url*/'images/menu-water-musicb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-water-music-home28', /*url*/'images/menu-water-musica.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-011.php">
											<img border="0" id="menu-water-defy-gravity-home29"  src="images/menu-water-defy-gravitya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-water-defy-gravity-home29', /*url*/'images/menu-water-defy-gravityb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-water-defy-gravity-home29', /*url*/'images/menu-water-defy-gravitya.jpg')"></a></td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-014.php">
											<img border="0" id="menu-tribo-balloons-home30"  src="images/menu-tribo-balloonsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-tribo-balloons-home30', /*url*/'images/menu-tribo-balloonsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-tribo-balloons-home30', /*url*/'images/menu-tribo-balloonsa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-016.php">
											<img border="0" id="menu-water-creep-home28"  src="images/menu-water-creepa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-water-creep-home28', /*url*/'images/menu-water-creepb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-water-creep-home28', /*url*/'images/menu-water-creepa.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-015.php">
											<img border="0" id="menu-ping-pong-float-home29"  src="images/menu-ping-pong-floata.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-ping-pong-float-home29', /*url*/'images/menu-ping-pong-floatb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-ping-pong-float-home29', /*url*/'images/menu-ping-pong-floata.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-019.php">
											<img border="0" id="menu-air-rise-fall-home30"  src="images/menu-air-rise-falla.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-air-rise-fall-home30', /*url*/'images/menu-air-rise-fallb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-air-rise-fall-home30', /*url*/'images/menu-air-rise-falla.jpg')"></a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-020.php">
											<img border="0" id="menu-bending-water-home28"  src="images/menu-bending-watera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-bending-water-home28', /*url*/'images/menu-bending-waterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-bending-water-home28', /*url*/'images/menu-bending-watera.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-021.php">
											<img border="0" id="menu-orange-float-home29"  src="images/menu-orange-floata.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-orange-float-home29', /*url*/'images/menu-orange-floatb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-orange-float-home29', /*url*/'images/menu-orange-floata.jpg')"></a></td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-022.php">
											<img border="0" id="menu-how-color-home30"  src="images/menu-how-colora.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-how-color-home30', /*url*/'images/menu-how-colorb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-how-color-home30', /*url*/'images/menu-how-colora.jpg')"></a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-026.php">
											<img border="0" id="menu-spinning-bucket-home27"  src="images/menu-spinning-bucketa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-spinning-bucket-home27', /*url*/'images/menu-spinning-bucketb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-spinning-bucket-home27', /*url*/'images/menu-spinning-bucketa.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-027.php">
											<img border="0" id="menu-balls-collide-home28"  src="images/menu-balls-collidea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-balls-collide-home28', /*url*/'images/menu-balls-collideb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-balls-collide-home28', /*url*/'images/menu-balls-collidea.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 40px">
									<img border="0" src="images/expts-chemistry.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-001.php">
											<img border="0" id="menu-bsoda-vin-fizz-home27"  src="images/menu-bsoda-vin-fizza.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-bsoda-vin-fizz-home27', /*url*/'images/menu-bsoda-vin-fizzb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-bsoda-vin-fizz-home27', /*url*/'images/menu-bsoda-vin-fizza.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-003.php">
											<img border="0" id="menu-oil-water-home29"  src="images/menu-oil-watera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-oil-water-home29', /*url*/'images/menu-oil-waterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-oil-water-home29', /*url*/'images/menu-oil-watera.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="33%" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-009.php">
											<img border="0" id="menu-dissolving-sugar-home30"  src="images/menu-dissolving-sugara.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-dissolving-sugar-home30', /*url*/'images/menu-dissolving-sugarb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-dissolving-sugar-home30', /*url*/'images/menu-dissolving-sugara.jpg')"></a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-010.php">
											<img border="0" id="menu-ink-lemon-home27"  src="images/menu-ink-lemona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-ink-lemon-home27', /*url*/'images/menu-ink-lemonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-ink-lemon-home27', /*url*/'images/menu-ink-lemona.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-012.php">
											<img border="0" id="menu-missing-ice-home28"  src="images/menu-missing-icea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-missing-ice-home28', /*url*/'images/menu-missing-iceb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-missing-ice-home28', /*url*/'images/menu-missing-icea.jpg')"></a></td>
									<td width="33%" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-013.php">
											<img border="0" id="menu-inflate-balloons-co2-home29"  src="images/menu-inflate-balloons-co2a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-inflate-balloons-co2-home29', /*url*/'images/menu-inflate-balloons-co2b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-inflate-balloons-co2-home29', /*url*/'images/menu-inflate-balloons-co2a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-017.php">
											<img border="0" id="menu-race-molecules-home27"  src="images/menu-race-moleculesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-race-molecules-home27', /*url*/'images/menu-race-moleculesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-race-molecules-home27', /*url*/'images/menu-race-moleculesa.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-023.php">
											<img border="0" id="menu-water-glow-home28"  src="images/menu-water-glowa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-water-glow-home28', /*url*/'images/menu-water-glowb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-water-glow-home28', /*url*/'images/menu-water-glowa.jpg')"></a></td>
									<td width="33%" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-028.php">
											<img border="0" id="menu-film-rocket-home29"  src="images/menu-film-rocketa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-film-rocket-home29', /*url*/'images/menu-film-rocketb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-film-rocket-home29', /*url*/'images/menu-film-rocketa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-029.php">
											<img border="0" id="menu-mobilizing-colors-home27"  src="images/menu-mobilizing-colorsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-mobilizing-colors-home27', /*url*/'images/menu-mobilizing-colorsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-mobilizing-colors-home27', /*url*/'images/menu-mobilizing-colorsa.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-030.php">
											<img border="0" id="menu-dry-ice-bubble-home28"  src="images/menu-dry-ice-bubblea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-dry-ice-bubble-home28', /*url*/'images/menu-dry-ice-bubbleb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-dry-ice-bubble-home28', /*url*/'images/menu-dry-ice-bubblea.jpg')"></a></td>
									<td width="33%" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-031.php">
											<img border="0" id="menu-gooey-slime-home29"  src="images/menu-gooey-slimea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-gooey-slime-home29', /*url*/'images/menu-gooey-slimeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-gooey-slime-home29', /*url*/'images/menu-gooey-slimea.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-032.php">
											<img border="0" id="menu-old-coins-home26"  src="images/menu-old-coinsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-old-coins-home26', /*url*/'images/menu-old-coinsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-old-coins-home26', /*url*/'images/menu-old-coinsa.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="33%" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 40px">
									<img border="0" src="images/expts-biology.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-002.php">
											<img border="0" id="menu-taste-wo-smell-home29"  src="images/menu-taste-wo-smella.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-taste-wo-smell-home29', /*url*/'images/menu-taste-wo-smellb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-taste-wo-smell-home29', /*url*/'images/menu-taste-wo-smella.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="expt-004.php">
											<img border="0" id="menu-microbes-water-home30"  src="images/menu-microbes-watera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-microbes-water-home30', /*url*/'images/menu-microbes-waterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-microbes-water-home30', /*url*/'images/menu-microbes-watera.jpg')"></a></td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-018.php">
											<img border="0" id="menu-growing-bacteria-home31"  src="images/menu-growing-bacteriaa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-growing-bacteria-home31', /*url*/'images/menu-growing-bacteriab.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-growing-bacteria-home31', /*url*/'images/menu-growing-bacteriaa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="expt-025.php">
											<img border="0" id="menu-germinating-home28"  src="images/menu-germinatinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-germinating-home28', /*url*/'images/menu-germinatingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-germinating-home28', /*url*/'images/menu-germinatinga.jpg')"></a></td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="expt-024.php">
											<img border="0" id="menu-lungs-volume-home29"  src="images/menu-lungs-volumea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'menu-lungs-volume-home29', /*url*/'images/menu-lungs-volumeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'menu-lungs-volume-home29', /*url*/'images/menu-lungs-volumea.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="193" align="center">
									<p style="margin-top:0; margin-bottom:0">
											&nbsp;<p style="margin-top:0; margin-bottom:0">
											&nbsp;<p style="margin-top:0; margin-bottom:0">
											&nbsp;</td>
									<td width="193" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="194" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								</table>
						</div>
						</td>
					</tr>
					<tr>
						<td>
						<img border="0" src="../images/expts-bottom.jpg"></td>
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
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>