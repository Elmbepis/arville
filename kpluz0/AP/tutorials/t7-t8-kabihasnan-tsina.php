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
<title>Mga Dinastiya sa Sinaunang Tsina - Araling Panlipunan sa KPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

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
										Mga Dinastiya sa</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Sinaunang Tsina</font></span></p>
										
										<div align="center">
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												&nbsp;</div>
																	<div align="center">
																		<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
																			<tr>
																				<td>
																				<div align="center">
																					<table border="1" width="100%" cellspacing="0" cellpadding="0" bgcolor="#FFF2FC" bordercolor="#FFC4E1">
																						<tr>
																							<td>
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Xia o Hsia (2000 - 1500 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang dinastiyang itinatag ni </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Emperor Yu</font><font face="Verdana" style="font-size: 13pt" color="#333333"> sa may lambak ng Huang Ho ang itinuturing na pinakauna sa kasaysayan ng Tsina. Nakabatay sa tradisyon ang mga tala tungkol sa dinastiyang ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Pinamunuan ito ng mga paring-hari na pinaniniwalaang gumawa ng mga sikretong kalendaryo na ikinamangha ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Confucius</font><font face="Verdana" style="font-size: 13pt" color="#333333"> noong panahon ng Han kung kaya't binuhay niya ang paggawa at paggamit nito. <br><br/>Wala pang mga ebidensyang nahukay ang mga arkeologo na nagpapatunay sa dinastiyang ito. </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Shang (1500 - 1100 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sila ang mga unang dayuhang permanenteng nanirahan sa Tsina. Nakasentro ang kanilang kabihasnan sa lambak ng Huang Ho. Nakabuo sila ng mataas na antas ng lipunan na pinamumunuan ng aristokrasya.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Naniniwala ang mga Tsino noong panahong ito na taglay ng kanilang pinuno ang bisa ng 'Utos ng Langit' na batayan ng kanilang pamumuno. Kapag nawala na ang bisa nito, babagsak ang pinuno at papalitan ng bago. <br><br/>Pinaghalong animismo at pagsamba sa mga ninuno ang kanilang relihiyon. Kaugnay nito, naniniwala sila sa oracle bone reading o panghuhula sa pamamagitan ng pagbasa ng mga nakaukit sa buto ng hayop o bahay ng pagong. <br><br/>'Calligraphy' o kaligrapo ang uri ng pagsulat na naitatag ng mga Shang. 'Pictogram' o mga larawan ang kanilang gamit sa 'calligraphy' na dikit-dikit ang pagkakasulat upang makabuo at maipakita ang ideya. <br><br/>Gumamit ng elepante bilang sasakyang pandigma gayundin ng karwaheng hila ng kabayo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Pagsasaka ang pangunahing industriya ng mga Shang. Umani sila ng millet, palay, at barley. Sila ang maituturing na unang pangkat na natutong kontrolin ang pagbaba ng ilog Huang He sa pamamagitan ng sistemang irigasyon. <br><br/>Nag-alaga rin sila rito ng baka, baboy, manok, at aso. <br><br/>Natuto silang mag-alaga ng uod (silkworm) upang pagkunan ng seda. Tanging Tsina lamang ang marunong gumawa nito sa buong daigdig noong sinaunang panahon. <br><br/>Marunong din silang maghulma ng bronse upang gawing mga gamit. <br><br/>May kasanayan sila sa paggawa ng mga alahas mula sa jade. <br><br/>Ang mga artisanong Shang ang nagpasimula ng paggawa ng mga seramika gamit ang kaolin, isang uri ng maputing putik. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Naging masama at makasarili ang mga huling pinuno ng Dinastiyang Shang. <br><br/>Nilusob sila ng mga Chou, mga barbaro mula sa lambak ng We sa kanlurang bahagi ng Tsina.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;paggamit ng tanso <br><br/>-&nbsp;paggamit ng elepante at karwaheng hila ng kabayo bilang mga sasakyang pandigma <br><br/>-&nbsp;sistemang irigasyon at pagkontrol sa tubig-baha <br><br/>-&nbsp;isang kalendaryong lunar </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Zhou o Chou (1100 - 256 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagmula ang mga Chou sa kanlurang bahagi ng Tsina ngunit direktang namuno sa hilagang bahagi lamang nito, sa pangunguna ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Wu Wang</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang nagtatag nito. Ang silangang bahagi nito ay pinamumunuan ng ibang mga miyembro ng pamilya at pinagkakatiwalaang kasapi ng military. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Naghari sa loob ng 900 taon, ito ang itinuturing na pinakamahaba at pinakadakilang dinastiya sa Tsina. Sa panahong ito naging matatag at permanente ang pamahalaan bilang isang institusyon. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ang pamahalaan ay pinamunuan ng emperador katulong ang limang ministro o mandarin: punong ministro (Mandarin of Heaven), ministro ng seremonya (Mandarin of Ceremonies), ministro ng digma (Mandarin of Summer), ministro ng krimen (Mandarin of Autumn), at ministro ng publikong paggawa (Mandarin of Winter). <br><br/>Sa ilalim ng mandarin, ang iba pang opisyal ay pinili mula sa hanay ng mga iskolar na may kaalaman sa kasaysayan at relihiyon. <br><br/>Ipinatupad ang sistemang civil service kung saan kailangang pumasa sa pagsusulit ang mga magiging opisyal at kawani ng pamahalaan. Sa pamamagitan nito, napahusay ng mga Chou ang pamamalakad ng pamahalaan. <br><br/>Sa panahong ito, nagsimula ang pilosopiyang </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">'Legalism'</font><font face="Verdana" style="font-size: 13pt" color="#333333"> kung saan higit na pinahahalagahan ang estado at ang pinuno nito, taliwas sa mga turo ni Confucius at iba pang mga pantas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Itinatag ang piyudalismo o ang sistemang sosyo-pulitiko at ekonomikong pamamahala na nakabatay sa pag-aari ng lupain. Pinamamahalaan ang mga lupaing piyudal ng mga warlord na nasa ilalim ng kapangyarihan ng emperador. Siya ang regular na bumibisita rito upang magbigay ng tributo. <br><br/>Bawat estado ng dinastiya ay may libreng paaral at tinustusan ng mga aklat tungkol sa kasaysayan, panitikan, pilosopiya, agrikultura, at maging sa mahika. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Kultura</font><font face="Verdana" style="font-size: 13pt" color="#333333"> <br><br/>Itinuturing na </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Ginituang Panahon</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ng pilosopiyang Tsino ang Chou dahil sa pagsikat ng mga sumusunod na pantas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Confucius</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (551 - 479 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Confucius ang nagpakilala sa daigdig ng Five Classics at Four Books. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ayon sa kanya, may anim na salik na dapat sundin ang tao sa pakikipagugnayan: kagandahang-asal, kabutihan, katapatan, pagkamakatarungan, pagkakawanggawa, at katalinuhan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ilan sa kanyang mga ginintuang palaisipan ang sumusunod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Huwag mong gawin sa iba ang ayaw mong gawin sa iyo ng ibang tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Kapag nakakita ka ng mabuting tao, tularan mo siya; kapag masamang tao, suriin mo ang iyong puso. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. Ang taong nakagawa ng kamalian na hindi nagtatangkang iwasto ito ay makagagawa pang muli ng isa pang kamalian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lao Tzu</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (604 - 517 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Lao Tzu ang nagpakilala ng Tao Te-ching kung saan nakasulat ang kanyang mga turo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">May mga paliwanag ito ukol sa landas na dapat tahakin ng bawat tao tungo sa kabutihan. Ayon din sa kanya, makakamtan ng tao ang walang hanggang kaligayahan kung susundin niya ang 'Daan Tungo sa Kabutihan' o 'Way of Virtue'. Itinuro niya na kailangang maging matiyaga, mahinhin, at mababa ang loob ng tao. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang mga ginituang aral ay ang sumusunod. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Lumagi ka sa hulihan at bago mo malaman, ikaw ay nasa unahan na. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Ang taong nasusupil ang iba ay matapang, subalit ang taong nasusupil ang sarili ay higit na matapang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mencius</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (372 - 289 B.C.)</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Mencius ang may-akda ng 'Doctrine of Mean'. Siya ay naniniwalang may karapatan ang mga mamamayang gumamit ng dahas ngunit dapat sikaping manatili ang kapayapaan dahil walang mabuting ibubunga ang digmaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Para sa kanya, ang tao ang pinakamahalagang salik ng bansa kaya tungkulin ng pamahalaan na paunlarin ang kanilang kabuhayan at kaisipan. Ayon sa kanya, ang taong hindi nagtataglay ng damdaming makatao ay walang karapatang manatili sa trono ng kapangyarihan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mo Ti o Mo Tzu</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (480 - 390 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si Mo Ti ang nagtaguyod ng pandaigdigang pagmamahalan at pagtutulungan bilang mga prinsipyo ng isang maayos na lipunan. Tinawag na </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mohism</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang pilosopiyang kanyang itinaguyod. <br><br/>May elemento ng pilosopiya, kasaysayan, at tula ang panitikan na yumabong noong panahong ito. Kinakatawan ito ng tatlong aklat: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Book of Changes</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - isang manwal na nagsasaad na hindi nakasalalay sa mga diyos o kapalaran ang kinabukasan ng tao at kaluluwa kundi nasa sistema ng pagbabago sa mundo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Book of Documents</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - koleksyon ng mga makasaysayang dokumento mula sa mga talumpati ng mga hari at opisyal ng imperyo </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">3. </font><font face="Verdana" style="font-size: 13pt" color="#990000">Book of Poetry</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Book of Songs</font><font face="Verdana" style="font-size: 13pt" color="#333333"> - koleksyon ng mga dalit at awit na naglalarawan ng mga hinagpis at tuwa sa araw-araw na buhay </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Isang sanhi ng pagbagsak ng Dinastiyang Chou ang pagpapagawa ng mga proyektong irigasyon kung saan kinakailangan ang maraming manggagawa. Dahil dito, nawalan ng bantay ang mga hangganan na nagpahina sa depensa nito, higit sa kanlurang bahagi kung saan nagmula ang pagsalakay ng mga barbaro. <br><br/>Ang&nbsp;paglakas ng mga 'warlord' ng imperyo ay nagsulong din ng pagbagsak ng dinastiya. Inilipat ng mga Chou ang kanilang kabisera mula Xi'an tungo sa Luoyang (Henan ngayon) sa may silangan. <br><br/>Bagaman noong 771 B.C. tunay na nagwakas ang kapangyarihan ng Chou, nanatili sa pangalan ang pamamahala nito hanggang 256 B.C. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;mga pilosopiyang itinatag nina Confucius, Lao Tzu, Mencius, at Mo Ti<br><br/>-&nbsp;pagpapatupad ng sistemang civil service para sa pagpili ng mahuhusay na kawani ng pamahalaan </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Qin o Ch'in (221 - 206 B.C.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Sa huling mga taon ng dinastiyang Chou, isa si Prinsipe Cheng sa mga warlord na naghahari sa silangang bahagi ng imperyo. Noong 221 B.C., matapos na talunin ang mga kaaway nito, itinatag niya ang dinastiyang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Ch'in</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o </font><font face="Verdana" style="font-size: 13pt" color="#990000">Qin</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Naghari siya sa loob ng 15 taon at higit na kilala sa pangalang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Shih Huang-ti</font><font face="Verdana" style="font-size: 13pt" color="#333333"> o Shih Huang Ti. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang kanyang dinastiya ang kauna-unahan sa kasaysayan ng Tsina na may matatag na pamahalaang sentral. Siya rin ang nagsimulang magpalawak ng teritoryong nasasakupan ng Tsina. Pinangalanan niyang Tsina ang kanyang kaharian, hango sa kanyang pangalang Ch'in. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Itinatag niya ang kaharian batay sa prinsipyong legalismo, hindi sa mga nakagisnang kaugalian at katuruan. <br><br/>Pinagtibay ang depensa ng dinastiya laban sa mga dayuhan sa pamamagitan ng pagdurugtong sa mga pader na ginawa ng mga nakaraang dinastiya. Tinawag na 'Great Wall of China' ang kabuuan ng depensang ito na nagpalawak sa teritoryo ng kaharian ni Shih Huang-ti. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ipinasunog ni Shih Huang-ti ang mga aklat ng katuruang klasiko, lalo na ang mga aklat ni Confucius upang maipag-ibayo ang mga pagbabago ng kaharian. <br><br/>Sinunog din ang lahat ng talaan ng nakaraan upang maalis sa isipan ng mga tao ang tungkol sa nakaraang pamahalaan. Subalit maraming iskolar ang nagtakas ng mga aklat na ibinaon upang mailigtas ang mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ipinasunog ni Shih ang 500 iskolar nang malaman niyang tinangka ng mga ito na magtago ng mga klasikong aklat. Pinalayas naman ang ibang mga iskolar na tumuligsa sa pamahalaan o patuloy na nagtuturo tungkol sa mga klasiko. <br><br/>Sinimulan ang sistema ng scholarship, ang pagsasanay sa mga hihiranging gobernador at opisyal ng imperyo. <br><br/>Ginawang simple ang sistema ng pagsulat upang mas maraming mamamayan ang matutong magbasa at magsulat. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Binuwag ni Shih Huang-ti ang piyudalismo at isinalin sa kanyang kapangyarihan ang lahat ng lupain. <br><br/>Binigyan niya ng trabaho ang mga tao at ipinatunaw ang lahat ng mga kagamitang pandigma at ginawang estatwa sa kanyang palasyo. <br><br/>Pinagdugtong ang mga lalawigan ng kaharian sa pamamagitan ng pinahusay na sistema ng transportasyon. <br><br/>Ipinatupad ang sistema ng salapi. <br><br/>Ginawang simple ang sistema ng pagtitimbang at pagsusukat ng mga produkto upang mapadali ang paglikom ng buwis at ang pakikipagkalakalan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Isa sa mga naging sanhi&nbsp;ng pagbagsak ng dinastiya ang pagkawala ng mga iskolar na gumagabay sa pagpapatakbo ng pamahalaan. <br><br/>Sa pagkamatay ni Shih Huang-ti noong 206 B.C., wala nang malakas na pinuno ang pumalit sa kanya na naging dahilan upang maagaw ng mga nagrerebeldeng mamamayan ang pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;pagdurugtong ng mga unang bahagi ng 'Great Wall of China'&nbsp; </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Han (206 B.C. - 219 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang mga Han ang sumunod na nagtatag ng dinastiya pagkatapos ng Ch'in. Naghari ito ng 400 taon. Si </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Wu Ti</font><font face="Verdana" style="font-size: 13pt" color="#333333"> (140-87 B.C.) ang itinuturing na nagpalawak at nagpalakas sa kaharian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Pinamunuan ng emperador ang estado. Siya ang tagagawa ng mga batas, tagapagpatupad nito, at tanging hukom sa buong kaharian. Isang pari naman ang kinikilalang makapangyarihan sa lahat ng mga ritwal na panrelihiyon. <br><br/>Katulong ng emperador ang isang Gabinete na binubuo ng dalawang pangkat: </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">1. Tatlong Duke - ang chancellor, kalihim ng imperyo o vice chancellor, at great commandant na namahala sa pamahalaang sibil at militar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">2. Siyam na Ministro - higit na nakatalaga sa pagpapatupad ng mga batas. <br><br/>Nagtaguyod ang dinastiya ng agresibong patakarang panlabas na nagpahina sa mga Hun sa may hilagang hangganan ng imperyo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Pinag-ibayo ang pagpapanumbalik sa mga klasikong kaalaman. Tinipon nito ang mga aklat na naitago at hindi nasunog ng Ch'in. <br><br/>Sinimulang linangin ng dinastiyang Han ang edukasyon. Nagkaroon ng historyador at mga manunulat ang Tsina. Nagsimulang magtipon ng mga impormasyon tungkol sa kasaysayan ng Tsina si Pan-chao. <br><br/>Sa panahong ito, ipinakilala ng mga Indian ang relihiyong Budismo sa Tsina. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ang malawakang rebelyon noong 220 A.D. ang nagpahina sa kaharian. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>- 'woodblock printing' sa tela</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">-&nbsp;papel, na naimbento noong 105 A.D. <br><br/>-&nbsp;lexicon o diksyunaryo na nalathala dulot na rin ng pagkakaimbento ng papel</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Sui (581 - 618 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Dahil sa magulong buhay-pulitika bunga ng pamumuno ng batang emperador sa trono ng dinastiyang Chou, iniluklok ni Yang Chien ang isang bata bilang 'puppet' na emperador at pagkatapos ay inagaw niya ang trono. Siya ang muling nagbuklod sa Tsina sa pamamagitan ng Grand China. <br><br/>Pinamahalaan ni </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Yang Chien</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang buong hilagang Tsina. Itiinatag ang Ta-shing bilang bagong kabisera. Pinalakas niya ang depensa sa hilaga laban sa mga Turko sa pamamagitan ng pagpapaayos ng Great Wall. Nagtagumpay siya sa muling pagkakaisa ng imperyo. <br><br/>Nagpatupad ang pamahalaan ng binagong kodigo, ang kodigong K'aihuang, na higit na payak kaysa mga batas ng hilagang Tsina. <br><br/>Ang sentro na pamahalaan ay binubuo ng mga direktor, lupon, ministro, at hukuman. <br><br/>Nagtatag ang dinastiya ng sistemang 'hsiang' sa lokal na pamahalaan na ang bawat isa ay binubuo ng 500 pamilya. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;sistema ng pamamahala <br><br/>-&nbsp;K'aihuang Code</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Naging sanhi ng pagbagsak ng dinastiyang Sui ang mga sumusunod:&nbsp;paghina ng militar dulot ng mga kampanya, pagbabanta ng mga Turko, rebelyon ng bawat rehiyon ng imperyo, at pagtatanghal sa sarili ng emperador ng bagong dinastiyang T'ang. </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">T'ang (618 - 906 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Itinuturing na panahon ng kasaganaan at malawakang kultural na pag-unlad ang 300 taong paghahari ng&nbsp; Dinastiyang&nbsp; T'ang. Una itong pinamahalaan ng ama ni Li Shih-min. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Noong 626 A.D., pinatalsik ni Shih-min sa trono ang kanyang ama at siya ang naghari rito. Kinilala siya bilang Emperador Tai Tsung. Sa panahon ni Ming Huang nakamit ng T'ang ang pinakamalawak na sakop nito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Isinanib ang mga prefecture sa mga lalawigan sa buong imperyo upang higit na mapaunlad, mapanatili, at mapadali ang pamamahala. <br><br/>Pinasimulan ang tunay na sistema ng serbisyo sibil batay sa galing. Ang Chin-Shin ang pinakamataas na pagsusulit para sa nais makabilang sa pangkat ng mga namumuno. <br><br/>Batay pa rin sa katuruan ni Confucius ang pagsusulit sa serbisyo sibil.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Higit na pinasigla ang kaisipang iskolar dulot na rin ng pagkakaimbento ng imprenta noong Dinastiyang Han. <br><br/>Nalimbag ang unang aklat at diyaryo sa panahong ito na nakapagpaibayo sa edukasyon at pagsusulit para sa serbisyo sibil. Nilinang din ang panitikan at sining. <br><br/>Lumitaw si Li Po, Tu Fu, at iba pang dakilang manunula. <br><br/>Nagkaroon din ng kalipunan ng mga batas. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Tulad ng dinastiyang Han, isang rebelyon ang nagpabagsak sa Dinastiyang T'ang. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;'wood block printing' sa papel at gunpowder.&nbsp; </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Song (960 - 1278 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Kaguluhan ang naghari sa Tsina matapos bumagsak ang dinastiyang T'ang. Walang malakas na pinuno ang pumalit sa trono kung kaya't nailuklok ang limang magkakasunod na dinastiya na naghari sa Tsina sa loob ng kalahating dantaon. Sa kabila ng kaguluhan at kawalan ng kontrol sa pamahalaan ng limang dinastiya, nagpatuloy ang kulturang Tsino. <br><br/>Nagwakas ang paghahari ng limang dinastiya noong 960 B.C. nang talunin ni K'uang-yin. Siya ang nagtatag ng dinastiyang Song na muling nagbuklod sa buong Tsina. Kinilala siya sa kasaysayan bilang T'ai Tzu. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Higit na sentralisado ang pamahalaan kaysa panahon ng T'ang. <br><br/>Higit na may direktang kontrol sa pangungulekta ng buwis kung kaya't malaki ang kita ng pamahalaan at hindi naging suliranin ang pondo para sa mga proyekto nito.&nbsp; <br><br/>Pinagtibay ang Chin-Shin o ang pagsusulit sa serbisyo sibil at ibinigay ito tuwing ikatlong taon. <br><br/>Ibinatay ang pag-angat sa puwesto ng mga opisyal ng pamahalaan sa haba ng serbisyo, kagalingan, markang nakuha sa Chin-Shin, at nominasyon ng isang mataas na opisyal ng pamahalaan. <br><br/>Mabisa ang sistema ng serbisyo sibil ng Song. Nahikayat nito ang mag bata, mahusay, at matalinong mamamayan na manilbihan sa pamahalaan. Dahil dito, napaalis ang mga kawani ng militar at mga walang alam na nasa pamahalaan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Higit na pinag-ibayo ang panitikan, sining, at edukasyon. <br><br/>Bagamat pinaniniwalaang sa Dinastiyang Tang naimbento ang 'gunpowder', ang unang pormulang nasusulat ukol sa paggawa nito ay lumabas noong Dinastiyang Song. Ginamit ng mga Song ang 'gunpowder' sa paggawa ng mga paputok at armas. <br><br/>Naimbento rin ang movable printing na higit na nagpasigla sa panitikan, sining, at edukasyon. <br><br/>Nagawa ang kalendaryo at 'magnetic compass'. <br><br/>Umabot sa 10 milyon ang populasyon ng Tsina sa dinastiyang ito.</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ipinakilala ang isang uri ng palay na madaling itanim at anihin mula dalawa hanggang tatlong ulit bawat taon. Malaki rin ang naging ani ng tsaa at seda na iniluwas ng mga Tsino sa Asya at Europa. <br><br/>Nakilala ang mga Song sa paggawa ng makikinis at makikintab na porselana. <br><br/>Umunlad sng sericulture o ang pag-aalaga ng uod sa paggawa ng telang seda. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ang paglaki ng populasyon at pagsalakay ng mga Mongol mula sa hilaga ang naging sanhi ng pagbagsak ng Dinastiyang Song. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>-&nbsp;nakasulat na pormula ng gunpowder, wheelbarrow, 'movable-type printing', papel na salapi, porselana, kompas</font></td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight:700" color="#990000">Yuan (1280 - 1367 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Ang dinastiyang ito ay itinatag ng mga dayuhang </font><font face="Verdana" style="font-size: 13pt" color="#990000">Mongol</font><font face="Verdana" style="font-size: 13pt" color="#333333">. Sila ang kauna-unahang dayuhang naghari sa Tsina. Sinimulan ni </font><font face="Verdana" style="font-size: 13pt" color="#990000">Gengis Khan</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang pagsalakay sa hilagang bahagi ng Tsina noong 1205 hanggang sa masakop niya ito noong 1227. Ito ang naging simula at pundasyon ng pinakamalaking imperyong naitatag sa buong mundo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font><font face="Verdana" style="font-size: 13pt" color="#990000">Kublai Khan</font><font face="Verdana" style="font-size: 13pt" color="#333333">, ang apo ni Genghis Khan, ang nagpatuloy sa pananakop hanggang sa masakop niya ang mga lupain ng mga Song sa timog. Itinatag ni Kublai noong bandang 1271 ang dinastiyang Yuan, na nangangahulugang 'Unang Simula' at kinilala bilang Great Khan. <br><br/>Malaki ang pagkakaiba ng mga Mongol sa mga Tsino. Iba ang kanilang kultura, wika, at mga kaugalian. Hindi nila inangkop ang kulturang Tsino bilang isang paraan ng pagkontrol sa mga ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Hindi binago ang sistema at balangkas ng pamahalaan. Pinanatili ang anim na dibisyon sa ilalim ng anim na ministro, gayundin ang ehekutibo, militar, at administratibong sangay ng pamahalaan. Gayunpaman, pawang mga Mongol ang itinalagang mga opisyal sa mga ito. Yaong mga mababang posisyon lamang ang ibinigay sa mga Tsino. <br><br/>Iba ang mga batas ang kanilang sinunod kaysa mga batas na ipinatupad nila sa buong bansa. <br><br/>Naging bukas ang mga Mongol sa pakikipag-ugnayan sa mga taga-Kanluran tulad ng mga mangangalakal na Europeo at mga misyonerong Kristiyano. Patunay nito ay ang pagdating at pananatili sa bansa ni Marco Polo at ang kanyang tiyo na si Maffeo Polo. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Hiwalay ang panahanan ng mga Mongol sa mga Tsino. <br><br/>Inangkop at itinaguyod ang ideolohiyang Confucian sa buong imperyo. <br><br/>Kilala ang dinastiyang ito bilang Ginintuang Panahon ng dulang Tsino. <br><br/>Malaking pagbabago ang naganap sa pagpipinta lalo na sa loob ng Tibetan Buddhism. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ipinagpatuloy ang mga industriya ng agrikultura at kalakalan at inobasyon na sinimulan ng T'ang at Song. <br><br/>Nagkaroon din ng malawakang paggamit ng papel na pera sa halip na ginto, pilak, at tanso. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Naging sanhi ng pagbagsak ng Dinastiyang Yuan ang kawalan ng pondo dahil na rin sa lubhang paggastos sa mga digmaang kinasangkutan ni Kublai Khan. <br><br/>Hindi nakalimutan ng mga Tsino na dayuhan ang mga Mongol. Noong 1368, pinangunahan ni Chu Yu-chang, isang mongheng Budista, ang isang pag-aalsa at napatalsik si Shun Ti, ang huling haring Mongol. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br/>Sa lawak ng sakop ng imperyo, naging madali ang pakikipagpalitan ng mga ideya at imbensyon sa pagitan ng Tsina, Europa, at ibang bahagi ng Asya. </font>
																							</td>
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
																							<p style="margin: 20px 30px" align="center"><font face="Verdana" style="font-size: 13pt; font-weight: 700" color="#990000">Ming (1368 - 1643 A.D.) </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Si </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Chu Yu-chang</font><font face="Verdana" style="font-size: 13pt" color="#333333"> ang nagtatag ng </font>
																							<font face="Verdana" style="font-size: 13pt" color="#990000">Dinastiyang Ming</font><font face="Verdana" style="font-size: 13pt" color="#333333"> at kinikilala bilang Emperador Hung Wu o Hung-wu. Matapos ang 74 taong pamamahala ng mga dayuhan, ninais ni Hung Wu na ibalik sa tradisyong Tsino ang estado. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Pamahalaan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Ibinatay sa tradisyong T'ang at Song ang organisasyon ng pamahalaan. <br><br/>Ibinalik at pinag-ibayo ang pagsusulit para sa serbisyo sibil sa pagpili ng mga opisyal ng pamahalaan. Nilimita lamang sa kaalaman tungkol sa ideolohiyang Confucian ang paksa sa pagsusulit. <br><br/>Itinuring na kasalanan ang hindi pag-uulat agad ng mga opisyal tungkol sa mga kalamidad sa kanilang lugar. May karampatang kaparusahan ang paglabag na ito. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Lipunan at Kultura <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Hindi katulad ng mga klasiko ang panitikang nasulat sa panahong ito. Ngunit ang mga nobelang nalathala ay tinangkilik ng mga ordianryong tao at ng mga iskolar. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Ekonomiya <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Pinaigting ang pakikipagkalakalan sa ibang bansa, tulad ng India, Arabia, at Aprica sa pamamagitan ng pagpapadala ng mga ekspedisyon. <br><br/>Pinag-ibayo ang paggawa ng mga mamahalin at pinong porselana na naging pangunahing kalakal sa pandaigdigang kalakalan. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Sanhi ng Pagbagsak <br></font><font face="Verdana" style="font-size: 13pt" color="#333333"><br/>Isa sa mga nahi ng pagbagsak ng dinastiya ang&nbsp;pagtulong sa Korea laban sa pananalakay ng mga Hapones noong 1590. Isa ito sa mga dahilan ng paghina ng depensa ng dinastiya. <br><br/>Ang kaguluhan at rebelyon sa loob ng imperyo ay nagpadali sa paglusob ng mga Manchu mula sa hilaga. </font>
																							<p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#990000">Mga Ambag sa Kabihasnan <br></font><font face="Verdana" style="font-size: 13pt" color="#333333">&nbsp;<br/>Itinatag ang mga tanggapang nagbigay ng balanse sa pamamalakad ng pamahalaan</font><p style="margin: 20px 30px" align="justify"><font face="Verdana" style="font-size: 13pt" color="#333333">Nagkaroon ng mga pakikipag-ugnayan ang Tsina sa Persia, Arabia, at iba pang bansa sa Kanlurang Asya, gayundin sa Timog-Silangang Asya tulad ng Annam (Vietnam ngayon).</font></td>
																						</tr>
																					</table>
																				</div>
																				</td>
																			</tr>
																			</table>
											</div>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Comic Sans MS" color="#333333">
											<span style="font-size: 13pt">&nbsp;&nbsp;</span></font></p>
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