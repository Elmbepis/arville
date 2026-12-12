<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Skip Counting - MathPluz.com</title>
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
										SKIP COUNTING</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Skip counting</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											is counting forwards or backwards by 
											a number other than 1.&nbsp; 
											Practice skip counting using the 
											skip counting tables below. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="450" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="5" align="center">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 2's</font></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														2</font></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														4</font></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														6</font></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														8</font></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														10</font></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														12</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														14</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														16</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														18</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														20</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														22</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														24</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														26</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														28</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														30</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														32</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														34</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														36</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														38</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														40</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														42</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														44</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														46</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														48</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														50</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														52</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														54</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														56</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														58</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														60</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														62</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														64</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														66</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														68</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														70</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														72</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														74</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														76</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														78</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														80</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														82</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														84</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														86</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														88</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														90</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														92</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														94</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														96</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														98</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#800080">
														100</font></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="450" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="5" align="center">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 3's</font></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														3</font></span></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														6</font></span></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														9</font></span></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														12</font></span></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 32pt; font-weight: 700" color="#0C0CAF">
														1</font><span style="font-weight: 700"><font face="Arial" style="font-size: 32pt" color="#0C0CAF">5</font></span></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														18</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														21</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														24</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														27</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														30</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														33</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														36</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														39</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														42</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														45</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														48</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														51</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														54</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														57</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														60</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														63</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														66</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														69</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														72</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														75</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														78</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														81</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														84</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														87</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														90</font></b></td>
													</tr>
													<tr>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														93</font></b></td>
														<td width="89" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														96</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														99</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														102</font></b></td>
														<td width="90" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 32pt" color="#0C0CAF">
														105</font></b></td>
													</tr>
													</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="450" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="4">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 5's</font></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														5</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														10</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														15</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														20</font></span></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														25</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														30</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														35</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														40</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														45</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														50</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														55</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														60</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														65</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														70</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														75</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														80</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														85</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														90</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#0C0CAF">
														95</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 34pt" color="#800080">
														100</font></b></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="400" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="2">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 10's</font></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														10</font></span></td>
														<td width="199" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														20</font></span></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														30</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														40</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														50</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														60</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														70</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														80</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														90</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#800080">
														100</font></b></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="450" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="4">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 50's</font></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														50</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														100</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														150</font></span></td>
														<td width="112" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														200</font></span></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														250</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														300</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														350</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														400</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														450</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														500</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														550</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														600</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														650</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														700</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														750</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														800</font></b></td>
													</tr>
													<tr>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														850</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														900</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#0C0CAF">
														950</font></b></td>
														<td width="112" align="center">
														<b>
														<font face="Arial" style="font-size: 31pt" color="#800080">
														1000</font></b></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="400" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="2">
														<p align="center" style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#990000">
														Skip
														Counting by 100's</font></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														100</font></span></td>
														<td width="199" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														200</font></span></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														300</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														400</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														500</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														600</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														700</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														800</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														900</font></b></td>
														<td width="199" align="center">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#800080">
														1000</font></b></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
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
											</font></p>
										</div>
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