<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>



<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Math Tutorials for Prep and Grade 1 - MathPluz.com</title>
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
									<img border="0" src="images/topics-cognitive.jpg" width="244" height="115"></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:0">
								<a href="elem-tutor-colors.php">
											<img border="0" id="elem-colors-home18"  src="images/elem-colorsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-colors-home18', /*url*/'images/elem-colorsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-colors-home18', /*url*/'images/elem-colorsa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
								<a href="elem-tutor-shapes.php">  
											<img border="0" id="elem-shapes-home19"  src="images/elem-shapesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-shapes-home19', /*url*/'images/elem-shapesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-shapes-home19', /*url*/'images/elem-shapesa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
								<a href="elem-tutor-colors-pst.php">  
											<img border="0" id="elem-colors-pst-home20"  src="images/elem-colors-psta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-colors-pst-home20', /*url*/'images/elem-colors-pstb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-colors-pst-home20', /*url*/'images/elem-colors-psta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
									<p style="margin-top:0; margin-bottom:0">
								<a href="elem-tutor-colors-mixing.php">  
											<img border="0" id="elem-colors-mixing-home16"  src="images/elem-colors-mixinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-colors-mixing-home16', /*url*/'images/elem-colors-mixingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-colors-mixing-home16', /*url*/'images/elem-colors-mixinga.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
								<a href="elem-tutor-comparing-qualities.php">  
											<img border="0" id="elem-comp-qualities-home17"  src="images/elem-comp-qualitiesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-comp-qualities-home17', /*url*/'images/elem-comp-qualitiesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-comp-qualities-home17', /*url*/'images/elem-comp-qualitiesa.jpg')"></a></td>
									<td width="320" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
								<a href="elem-tutor-comparing-quantities.php">  
											<img border="0" id="elem-comp-quantities-home18"  src="images/elem-comp-quantitiesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-comp-quantities-home18', /*url*/'images/elem-comp-quantitiesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-comp-quantities-home18', /*url*/'images/elem-comp-quantitiesa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/topics-count-arith.jpg" width="244" height="115"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-counting.php">
											<img border="0" id="elem-count-home22"  src="images/elem-counta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-count-home22', /*url*/'images/elem-countb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-count-home22', /*url*/'images/elem-counta.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-skip-counting.php">  
											<img border="0" id="elem-skip-counting-home38"  src="images/elem-skip-countinga.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-skip-counting-home38', /*url*/'images/elem-skip-countingb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-skip-counting-home38', /*url*/'images/elem-skip-countinga.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-addition1.php">
											<img border="0" id="elem-add-home23"  src="images/elem-add1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-add-home23', /*url*/'images/elem-add1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-add-home23', /*url*/'images/elem-add1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-subtraction1.php">
											<img border="0" id="elem-subtract-home36"  src="images/elem-subtract1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-subtract-home36', /*url*/'images/elem-subtract1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-subtract-home36', /*url*/'images/elem-subtract1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-regrouping1.php">
											<img border="0" id="elem-num-regrouping-home42"  src="images/elem-num-regrouping1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-regrouping-home42', /*url*/'images/elem-num-regrouping1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-regrouping-home42', /*url*/'images/elem-num-regrouping1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-regroup-add.php">
											<img border="0" id="elem-regroup-add-home43"  src="images/elem-regroup-add1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-regroup-add-home43', /*url*/'images/elem-regroup-add1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-regroup-add-home43', /*url*/'images/elem-regroup-add1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-regroup-subt.php">
											<img border="0" id="elem-regroup-subt-home44"  src="images/elem-regroup-subt1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-regroup-subt-home44', /*url*/'images/elem-regroup-subt1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-regroup-subt-home44', /*url*/'images/elem-regroup-subt1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-multiplication1.php">
											<img border="0" id="elem-multiply-home47"  src="images/elem-multiply1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-multiply-home47', /*url*/'images/elem-multiply1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-multiply-home47', /*url*/'images/elem-multiply1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-division1.php">
											<img border="0" id="elem-divide-home48"  src="images/elem-divide1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-divide-home48', /*url*/'images/elem-divide1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-divide-home48', /*url*/'images/elem-divide1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/topics-numbers-rel.jpg" width="244" height="130"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-comparing-numbers1.php">
											<img border="0" id="elem-comp-numbers-home31"  src="images/elem-comp-numbers1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-comp-numbers-home31', /*url*/'images/elem-comp-numbers1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-comp-numbers-home31', /*url*/'images/elem-comp-numbers1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-num-words1.php">  
											<img border="0" id="elem-num-words-home38"  src="images/elem-num-words1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-words-home38', /*url*/'images/elem-num-words1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-words-home38', /*url*/'images/elem-num-words1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-ordinal1.php">
											<img border="0" id="elem-ordinal-numbers-home32"  src="images/elem-ordinal-numbers1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-ordinal-numbers-home32', /*url*/'images/elem-ordinal-numbers1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-ordinal-numbers-home32', /*url*/'images/elem-ordinal-numbers1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-odd-even1.php">
											<img border="0" id="elem-odd-even-home36"  src="images/elem-odd-even1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-odd-even-home36', /*url*/'images/elem-odd-even1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-odd-even-home36', /*url*/'images/elem-odd-even1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-place-values1.php">
											<img border="0" id="elem-place-values-home37"  src="images/elem-place-values1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-place-values-home37', /*url*/'images/elem-place-values1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-place-values-home37', /*url*/'images/elem-place-values1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-place-value-charts1.php">
											<img border="0" id="elem-place-value-charts-home37"  src="images/elem-place-value-charts1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-place-value-charts-home37', /*url*/'images/elem-place-value-charts1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-place-value-charts-home37', /*url*/'images/elem-place-value-charts1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-num-comp-decomp1.php">  
											<img border="0" id="elem-num-comp-decomp-home35"  src="images/elem-num-comp-decomp1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-num-comp-decomp-home35', /*url*/'images/elem-num-comp-decomp1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-num-comp-decomp-home35', /*url*/'images/elem-num-comp-decomp1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-equivalent-exp1.php">  
											<img border="0" id="elem-equivalent-exp-home40"  src="images/elem-equivalent-exp1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-equivalent-exp-home40', /*url*/'images/elem-equivalent-exp1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-equivalent-exp-home40', /*url*/'images/elem-equivalent-exp1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-roman1.php">
											<img border="0" id="elem-roman1-home33"  src="images/elem-roman1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-roman1-home33', /*url*/'images/elem-roman1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-roman1-home33', /*url*/'images/elem-roman1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/topics-time-money.jpg" width="244" height="115"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-time.php">
											<img border="0" id="elem-time-telling1-home40"  src="images/elem-time-telling1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-time-telling1-home40', /*url*/'images/elem-time-telling1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-time-telling1-home40', /*url*/'images/elem-time-telling1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-money1.php">
											<img border="0" id="elem-bills-coins1-home42"  src="images/elem-bills-coins1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-bills-coins1-home42', /*url*/'images/elem-bills-coins1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-bills-coins1-home42', /*url*/'images/elem-bills-coins1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-money-counting1.php">
											<img border="0" id="elem-money1-home41"  src="images/elem-money1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-money1-home41', /*url*/'images/elem-money1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-money1-home41', /*url*/'images/elem-money1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="960" align="center" colspan="3">
									<p style="margin-top: 40px; margin-bottom: 25px">
									<img border="0" src="images/elem-fractions.jpg" width="246" height="114"></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-fractions1.php">
											<img border="0" id="elem-fractions-home45"  src="images/elem-fractions1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-home45', /*url*/'images/elem-fractions1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-home45', /*url*/'images/elem-fractions1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-common-fractions1.php">
											<img border="0" id="elem-fractions-common-home44"  src="images/elem-fractions-common1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-common-home44', /*url*/'images/elem-fractions-common1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-common-home44', /*url*/'images/elem-fractions-common1a.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-comparing-fractions1.php">
											<img border="0" id="elem-fractions-comp-home46"  src="images/elem-fractions-comp1a.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-comp-home46', /*url*/'images/elem-fractions-comp1b.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-comp-home46', /*url*/'images/elem-fractions-comp1a.jpg')"></a></td>
								</tr>
								<tr>
									<td width="320" align="center">
											<a href="elem-tutor-frac-add1.php">
											<img border="0" id="elem-fractions-like-add-home47"  src="images/elem-fractions-like-adda.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-like-add-home47', /*url*/'images/elem-fractions-like-addb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-like-add-home47', /*url*/'images/elem-fractions-like-adda.jpg')"></a></td>
									<td width="320" align="center">
											<a href="elem-tutor-frac-subt1.php">
											<img border="0" id="elem-fractions-like-subt-home48"  src="images/elem-fractions-like-subta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'elem-fractions-like-subt-home48', /*url*/'images/elem-fractions-like-subtb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'elem-fractions-like-subt-home48', /*url*/'images/elem-fractions-like-subta.jpg')"></a></td>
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