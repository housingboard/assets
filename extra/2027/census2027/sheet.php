<style>
.thin-text {
 opacity: 0.5;
}
.slimText{
	font-weight: 100;
}

table {
  padding: 0px;
  margin: 0px;
  border-collapse: collapse;
}
.flx1{
	position : fixed;
	top : 0px;
	right : 0px;
	width: calc(50% - 5px);
}
.flx2{
	position : fixed;
	top : 0px;
	left:0px;
	width: calc(50% - 5px);
}
.go-full{
	width: 100%;
}
.td-data {
  border: 1px solid rgba(0, 0, 0, 1); /* Subtle border with 20% opacity */
   padding: 10px;
  margin: 0px;
  text-align: left;
}
.rm-top
{
 	border-top: none;
}
.rm-left
{
 	border-left: none;
}
.rm-all
{
 	border: none;
}
.pair tr
{
  padding: 0px;
  margin: 0px;
}

.wi5
{
	width: 5px;
}
.wi10
{
	width: 10px;
}
.wi15
{
	width: 15px;
}
.wi20
{
	width: 20px;
}
.wi25
{
	width: 25px;
}
.wi30
{
	width: 30px;
}


.wi50
{
	width: 50px;
}
.wi100
{
	width: 100px;
}
.wi150
{
	width: 150px;
}
.wi200
{
	width: 200px;
}

</style>



<?php

class CENSUS {

	public function __construct()
	{
		$this->records=0;
		
		$this->cnx=0;
	}
	function show($x)
	{
		echo("<div class=\"$x\" ><table>");
		for( $i=0 ; $i<$this->records ; $i++ )
		{
			echo("<tr class=\"pair\"><table class=\"go-full\"><tr>".$this->data[$i]."</tr></table></tr>");
		}
		echo("</table></div>");
	}
	function newRecord()
	{
		$this->cnx=$this->records;
		$this->data[$this->cnx]="";
		
		$this->records++;
	}
	function cAdd($x,$q="",$class="")
	{
		if($this->cnx > 0)
		$class.=" rm-top" ;
		
		//if($x=="")
		//	$dat="";
		//else
			$dat="$q <span class=\"thin-text\" >$x</span>";
		$this->data[$this->cnx].="<td class=\"td-data $class\" >$dat</td>";
	}

}


$census = new CENSUS();


$census->newRecord();

$census->cAdd("FAMILY","","wi10");
$census->cAdd("SR","","wi5");
$census->cAdd("Name","Q1");



$census->newRecord();

$census->cAdd("Relation","Q2","wi100");
$census->cAdd("M21/F18","Q3:4B","wi150");
$census->cAdd("DOB","Q4A","wi100");
$census->cAdd("Marital + Age","Q5:6","wi200");



$census->newRecord();
$census->cAdd("Partner/SR","Q7","wi200");
$census->cAdd("Nation","Q8","wi100");
$census->cAdd("Religion","Q9","wi100");



$census->newRecord();


$census->cAdd("SC/ST","Q10A:B","wi150");
$census->cAdd("CasteName / Not Telling / No Caste","Q10C");




$census->newRecord();

$census->cAdd("FatherName  / SR","Q11A","wi200");
$census->cAdd("DOB","Q11B","wi150");
$census->cAdd("Religion","Q11D","wi150");


$census->newRecord();

$census->cAdd("","","wi5 rm-left");
$census->cAdd("BirthNation","Q11C","wi200");
$census->cAdd("State","","wi100");
$census->cAdd("District","","wi100");
$census->cAdd("Area/Village","","wi150");

$census->newRecord();
$census->cAdd("MotherName / SR","Q12A","wi200");
$census->cAdd("DOB","Q12B","wi150");
$census->cAdd("Religion","Q12D","wi150");

$census->newRecord();
$census->cAdd("","","wi5 rm-left");
$census->cAdd("BirthNation","Q12C","wi200");
$census->cAdd("State","","wi100");
$census->cAdd("District","","wi100");
$census->cAdd("Area/Village","","wi150");

$census->newRecord();
$census->cAdd("PWD types [max 3 types] ","Q13","wi150");


$census->newRecord();
$census->cAdd("Mother Tounge","Q14A","wi200");
$census->cAdd("Extra 1st","Q14C","wi150");
$census->cAdd("Extra 2nd","Q14D","wi150");

$census->newRecord();
$census->cAdd(" &#10004;/&#10007; ","Q15A Literate","wi150");
$census->cAdd(" &#10004;/&#10007; ","Q15B Digitally Literate","wi200");

$census->newRecord();
$census->cAdd("Current Studying Type / Previously Studied / Never Studied","Q16"," slimText wi150");
$census->newRecord();
$census->cAdd("Qualification","Q17A"," slimText wi150");
$census->cAdd("Subject Stream for 11+","Q17B"," slimText wi150");


$census->newRecord();
$census->cAdd("Months worked last year","Q18","wi150");
$census->cAdd("Job Type","Q19","wi150");

$census->newRecord();
$census->cAdd("Occupation","Q20","wi150");
$census->cAdd("Work Place / Work Condition","Q21","wi200");


$census->newRecord();
$census->cAdd("","Q22 ( Tick &#10004; ) Owner / Single worker / Employee / Family worker","wi200");


$census->newRecord();
$census->cAdd("","Q23 &#10004; Student/HouseHold/Dependent/Pensioner/HomeRent/Other","wi200");

$census->newRecord();
$census->cAdd("","Q24 Searching Job (Tick &#10004;) = FullTime / PartTime / NotSearching","wi200");

$census->newRecord();
$census->cAdd("[HH:MM] ","Q25A Distance Home to work (i) in Km ____ (ii) in Time ","wi200");



$census->newRecord();
$census->cAdd("Any Other","Q25B Work Reach (&#10004;) Foot/Bus/Car/Taxi/Bike/Cycle/","wi200");




$census->newRecord();

$census->cAdd("","Q26","wi5");
$census->cAdd(" BirthNation","","wi100");
$census->cAdd("State","","wi100");
$census->cAdd("District","","wi100");
$census->cAdd("Area/Village","","wi150");



$census->newRecord();


$census->cAdd("","Q27A Migration From","wi150");
$census->cAdd("Nation","","wi100");
$census->cAdd("State","","wi100");

$census->newRecord();

$census->cAdd("District","","wi100");
$census->cAdd("Area/Village","","wi150");
$census->cAdd("","Q27B (&#10004;) Urban/Rural","wi150");

$census->newRecord();

$census->cAdd("Migration Reason","Q28","wi150");
$census->cAdd("___","Q29 Here living from years?","wi150");



$census->newRecord();


$census->cAdd("","Q30 Fix Addr (&#10004;) Current / SameAsHeadOfFamily","wi200");
$census->cAdd("Nation","","wi50");

$census->newRecord();

$census->cAdd("State","","wi100");
$census->cAdd("District","","wi100");
$census->cAdd("Area/Village","","wi150");
$census->cAdd("HouseNo.","","wi100");


$census->newRecord();

$census->cAdd("","Q31 Living Children<br>F ____ M ____","wi100");
$census->cAdd("","Q32 Total Children<br>F ____ M ____","wi100");
$census->cAdd("","Q33 Birth last 1 year<br>F ____ M ____","wi100");






$census->newRecord();

$census->cAdd(" &#10004;/&#10007; ","Q34 CovidVacc","wi200");

$census->cAdd("Nation","","wi150");
$census->cAdd("State","","wi100");
$census->cAdd("District","","wi100");




$census->newRecord();

$census->cAdd("TotalBankAccounts","Q35","wi100");
$census->cAdd("Mobile No.","Q36","wi150");

$census->newRecord();
$census->cAdd("Aadhar No. [WriteHere]","Q37","wi150");
$census->cAdd("Voter ID [WriteHere]","Q38","wi150");


$census->newRecord();
$census->cAdd("Passport [WriteHere]","Q39","wi150");
$census->cAdd(" &#10004;/&#10007; ","Q40 Driving","wi150");

$census->newRecord();
$census->cAdd("","Signature<br>by: awnto.com","wi50");
$census->cAdd("","","wi200");





$census->show("flx1");
$census->show("flx2");






/*
<table>
	<tr>
		<td rowspan=3 class="thin-text wi5" >SR</td>
		<td>Q1 <span class="thin-text" >Name<span></td>
		<td class="wi20" >Q3 <span class="thin-text" >M21/F18<span></td>
	</tr>
	<tr>
		<td class="thin-text" >M21/F18</td><td class="thin-text" >M21/F18</td>
	</tr>

</table>
*/


?>

