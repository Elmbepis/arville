<?php
 
$grd=$grd;
$title="Mendelian Inheritance";
$img1="images/inheritance1.jpg";
$img2="images/inheritance2.jpg";
$vio=$font."<font color='#800080'>";
$blue=$font."<font color='#0000CC'>";
$red=$font."<font color='#CC0000'>";
$black=$font."<font color='#000000'>";
$orange=$font."<font color='#D75D03'>";
 
if (isset($format) and $format==1){
	$tfont1="<span lang='EN-US' style='font-size:18pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:16pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:20pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:18pt;color:#800080'>"; 
	}
else{
	$tfont1="<span lang='EN-US' style='font-size:30pt;color:#000000'>"; 
	$tfont2="<span lang='EN-US' style='font-size:26pt;color:#000000'>"; 
	$tfont3="<span lang='EN-US' style='font-size:32pt;color:#BB0000'>"; 
	$tfont4="<span lang='EN-US' style='font-size:30pt;color:#800080'>"; 
	}

$article="
Mendelian inheritance is a type of biological inheritance that follows the principles originally proposed by Gregor Mendel in 1865 and 1866.
<br/><br/>
In Mendelian inheritance, the passing of traits is controlled by a single gene with two alleles, one of which may be completely dominant to the other. 
An allele is one of two or more forms or variants of a given gene.
<br/><br/>
Gregor Mendel performed thousands of crosses with garden peas at his monastery during the middle of the 19th century. Mendel explained his results through the laws he formulated.
<br/><br/>
Mendel's two basic laws are known as the law of segregation and the law of independent assortment. Mendel also developed the law of dominance, in which one allele exerts greater influence than the other on the same inherited character. 
<br/><br/><br/>
@blue
Law of Segregation of Genes
@nblue
<br/><br/>
The Law of Segregation of Genes is Mendel's first law. It states that genes are transferred as separate and distinct units from one generation to the next.  
As such, alleles segregate during meiosis under the following principles:
<br/><br/>
1. There can be more than one type of allele for a given gene.
<br/><br/>
2. During the process of meiosis, when gametes are formed, the allele pairs segregate or separate.
<br/><br/>
3. For the determination of a Mendelian trait, two alleles are involved, one of which is dominant while the other is recessive.
<br/><br/>
4. The different alleles don't mix or blend, which is why the segregation law is also known as the law of purity of gametes.
<br/><br/>
Let's look at one of Mendel's experiments to understand how genes are transmitted based on the segregation law.
<br/><br/>
Let 'R' represent the gene for purple flowers and 'r' represent the gene for white flowers.
By convention, dominant genes are represented by uppercase letters while recessive genes are represented by lowercase letters. 
Hence, in the following example, the gene for purple flowers is the dominant gene.
<br/><br/>
Each offspring inherits two genes, one from each parent, to determine the color of its flowers.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img1'>
</td></tr></table>
<br/><br/>
Here are some conclusions that may be derived from the diagram above:
<br/><br/>
1. If the gametes from both parents contain the dominant allele (R), all the offsprings will be homozygous dominant (RR) and have purple flowers. 
<br/><br/>
2. If the gametes from both parents contain the recessive alleles (r), all the offsprings will be homozygous recessive (rr) and have white flowers. 
<br/><br/>
3. If the gamete from one parent contains only the dominant allele (R) and the gamete from the other parent contains only the recessive allele (r), all the offsprings will be heterozygous (Rr) and have purple flowers (the color for the dominant gene). 
<br/><br/>
4. If the gametes from both parents contain both the dominant allele (R) and the recessive allele (r), only 75% of the offsprings (RR, Rr, Rr) will have purple flowers while 25% of the offsprings (rr) will have white flowers. 
<br/><br/><br/>
@blue
Law of Independent Assortment
@nblue
<br/><br/>
Mendel's Law of Independent Assortment states that the alleles of two or more different genes get sorted into gametes independently of each another.
<br/><br/>
In simpler words, the law says that different traits are inherited independently of one another.
Thus, the transfer of a particular trait from parents to offsprings is not affected by the transfer of other traits.
<br/><br/>
During meiosis, the diploid chromosomes in the parents are separated to form the haploid gametes. 
The assortment of the chromosomes to the haploid gametes occurs independently of each other in a random manner.
Thus, it is possible for gametes from the same parent to end up with different chromosomes, resulting in different traits.
<br/><br/>
Again, let's look at an example based on one of Mendel's experiments to understand this law.
<br/><br/>
Let 'Y' represent the gene for yellow seeds and 'y' represent the gene for green seeds.
Also, let 'R' represent the gene for round seeds and 'r' represent the gene for wrinkled seeds.
<br/><br/>
If a parent with yellow round seeds (YYRR) is crossed with a parent with green wrinkled seeds (yyrr), all the first generation (F<sub>1</sub>) offsprings will have seeds that exhibit the dominant traits: yellow and round (RrYy).
<br/><br/>
If these F<sub>1</sub> offsprings are crossed, the second generation (F<sub>2</sub>) offsprings would have seeds whose characteristics are shown by the table below.
<br/><br/>
<table align='center'><tr><td align='center'>
<img border='0' src='$img2'>
</td></tr></table>
<br/><br/>
The table above proves that both traits (seed color and shape) are inherited independently of one another and are expressed according to their dominance.
<br/><br/><br/>
@blue
Law of Dominance
@nblue
<br/><br/>
In the examples above, one allele exerts greater influence than the other for every given inherited trait.
This allele is said to be dominant, while the allele with weaker influence is said to be recessive.
<br/><br/>
The trait for the dominant allele manifests whenever any of the parents contributes a dominant allele, whereas the recessive trait only manifests when both alleles from the parents are recessive.
<br/><br/>
Mendel developed this concept of dominance from his experiments with plants, based on the supposition that each plant carried two trait units, one of which dominated the other. 
<br/><br/>
It was earlier mentioned that dominant alleles are represented by uppercase letters while recessive alleles are represented by lowercase letters.
For example, if the height of a pea plant is determined by the alleles T and t for tallness and shortness, respectively, then T is the dominant allele and t is the recessive allele.
<br/><br/>
A recessive trait therefore appears only when both genes are recessive, and therefore represented by two lower case letters.
An organism exhibiting a recessive trait is said to be homozygous recessive (e.g., tt), since only the recessive allele is present.
<br/><br/>
A pea plant would therefore be tall if it inherited any of the following pairs of genes: TT, Tt, and tT.
It would only be short if the gene pair it inherited is tt.
<br/><br/>
An organism exhibiting a dominant trait is said to be be homozygous dominant if both the alleles it inherited are dominant (e.g., TT).
An organism stills exhibit a dominant trait even if only one of its alleles is dominant, in which case it is said to be heterozygous dominant (e.g., tT or Tt).
";
?>
