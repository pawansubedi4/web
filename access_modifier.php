<?php
class Teachers{
    function questionPapers(){
        echo "Question Papers is preparing.";
    }
}
$t1 = new Teachers();    //
$t1 -> questionPapers();  //

//private access modifier = can be accessed only within the class. It cannot be accessed outside the class.
class Teachers1{
    private function questionPapers(){
        echo "<br> Question Papers is prepared.";
    }
    function exam(){
        $this -> questionPapers();
    }
}

$t2 = new Teachers1();
$t2 -> exam();  
