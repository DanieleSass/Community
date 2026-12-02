
<?php

//avvia la sessione
session_start();

//controlla che l'utente abbia effettuato il login
if (!isset($_SESSION['username'])) {
    //session_unset();        //libera variabili di sessione
    //session_destroy();      //distrugge tutti i dati associati alla sessione corretnte
    header("Location: /authentication/login.php");
    exit();
}

//controlla che la richiesta sia POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: /index.php");
    exit();
}

try {

    $pdo = new PDO(
        "mysql:host=db;dbname=community;charset=utf8mb4",
        getenv("DB_USER"),
        getenv("DB_PASSWORD")
    );

        //eliminazione artista                          

        //verifica che nella richiesta POST esista 
        //il parametro eliminaartista e che sia != null -> se è così da true

        //attraverso il "name= " -> nel caso delle eliminazioni è stato il pulsante all' intenro del form
        


    //eliminazione artista
    if (isset($_POST['eliminaArtista'])) {

        $id = $_POST['id'];

        //elimina l'artista
        $query = $pdo->prepare("DELETE FROM Artista WHERE IdArtista = ?");
        $query->execute([$id]);

        //sfrutta i ondelete cascade -> ad eliminiare un artista comporta eliminare anche le sue associazioni in 
        //produce e compone

    }

    //eliminazione album
    if (isset($_POST['eliminaAlbum'])) {

        $id = $_POST['id'];

        //elimina l'album
        $query = $pdo->prepare("DELETE FROM Album WHERE IdAlbum = ?");
        $query->execute([$id]);

        //anche qua stesso identico concetto dell' artista->
        //scompaiono i riferimenti all'album in produce

        //grazie a ondelete set null mette a null id dell' album delle canzoni associate
    }

    //eliminazione canzone
    if (isset($_POST['eliminaCanzone'])) {

        $id = $_POST['id'];

        //elimina la canzone
        $query = $pdo->prepare("DELETE FROM Canzone WHERE IdCanzone = ?");
        $query->execute([$id]);

        //con delete cascade vengolo elim i riferimenti alle canzoni nella
        //tabella Ccompone

    }

    //torna alla pagina principale
    header("Location: index.php");
    exit();

} catch(PDOException $e) {
    die("Errore di connessione");
}

?>
