<?php

$grd=$grd;
$title="Measurement<br/>Units of Time";
$img1="images/measurement-time1.jpg";
$red=$font."<font color='#BB0000'>";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000CC'>";
$black=$font."<font color='#000000'>";

if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:20pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:20pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:34pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:34pt;color:#BB0000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:36pt;color:#800080'>"; 
	}

$article="
It is important for us to measure time.
Measuring time allows us to improve the way we do things.
It also helps us to interact with other people in a better way.
<br/><br/>
We use devices such as clocks and watches to measure time.
We express the amounts of time we measure using units of time like hours and minutes.
<br/><br/>
Units of time allow us to measure time precisely. 
This means that we get more or less the same value whenever we measure the same amount of time.
<br/><br/>
Some things, such as the formation of rocks, happen over a very long period of time.
Units of time that we often use to measure such events include years, decades, centuries, and millennia.
<br/><br/>
Some things, such as a summer vacation, take less than a year to happen.
Units of time that we often use to measure such events include days, weeks, and months.
<br/><br/>
Some things, such as washing your hands or doing your homework, don't take too much time at all.
Units of time that we often use to measure such events include hours, minutes, and seconds.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/>
Although there are many different units of time, it doesn't really matter which ones we use to measure time.
<br/><br/>
A time measurement in one unit of time may be converted into another unit of time. 
As such, we can express any given amount of time in any unit of time that we choose.
<br/><br/><br/>
@blue
Converting Units of Time
@nblue
<br/>
To convert between different units of time, we must know how they are related to each other. 
Study the time unit conversion table below, which lists equivalent time units in pairs.
<br/><br/>
<table width='100%' align='center'><tr><td align='center'><b>$tfont3 Time Unit Conversion Chart </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#E6FDF4' bordercolor='#99DCF2'>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:10px; padding-bottom:10px'; width='40%'>$tfont2 <b>&nbsp;Larger Unit&nbsp;</b></td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:10px; padding-bottom:10px'; width='60%'>$tfont2 <b>Smaller Unit</b></td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 minute</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 60 seconds</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 hour</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 60 minutes</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 hour</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 3600 seconds</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 day</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 24 hours</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 day</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 1440 minutes</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 week</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 7 days</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 week</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 168 hours</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 month</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 around 4 weeks</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 month</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 around 30 days</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 year</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 365 days</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 year</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 around 52 weeks</td>
<tr><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'; width='40%'>$tfont1 1 year</td><td align='center' style='padding-right:5px; padding-left:5px; padding-top:5px; padding-bottom:5px'>$tfont1 12 months</td>
</tr></table>
<br/><br/>
Now let's apply our knowledge of equivalent time units to convert time measurements from one unit into another.
Below are examples of how to do it.
Note the symbols or abbreviations used for each unit.
<br/><br/><br/>
@blue
Examples of How to Convert<br/>Between Units of Time
@nblue
<br/>
@php1conversion-time@
<br/>
If you refresh this page, it will give new examples of how to convert time measurements from one unit to another. 
You can therefore have as many examples as you want for this lesson! 
<br/><br/>
You can use this feature to practice converting time measurements from one unit to another. 
"
?>




















