<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Perfect Square Trinomial - MathPluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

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
		<table border="0" width="900"cellspacing="0" cellpadding="0" id="table7">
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
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
								<p align="center" style="margin-top: 40px; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								The Perfect Square</font></span></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Trinomial</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt; font-weight:700" color="#800080">
											Perfect Square Trinomial</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a special trinomial for one 
											reason - it is the square of a 
											binomial.&nbsp; In other words, the 
											square root of a perfect square 
											trinomial is a binomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											It is important for any algebra 
											student to quickly recognize perfect 
											square trinomials and know how to 
											factor them. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, (x+y)<sup>2 </sup>= x<sup>2</sup> + 
											2xy + y<sup>2</sup>, &nbsp;so the 
											trinomial </font>
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#800080">
											x<sup>2</sup> + 2xy + y<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a perfect square trinomial.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											With practice, perfect square 
											trinomials can be easy to recognize and&nbsp; 
											factor in these general forms:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 24pt" color="#990000">
											x<sup>2 </sup>+ 2xy + y<sup>2 </sup>= (x+y)(x+y)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 24pt" color="#990000">
											x<sup>2 </sup>- 2xy + y<sup>2 </sup>= (x-y)(x-y)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To factor a perfect square trinomial, follow these steps: </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 1:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Get the square root of the first 
											term.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<b>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 2:</font></b><font face="Arial" style="font-size: 13pt" color="#333333"><b>
											</b>Get the square root of the 
											last term.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 3:</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Check if the trinomial is a perfect 
											square by confirming that its middle 
											term is equal to twice the product 
											of the first and last terms' square 
											roots.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 4:</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Derive the two identical factors by 
											adding the square roots obtained in 
											steps 1 and 2 if the sign of the 
											middle term of the trinomial is '+'.&nbsp; 
											If the sign is '-', subtract the 
											square root of the second term from 
											that of the first term.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:170px; margin-right:160px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are examples 
											of perfect square trinomials and 
											their factors:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>2
											</sup>+ 4x + 4</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">x 
											+ 2</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x 
											+ 2</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											y<sup>2
											</sup>- 6y + 9</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">y 
											- 3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">y 
											- 3</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											z<sup>2
											</sup>+ 8z + 16</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">z 
											+ 4</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">z 
											+ 4</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											w<sup>2
											</sup>- 10w + 25</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">w 
											- 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">w 
											- 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											v<sup>2
											</sup>+ 12v + 36</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">v 
											+ 6</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">v 
											+ 6</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4x<sup>2
											</sup>+ 36x + 81</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">2x + 
											9</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">2x 
											+ 9</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											7.&nbsp; </font><font face="Arial" style="font-size: 13pt" color="#800080">
											25j<sup>2
											</sup>- 30jk + 9k<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">5j 
											- 
											3k</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">5j 
											- 3k</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											8.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											144m<sup>8</sup>n<sup>10 </sup>+ 192 
											m<sup>4</sup>n<sup>5</sup>e<sup>3</sup> 
											+ 64e<sup>6</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">12m<sup>4</sup>n<sup>5
											</sup>+ 8e<sup>3 </sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">12m<sup>4</sup>n<sup>5</sup> 
											+ 8e<sup>3 </sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See also:
											<a href="alg-tutor-sq-bi.php">
											Squaring Binomials</a>.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To see unlimited examples of how to 
											factor perfect square trinomials, 
											use this exclusive </font><b>
											<font style="font-size: 13pt" color="#0000ff" face="Arial">
											M</font><font style="font-size: 13pt" color="#ff0000" face="Arial">a</font><font style="font-size: 13pt" color="#008000" face="Arial">t</font><font style="font-size: 13pt" color="#800080" face="Arial">h</font><font style="font-size: 13pt" color="#ff0000" face="Arial">P</font><font style="font-size: 13pt" color="#008000" face="Arial">l</font><font style="font-size: 13pt" color="#0000ff" face="Arial">u</font><font style="font-size: 13pt" color="#800080" face="Arial">z™</font></b><font face="Arial" style="font-size: 13pt" color="#333333"> 
											solver:&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											<a href="../solvers/solver-perf-sq-tri-factorer.php">
											Perfect Square Trinomial Factorer</a>.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-algebra.php">Back to 
											Algebra Tutorials</a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></font></p></font></p></a></font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900"></td>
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
        	<a href="../modules/math-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>