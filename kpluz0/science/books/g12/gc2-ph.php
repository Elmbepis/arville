<?php

$grd=$grd;
$title="Definition and<br/>Calculation of pH";
$img1="images/phase-diagram1.jpg";
$vio=$font."<font color='#800080'>";
$orange=$font."<font color='#D24702'>";
$blue=$font."<font color='#0000CC'>";
$red=$font."<font color='#CC0000'>";
$black=$font."<font color='#000000'>";
$pink=$font."<font color='#CC0066'>";

$article="

pH, which stands for \"potential of hydrogen,\" is a measure of the acidity or alkalinity of a solution. It quantifies the concentration of hydrogen ions (H+) in a solution. The pH scale ranges from 0 to 14, with 7 being considered neutral. 
Solutions with a pH less than 7 are acidic, while solutions with a pH greater than 7 are alkaline (basic). 
<br/><br/>
pH is a logarithmic scale, meaning each unit on the pH scale represents a tenfold difference in the concentration of hydrogen ions. Lower pH values indicate higher acidity, and higher pH values indicate higher alkalinity.
<br/><br/><br/>
@blue
Calculation of pH
@nblue
<br/><br/>
The pH of a solution can be calculated using the negative logarithm (base 10) of the concentration of hydrogen ions in the solution. The formula for calculating pH is:
<br/><br/>
$pink pH = -log[H+]$black
<br/><br/>
where pH is the pH of the solution and [H+] is the concentration of hydrogen ions in moles per liter (Molarity).
<br/><br/><br/>
@blue
Examples
@nblue
<br/><br/>
Explained below are the calculations of pH for different scenarios.
<br/><br/>$vio<u> 
1. Strong acid
</u>$black<br/><br/>
If you have a solution of a strong acid, you can determine the pH directly by using the molarity of the acid. For example, if you have a 0.1 M HCl (hydrochloric acid) solution, the pH is calculated using the formula above as follows:
<br/><br/>
pH = -log[H+]
<br/><br/>
= -log(0.1) 
<br/><br/>
= $blue 1$black
<br/><br/>
Thus, the pH of the 0.1 M HCl solution is 1, indicating it is strongly acidic.
<br/><br/>$vio<u> 
2. Strong base
</u>$black<br/><br/>
For strong bases, you can first calculate the pOH using a similar formula and then convert it to pH. 
<br/><br/>
The pOH is calculated as follows:
<br/><br/>
$pink pOH = -log[OH-]$black
<br/><br/>
Then, you can use this formula to convert pOH to pH:
<br/><br/>
$pink pH = 14 - pOH$black
<br/><br/>
For example, consider a sodium hydroxide (NaOH) solution with a hydroxide ion (OH-) concentration of 0.01 M. 
The steps above may be used to calculate its pH.
<br/><br/>
pOH = -log[OH-]
<br/><br/>
pOH = -log(0.01)
<br/><br/>
pOH &#8776;  2
<br/><br/>
pH = 14 - 2
<br/><br/>
pH = $blue 12$black
<br/><br/>$vio<u> 
3. Neutral solution
</u>$black<br/><br/>
For a neutral solution, such as pure water, the concentration of H+ ions is 1.0 x 10<sup>-7</sup> M. Therefore, the pH of neutral water is:
<br/><br/>
pH = -log(1.0 x 10<sup>-7</sup>) 
<br/><br/>
= $blue 7$black
<br/><br/>
Water is considered neutral, and its pH is 7 at 25&deg;C.
<br/><br/>$vio<u> 
4. General solution
</u>$black<br/><br/>
In most cases, you'll need to calculate the concentration of H+ ions in the solution using chemical reactions and stoichiometry, and then plug that value into the pH formula.
<br/><br/>
Thus, if you have a solution with a known concentration of a weak acid or base, you would need to consider its dissociation constant (Ka or Kb) and use an equilibrium expression to find the concentration of H+ ions. 
You may then use the pH formula to calculate the pH.
<br/><br/>
$blue Example$black
<br/><br/>
Suppose you have a solution of acetic acid (CH3COOH) with a known concentration of 0.1 M. Acetic acid is a weak acid, and you want to determine the pH of this solution.
<br/><br/>
$red Solution:$black
<br/><br/>
Acetic acid (CH3COOH) undergoes a partial dissociation in water according to the equilibrium reaction:
<br/><br/>
CH3COOH &#8652; CH3COO- + H+
<br/><br/>
The dissociation constant (Ka) for acetic acid is known to be approximately 1.8 x 10<sup>-5</sup>.
<br/><br/>
Using the principles of equilibrium, you can set up an equilibrium expression for this reaction as follows:
<br/><br/>
Ka = [CH3COO-][H+] / [CH3COOH]
<br/><br/>
Now, you have the concentration of acetic acid ([CH3COOH]) as 0.1 M, and you want to find [H+].
<br/><br/>
Rearrange the equilibrium expression to isolate [H+]:
[H+] = (Ka &times; [CH3COOH]) / [CH3COO-]
<br/><br/>
= (1.8 x 10<sup>-5</sup> &times; 0.1 M) / 0.1 M
<br/><br/>
[H+] = 1.8 x 10<sup>-5</sup> M
<br/><br/>
Now that you have the concentration of H+ ions, you can use the pH formula to calculate the pH:
<br/><br/>
pH = -log[H+]
<br/><br/>
= -log(1.8 x 10<sup>-5</sup>)
<br/><br/>
&#8776; $blue 4.74$black
<br/><br/>
Thus, the pH of the 0.1 M acetic acid solution is approximately 4.74. 

";

?>
