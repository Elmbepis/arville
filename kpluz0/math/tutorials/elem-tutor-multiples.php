<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: What are multiples? - MathPluz.com</title>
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
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										MULTIPLES of Numbers</font></span>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#CC0000">
											multiple</font><font face="Arial" style="font-size: 13pt" color="#333333">
											of a number is a product of that 
											number multiplied by an integer.&nbsp; 
											For example, 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											12</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a multiple of 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;because 
											if 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is multiplied by 3 (an integer), 
											you will get 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											12</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The first five multiples of 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are: 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											8</font><font face="Arial" style="font-size: 13pt" color="#333333">
											(because 8=</font><font face="Arial" style="font-size: 13pt" color="#800080">4</font><font face="Arial" style="font-size: 13pt" color="#333333">x2), 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											12</font><font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">4</font><font face="Arial" style="font-size: 13pt" color="#333333">x3),</font><font face="Arial" style="font-size: 13pt" color="#0033CC"> 
											16</font><font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">4</font><font face="Arial" style="font-size: 13pt" color="#333333">x4), 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											20</font><font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">4</font><font face="Arial" style="font-size: 13pt" color="#333333">x5),&nbsp; 
											and 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											24</font><font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">4</font><font face="Arial" style="font-size: 13pt" color="#333333">x6).&nbsp; 
											The list of multiples of a number 
											never ends.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Remember skip counting?&nbsp; 
											Whenever you do skip counting, you 
											are actually counting in multiples.&nbsp; 
											Thus, if you are skip counting in 
											fives - </font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 16pt">
											<font color="#0033CC">5</font>&nbsp;
											<font color="#CC0000">10</font>&nbsp;
											<font color="#0033CC">15</font>&nbsp;
											<font color="#CC0000">20</font>&nbsp;
											<font color="#0033CC">25</font>&nbsp;
											<font color="#CC0000">30</font>&nbsp;
											<font color="#0033CC">35</font>&nbsp;
											<font color="#CC0000">40</font>&nbsp;
											<font color="#0033CC">45</font>&nbsp;
											</font>
											<font face="Arial" color="#CC0000" style="font-size: 16pt">
											50</font><font face="Arial" style="font-size: 18pt" color="#333333">...
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											- you are counting in multiples of 
											5.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's make a list of the first 
											twelve 
											multiples of some numbers:</font></p>
											<p style="margin:0 80px; " align="justify">
											&nbsp;</p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">2:</font></b>
										<font color="#0033CC">&nbsp;4</font>&nbsp;
										<font color="#CC0000">6</font>&nbsp;
										<font color="#0033CC">8</font>&nbsp;
										<font color="#CC0000">10</font>&nbsp;
										<font color="#0033CC">12</font>&nbsp;
										<font color="#CC0000">14</font>&nbsp;
										<font color="#0033CC">16</font>&nbsp;
										<font color="#CC0000">18</font>&nbsp;
										<font color="#0033CC">20</font>&nbsp;
										<font color="#CC0000">22</font>&nbsp;
										<font color="#0033CC">2</font></font><font face="Arial" style="font-size: 16pt" color="#0033CC">4</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">3:</font></b>
										<font color="#0033CC">&nbsp;6</font>&nbsp;
										<font color="#CC0000">9</font>&nbsp;
										<font color="#0033CC">12</font>&nbsp;
										<font color="#CC0000">15</font>&nbsp;
										<font color="#0033CC">18</font>&nbsp;
										<font color="#CC0000">21</font>&nbsp;
										<font color="#0033CC">24</font>&nbsp;
										<font color="#CC0000">27</font>&nbsp;
										<font color="#0033CC">30</font>&nbsp;
										</font>
										<font face="Arial" color="#CC0000" style="font-size: 16pt">
										33</font><font face="Arial" style="font-size: 16pt">&nbsp;
										</font>
										<font face="Arial" style="font-size: 16pt" color="#0033CC">
										36</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">4:</font></b>
										<font color="#0033CC">&nbsp;8</font>&nbsp;
										<font color="#CC0000">12</font>&nbsp;
										<font color="#0033CC">16</font>&nbsp;
										<font color="#CC0000">20</font>&nbsp;
										<font color="#0033CC">24</font>&nbsp;
										<font color="#CC0000">28</font>&nbsp;
										<font color="#0033CC">32</font>&nbsp;
										<font color="#CC0000">36</font>&nbsp;
										<font color="#0033CC">40</font>&nbsp;
										<font color="#CC0000">44</font>&nbsp;
										</font>
										<font face="Arial" style="font-size: 16pt" color="#0033CC">
										48</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">6:</font></b>
										<font color="#0033CC">&nbsp;12</font>&nbsp;
										<font color="#CC0000">18</font>&nbsp;
										<font color="#0033CC">24</font>&nbsp;
										<font color="#CC0000">30</font>&nbsp;
										<font color="#0033CC">36</font>&nbsp;
										<font color="#CC0000">42</font>&nbsp;
										<font color="#0033CC">48</font>&nbsp;
										<font color="#CC0000">54</font>&nbsp;
										<font color="#0033CC">60</font>&nbsp;
										</font>
										<font face="Arial" color="#CC0000" style="font-size: 16pt">
										66</font><font face="Arial" style="font-size: 16pt">&nbsp;
										</font>
										<font face="Arial" style="font-size: 16pt" color="#0033CC">
										72</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">7:</font></b>
										<font color="#0033CC">&nbsp;14</font>&nbsp;
										<font color="#CC0000">21</font>&nbsp;
										<font color="#0033CC">28</font>&nbsp;
										<font color="#CC0000">35</font>&nbsp;
										<font color="#0033CC">42</font>&nbsp;
										<font color="#CC0000">49</font>&nbsp;
										<font color="#0033CC">56</font>&nbsp;
										<font color="#CC0000">63</font>&nbsp;
										<font color="#0033CC">70</font>&nbsp;
										<font color="#CC0000">77</font>&nbsp;
										</font>
										<font face="Arial" style="font-size: 16pt" color="#0033CC">
										84</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">8:</font></b>
										<font color="#0033CC">&nbsp;16</font>&nbsp;
										<font color="#CC0000">24</font>&nbsp;
										<font color="#0033CC">32</font>&nbsp;
										<font color="#CC0000">40</font>&nbsp;
										<font color="#0033CC">48</font>&nbsp;
										<font color="#CC0000">56</font>&nbsp;
										<font color="#0033CC">64</font>&nbsp;
										<font color="#CC0000">72</font>&nbsp;
										<font color="#0033CC">80</font>&nbsp;
										</font>
										<font face="Arial" color="#CC0000" style="font-size: 16pt">
										88</font><font face="Arial" style="font-size: 16pt">&nbsp;
										<font color="#0033CC">96</font></font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">9:</font></b>
										<font color="#0033CC">&nbsp;18</font>&nbsp;
										<font color="#CC0000">27</font>&nbsp;
										<font color="#0033CC">36</font>&nbsp;
										<font color="#CC0000">45</font>&nbsp;
										<font color="#0033CC">54</font>&nbsp;
										<font color="#CC0000">63</font>&nbsp;
										<font color="#0033CC">72</font>&nbsp;
										<font color="#CC0000">81</font>&nbsp;
										<font color="#0033CC">90</font>&nbsp;
										</font>
										<font face="Arial" color="#CC0000" style="font-size: 16pt">
										99</font><font face="Arial" style="font-size: 16pt">&nbsp;
										</font>
										<font face="Arial" style="font-size: 16pt" color="#0033CC">
										108</font><font face="Arial" style="font-size: 16pt" color="#800080">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 16pt">
										<b><font color="#800080">10:</font></b>
										<font color="#0033CC">&nbsp;20</font>&nbsp;
										<font color="#CC0000">30</font>&nbsp;
										<font color="#0033CC">40</font>&nbsp;
										<font color="#CC0000">50</font>&nbsp;
										<font color="#0033CC">60</font>&nbsp;
										<font color="#CC0000">70</font>&nbsp;
										<font color="#0033CC">80</font>&nbsp;
										<font color="#CC0000">90</font>&nbsp;
										<font color="#0033CC">100</font>&nbsp;
										<font color="#CC0000">110</font>&nbsp;
										<font color="#0033CC">120</font></font><font face="Arial" style="font-size: 16pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
											Being familiar with the multiples of 
										numbers will help you in
										<?php $tutorials = "../tutorials/elem-tutor-factoring.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										factoring</a> numbers, so keep on 
										practicing your skip counting :).&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></font></font></p>
								</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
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