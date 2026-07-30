<?php
require "config.php";


if(isset($_GET['data'])){

    $data = $_GET['data'];

}else{

    $data = date("Y-m-d", strtotime("+1 day"));

}


// Campo selezionato

if(isset($_GET["campo_id"])){

    $campo_id = $_GET["campo_id"];

}else{

    $campo_id = 1;

}

?>

<!DOCTYPE html>
<html lang="it">

<head>

<meta charset="UTF-8">
<title>Prenota campo</title>

<link rel="stylesheet" href="css/style.css">

</head>


<body>


<h1>Prenota il campo</h1>


<form method="GET">


<label>
Scegli il giorno:
</label>


<input 
type="date" 
name="data"
min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
value="<?php echo $data; ?>"
>


<br><br>


<label>
Scegli campo:
</label>


<select name="campo_id" onchange="this.form.submit()">



<?php


$result_campi = $conn->query(
    "SELECT * FROM campi WHERE attivo=1"
);



while($campo = $result_campi->fetch_assoc()){


?>


<option 

value="<?php echo $campo["id"]; ?>"

<?php

if($campo["id"] == $campo_id){

    echo "selected";

}

?>

>

<?php echo $campo["nome"]; ?>


</option>


<?php

}

?>


</select>


</form>



<form>


<label>
Sport:
</label>


<select name="sport" id="sport">


<option value="Calcio a 5">
Calcio a 5
</option>


<option value="Tennis">
Tennis
</option>


<option value="Pallavolo">
Pallavolo
</option>


</select>




<h2>

Disponibilità del giorno:

<?php echo date("d/m/Y", strtotime($data)); ?>


</h2>




<div class="calendario">


<?php


$ora = strtotime("14:00");

$fine = strtotime("23:00");



while($ora < $fine){


    $inizio = date("H:i",$ora);


    $ora += 1800;


    $fine_slot = date("H:i",$ora);



    // Controllo disponibilità del campo selezionato


    $sql = "SELECT * FROM prenotazioni 

            WHERE data_prenotazione = '$data'

            AND campo_id = '$campo_id'

            AND ora_inizio < '$fine_slot'

            AND ora_fine > '$inizio'

            AND stato != 'RIFIUTATA'";



    $result = $conn->query($sql);



    if($result->num_rows > 0){


        $classe = "occupato";


    }else{


        $classe = "libero";


    }




    echo "

    <div class='slot $classe'

    data-inizio='$inizio'

    data-fine='$fine_slot'>


    $inizio - $fine_slot


    </div>


    ";



}



?>


</div>



<button type="button" id="prenotaBtn">

PRENOTA ORA

</button>



</form>





<script>


let selezionati = [];



document.querySelectorAll(".libero").forEach(slot => {


slot.addEventListener("click", function(){



this.classList.toggle("selezionato");



let inizio = this.dataset.inizio;

let fine = this.dataset.fine;




if(this.classList.contains("selezionato")){


selezionati.push({

inizio: inizio,
fine: fine

});



selezionati.sort((a,b)=>{

return a.inizio.localeCompare(b.inizio);

});



for(let i = 1; i < selezionati.length; i++){



if(selezionati[i-1].fine !== selezionati[i].inizio){


alert("Puoi selezionare solo orari consecutivi");


this.classList.remove("selezionato");


selezionati.splice(i,1);


return;


}


}



}else{


selezionati = selezionati.filter(

s => s.inizio !== inizio

);


}



});



});





document.getElementById("prenotaBtn").addEventListener("click", function(){



if(selezionati.length === 0){


alert("Seleziona almeno un orario");


return;


}



localStorage.setItem(

"slot_selezionati",

JSON.stringify(selezionati)

);



localStorage.setItem(

"data_prenotazione",

"<?php echo $data; ?>"

);



localStorage.setItem(

"campo_id",

"<?php echo $campo_id; ?>"

);



localStorage.setItem(

"sport",

document.getElementById("sport").value

);



window.location.href="prenota.php";



});



</script>


</body>

</html>