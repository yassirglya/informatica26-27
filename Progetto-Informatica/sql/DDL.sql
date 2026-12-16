-- =====================================================
-- DDL.sql - Creazione database e tabelle
-- Progetto: Magazzino Ricambi Auto
-- Eseguire per primo, poi DML.sql
-- =====================================================

DROP DATABASE IF EXISTS magazzino_ricambi;
CREATE DATABASE magazzino_ricambi CHARACTER SET utf8mb4;
USE magazzino_ricambi;

-- Tabelle principali
CREATE TABLE FORNITORE (
    ID_Fornitore INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nome_Azienda VARCHAR(100) NOT NULL,
    Indirizzo VARCHAR(150),
    Telefono VARCHAR(20),
    Email VARCHAR(100),
    Partita_IVA VARCHAR(20)
);

CREATE TABLE ARTICOLO (
    ID_Articolo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Descrizione VARCHAR(200),
    Quantita_Magazzino INT UNSIGNED NOT NULL,
    Prezzo FLOAT UNSIGNED NOT NULL,
    Marca VARCHAR(60),
    Categoria VARCHAR(60)
);

CREATE TABLE CLIENTE (
    ID_Cliente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Cognome VARCHAR(100) NOT NULL,
    Telefono VARCHAR(20),
    Email VARCHAR(100),
    Indirizzo VARCHAR(150)
);

-- Tabelle di collegamento (create dopo, perche usano le chiavi esterne)
CREATE TABLE FORNITURA (
    ID_Fornitura INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ID_Fornitore INT UNSIGNED NOT NULL,
    ID_Articolo INT UNSIGNED NOT NULL,
    Data_Fornitura DATE NOT NULL,
    Quantita INT UNSIGNED NOT NULL,
    Prezzo_Acquisto FLOAT UNSIGNED NOT NULL,
    FOREIGN KEY (ID_Fornitore) REFERENCES FORNITORE(ID_Fornitore),
    FOREIGN KEY (ID_Articolo) REFERENCES ARTICOLO(ID_Articolo)
);

CREATE TABLE ACQUISTO (
    ID_Acquisto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ID_Cliente INT UNSIGNED NOT NULL,
    ID_Articolo INT UNSIGNED NOT NULL,
    Data_Acquisto DATE NOT NULL,
    Quantita INT UNSIGNED NOT NULL,
    Prezzo_Unitario FLOAT UNSIGNED NOT NULL,
    FOREIGN KEY (ID_Cliente) REFERENCES CLIENTE(ID_Cliente),
    FOREIGN KEY (ID_Articolo) REFERENCES ARTICOLO(ID_Articolo)
);
