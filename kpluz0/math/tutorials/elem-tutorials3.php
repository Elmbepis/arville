<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>



<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Elementary Math Tutorials for all Grade Levels - MathPluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/math-menu.php">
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
						<td colspan="3">
						<img border="0" src="images/tutorials-elem-top.jpg"></td>
					</tr>
					<tr>
						<td background="images/tutorials-elem-left.jpg" valign="top" width="94">
						&nbsp;</td>
						<td background="images/tutorials-elem-middle.jpg" height="886" valign="top" width="613">
						<div align="center">
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-arithmetic.jpg" width="244" height="115"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-regrouping.php">
											<img border="0" id="elem-num-regrouping-home42"  src="images/elem-num-regroupinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-regrouping-home42', /*url*/'images/elem-num-regroupingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-regrouping-home42', /*url*/'images/elem-num-regroupinga.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-addition.php">
											<img border="0" id="elem-add-home23"  src="images/elem-adda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-add-home23', /*url*/'images/elem-addb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-add-home23', /*url*/'images/elem-adda.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-subtraction.php">
											<img border="0" id="elem-subtract-home36"  src="images/elem-subtracta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-subtract-home36', /*url*/'images/elem-subtractb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-subtract-home36', /*url*/'images/elem-subtracta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-multiplication.php">
											<img border="0" id="elem-multiply-home47"  src="images/elem-multiplya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-multiply-home47', /*url*/'images/elem-multiplyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-multiply-home47', /*url*/'images/elem-multiplya.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-division.php">
											<img border="0" id="elem-divide-home49"  src="images/elem-dividea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-divide-home49', /*url*/'images/elem-divideb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-divide-home49', /*url*/'images/elem-dividea.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-commutative.php">  
											<img border="0" id="elem-commutative-home22"  src="images/elem-commutativea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-commutative-home22', /*url*/'images/elem-commutativeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-commutative-home22', /*url*/'images/elem-commutativea.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-associative.php">  
											<img border="0" id="elem-associative-home22"  src="images/elem-associativea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-associative-home22', /*url*/'images/elem-associativeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-associative-home22', /*url*/'images/elem-associativea.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-distributive-mult.php">  
											<img border="0" id="elem-distmult-home23"  src="images/elem-distmulta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-distmult-home23', /*url*/'images/elem-distmultb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-distmult-home23', /*url*/'images/elem-distmulta.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-distributive-div.php">  
											<img border="0" id="elem-distdiv-home24"  src="images/elem-distdiva.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-distdiv-home24', /*url*/'images/elem-distdivb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-distdiv-home24', /*url*/'images/elem-distdiva.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-num-comp-decomp.php">  
											<img border="0" id="elem-num-comp-decomp-home34"  src="images/elem-num-comp-decompa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-comp-decomp-home34', /*url*/'images/elem-num-comp-decompb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-comp-decomp-home34', /*url*/'images/elem-num-comp-decompa.jpg')"></a></td>
									<td width="320" align="center">
											&nbsp;</td>
									<td width="320" align="center">
											&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/topics-numbers-rel.jpg" width="244" height="130"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-comparing-numbers.php">
											<img border="0" id="elem-comp-numbers-home30"  src="images/elem-comp-numbersa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-comp-numbers-home30', /*url*/'images/elem-comp-numbersb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-comp-numbers-home30', /*url*/'images/elem-comp-numbersa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-num-words.php">  
											<img border="0" id="elem-num-words-home37"  src="images/elem-num-wordsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-words-home37', /*url*/'images/elem-num-wordsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-words-home37', /*url*/'images/elem-num-wordsa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-ordinal.php">
											<img border="0" id="elem-ordinal-numbers-home31"  src="images/elem-ordinal-numbersa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-ordinal-numbers-home31', /*url*/'images/elem-ordinal-numbersb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-ordinal-numbers-home31', /*url*/'images/elem-ordinal-numbersa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-odd-even.php">
											<img border="0" id="elem-odd-even-home35"  src="images/elem-odd-evena.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-odd-even-home35', /*url*/'images/elem-odd-evenb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-odd-even-home35', /*url*/'images/elem-odd-evena.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-place-values.php">
											<img border="0" id="elem-place-values-home36"  src="images/elem-place-valuesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-place-values-home36', /*url*/'images/elem-place-valuesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-place-values-home36', /*url*/'images/elem-place-valuesa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-place-value-charts.php">
											<img border="0" id="elem-place-value-charts-home36"  src="images/elem-place-value-chartsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-place-value-charts-home36', /*url*/'images/elem-place-value-chartsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-place-value-charts-home36', /*url*/'images/elem-place-value-chartsa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-equivalent-exp.php">  
											<img border="0" id="elem-equivalent-exp-home39"  src="images/elem-equivalent-expa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-equivalent-exp-home39', /*url*/'images/elem-equivalent-expb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-equivalent-exp-home39', /*url*/'images/elem-equivalent-expa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-prime.php">  
											<img border="0" id="elem-prime-home19"  src="images/elem-primea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-prime-home19', /*url*/'images/elem-primeb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-prime-home19', /*url*/'images/elem-primea.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-multiples.php">  
											<img border="0" id="elem-multiples-home20"  src="images/elem-multiplesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-multiples-home20', /*url*/'images/elem-multiplesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-multiples-home20', /*url*/'images/elem-multiplesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
								<a href="elem-tutor-factoring.php">  
											<img border="0" id="elem-factoring-home16"  src="images/elem-factoringa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-factoring-home16', /*url*/'images/elem-factoringb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-factoring-home16', /*url*/'images/elem-factoringa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
								<a href="elem-tutor-lcm.php">  
											<img border="0" id="elem-lcm-home17"  src="images/elem-lcma.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-lcm-home17', /*url*/'images/elem-lcmb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-lcm-home17', /*url*/'images/elem-lcma.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
								<a href="elem-tutor-gcf.php">  
											<img border="0" id="elem-gcf-home18"  src="images/elem-gcfa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-gcf-home18', /*url*/'images/elem-gcfb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-gcf-home18', /*url*/'images/elem-gcfa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:20px">
								<a href="elem-tutor-ratio-prop.php">  
											<img border="0" id="elem-ratio-home19"  src="images/elem-ratioa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-ratio-home19', /*url*/'images/elem-ratiob.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-ratio-home19', /*url*/'images/elem-ratioa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
								<a href="elem-tutor-prop-cross-mult.php">  
											<img border="0" id="elem-crossprop-home20"  src="images/elem-crosspropa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-crossprop-home20', /*url*/'images/elem-crosspropb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-crossprop-home20', /*url*/'images/elem-crosspropa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 20px">
								<a href="elem-tutor-roman.php">
											<img border="0" id="elem-roman-home18"  src="images/elem-romana.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-roman-home18', /*url*/'images/elem-romanb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-roman-home18', /*url*/'images/elem-romana.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/topics-time-money.jpg" width="244" height="115"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-time.php">
											<img border="0" id="elem-time-telling-home40"  src="images/elem-time-tellinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-time-telling-home40', /*url*/'images/elem-time-tellingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-time-telling-home40', /*url*/'images/elem-time-tellinga.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-money.php">
											<img border="0" id="elem-bills-coins-home42"  src="images/elem-bills-coinsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-bills-coins-home42', /*url*/'images/elem-bills-coinsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-bills-coins-home42', /*url*/'images/elem-bills-coinsa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-money-counting.php">
											<img border="0" id="elem-money-home41"  src="images/elem-moneya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-money-home41', /*url*/'images/elem-moneyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-money-home41', /*url*/'images/elem-moneya.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-fractions.jpg" width="246" height="114"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-fractions.php">
											<img border="0" id="elem-fractions-home44"  src="images/elem-fractionsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-home44', /*url*/'images/elem-fractionsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-home44', /*url*/'images/elem-fractionsa.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-common-fractions.php">
											<img border="0" id="elem-fractions-common-home43"  src="images/elem-fractions-commona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-common-home43', /*url*/'images/elem-fractions-commonb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-common-home43', /*url*/'images/elem-fractions-commona.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-comparing-fractions.php">
											<img border="0" id="elem-fractions-comp-home45"  src="images/elem-fractions-compa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-comp-home45', /*url*/'images/elem-fractions-compb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-comp-home45', /*url*/'images/elem-fractions-compa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-frac-add.php">  
											<img border="0" id="elem-addfrac-home30"  src="images/elem-addfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-addfrac-home30', /*url*/'images/elem-addfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-addfrac-home30', /*url*/'images/elem-addfraca.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-frac-subt.php">  
											<img border="0" id="elem-subtfrac-home31"  src="images/elem-subtfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-subtfrac-home31', /*url*/'images/elem-subtfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-subtfrac-home31', /*url*/'images/elem-subtfraca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-frac-mult.php">  
											<img border="0" id="elem-multfrac-home32"  src="images/elem-multfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-multfrac-home32', /*url*/'images/elem-multfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-multfrac-home32', /*url*/'images/elem-multfraca.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<a href="elem-tutor-frac-div.php">  
											<img border="0" id="elem-divfrac-home33"  src="images/elem-divfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-divfrac-home33', /*url*/'images/elem-divfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-divfrac-home33', /*url*/'images/elem-divfraca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-frac-mixed-imp.php">  
											<img border="0" id="elem-impfrac-home34"  src="images/elem-impfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-impfrac-home34', /*url*/'images/elem-impfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-impfrac-home34', /*url*/'images/elem-impfraca.jpg')"></a></td>
									<td width="320" align="center">
									<a href="elem-tutor-frac-lowest.php">  
											<img border="0" id="elem-reducefrac-home35"  src="images/elem-reducefraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-reducefrac-home35', /*url*/'images/elem-reducefracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-reducefrac-home35', /*url*/'images/elem-reducefraca.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<a href="elem-tutor-frac-dec.php">  
											<img border="0" id="elem-fracdec-home37"  src="images/elem-fracdeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fracdec-home37', /*url*/'images/elem-fracdecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fracdec-home37', /*url*/'images/elem-fracdeca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-frac-percent.php">  
											<img border="0" id="elem-fracperc-home48"  src="images/elem-fracperca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fracperc-home48', /*url*/'images/elem-fracpercb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fracperc-home48', /*url*/'images/elem-fracperca.jpg')"></a></td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-decimals.jpg" width="246" height="114"></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-dec-add.php">  
											<img border="0" id="elem-adddec-home37"  src="images/elem-adddeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-adddec-home37', /*url*/'images/elem-adddecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-adddec-home37', /*url*/'images/elem-adddeca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-dec-subt.php">  
											<img border="0" id="elem-subtdec-home38"  src="images/elem-subtdeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-subtdec-home38', /*url*/'images/elem-subtdecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-subtdec-home38', /*url*/'images/elem-subtdeca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-dec-mult.php">  
											<img border="0" id="elem-multdec-home39"  src="images/elem-multdeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-multdec-home39', /*url*/'images/elem-multdecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-multdec-home39', /*url*/'images/elem-multdeca.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-dec-div.php">  
											<img border="0" id="elem-divdec-home40"  src="images/elem-divdeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-divdec-home40', /*url*/'images/elem-divdecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-divdec-home40', /*url*/'images/elem-divdeca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-dec-percent.php">  
											<img border="0" id="elem-decperc-home41"  src="images/elem-decperca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-decperc-home41', /*url*/'images/elem-decpercb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-decperc-home41', /*url*/'images/elem-decperca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-dec-frac.php">  
											<img border="0" id="elem-decfrac-home42"  src="images/elem-decfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-decfrac-home42', /*url*/'images/elem-decfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-decfrac-home42', /*url*/'images/elem-decfraca.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-percent.jpg" width="246" height="114"></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-percent.php">  
											<img border="0" id="elem-percent-home43"  src="images/elem-percenta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-percent-home43', /*url*/'images/elem-percentb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-percent-home43', /*url*/'images/elem-percenta.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-percent-calc.php">  
											<img border="0" id="elem-perccalc-home44"  src="images/elem-perccalca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-perccalc-home44', /*url*/'images/elem-perccalcb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-perccalc-home44', /*url*/'images/elem-perccalca.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-percent-dec.php">  
											<img border="0" id="elem-percdec-home45"  src="images/elem-percdeca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-percdec-home45', /*url*/'images/elem-percdecb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-percdec-home45', /*url*/'images/elem-percdeca.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-percent-frac.php">  
											<img border="0" id="elem-percfrac-home46"  src="images/elem-percfraca.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-percfrac-home46', /*url*/'images/elem-percfracb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-percfrac-home46', /*url*/'images/elem-percfraca.jpg')"></a></td>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-geom-measurement.jpg" width="245" height="118"></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-perimeter.php">  
											<img border="0" id="elem-perimeter-home24"  src="images/elem-perimetera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-perimeter-home24', /*url*/'images/elem-perimeterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-perimeter-home24', /*url*/'images/elem-perimetera.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-areas.php">  
											<img border="0" id="elem-areas-home25"  src="images/elem-areasa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-areas-home25', /*url*/'images/elem-areasb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-areas-home25', /*url*/'images/elem-areasa.jpg')"></a></td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-other-topics.jpg" width="245" height="118"></td>
								</tr>
								<tr>
									<td width="320" align="center">
								<a href="elem-tutor-sq-root.php">  
											<img border="0" id="elem-sqrt-home21"  src="images/elem-sqrta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-sqrt-home21', /*url*/'images/elem-sqrtb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-sqrt-home21', /*url*/'images/elem-sqrta.jpg')"></a></td>
									<td width="320" align="center">
								<a href="elem-tutor-divisibility.php">  
											<img border="0" id="elem-divtest-home22"  src="images/elem-divtesta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-divtest-home22', /*url*/'images/elem-divtestb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-divtest-home22', /*url*/'images/elem-divtesta.jpg')"></a></td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								<tr>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
									<td width="320" align="center">
									&nbsp;</td>
								</tr>
								</table>
						</div>
						</td>
						<td background="images/tutorials-elem-right.jpg" height="886" valign="top" width="93">
						&nbsp;</td>
					</tr>
					<tr>
						<td colspan="3">
						<img border="0" src="images/tutorials-elem-bottom.jpg"></td>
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
        	<a href="../modules/math-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>