<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
 	require '../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	if ($pass==$validpass0){$grd=0;}			
	if ($pass==$validpass1){$grd=1;}			
	if ($pass==$validpass2){$grd=2;}			
	if ($pass==$validpass3){$grd=3;}			
	if ($pass==$validpass4){$grd=4;}			
	if ($pass==$validpass5){$grd=5;}			
	if ($pass==$validpass6){$grd=6;}			
	if ($pass==$validpass7){$grd=7;}			
	if ($pass==$validpass8){$grd=8;}			
	if ($pass==$validpass9){$grd=9;}			
	if ($pass==$validpass10){$grd=10;}			
	
	if (
		$pass != $validpass0 and $pass != $validpass1 and $pass != $validpass2 and $pass != $validpass3 and $pass != $validpass4 and $pass != $validpass5 
		and $pass != $validpass6 and $pass != $validpass7 and $pass != $validpass8 and $pass != $validpass9 and $pass != $validpass10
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
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Mga Klasikal na Kabihasnan sa Amerika at Pasipiko - Araling Panlipunan sa 
KPluz.com</title>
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
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Mga Klasikal na
										Kabihasnan</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										sa Amerika at Pasipiko</font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Kabihasnan ng mga</font></b></font></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<font face="Arial"><b>
														<font color="#800080" style="font-size: 18pt">
														Sinaunang </font></b></font>
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Tao sa Amerika</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong naglakbay si Columbus noong ika-15 siglo, gusto niyang patunayan na 
																							ang mundo ay bilog. Sa paniniwalang ito niya inasahang makararating siya sa mga 
																							pulong malapit sa India na ang daan ay sa kanluran mula Espanya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakarating nga siya sa isang grupo ng mga pulo na inakala niyang nasa bandang 
																							India kaya ang mga taong dinatnan niya roon ay tinawag niyang mga 'Indian'.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Hindi akalain ni 
																							Columbus na siya ay nakatuklas ng 'Bagong Daigdig' dahil ang mga pulo na dinaungan 
																							niya ay ang pulo Carribean sa Amerika. 
																							</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sinaunang Amerika</font><font face="Verdana" style="font-size: 13pt" color="#333333"> </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga unang Amerikanong Indian ay pinaniniwalaang nagsimulang manirahan 
																							sa Amerika mga 30 libong taon na ang nakalipas. Ang mga unang tao ay nagmula pa 
																							sa Asya na tumawid sa Kipot Bering patungong Hilagang Amerika. 
																							May mga ebidensiyang nagpapatunay na may sariling kultura ang mga Indian 
																							bago pa man dumating ang mga taga-Europa. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Gumamit na ang sinaunang tao sa Amerika ng apoy. May mga kasangkapan din silang bato, balat na damit, at nag-aalaga rin sila ng aso. Noong 7,000 B.C. 
																							ay marunong nang magtanim ang mga Indian. Mais ang pinakamahalagang pananim at ito ay 
																							nagawa nilang palaguin sa Sentral Amerika noong 3,000 B.C. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natuto na rin silang 
																							magtatag ng pamayanan, humabi ng damit at gumawa ng palayok. 
																							Ang mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Eskimo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Inuit</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang grupo na naninirahan sa mga nagyeyelong lupain 
																							sa pinakadulong hilaga ng kontinente. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nakalinang ng pamumuhay na angkop sa klima 
																							ng Artiko ang mga Eskimo. Sila ay nabuhay sa pangingisda at pangangalap. 
																							Nanghuhuli sila ng balyena, seal, maliliit na isda, walrus, at iba pa. Ang buto ng 
																							malalaking isda at hayop ang ginawa nilang karayom at panghiwa. Balat ng hayop ang 
																							ginawa nilang damit at tolda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bumuo sila ng maliliit na grupo ng pamilya at hindi sila 
																							nangangailangan ng sentralisadong pamahalaan. Ang ginamit nilang panlakbay ay 
																							'sleds' at kayak (isang uri ng bangka). Mula sa isda ay nakakuha sila ng langis na 
																							ginamit sa kanilang ilawan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa magubat na pook ng hilagang silangan nanirahan ang lumang tribo ng mga 
																							Indian. Ito ay ang mga Seneca, Cayuga, Onondaga, Oneida, at Mohawk. Nagtatag sila 
																							ng isang kompederasyon na tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Liga ng mga Iroquis'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Ang Limang Nasyon'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong mga taong 1700, kontrolado ng mga Liga ang mga lupain mula lawa ng 
																							Michigan hanggang Atlantic at mula ilog St. Lawrence hanggang ilog Tennessee. 
																							Sa magubat na pook mula timog Alaska hanggang sa kasalukuyang estado ng 
																							Washington nanirahan ang mga Indian ng Hilagang baybaying Pasipiko. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ay 
																							nabubuhay sa pangingisda at pangangalap ng mga prutas sa kagubatan. Sila ay 
																							bumuo ng maliliit na pamayanan. Ang bahay nila ay yari sa tabla o kahoy, at sa harap 
																							ng bawat bahay ay may mga nakatayong haligi na tintawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'totem pole'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Itong haligi 
																							ay inukitan ng pigura ng isang hayop na ang espiritu ay itinuturing na mahalaga sa 
																							pamilya. Ito ang nagsisilbing pagkakakilanlan ng pamilya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang grupo ng mga Indian sa hilagang Pasipiko ay nahahati sa tatlong antas: 
																							maharlika, karaniwang tao, at mga alipin. Ang maharlika ay may katangi-tanging 
																							ipinagdiriwang at ito ay tinatawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'potluck'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kung saan ang may handa ay namimigay 
																							ng mga mahahalagang bagay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bago sumapit ang 1600, marami sa mga Indian na nanirahan sa kapatagan ng 
																							gitnang bahagi ng Hilagang Amerika. Sila ay nabuhay sa pangangaso at pagsasaka. 
																							Ang kanilang mga bahay ay hugis itlog na kung tawagin ay </font><font face="Verdana" style="font-size: 13pt" color="#990000">'wigwam'</font><font face="Verdana" style="font-size: 13pt" color="#333333">.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang grupo ng mga </font><font face="Verdana" style="font-size: 13pt" color="#990000">Indiang Pueblo</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang isa sa pinakamatanda at kumplikadong kultura 
																							sa Amerika. Ang mga ito ay nanirahan sa timog kanluran na ngayon ay Estados Unidos. 
																							Sila ay nagtatag ng organisadong pamahalaan na ang mga tao mismo ang namimili ng 
																							pinuno. 
																							Ito ang grupo na gumamit na ng adobe sa pagtatayo ng bahay na may maraming 
																							palapag na kilala ngayon sa tawag na 'apartment'. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mahusay na magsasaka ang mga Indiang Pueblo. Gumamit na sila ng sistemang 
																							patubig. Mais din ang pangunahin nilang pananim. Kabilang sa mga Indiang Pueblo ang mga 
																							Hopi at Zuni. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itong Hopi at Zuni ay maituturing na matahimik na tribo. Nakipaglaban lang sila 
																							kung nakataya na ang kanilang buhay at kabahayan. Kapag sila ay umuuwi mula sa 
																							digmaan, sila ay nagsasagawa ng ritwal upang mahugasan ang kanilang kasalanan. 
																							Itinuturo ng kanilang relihiyon ang pakikiisa sa kalikasan, pagpapahalaga sa kalikasan 
																							at tradisyon.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Kabihasnang Nabuo sa</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mesoamerika at Timog 
														Amerika</font></b><font face="Arial" style="font-size: 14pt">&nbsp;
														</font></p>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa Mesoamerika at Timog Amerika sumilang ang tatlong dakilang sibilisasyon: ang Maya, Inca, at Aztec. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Natagpuan ang mga labi ng kabihasnang Maya at Yukatan sa Mexico. Ang sibilisasyon ng Aztec naman ay natagpuan sa Gitna at Timog Mexico. Sa bundok Andes naman natagpuan ang sibilisasyon ng Inca.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sibilisasyon ng Maya</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">kabihasnang Maya</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o 'Mayan civilization' ay nahukay sa kagubatan ng Guatemala, Honduras at 
																							Katimugang Mexico. 
																							Ang kulturang Maya ay may mataas na antas. Sila ay maraming naiambag sa atin mula pa noong 500 B.C.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333"> Nakabuo sila ng sistema ng pagsulat, sistema ng numero 
																							at kalendaryo. Nakapagtatag na rin sila ng maraming siyudad at napaghusay ang 
																							kanilang kaalaman sa sining, agham, at pag-aaral.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang itinuturing na klasikong panahon o 'Classic Period' ng kabihasnang Maya ay naganap mula 250 A.D. hanggang 900 A.D. Sa panahong ito umusbong ang marami nilang ambag sa kultura at sining.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Taong 800 A.D. nang sinimulang lisanin ng mga Maya ang lugar na matagal ding 
																							panahon na pinagyaman nila. Hindi lubusang matukoy kung bakit nilisan nila ang lugar 
																							na iyon. May mga nagsasabing naparami ang populasyon at hindi makasapat ang 
																							pagkain. Maaari rin daw na nagkaroon ng epidemya at digmaang kumitil ng maraming 
																							buhay. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Maya ay lumipat pahilaga at nagtatag ng mga bagong siyudad sa 
																							hilagang dulo ng Yucatan. Dito umusbong ang mga lungsod estado. Sinasabing ang 
																							pamahalaan ng Maya ay isang teokrasya sapagkat ang buhay ng mga Maya ay 
																							domiado ng mga pari. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa lunsod estado matatagpuan ang mga templong simbahan, malalaking 
																							piramide, obserbatoryo at monumento. 
																							Sumasamba ang mga Maya sa araw at marami pa silang kinikilalang diyos. 
																							Kinikilala nila ang pari bilang lider-espiritwal at pinuno ng lunsod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang paring pinuno ay 
																							nakatira sa lunsod. 
																							Sinakop ng mga mandirigmang Toltec ang mga Maya sa Yucatan noong ika-11 
																							siglo A.D. at namalagi sila ng may 200 taon. Sa loob ng panahon ng pamamalagi ng 
																							mga Toltec sa lugar na iyon, sinasabing sila ang nagpabagsak sa mga Maya. 
																							</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sibilisasyon ng Aztec 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Aztec</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay isang maunlad na kabihasnan sa Mexico noong ika-14 hanggang ika-16 siglo. Sa loob ng lungsod ng mga Aztec ay makikita ang mga templo at piramide. Sa 
																							tabi ng templo ay nakatayo ang malaki at nababakurang palaruan kung saan idinaraos 
																							ang larong bola na may kaugnayan sa relihiyon. Mayroon ding mga pamilihan na kung 
																							saan ang mga tinda ay nakahanay ayon sa uri. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sumasampalataya ang mga Aztec sa maraming diyos. Ang pinakamataas nilang 
																							diyos ay si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Huitlopochtli</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang kanilang diyos ng araw at digmaan. Naniniwala ang mga Aztec na apat 
																							na beses nang nilikha at ginunaw ng diyos ang mundo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itong paniniwalang ito ang nagdala sa kanila ng malas dahil nang dumating ang 
																							mananakop na Kastilang si Hernan Cortez noong 1519, inakala ni Montezuma, 
																							pinuno ng mga Aztec, na ang mga ito ay mensahero ng diyos dahil sa naiiba ang kanilang mga 
																							mukha.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Tinanggap nilang maayos ang mga Kastila at niregaluhan pa ng ginto at mga 
																							gamit na yari sa mamahaling balahibo ng hayop. 
																							Inakala ni Montezuma na nasisiyahan ang mga dayuhan sa regalong ibinigay nila 
																							ngunit naging lalong interesado si Cortes na malaman kung saan makikita ang 
																							pinanggalingan ng ginto. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kasabwat ang mga tribong galit kay Montezuma, sinalakay 
																							nila ang kuta nito ngunit natalo sila. Sa kung anumang dahilan, namatay si 
																							Montezuma noong 1520. Di nagtagal, lubusang nasakop ni Cortes ang kanyang teritoryo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Agosto 13, 1521 nang ang huling emperador ng Aztec na si Cuauhtemoc ay sumuko kay Cortes.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Sibilisasyon ng Inca 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabundukan ng Andes at sa ibayong rehiyon ng 
																							Timog America naman nanirahan ang mga Inca.&nbsp; Ang kanilang mga ninuno noong mga taong 100-400 A.D. ay nakalinang ng kulturang tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">'Tiahuanaco'</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Walang masyadong kaalaman na nakalap tungkol sa kulturang ito maliban 
																							sa sila ay mga bihasang manggagawa ng gusali. Biglang naglaho ang kulturang 
																							Tiahuanaco bandang 900 A.D. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong ika-11 siglo ay may sumulpot muling grupo na 
																							ang tawag sa kanilang pinuno ay 'Inca'. Ang tawag na iyon ang 
																							mismong ginamit na pangalan para sa grupo. 
																							Nanirahan ang kabihasnang Inca sa Lambak ng Andes at di naglao'y nanakop sila ng mga 
																							teritoryo.&nbsp; Naging lubos na maunlad ang kabihasnang Inca sa Peru mula 1400 hanggang 1533 AD.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Bandang 1500, ang imperyo ng Inca ay may populasyon nang 12 milyon na 
																							nagsasalita ng 20 iba't ibang wika at nahahati sa 100 na iba't ibang grupong etniko. 
																							Ang Inca ay nakapagtatag ng organisadong sistema ng pamahalaan at sistema ng 
																							trasportasyon at komunikasyon. Nakagawa rin sila ng daan sa gilid ng mga bundok at mga 
																							nakabiting tulay sa ibabaw ng mga bangin at ilog. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pinakamataas na pinuno ng mga Inca ay ang emperador na pinaniniwalaang 
																							inapo ng diyos na araw at habang nabubuhay, siya ay sinasamba ng mga tao sa 
																							imperyo. Ang kapangyarihan niya ay lubos kaya nang humarap ang 
																							Kastilang 'conquistador' na si Francisco Pizarro kay Emperador Atahualpa, sinabi ni Atahualpa sa kanya, &quot;Sa aking kaharian walang ibang makalilipad at walang dahong malalaglag kung di ko 
																							nanaisin.&quot; </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang lahat ng bagay sa imperyo maging ito ay lupain, produksyon at distribusyon 
																							ng kalakal ay kontrolado ng pamahalaan. May listahan ang pamahalaan ng bilang ng 
																							taong nasasakop niya at lahat ng lalaki ay obligadong manilbihan sa sandatahang lakas 
																							at mag-ukol ng panahon sa mga gawaing pambayan. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Halimbawa nito ay ang isang binata na nasa tamang gulang, sapilitan siyang 
																							papipiliin ng mapapangasawa. 
																							Karamihan sa mga Inca ay magsasaka, nag-aalaga rin sila ng hayop at 
																							nangingisda. Ang ilan ay naghahabi. Mayroon ding iba na mahuhusay na 
																							magpapalayok, mga minero ng ginto, pilak at tanso. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang pagsasaka ng Imperyong Inca ay naganap nang dumating ang 'conquistadores'. 
																							Binihag nila si Emperador Atahualpa at pinangakuan ng kalayaan kung mabigyan sila 
																							ng isang silid na puno ng ginto.  
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naibigay naman ang hiniling nila ngunit hindi tumupad sa kanyang pangako 
																							si Pizarro at pinatay pa rin nila si Atahualpa noong 1533 AD. Nag-away-away ang mga Kastila 
																							sa partihan ng ginto at maging si Pizarro ay pinatay. 
																							</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</span></font></p>
											<div align="center">
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														Mga Sinaunang Kabihasnan</font></b></p>
														<p align="center" style="margin-top: -5px; margin-bottom: 0">
														<b>
														<font face="Arial" color="#800080" style="font-size: 18pt">
														sa mga Pulo sa Pasipiko</font></b></p>											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga pulo sa Pasipiko ay mayaman sa likas na yaman. Dahil dito, 
																							tinawag na mga eksplorador na Europeo ang mga pulo na paraiso ng hardin ng Eden. 
																							Sa kasalukuyan, ang pinakamahalagang industriya sa karamihan ng mga pulo ay 
																							turismo, tulad ng Hawaii, Tahiti, Guam, Samoa at Palau. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nahahati sa tatlong pangkat ang mga pulo ayon sa pagkakatulad ng kanilang 
																							katangiang pisikal: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Melanesia</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na hango sa salitang melanin na ang kahulugan ay 
																							madilim o maitim, at kung saan kabilang ang New Guinea, Salomon, Fiji, New Celedona, at Irian Joya,</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Micronesia</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ang ibig sabihin ay 'maliliit na pulo' at kung saan kabilang ang 'Federated States of Micronesia', Marshall Island, at Guam, at</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Polynesia</font><font face="Verdana" style="font-size: 13pt" color="#333333">, na ang ibig sabihin ay 'maraming pulo' at kung saan kabilang ang Hawai at American Samoa.</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ECF5FF" bordercolor="#B3D5FD">
																						<tr>
																							<td>
																							<p style="margin: 0 30px; " align="center">&nbsp;<p style="margin: 0 30px; " align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Kasaysayan ng mga Pulo sa</font><p style="margin: 0 30px; " align="center"><span style="font-weight: 700"><font face="Verdana" style="font-size: 13pt" color="#990000">Pasipiko </font></span><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Noong Sinaunang Panahon </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinaniniwalaan na ang mga unang tao sa mga pulo ng Pasipiko ay nagmula sa 
																							Timog Silangang Asya noong panahong ang New Guinea at Australya ay 
																							magkadugtong pa. 
																							</font><font face="Verdana" style="font-size: 13pt" color="#990000">'Nomad'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o pagala-gala ang mga unang nanirahan dito kaya ang mga unang grupo 
																							ay nagmula sa Australya. Ito ay ang mga bumubuo ng </font><font face="Verdana" style="font-size: 13pt" color="#990000">Melanesia</font><font face="Verdana" style="font-size: 13pt" color="#333333">. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mula sa Timog Silangang Asya naman nagmula ang mga nanirahan sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Micronesia</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Ang mga nanirahan sa </font><font face="Verdana" style="font-size: 13pt" color="#990000">Polynesia</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ay pinapaniwalaang mula sa Asya at 
																							naglakbay sa pamamagitan ng lupang tulay na nagdurugtong sa mga pulo. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang matutong gumawa at gumawa ng bangka at iba pang sasakyang dagat, 
																							narating ng manlalakbay ang iba pang pulo. 
																							Ang pagkakaiba ng mga tao sa mga pulo sa Pasipiko ay nagpapahiwatig na sila 
																							ay nanggaling sa iba't-ibang pook. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May ilang teorya na nagbigay liwanag sa pinagmulan 
																							ng mga tao sa Pasipiko. Pinatunayan ni Thor Hegerdahl, isang eksplorer mula Norway 
																							ang teoryang ito ng migrasyon kung saan sinabi niya na ang migrasyon ay mula sa 
																							silangan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa kabilang dako naman, ilang siyentipiko ang naniniwala na ang 
																							pandarayuhan ay mula sa timog silangang sya noong magkadikit pa ang Australia at 
																							New Guinea. Ang mga taong ito ay pagala-gala sa paghanap ng pagkain. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nang matunaw ang mga yelo ay dumating naman ang mga taong marunong ng magtanim. 
																							</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			<tr>
																				<td>&nbsp;</td>
																			</tr>
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFFFF0" bordercolor="#FEDB9A">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Pagdating ng mga Europeo</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Mga bandang 1500 nang makarating sa mga pulo sa Pasipiko ang mga Europeo. Si Antonio d' Abreu ay bumisita sa New Guinea noong 1511. Siya ay galing sa 
																							Potuguese East Indies. Natuklasan na rin ng mga Kastila ang maraming pulo ng sila ay 
																							maglakbay kung saan nakarating sila sa Pilipinas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Napadaan na si Magellan sa 
																							Solomon at Torres Strait subalit hindi nila ginalugad at ipinabatid sa iba. Kahit sila 
																							Tasnian at Roggerreen ay hindi man ipinabatid ang pagtuklas ng Easter Island noong 
																							1722. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Europeo na nakatuklas ng mga pulong ito sa Timog Pasipiko ay hindi 
																							kaagad-agad na sinakop ang mga hiwa-hiwalay na mga pulong ito. Nang ika-19 siglo, 
																							ang mga pulong ito ay nalantad sa mga 'whale hunters', 'sandal wood cutters' at ' blackbirders'. Ang blackbirders ay yaong nangingidnap ng mga taga pulo para gamiting 
																							na magtatrabaho sa Queensland, Mexico or Peru. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Dahil sa pangyayaring ito, nawalan 
																							ng tiwala ang mga tagapulo sa mga dayuhang puti kaya ng may misyonerong 
																							kristiyanong nagpunta sa ilang pook pinatay nila ang marami dito. Gayunpaman, nagpatuloy pa rin ang mga misyonero sa paghimok sa mga tagapulo sa Kristiyanismo 
																							at para putulin na ang 'cannibalism' o pangangain ng tao. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Maraming pagbabago ang naganap sa Europa sa larangan ng transportasyon. 
																							Maraming riles ang nagamit sa paglalakbay. Noong 1898, sinakop ng Estados Unidos 
																							ang Hawaii sa bias ng kasunduang Paris nang matalo ng Estados Unidos sa digmaan 
																							ang España. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kinuha naman ng France ang Tahiti noong 1880 samantalang ang Chile 
																							ay sinakop rin ang pulong Easter noong 1888. Binili naman ng Germany ang pulong 
																							Caroline at Marshall sa España. Ang Britain naman, ay di kalaunan ay sumakop din ng 
																							pulo para maprotektahan ang New Zeland na naging kolonya niya. 
																							</font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa ngayon ang karamihan sa mga pulo sa Pasipiko ay mga Estado na may sarili 
																							ng pamahalaan. Ang Hawaii ay naging bahagi ng Estados Unidos bilang ika-50 estado. 
																							Ang iba ay nasa pangangalaga (trust territory o protectorate) ng mga kanluraning 
																							bansa. </font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp; &nbsp;&nbsp;&nbsp;
											</span></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Comic Sans MS" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Comic Sans MS" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
										</div>
										</td>
									</tr>
								</table>
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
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
        	<a href="/home-araling-panlipunan.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>