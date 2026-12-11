<?php

$grd=$grd;
$title="Interpreting Simple Tables";
$img1="images/table1.jpg";
$img2="images/table2.jpg";
$red="<font color='#CC0000'>";
$vio="<font color='#800080'>";
$blue="<font color='#0000CC'>";
$black="<font color='#000000'>";

if ($format==1){
	$tfont1="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:18pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#BB0000'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:26pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:30pt;color:#CC0066'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#800080'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#BB0000'>"; 
	}

$article="
A table is a set of facts, data, and other pieces of information that are arranged in columns and rows. 
Tables are very useful in organizing different types of information.
<br/><br/>
Below is an example of a table.
Look at how the information is arranged in rows and columns, making it easy to understand.
<br/><br/><br/>
<table width='95%' align='center'><tr><td align='center'><b>$tfont3 List of Job Applicants </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Name</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Age</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>City</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Current Job</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Jose Lopez</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 32</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Manila</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Engineer</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Danica Galvez</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 29</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Makati</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Call Center Agent</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Leah Soriano</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 34</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Pasay</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Call Center Agent</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Henry David</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 27</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Makati</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Technician</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Vanessa Garcia</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 29</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Manila</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Teacher</td>
</tr>
</table>
<br/><br/><br/>
@blue
Parts of a Table
@nblue
<br/>
A table has three basic parts: the title, the fields, and the records, as shown in the diagram below.
<br/><br/><br/>
<table align='center'><tr><td align='center'>
<img border='1' src='$img1'>
</td></tr></table>
<br/><br/>
The pieces of information inside a table, especially the numbers, are called $red data$black.
<br/><br/>
The $red title $black of a table tells us what the table is about.
Thus, the title is the first thing we need to look at when interpreting a table.
<br/><br/>
The $red fields $black of a table refer to its columns.
Each field contains a specific grouping or category of data.
Thus, each field could only contain one type of data.
This means that you can not put addresses in a field that's used to contain names.
<br/><br/>
The names you give to the fields or columns of a table are called $red field names$black. 
A field name should indicate what type or category of data is contained in its corresponding field or column.
<br/><br/>
The $red records $black of a table refer to its rows, or more specifically the contents of these rows.
A single record would therefore contain data from each of the fields of the table.
<br/><br/>
In many cases, the first column or field of a table is the most important one.
In such a case, the records of a table are arranged in some logical way based on the contents of this important field.
For example, the data in this field may be alphabetically arranged to make the table easier to use.
<br/><br/>
If the first column of a table is important and is the basis of how the records are arranged in the table, then it is called a $red key field$black.
<br/><br/><br/>
@blue
Interpreting Tables
@nblue
<br/>
Interpreting a table means analyzing its contents and drawing conclusions from this analysis.
Tables are not difficult to interpret.
Below are the basic steps that will help you interpret tables.
<br/><br/>
1. Understand what the title means.
<br/><br/>
Titles of tables are meant to give the reader a general idea of what the table is about.
Interpreting a table should therefore start with trying to understand what the title is saying.
<br/><br/>
If you have a good understanding of what the title means, it would be easier for you to explore the contents of the rest of the table.  
<br/><br/>
2. Understand what each of the fields represents.
<br/><br/>
The groupings of data in a table depends on the fields of the table.
Fields basically serve as the categories of the data inside the table.
<br/><br/>
You should know what type of data is contained by each field.
This includes knowing what values each field is allowed to contain.
<br/><br/>
You should also understand how each field is related to the others.
You should identify fields that are dependent on other fields.
<br/><br/>
A field is dependent on another field if its value is based on the value of the latter.
You should understand how dependent fields are related to the fields they are depending upon.
<br/><br/>
3. Understand what each of the records represents.
<br/><br/>
The data that every row contains come from each of the fields, forming what is known as a record.
Each row therefore corresponds to a record.
<br/><br/>
Make sure that you fully understand all the information contained in each record.
Diligently inspecting the data in each field during the previous step should give you a good understanding of what each record contains.
<br/><br/>
4. Compare the records and draw your conclusions based on your comparisons.
<br/><br/>
Inspect the records and look at how the data in the table vary from one record to the next.
By comparing each record with the others, you may be able to draw important conclusions that can help you make a decision or take an action. 
<br/><br/>
Let's now put to use what we've just learned and try to analyze the table below by answering the questions below it.
<br/><br/><br/>
<table width='95%' align='center'><tr><td align='center'><b>$tfont3 Sales Performance of New Agents </b></td></tr><tr><td>&nbsp;</td></tr></table>
<table width='100%' align='center' border='1' cellspacing='0' cellpadding='0' bgcolor='#FFFFF0' bordercolor='#FEDB9A'>
<tr>
<td align='center' width='22%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Name</td>
<td align='center' width='26%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Number of Items Sold</td>
<td align='center' width='26%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Total Sales</td>
<td align='center' width='26%' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont4 <b>Commis-sions Earned</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Delfin Castro</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 210</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;210,000</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;21,000</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Kara Garcia</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 273</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;273,000</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;27,300</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Angelo Ong</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 197</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;197,000</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;19,700</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Jennifer Reyes</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 410</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;410,000</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;41,000</td>
</tr>
<tr>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 Serena Uy</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 312</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;312,000</td>
<td align='center' style='padding-right:25px; padding-left:25px; padding-top:25px; padding-bottom:25px'>$tfont1 &#8369;31,200</td>
</tr>
</table>
<br/><br/>
1. Who is the highest earner among the new agents?
<br/><br/>
$red Jennifer Reyes$black is the highest earner among the new agents.
She sold 410 items worth &#8369;410,000, from which she earned a commission of &#8369;41,000.
<br/><br/>
2. Who is the lowest earner among the new agents?
<br/><br/>
$red Angelo Ong$black is the lowest earner among the new agents.
He only sold 197 items worth &#8369;197,000, from which he earned a commission of &#8369;19,700.
<br/><br/>
3. What are the dependent fields in the table?
<br/><br/>
There are two dependent fields in the table. The total sales in pesos of each agent equals the number of items that he or she sold times &#8369;1000.
The commission that each agent earned, on the other hand, is 10% of his or her total sales in pesos. 
<br/><br/>
There are many other conclusions that you can draw from this table, including the total earnings of all the new agents and the total of commissions handed out to them by their company.
Try to list down as many conclusions as you can from this table. 
";
?>


















