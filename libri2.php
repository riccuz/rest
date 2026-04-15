<?php
header("Content-Type: application/json");
$request_method = $_SERVER["REQUEST_METHOD"];

$libri = [
    [
        "id" => 1,
        "titolo" => "Il Nome della Rosa",
        "autore" => "Umberto Eco",
        "anno" => 1980,
        "disponibile" => true
    ],
  [
        "id" => 2,
        "titolo" => "1984",
        "autore" => "George Orwell",
        "anno" => 1949,
        "disponibile" => true
    ],
[
        "id" => 3,
        "titolo" => "Il Signore degli Anelli",
        "autore" => "J.R.R. Tolkien",
        "anno" => 1954,
        "disponibile" => false
    ],
 [
        "id" => 4,
        "titolo" => "La Divina Commedia",
        "autore" => "Dante Alighieri",
        "anno" => 1320,
        "disponibile" => true
    ]
		if($request_method=='GET'){
			if(isset($_GET['id'])){
				$id=($_GET['id]);
				$risultato=null;

			foreach($libri as $libro){
					if($libro['id']==$id){
						$risultato=$libro;
						break;
						}
}

		  if ($risultato) {
        echo json_encode([
            "status" => "success",
            "data" => $risultato
        ]);
  } else {
        echo json_encode([
            "status" => "error",
            "message" => "Libro non trovato"
        ]);
    }

} else {
    // Restituisce tutto il catalogo
    echo json_encode([
        "status" => "success",
        "totale" => count($libri),
        "data" => $libri
    ]);
}
?>