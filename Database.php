<?php

// Connessione tra PHP e DB
// Parametri di connessione

$host = 'localhost'; // Indirizzo del server MySql
$dbname = 'todo_list'; // Nome del db
$user = 'root'; // Nome utente
$password = 'Saludie18!'; // Password di accesso
$charset = 'utf8mb4'; // Permette l'uso di caratteri speciali

// DSN (Data Source Name) stringa di connessione
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// Opzioni di connessione PDO
$option = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Gestione degli errori(Mostra le eccezioni e non rimane in silenzio)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Gestisce il recupero dei dati con array associativi
    PDO::ATTR_EMULATE_PREPARES => false, // Disabilita le query preparate emulate per una maggiore sicurezza
];

try {
    // Creo la connessione
    $pdo = new PDO($dsn, $user, $password, $option);
    } catch (PDOexception $e) {
        // Gestione dell'errore di connessione al DB
        die ("Connesione fallita: " . $e->getMessage());
    }